<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\BirthDeclaration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CentreSanteHospitalDashboardTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test: Accès au dashboard sans authentification
     */
    public function test_dashboard_requires_authentication()
    {
        $response = $this->get(route('centre-sante.hospital-dashboard'));

        $response->assertStatus(302);
        $response->assertRedirect(route('citoyen-login'));
    }

    /**
     * Test: Accès au dashboard avec authentification
     */
    public function test_dashboard_authenticated()
    {
        $user = User::factory()->create([
            'role' => 'sante',
            'email' => 'centre@test.com',
            'password' => Hash::make('password'),
        ]);

        $response = $this->actingAs($user)->get(route('centre-sante.hospital-dashboard'));

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.centre-sante-dashboard');
    }

    /**
     * Test: Les stats du dashboard sont calculées correctement
     */
    public function test_dashboard_stats_calculation()
    {
        $user = User::factory()->create(['role' => 'sante']);

        // Créer 3 déclarations avec des statuts variés pour tester le comptage
        BirthDeclaration::factory()->draft()->create([
            'user_id' => $user->id,
            'birth_date' => now()->toDateString(),
        ]);

        BirthDeclaration::factory()->sending()->create([
            'user_id' => $user->id,
            'birth_date' => now()->toDateString(),
        ]);

        BirthDeclaration::factory()->validated()->create([
            'user_id' => $user->id,
            'birth_date' => now()->toDateString(),
        ]);

        $response = $this->actingAs($user)->get(route('centre-sante.hospital-dashboard'));

        $response->assertStatus(200);
        $this->assertNotNull($response->viewData('stats'));
        
        $stats = $response->viewData('stats');
        // Toutes les 3 déclarations d'aujourd'hui sont comptées
        $this->assertEquals(3, $stats['births_today']);
        // Seule la déclaration en "sending" est comptée (STATUS_SENDING seulement dans ce test)
        $this->assertEquals(1, $stats['transmissions_in_progress']);
    }

    /**
     * Test: Les déclarations récentes sont affichées
     */
    public function test_dashboard_shows_recent_declarations()
    {
        $user = User::factory()->create(['role' => 'sante']);

        BirthDeclaration::factory()->count(5)->draft()->create([
            'user_id' => $user->id,
        ]);

        $response = $this->actingAs($user)->get(route('centre-sante.hospital-dashboard'));

        $response->assertStatus(200);
        $this->assertNotNull($response->viewData('recentDeclarations'));
        
        $declarations = $response->viewData('recentDeclarations');
        $this->assertEquals(4, $declarations->count()); // Paginated to 4
    }

    /**
     * Test: La recherche filtre les déclarations
     */
    public function test_dashboard_search_functionality()
    {
        $user = User::factory()->create(['role' => 'sante']);

        BirthDeclaration::factory()->create([
            'user_id' => $user->id,
            'mother_full_name' => 'Marie Dupont',
        ]);

        BirthDeclaration::factory()->create([
            'user_id' => $user->id,
            'mother_full_name' => 'Jean Martin',
        ]);

        $response = $this->actingAs($user)
            ->get(route('centre-sante.hospital-dashboard', ['q' => 'Marie']));

        $response->assertStatus(200);
        
        $declarations = $response->viewData('recentDeclarations');
        $this->assertEquals(1, $declarations->count());
        $this->assertEquals('Marie Dupont', $declarations->first()->mother_full_name);
    }

    /**
     * Test: Volume des 7 derniers jours
     */
    public function test_dashboard_volume_chart_data()
    {
        $user = User::factory()->create(['role' => 'sante']);

        // Créer une déclaration pour chacun des 7 derniers jours
        // Les declarations doivent être créées dans les 7 jours AVEC created_at correct
        $totalCreated = 0;
        for ($i = 0; $i < 7; $i++) {
            // Créer la déclaration
            $decl = BirthDeclaration::factory()->draft()->create([
                'user_id' => $user->id,
            ]);
            
            // Mettre à jour created_at à la date correcte (i jours dans le passé)
            $decl->update(['created_at' => now()->subDays($i)]);
            $totalCreated++;
        }

        $response = $this->actingAs($user)->get(route('centre-sante.hospital-dashboard'));

        $response->assertStatus(200);
        $this->assertNotNull($response->viewData('volumeLabels'));
        $this->assertNotNull($response->viewData('volumeValues'));
        
        $labels = $response->viewData('volumeLabels');
        $values = $response->viewData('volumeValues');
        
        $this->assertEquals(7, count($labels));
        $this->assertEquals(7, count($values));
        // Les 7 déclarations devraient être distribuées sur les 7 jours
        $this->assertEquals(7, array_sum($values));
    }

    /**
     * Test: Les autres utilisateurs ne voient pas les déclarations
     */
    public function test_declarations_isolated_by_user()
    {
        $user1 = User::factory()->create(['role' => 'sante']);
        $user2 = User::factory()->create(['role' => 'sante']);

        BirthDeclaration::factory()->create(['user_id' => $user1->id]);
        BirthDeclaration::factory()->create(['user_id' => $user2->id]);

        $response = $this->actingAs($user1)->get(route('centre-sante.hospital-dashboard'));

        $declarations = $response->viewData('recentDeclarations');
        $this->assertEquals(1, $declarations->total());
    }
}

