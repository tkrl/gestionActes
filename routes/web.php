<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CitoyenController;
use App\Http\Controllers\Citoyen\DashboardController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\CentreController;
use App\Http\Controllers\CentreSanteAuthController;
use App\Http\Controllers\CentreSanteController;
use App\Http\Controllers\CentreManagementController;
use App\Http\Controllers\Centre\CenterEtatCivilAuthController;
use App\Http\Controllers\Centre\CenterDashboardController;

// Page d'accueil
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Route pour afficher le formulaire d'inscription citoyen
Route::get('/auth', [CitoyenController::class, 'showregisterForm'])->name('citoyen-register');

// Route pour traiter l'inscription citoyen
Route::post('/auth', [CitoyenController::class, 'registrationForm'])->name('citoyen-registration');

// Route pour afficher le formulaire de login citoyen
Route::get('/citoyen/login', [LoginController::class, 'showCitizenLoginForm'])->name('citoyen-login');
Route::post('/citoyen/login', [LoginController::class, 'loginCitizen'])->name('citoyen-login.attempt');

// Centre d'état civil: login / register / confirmation routes
Route::get('/centre-etat-civil/login', [CenterEtatCivilAuthController::class, 'showLoginForm'])->name('centre-etat-civil.login');
Route::post('/centre-etat-civil/login', [CenterEtatCivilAuthController::class, 'login'])->name('centre-etat-civil.login.attempt');
Route::get('/centre-etat-civil/register', [CenterEtatCivilAuthController::class, 'showRegister'])->name('centre-etat-civil.register');
Route::post('/centre-etat-civil/register', [CenterEtatCivilAuthController::class, 'storeRegister'])->name('centre-etat-civil.register.post');
Route::get('/centre-etat-civil/confirmation', [CenterEtatCivilAuthController::class, 'showConfirmation'])->name('centre-etat-civil.confirmation');
// Public API: recherche centres pour autocomplete
Route::get('/centre-etat-civil/api/search', [CenterEtatCivilAuthController::class, 'searchCenters'])->name('centre-etat-civil.api.search');
Route::post('/centre-etat-civil/logout', [CenterEtatCivilAuthController::class, 'logout'])->name('centre-etat-civil.logout');
// First-login set-password for centres
Route::get('/centre-etat-civil/set-password/{user}', [CenterEtatCivilAuthController::class, 'showSetPasswordForm'])->name('centre.set_password.form');
Route::post('/centre-etat-civil/set-password', [CenterEtatCivilAuthController::class, 'setPassword'])->name('centre.set_password.submit');

// Centre dashboard
Route::middleware(['auth'])->get('/centre-etat-civil/dashboard', [CenterDashboardController::class, 'index'])->name('centre.dashboard');

// helper route for debugging: automatically logs in the first active centre user
Route::get('/centre-etat-civil/auto-login', function () {
    $centre = App\Models\Centre::where('status','actif')->first();
    if (!$centre || !$centre->user_id) {
        return redirect()->route('centre-etat-civil.login')->with('error', 'Pas de centre actif avec utilisateur.');
    }
    $user = App\Models\User::find($centre->user_id);
    if (!$user) {
        return redirect()->route('centre-etat-civil.login')->with('error', 'Utilisateur lié introuvable.');
    }
    Auth::login($user);
    return redirect()->route('centre.dashboard')->with('success', 'Auto-login: vous êtes connecté comme ' . $centre->center_code);
});

// Centres de santé: routes d'authentification et dashboard
Route::get('/centre-sante/register', [CentreSanteAuthController::class, 'showRegister'])->name('centre-sante.register');
Route::post('/centre-sante/register', [CentreSanteAuthController::class, 'register'])->name('centre-sante.register.post');
Route::get('/centre-sante/login', [CentreSanteAuthController::class, 'showLogin'])->name('centre-sante.login');
Route::post('/centre-sante/login', [CentreSanteAuthController::class, 'login'])->name('centre-sante.login.attempt');
Route::post('/centre-sante/logout', [CentreSanteAuthController::class, 'logout'])->name('centre-sante.logout');
Route::get('/centre-sante/dashboard', [CentreSanteAuthController::class, 'dashboard'])->name('centre-sante.dashboard');

