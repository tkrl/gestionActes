<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Centre;

class NonAdminCannotAccessRegisterTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function utilisateur_non_admin_ne_peut_pas_acceder_au_formulaire_dajout()
    {
        $user = User::factory()->create([
            'role' => 'user',
        ]);

        $response = $this->actingAs($user)->get(route('admin.centers.register'));

        $response->assertRedirect(route('home'));
        $response->assertSessionHas('error');
    }

    /** @test */
    public function utilisateur_non_admin_ne_peut_pas_creer_un_centre_via_post()
    {
        $user = User::factory()->create([
            'role' => 'user',
        ]);

        $payload = [
            'code' => 'YD9999',
            'type' => 'primary',
            'region' => 'Centre',
            'username' => 'AG9999',
            'password' => 'Secret1234',
            'password_confirmation' => 'Secret1234',
            'agent_role' => 'director',
            'townhall_name' => 'Mairie Faux',
            'municipality' => 'Fauxville',
            'city' => 'Yaoundé',
            'approval_number' => 'AGR-XXXX',
        ];

        $response = $this->actingAs($user)->post(route('admin.centers.store'), $payload);

        $response->assertRedirect(route('home'));
        $response->assertSessionHas('error');

        $this->assertDatabaseMissing('centres', [
            'center_code' => 'YD9999',
        ]);
    }
}
