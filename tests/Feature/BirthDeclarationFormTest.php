<?php

namespace Tests\Feature;

use App\Models\BirthDeclaration;
use App\Models\Centre;
use App\Models\CentreSante;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BirthDeclarationFormTest extends TestCase
{
    use RefreshDatabase;

    protected User $santeUser;
    protected CentreSante $centreSante;
    protected array $centresEtatCivil;

    protected function setUp(): void
    {
        parent::setUp();

        // Créer un utilisateur centre de santé
        $this->santeUser = User::factory()->create(['role' => 'sante']);

        // Créer un centre de santé
        $this->centreSante = CentreSante::factory()->create([
            'user_id' => $this->santeUser->id,
            'commune' => 'Yaoundé',
            'nom' => 'Hôpital Central',
            'type' => 'hopital_general',
        ]);

        // Créer des centres d'état civil
        $this->centresEtatCivil = [];
        foreach (['Yaoundé', 'Douala'] as $commune) {
            for ($i = 1; $i <= 2; $i++) {
                $centre = Centre::create([
                    'center_code' => "CSC-{$commune}-{$i}",
                    'center_type' => 'primary',
                    'username' => "csc_{$commune}_{$i}",
                    'password' => bcrypt('password'),
                    'agent_role' => 'director',
                    'townhall_name' => "Mairie de {$commune}",
                    'nom' => "Centre d'État Civil - {$commune} {$i}",
                    'municipality' => $commune,
                    'commune' => $commune,
                    'type' => 'state_civil_registry',
                    'region' => $commune === 'Yaoundé' ? 'Centre' : 'Littoral',
                    'city' => $commune,
                ]);
                $this->centresEtatCivil[] = $centre;
            }
        }
    }

    public function test_form_page_loads_with_centre_sante_info(): void
    {
        $response = $this->actingAs($this->santeUser)->get(route('centre-sante.declarations.create'));

        $response->assertStatus(200);
        $response->assertViewHas('centreSante', $this->centreSante);
        $response->assertSee('Hôpital Central');
    }

    public function test_api_civil_registries_by_commune(): void
    {
        $response = $this->actingAs($this->santeUser)
            ->get(route('centre-sante.api.civil-registries', 'Yaoundé'));

        $response->assertStatus(200);
        $response->assertJsonCount(2);
        $response->assertJsonFragment(['nom' => 'Centre d\'État Civil - Yaoundé 1']);
    }

    public function test_create_declaration_with_civil_registry(): void
    {
        $data = [
            'mother_full_name' => 'Marie Dupont',
            'mother_cni_number' => '123456789',
            'child_sex' => 'M',
            'child_weight_kg' => 3.5,
            'delivery_type' => 'normal',
            'birth_date' => '2024-01-15',
            'birth_time' => '14:30',
            'doctor_name' => 'Dr. Jean Claude',
            'department' => 'Maternité',
            'commune' => 'Yaoundé',
            'civil_registry_id' => $this->centresEtatCivil[0]->id,
            'action' => 'submit',
        ];

        $response = $this->actingAs($this->santeUser)->post(
            route('centre-sante.declarations.store'),
            $data
        );

        $response->assertRedirect(route('centre-sante.declarations.index'));
        $this->assertDatabaseHas('birth_declarations', [
            'mother_full_name' => 'Marie Dupont',
            'commune' => 'Yaoundé',
            'civil_registry_id' => $this->centresEtatCivil[0]->id,
            'user_id' => $this->santeUser->id,
        ]);
    }

    public function test_declaration_has_civil_registry_relation(): void
    {
        $declaration = BirthDeclaration::factory()->create([
            'user_id' => $this->santeUser->id,
            'commune' => 'Yaoundé',
            'civil_registry_id' => $this->centresEtatCivil[0]->id,
        ]);

        $this->assertNotNull($declaration->civilRegistry);
        $this->assertEquals($this->centresEtatCivil[0]->id, $declaration->civilRegistry->id);
        $this->assertStringContainsString('Yaoundé', $declaration->civilRegistry->nom);
    }

    public function test_declarations_index_displays_civil_registry(): void
    {
        $declaration = BirthDeclaration::factory()->create([
            'user_id' => $this->santeUser->id,
            'commune' => 'Yaoundé',
            'civil_registry_id' => $this->centresEtatCivil[0]->id,
        ]);

        $response = $this->actingAs($this->santeUser)->get(route('centre-sante.declarations.index'));

        $response->assertStatus(200);
        $response->assertSee('Yaoundé');
        $response->assertSee($this->centresEtatCivil[0]->nom);
    }

    public function test_only_civil_registries_of_commune_are_returned(): void
    {
        // Test que seuls les centres de Yaoundé sont retournés
        $response = $this->actingAs($this->santeUser)
            ->get(route('centre-sante.api.civil-registries', 'Yaoundé'));

        $data = $response->json();
        $this->assertCount(2, $data);
        foreach ($data as $registry) {
            $this->assertEquals('Yaoundé', $registry['commune']);
        }

        // Test que les centres de Douala sont aussi disponibles
        $response = $this->actingAs($this->santeUser)
            ->get(route('centre-sante.api.civil-registries', 'Douala'));

        $data = $response->json();
        $this->assertCount(2, $data);
        foreach ($data as $registry) {
            $this->assertEquals('Douala', $registry['commune']);
        }
    }
}