// Logout citoyen
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Tableau de bord citoyen (protégé par auth)
Route::middleware(['auth'])->group(function () {
    // Dashboard citoyen: routed to dedicated controller
    Route::get('/dashboard-citoyen', [DashboardController::class, 'index'])->name('dashboard-citoyen');

    // Inclure les routes du tableau de bord citoyen complet (demandes, profil, publications, etc.)
    require __DIR__ . '/citoyen_web.php';
});

// Admin login (sans middleware auth)
Route::get('/admin/login', [AdminAuthController::class, 'showAdminLogin'])->name('admin-login');
Route::redirect('/admin-login', '/admin/login'); // Alias pour compatibilité
Route::post('/admin/login', [AdminAuthController::class, 'loginAdmin'])->name('admin-login.attempt');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout')->middleware('auth');

// Dashboard admin (géré par AdminController)
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard')->middleware('auth');

// Admin Management Pages (Web Routes)
Route::middleware(['auth', 'is_admin'])->group(function () {
    // Archives
    Route::get('/admin/archives', [AdminController::class, 'archivesPage'])->name('admin.archives');

    // Centers Management
    Route::get('/admin/centres', [AdminController::class, 'centersPage'])->name('admin.centres');
    Route::get('/admin/centres/hierarchie', [AdminController::class, 'centresHierarchy'])->name('admin.centres.hierarchy');
    Route::get('/admin/centres/par-region', [AdminController::class, 'centresByRegion'])->name('admin.centres.by-region');
    Route::get('/admin/centres/{id}/edit', [AdminController::class, 'editCenterPage'])->name('admin.centre.edit');



    // Users Management
    Route::get('/admin/utilisateurs', [AdminController::class, 'usersPage'])->name('admin.utilisateurs');

    // Demands & Acts
    Route::get('/admin/demandes', [AdminController::class, 'demandsPage'])->name('admin.demandes');

    // Security
    Route::get('/admin/securite', [AdminController::class, 'securityPage'])->name('admin.securite');

    // Logs
    Route::get('/admin/logs', [AdminController::class, 'logsPage'])->name('admin.logs');

    // Reports
    Route::get('/admin/rapport/pdf', [AdminController::class, 'generatePDF'])->name('admin.report.pdf');
});

// Formulaire d'ajout de centre d'état civil (admin seulement)
Route::middleware(['auth','is_admin'])->group(function () {
    Route::get('/admin/centres/register', [CentreManagementController::class, 'showRegisterForm'])->name('admin.centers.register');
    Route::post('/admin/centres/register', [CentreManagementController::class, 'store'])->name('admin.centers.store');
});

// Dev-only: route temporaire pour création de centre (se supprimera après test)
Route::get('/dev/add-centre-test', [\App\Http\Controllers\DevController::class, 'addCentreTest']);

// API AJAX pour la gestion des utilisateurs par catégorie (modal)
Route::get('/admin/users/{category}', [\App\Http\Controllers\AdminController::class, 'getUsersByCategory'])->name('admin.users.category')->middleware('auth');

// Admin API routes
Route::middleware(['auth'])->prefix('admin/api')->group(function () {
    Route::get('stats', [AdminController::class, 'getStats']);
    Route::get('citizens', [AdminController::class, 'getCitizens']);
    Route::get('hospitals', [AdminController::class, 'getHospitals']);
    Route::get('centers', [AdminController::class, 'getCenters']);
    Route::get('requests', [AdminController::class, 'getRequests']);
    Route::get('archives', [AdminController::class, 'getArchives']);
    Route::get('security', [AdminController::class, 'getSecurity']);
    Route::post('block/{type}/{id}', [AdminController::class, 'block']);
    Route::post('unblock/{type}/{id}', [AdminController::class, 'unblock']);
    Route::get('users/{category}', [AdminController::class, 'getUsersByCategory']);
    Route::post('block-user', [AdminController::class, 'blockUser']);
    Route::post('modify-center', [AdminController::class, 'modifyCenter']);
});

// Centre Management API routes
Route::middleware(['auth'])->prefix('admin/centres/api')->group(function () {
    Route::get('list', [CentreManagementController::class, 'getCentres'])->name('api.centres.list');
    Route::get('{id}', [CentreManagementController::class, 'show'])->name('api.centres.show');
    Route::put('{id}', [CentreManagementController::class, 'update'])->name('api.centres.update');
    Route::delete('{id}', [CentreManagementController::class, 'delete'])->name('api.centres.delete');
    Route::post('{id}/status', [CentreManagementController::class, 'changeStatus'])->name('api.centres.status');
    Route::get('stats/all', [CentreManagementController::class, 'getStats'])->name('api.centres.stats');
    Route::get('primary/list', [CentreManagementController::class, 'getPrimaryCentres'])->name('api.centres.primary-list');
    Route::post('check-code', [CentreManagementController::class, 'checkCodeAvailability'])->name('api.centres.check-code');
    Route::post('check-username', [CentreManagementController::class, 'checkUsernameAvailability'])->name('api.centres.check-username');
});

