<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Centre;
use Illuminate\Support\Facades\Hash;

class CentreLoginTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function centre_actif_peut_se_connecter_et_est_redirige_vers_dashboard()
    {
        // Créer un utilisateur centre (compte associé au centre)
        $user = User::factory()->create([
            'role' => 'centre-etat-civil',
            'username' => 'AG202501',
        ]);

        // Créer le centre lié (status actif)
        $centre = Centre::create([
            'center_code' => 'YD3001',
            'center_name' => "Centre d'\u00c9tat Civil Yaound\u00e9 3",
            'commune' => 'Yaoundé 3',
            'center_type' => 'primary',
            'user_id' => $user->id,
            'status' => 'actif',
        ]);

        // Données envoyées par le formulaire de connexion actuel (sans mot de passe)
        $payload = [
            'code_centre' => 'YD3001',
            'nom_centre' => "Centre d'\u00c9tat Civil Yaound\u00e9 3",
            'commune' => 'Yaoundé 3',
        ];

        $response = $this->post(route('centre-etat-civil.login.attempt'), $payload);

        $response->assertRedirect(route('centre.dashboard'));
        $this->assertAuthenticatedAs($user);
    }
}
