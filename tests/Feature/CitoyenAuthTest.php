<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CitoyenAuthTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test: Afficher le formulaire d'inscription citoyen
     */
    public function test_show_register_form()
    {
        $response = $this->get(route('citoyen-register'));
        $response->assertStatus(200);
        $response->assertViewIs('auth.citoyen-register');
    }

    /**
     * Test: Inscription valide
     */
    public function test_register_valid()
    {
        $data = [
            'prenom' => 'Jean',
            'nom' => 'Dupont',
            'email' => 'jean@example.com',
            'phone' => '677000000',
            'password' => 'SecurePass123',
            'password_confirmation' => 'SecurePass123',
        ];

        $response = $this->post(route('citoyen-registration'), $data);

        $response->assertStatus(302); // Redirect
        $response->assertRedirect(route('citoyen-login'));

        // Vérifier que l'utilisateur est créé
        $this->assertDatabaseHas('users', [
            'email' => 'jean@example.com',
            'role' => 'citoyen',
        ]);

        // Vérifier que le téléphone est normalisé avec +237
        $user = User::where('email', 'jean@example.com')->first();
        $this->assertEquals('+237677000000', $user->phone);
    }

    /**
     * Test: Inscription avec mot de passe non confirmé
     */
    public function test_register_password_not_confirmed()
    {
        $data = [
            'prenom' => 'Jean',
            'nom' => 'Dupont',
            'email' => 'jean@example.com',
            'phone' => '677000000',
            'password' => 'SecurePass123',
            'password_confirmation' => 'DifferentPass123',
        ];

        $response = $this->post(route('citoyen-registration'), $data);

        $response->assertStatus(302);
        $response->assertSessionHasErrors('password');
        $this->assertDatabaseMissing('users', ['email' => 'jean@example.com']);
    }

    /**
     * Test: Inscription avec email déjà utilisé
     */
    public function test_register_email_already_exists()
    {
        User::create([
            'prenom' => 'Existing',
            'nom' => 'User',
            'email' => 'existing@example.com',
            'phone' => '+237677111111',
            'password' => Hash::make('Pass123'),
            'role' => 'citoyen',
        ]);

        $data = [
            'prenom' => 'Jean',
            'nom' => 'Dupont',
            'email' => 'existing@example.com',
            'phone' => '677000000',
            'password' => 'SecurePass123',
            'password_confirmation' => 'SecurePass123',
        ];

        $response = $this->post(route('citoyen-registration'), $data);

        $response->assertStatus(302);
        $response->assertSessionHasErrors('email');
    }

    /**
     * Test: Inscription avec téléphone déjà utilisé
     */
    public function test_register_phone_already_exists()
    {
        User::create([
            'prenom' => 'Existing',
            'nom' => 'User',
            'email' => 'existing@example.com',
            'phone' => '+237677111111',
            'password' => Hash::make('Pass123'),
            'role' => 'citoyen',
        ]);

        $data = [
            'prenom' => 'Jean',
            'nom' => 'Dupont',
            'email' => 'jean@example.com',
            'phone' => '+237677111111', // Exact same phone
            'password' => 'SecurePass123',
            'password_confirmation' => 'SecurePass123',
        ];

        $response = $this->post(route('citoyen-registration'), $data);

        $response->assertStatus(302);
        $response->assertSessionHasErrors('phone');
    }

    /**
     * Test: Afficher le formulaire de connexion citoyen
     */
    public function test_show_login_form()
    {
        $response = $this->get(route('citoyen-login'));
        $response->assertStatus(200);
        $response->assertViewIs('auth.citoyen-login');
    }

    /**
     * Test: Connexion valide avec email
     */
    public function test_login_valid_with_email()
    {
        $user = User::create([
            'prenom' => 'Jean',
            'nom' => 'Dupont',
            'email' => 'jean@example.com',
            'phone' => '+237677000000',
            'password' => Hash::make('SecurePass123'),
            'role' => 'citoyen',
        ]);

        $response = $this->post(route('citoyen-login'), [
            'login' => 'jean@example.com',
            'password' => 'SecurePass123',
        ]);

        $response->assertStatus(302);
        $response->assertRedirect(route('dashboard-citoyen'));
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test: Connexion valide avec téléphone
     */
    public function test_login_valid_with_phone()
    {
        $user = User::create([
            'prenom' => 'Jean',
            'nom' => 'Dupont',
            'email' => 'jean@example.com',
            'phone' => '+237677000000',
            'password' => Hash::make('SecurePass123'),
            'role' => 'citoyen',
        ]);

        $response = $this->post(route('citoyen-login'), [
            'login' => '677000000',
            'password' => 'SecurePass123',
        ]);

        $response->assertStatus(302);
        $response->assertRedirect(route('dashboard-citoyen'));
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test: Connexion avec mot de passe invalide
     */
    public function test_login_invalid_password()
    {
        User::create([
            'prenom' => 'Jean',
            'nom' => 'Dupont',
            'email' => 'jean@example.com',
            'phone' => '+237677000000',
            'password' => Hash::make('SecurePass123'),
            'role' => 'citoyen',
        ]);

        $response = $this->post(route('citoyen-login'), [
            'login' => 'jean@example.com',
            'password' => 'WrongPassword',
        ]);

        $response->assertStatus(302);
        $response->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    /**
     * Test: Connexion avec identifiant inexistant
     */
    public function test_login_user_not_found()
    {
        $response = $this->post(route('citoyen-login'), [
            'login' => 'nonexistent@example.com',
            'password' => 'SecurePass123',
        ]);

        $response->assertStatus(302);
        $response->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    /**
     * Test: Déconnexion
     */
    public function test_logout()
    {
        $user = User::create([
            'prenom' => 'Jean',
            'nom' => 'Dupont',
            'email' => 'jean@example.com',
            'phone' => '+237677000000',
            'password' => Hash::make('SecurePass123'),
            'role' => 'citoyen',
        ]);

        $response = $this->actingAs($user)->post(route('logout'));

        $response->assertStatus(302);
        $response->assertRedirect(route('home'));
        $this->assertGuest();
    }

    /**
     * Test: Accès au dashboard citoyen protégé
     */
    public function test_dashboard_requires_authentication()
    {
        $response = $this->get(route('dashboard-citoyen'));

        $response->assertStatus(302);
        $response->assertRedirect(route('citoyen-login'));
        $this->assertGuest();
    }

    /**
     * Test: Accès au dashboard citoyen authentifié
     */
    public function test_dashboard_authenticated()
    {
        $user = User::create([
            'prenom' => 'Jean',
            'nom' => 'Dupont',
            'email' => 'jean@example.com',
            'phone' => '+237677000000',
            'password' => Hash::make('SecurePass123'),
            'role' => 'citoyen',
        ]);

        $response = $this->actingAs($user)->get(route('dashboard-citoyen'));

        $response->assertStatus(200);
    }

    /**
     * Test: Normalization du téléphone
     */
    public function test_phone_normalization()
    {
        $testCases = [
            ['input' => '677000000', 'expected' => '+237677000000'],
            ['input' => '677 000 001', 'expected' => '+237677000001'],
            ['input' => '+237677000002', 'expected' => '+237677000002'],
            ['input' => '0677000003', 'expected' => '+237677000003'],
        ];

        foreach ($testCases as $testCase) {
            $data = [
                'prenom' => 'Test',
                'nom' => 'User',
                'email' => 'test' . time() . rand(0, 9999) . '@example.com',
                'phone' => $testCase['input'],
                'password' => 'SecurePass123',
                'password_confirmation' => 'SecurePass123',
            ];

            $response = $this->post(route('citoyen-registration'), $data);

            $response->assertStatus(302);

            $user = User::where('email', $data['email'])->first();
            $this->assertNotNull($user, "User not created for phone: {$testCase['input']}");
            $this->assertEquals($testCase['expected'], $user->phone, 
                "Phone normalization failed for input: {$testCase['input']}");
        }
    }
}
