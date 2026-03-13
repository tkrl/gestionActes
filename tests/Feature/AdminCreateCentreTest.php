<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Centre;

class AdminCreateCentreTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function admin_can_create_centre_and_user_is_created()
    {
        // Créer un administrateur
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $payload = [
            'code' => 'YD4002',
            'type' => 'primary',
            'region' => 'Centre',
            'username' => 'AG4002',
            'password' => 'Secret1234',
            'password_confirmation' => 'Secret1234',
            'agent_role' => 'director',
            'townhall_name' => 'Mairie Test',
            'municipality' => 'Testville',
            'city' => 'Yaoundé',
            'approval_number' => 'AGR-2026-YY',
        ];

        $response = $this->actingAs($admin)->post(route('admin.centers.store'), $payload);

        $response->assertRedirect(route('admin.dashboard'));

        $this->assertDatabaseHas('users', [
            'username' => 'AG4002',
            'role' => 'centre-etat-civil',
        ]);

        $this->assertDatabaseHas('centres', [
            'center_code' => 'YD4002',
            'username' => 'AG4002',
        ]);
    }
}
