<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Citoyen\DashboardController;
use App\Http\Controllers\Citoyen\DemandeController;
use App\Http\Controllers\Citoyen\DemandeActeController;
use App\Http\Controllers\Citoyen\DemandeDuplicataController;
use App\Http\Controllers\Citoyen\ProfileController;
use App\Http\Controllers\Citoyen\GuideController;
use App\Http\Controllers\Citoyen\Api\LocationController;

/*
|--------------------------------------------------------------------------
| Routes — Tableau de bord Citoyen
|--------------------------------------------------------------------------
| À inclure dans routes/web.php (require __DIR__ . '/citoyen_web.php')
| Toutes les routes ci-dessous sont protégées par le middleware 'auth'
| depuis le groupe parent dans web.php
*/

Route::prefix('citoyen')
    ->name('citoyen.')
    ->group(function () {

        // Profil
        Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');

        // Demandes: listing / détails / pdf
        Route::get('/demandes', [DemandeController::class, 'index'])->name('demandes.index');
        Route::get('/demandes/{demande}', [DemandeController::class, 'show'])->name('demandes.show');
        Route::get('/demandes/{demande}/pdf', [DemandeController::class, 'downloadPdf'])->name('demandes.pdf');

        // Pièces manquantes
        Route::get('/demandes/{demande}/pieces-manquantes', [DemandeController::class, 'editMissingDocuments'])->name('demandes.missing.edit');
        Route::post('/demandes/{demande}/pieces-manquantes', [DemandeController::class, 'updateMissingDocuments'])->name('demandes.missing.update');

        // Formulaire demande acte
        Route::get('/demande-acte', [DemandeActeController::class, 'create'])->name('demandes.acte.create');
        Route::post('/demande-acte', [DemandeActeController::class, 'store'])->name('demandes.acte.store');

        // Formulaire demande duplicata
        Route::get('/demande-duplicata', [DemandeDuplicataController::class, 'create'])->name('demandes.duplicata.create');
        Route::post('/demande-duplicata', [DemandeDuplicataController::class, 'store'])->name('demandes.duplicata.store');


        // Guides
        Route::get('/guides/procedure-judiciaire', [GuideController::class, 'judiciaire'])->name('guides.judiciaire');
        Route::get('/guides/procedure-judiciaire/pdf', [GuideController::class, 'downloadJudiciairePdf'])->name('guides.judiciaire.pdf');

        // API (pour selects dynamiques du formulaire acte)
        Route::prefix('api')->name('api.')->group(function () {
            Route::get('/regions', [LocationController::class, 'regions'])->name('regions');
            Route::get('/departements', [LocationController::class, 'departements'])->name('departements');
            Route::get('/communes', [LocationController::class, 'communes'])->name('communes');
            Route::get('/localites', [LocationController::class, 'localites'])->name('localites');
            Route::get('/centres', [LocationController::class, 'centres'])->name('centres');
        });
    });