// Admin export routes
Route::middleware(['auth'])->prefix('admin/export')->group(function () {
    Route::get('citizens', [AdminController::class, 'exportCitizens']);
    Route::get('hospitals', [AdminController::class, 'exportHospitals']);
});

// Admin download routes
Route::middleware(['auth'])->prefix('admin/download')->group(function () {
    Route::get('archive/{id}', [AdminController::class, 'downloadArchive']);
});

// Admin logout
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin-logout')->middleware('auth');



// Nouvelles routes pour les pages
Route::middleware(['auth'])->group(function () {
    // Archives
    Route::get('/admin/archives', [AdminController::class, 'archives'])->name('admin.archives');

    // Demandes
    Route::get('/admin/demands', [AdminController::class, 'demands'])->name('admin.demands');
    Route::post('/admin/demands/{demande}/accept', [AdminController::class, 'acceptDemande'])->name('admin.demands.accept');
    Route::post('/admin/demands/{demande}/reject', [AdminController::class, 'rejectDemande'])->name('admin.demands.reject');
    Route::get('/admin/demands/{demande}', [AdminController::class, 'showDemande'])->name('admin.demands.show');

    // Sécurité
    Route::get('/admin/security', [AdminController::class, 'security'])->name('admin.security');

    // Logs
    Route::get('/admin/logs', [AdminController::class, 'logs'])->name('admin.logs');
});

// Database Viewer API (pour voir les données SQLite)
Route::get('/api/db/{table}', function ($table) {
    $allowed = ['centre_santes', 'users', 'centres', 'demandes', 'actes', 'log_activities', 'security_alerts'];

    if (!in_array($table, $allowed)) {
        return response()->json(['error' => 'Table not allowed'], 403);
    }

    try {
        $data = \DB::table($table)->limit(100)->get();
        return response()->json($data);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
});

// Get table structure/columns
Route::get('/api/db-structure/{table}', function ($table) {
    $allowed = ['centre_santes', 'users', 'centres', 'demandes', 'actes', 'log_activities', 'security_alerts'];

    if (!in_array($table, $allowed)) {
        return response()->json(['error' => 'Table not allowed'], 403);
    }

    try {
        // Pour SQLite, utiliser PRAGMA table_info
        $columns = \DB::select("PRAGMA table_info($table)");
        return response()->json($columns);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
});

// ============================================
// Admin Dashboard API Routes
// ============================================

Route::prefix('api/admin')->middleware(['auth', 'is_admin'])->group(function () {
    // Dashboard Stats
    Route::get('/dashboard-stats', [AdminController::class, 'dashboardStats']);

    // Centers API
    Route::get('/centers', [AdminController::class, 'getCenters']);
    Route::get('/centers/{id}', [AdminController::class, 'getCenter']);
    Route::put('/centers/{id}', [AdminController::class, 'updateCenter']);
    Route::post('/centers/{id}/block', [AdminController::class, 'blockCenter']);
    Route::post('/centers/{id}/unblock', [AdminController::class, 'unblockCenter']);

    // Health Centers API
    Route::get('/health-centers', [AdminController::class, 'getHealthCenters']);
    Route::post('/health-centers/{id}/block', [AdminController::class, 'blockHealthCenter']);
    Route::post('/health-centers/{id}/unblock', [AdminController::class, 'unblockHealthCenter']);

    // Citizens API
    Route::get('/citizens', [AdminController::class, 'getCitizens']);
    Route::post('/citizens/{id}/block', [AdminController::class, 'blockCitizen']);
    Route::post('/citizens/{id}/unblock', [AdminController::class, 'unblockCitizen']);

    // Archives
    Route::get('/archives', [AdminController::class, 'getArchives']);
    Route::get('/archives/users', [AdminController::class, 'getUserArchives']);
    Route::get('/archives/centers', [AdminController::class, 'getCenterArchives']);

    // Logs
    Route::get('/logs', [AdminController::class, 'getLogs']);
});
