<?php

namespace Tests\Feature;

use App\Models\CentreSante;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CentreSanteAuthTest extends TestCase
{
    use RefreshDatabase;

    // ============================================
    // TESTS DE CONNEXION
    // ============================================

    /**
     * Test: Afficher le formulaire de connexion
     */
    public function test_show_login_form()
    {
        $response = $this->get(route('centre-sante.login'));
        $response->assertStatus(200);
        $response->assertViewIs('auth.centre-sante-login');
    }

    /**
     * Test: Connexion réussie
     */
    public function test_login_successful()
    {
        // Créer un centre et un utilisateur
        $user = User::create([
            'prenom' => 'Test Hospital',
            'nom' => 'Centre Santé',
            'email' => 'test@hospital.cm',
            'phone' => '+237600000001',
            'password' => Hash::make('SecurePass123'),
            'role' => 'sante',
        ]);

        $centre = CentreSante::create([
            'nom' => 'Test Hospital',
            'type' => 'hopital_general',
            'code_agrement' => 'TEST001',
            'directeur' => 'Dr. Test',
            'region' => 'Centre',
            'ville' => 'Yaoundé',
            'email' => 'test@hospital.cm',
            'telephone' => '+237600000001',
            'status' => 'actif',
            'user_id' => $user->id,
        ]);

        // Tentative de connexion
        $response = $this->post(route('centre-sante.login.attempt'), [
            'email' => 'test@hospital.cm',
            'password' => 'SecurePass123',
        ]);

        $response->assertRedirect(route('centre-sante.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test: Connexion avec email invalide
     */
    public function test_login_invalid_email()
    {
        $response = $this->post(route('centre-sante.login.attempt'), [
            'email' => 'invalid@hospital.cm',
            'password' => 'SecurePass123',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors(['email']);
        $this->assertGuest();
    }

    /**
     * Test: Connexion avec mot de passe incorrect
     */
    public function test_login_invalid_password()
    {
        // Créer un utilisateur
        $user = User::create([
            'prenom' => 'Test Hospital',
            'nom' => 'Centre Santé',
            'email' => 'test@hospital.cm',
            'phone' => '+237600000001',
            'password' => Hash::make('SecurePass123'),
            'role' => 'sante',
        ]);

        CentreSante::create([
            'nom' => 'Test Hospital',
            'type' => 'hopital_general',
            'code_agrement' => 'TEST001',
            'directeur' => 'Dr. Test',
            'region' => 'Centre',
            'ville' => 'Yaoundé',
            'email' => 'test@hospital.cm',
            'telephone' => '+237600000001',
            'status' => 'actif',
            'user_id' => $user->id,
        ]);

        // Tentative avec mauvais mot de passe
        $response = $this->post(route('centre-sante.login.attempt'), [
            'email' => 'test@hospital.cm',
            'password' => 'WrongPassword',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors(['password']);
        $this->assertGuest();
    }

    /**
     * Test: Compte bloqué
     */
    public function test_login_blocked_account()
    {
        // Créer un utilisateur bloqué
        $user = User::create([
            'prenom' => 'Test Hospital',
            'nom' => 'Centre Santé',
            'email' => 'test@hospital.cm',
            'phone' => '+237600000001',
            'password' => Hash::make('SecurePass123'),
            'role' => 'sante',
            'is_blocked' => true,
        ]);

        CentreSante::create([
            'nom' => 'Test Hospital',
            'type' => 'hopital_general',
            'code_agrement' => 'TEST001',
            'directeur' => 'Dr. Test',
            'region' => 'Centre',
            'ville' => 'Yaoundé',
            'email' => 'test@hospital.cm',
            'telephone' => '+237600000001',
            'status' => 'actif',
            'user_id' => $user->id,
        ]);

        $response = $this->post(route('centre-sante.login.attempt'), [
            'email' => 'test@hospital.cm',
            'password' => 'SecurePass123',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors(['email']);
        $this->assertGuest();
    }

    // ============================================
    // TESTS D'INSCRIPTION
    // ============================================

    /**
     * Test: Afficher le formulaire d'inscription
     */
    public function test_show_register_form()
    {
        $response = $this->get(route('centre-sante.register'));
        $response->assertStatus(200);
        $response->assertViewIs('auth.centre-sante-register');
    }

    /**
     * Test: Inscription réussie
     */
    public function test_register_successful()
    {
        $response = $this->post(route('centre-sante.register.store'), [
            'nom' => 'Hôpital Central',
            'type' => 'hopital_general',
            'code_agrement' => 'HCY2025001',
            'directeur' => 'Dr. Jean Dupont',
            'region' => 'Centre',
            'ville' => 'Yaoundé',
            'quartier' => 'Bastos',
            'email' => 'hospital@cm',
            'telephone' => '+237600000002',
            'password' => 'SecurePass123',
            'password_confirmation' => 'SecurePass123',
        ]);

        $response->assertRedirect(route('centre-sante.dashboard'));

        // Vérifier que le centre a été créé
        $this->assertDatabaseHas('centre_santes', [
            'nom' => 'Hôpital Central',
            'code_agrement' => 'HCY2025001',
        ]);

        // Vérifier que l'utilisateur a été créé
        $this->assertDatabaseHas('users', [
            'email' => 'hospital@cm',
            'role' => 'sante',
        ]);
    }

    /**
     * Test: Inscription - Code agrément manquant
     */
    public function test_register_missing_code_agrement()
    {
        $response = $this->post(route('centre-sante.register.store'), [
            'nom' => 'Hôpital Central',
            'type' => 'hopital_general',
            'code_agrement' => '',
            'directeur' => 'Dr. Jean Dupont',
            'region' => 'Centre',
            'ville' => 'Yaoundé',
            'email' => 'hospital@cm',
            'telephone' => '+237600000002',
            'password' => 'SecurePass123',
            'password_confirmation' => 'SecurePass123',
        ]);

        $response->assertSessionHasErrors(['code_agrement']);
    }

    /**
     * Test: Inscription - Code agrément déjà utilisé
     */
    public function test_register_code_agrement_duplicate()
    {
        // Créer un centre avec ce code
        CentreSante::create([
            'nom' => 'Test Hospital',
            'type' => 'hopital_general',
            'code_agrement' => 'HCY2025001',
            'directeur' => 'Dr. Test',
            'region' => 'Centre',
            'ville' => 'Yaoundé',
            'email' => 'test@hospital.cm',
            'telephone' => '+237600000003',
            'status' => 'actif',
        ]);

        // Essayer d'inscrire avec le même code
        $response = $this->post(route('centre-sante.register.store'), [
            'nom' => 'Hôpital Central',
            'type' => 'hopital_general',
            'code_agrement' => 'HCY2025001',
            'directeur' => 'Dr. Jean Dupont',
            'region' => 'Centre',
            'ville' => 'Yaoundé',
            'email' => 'hospital2@cm',
            'telephone' => '+237600000004',
            'password' => 'SecurePass123',
            'password_confirmation' => 'SecurePass123',
        ]);

        $response->assertSessionHasErrors(['code_agrement']);
    }

    /**
     * Test: Inscription - Email invalide
     */
    public function test_register_invalid_email()
    {
        $response = $this->post(route('centre-sante.register.store'), [
            'nom' => 'Hôpital Central',
            'type' => 'hopital_general',
            'code_agrement' => 'HCY2025001',
            'directeur' => 'Dr. Jean Dupont',
            'region' => 'Centre',
            'ville' => 'Yaoundé',
            'email' => 'email_invalide',
            'telephone' => '+237600000002',
            'password' => 'SecurePass123',
            'password_confirmation' => 'SecurePass123',
        ]);

        $response->assertSessionHasErrors(['email']);
    }

    /**
     * Test: Inscription - Téléphone invalide
     */
    public function test_register_invalid_phone()
    {
        $response = $this->post(route('centre-sante.register.store'), [
            'nom' => 'Hôpital Central',
            'type' => 'hopital_general',
            'code_agrement' => 'HCY2025001',
            'directeur' => 'Dr. Jean Dupont',
            'region' => 'Centre',
            'ville' => 'Yaoundé',
            'email' => 'hospital@cm',
            'telephone' => '123456', // Trop court
            'password' => 'SecurePass123',
            'password_confirmation' => 'SecurePass123',
        ]);

        $response->assertSessionHasErrors(['telephone']);
    }

    /**
     * Test: Inscription - Mot de passe trop court
     */
    public function test_register_password_too_short()
    {
        $response = $this->post(route('centre-sante.register.store'), [
            'nom' => 'Hôpital Central',
            'type' => 'hopital_general',
            'code_agrement' => 'HCY2025001',
            'directeur' => 'Dr. Jean Dupont',
            'region' => 'Centre',
            'ville' => 'Yaoundé',
            'email' => 'hospital@cm',
            'telephone' => '+237600000002',
            'password' => 'Short1',
            'password_confirmation' => 'Short1',
        ]);

        $response->assertSessionHasErrors(['password']);
    }

    /**
     * Test: Inscription - Mots de passe ne correspondent pas
     */
    public function test_register_password_mismatch()
    {
        $response = $this->post(route('centre-sante.register.store'), [
            'nom' => 'Hôpital Central',
            'type' => 'hopital_general',
            'code_agrement' => 'HCY2025001',
            'directeur' => 'Dr. Jean Dupont',
            'region' => 'Centre',
            'ville' => 'Yaoundé',
            'email' => 'hospital@cm',
            'telephone' => '+237600000002',
            'password' => 'SecurePass123',
            'password_confirmation' => 'DifferentPass123',
        ]);

        $response->assertSessionHasErrors(['password']);
    }

    // ============================================
    // TESTS DU DASHBOARD
    // ============================================

    /**
     * Test: Accès au dashboard sans authentification
     */
    public function test_dashboard_requires_auth()
    {
        $response = $this->get(route('centre-sante.dashboard'));
        $response->assertRedirect(route('centre-sante.login'));
    }

    /**
     * Test: Accès au dashboard avec authentification
     */
    public function test_dashboard_authenticated()
    {
        // Créer un utilisateur
        $user = User::create([
            'prenom' => 'Test Hospital',
            'nom' => 'Centre Santé',
            'email' => 'test@hospital.cm',
            'phone' => '+237600000001',
            'password' => Hash::make('SecurePass123'),
            'role' => 'sante',
        ]);

        $centre = CentreSante::create([
            'nom' => 'Test Hospital',
            'type' => 'hopital_general',
            'code_agrement' => 'TEST001',
            'directeur' => 'Dr. Test',
            'region' => 'Centre',
            'ville' => 'Yaoundé',
            'email' => 'test@hospital.cm',
            'telephone' => '+237600000001',
            'status' => 'actif',
            'user_id' => $user->id,
        ]);

        $response = $this->actingAs($user)->get(route('centre-sante.dashboard'));
        $response->assertStatus(200);
        $response->assertViewHas(['user', 'centre']);
    }

    // ============================================
    // TESTS DE DÉCONNEXION
    // ============================================

    /**
     * Test: Déconnexion
     */
    public function test_logout()
    {
        $user = User::create([
            'prenom' => 'Test Hospital',
            'nom' => 'Centre Santé',
            'email' => 'test@hospital.cm',
            'phone' => '+237600000001',
            'password' => Hash::make('SecurePass123'),
            'role' => 'sante',
        ]);

        $response = $this->actingAs($user)->post(route('centre-sante.logout'));
        $response->assertRedirect(route('centre-sante.login'));
        $this->assertGuest();
    }

    // ============================================
    // TESTS API
    // ============================================

    /**
     * Test: Vérifier la disponibilité du code d'agrément
     */
    public function test_check_code_availability_available()
    {
        $response = $this->post(route('centre-sante.api.check-code'), [
            'code' => 'NEW001',
        ]);

        $response->assertStatus(200);
        $response->assertJson(['available' => true]);
    }

    /**
     * Test: Vérifier la disponibilité du code d'agrément - Déjà utilisé
     */
    public function test_check_code_availability_taken()
    {
        CentreSante::create([
            'nom' => 'Test Hospital',
            'type' => 'hopital_general',
            'code_agrement' => 'TAKEN001',
            'directeur' => 'Dr. Test',
            'region' => 'Centre',
            'ville' => 'Yaoundé',
            'email' => 'test@hospital.cm',
            'telephone' => '+237600000001',
            'status' => 'actif',
        ]);

        $response = $this->post(route('centre-sante.api.check-code'), [
            'code' => 'TAKEN001',
        ]);

        $response->assertStatus(200);
        $response->assertJson(['available' => false]);
    }

    /**
     * Test: Vérifier la disponibilité de l'email
     */
    public function test_check_email_availability_available()
    {
        $response = $this->post(route('centre-sante.api.check-email'), [
            'email' => 'new@hospital.cm',
        ]);

        $response->assertStatus(200);
        $response->assertJson(['available' => true]);
    }

    /**
     * Test: Vérifier la disponibilité du téléphone
     */
    public function test_check_phone_availability_available()
    {
        $response = $this->post(route('centre-sante.api.check-phone'), [
            'telephone' => '+237700000001',
        ]);

        $response->assertStatus(200);
        $response->assertJson(['available' => true]);
    }
}
