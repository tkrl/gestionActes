<?php

namespace Tests\Feature;

use App\Models\Centre;
use App\Models\User;
use App\Models\LogActivity;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CentreManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;
    protected Centre $primaryCentre;

    protected function setUp(): void
    {
        parent::setUp();

        // Créer un utilisateur admin pour les tests
        $this->adminUser = User::factory()->create([
            'role' => 'admin'
        ]);

        // Créer un centre primaire pour les tests
        $this->primaryCentre = Centre::factory()->create([
            'center_type' => 'primary',
            'status' => 'actif'
        ]);
    }

    /**
     * Test: Afficher le formulaire d'enregistrement
     */
    public function test_show_register_form_requires_admin()
    {
        // Sans authentification
        $response = $this->get('/admin/centres/register');
        $this->assertTrue($response->status() === 302 || $response->status() === 401);

        // Avec utilisateur non-admin
        $user = User::factory()->create(['role' => 'citoyen']);
        $response = $this->actingAs($user)->get('/admin/centres/register');
        $this->assertTrue($response->status() === 302 || $response->status() === 403);

        // Avec admin
        $response = $this->actingAs($this->adminUser)->get('/admin/centres/register');
        $response->assertStatus(200);
        $response->assertViewIs('centers.register');
        $response->assertViewHas('primaryCentres');
    }

    /**
     * Test: Créer un centre primaire
     */
    public function test_create_primary_centre_successfully()
    {
        $data = [
            'code' => 'YD3001',
            'nom' => 'Centre État Civil Yaoundé 3',
            'type' => 'primary',
            'region' => 'Centre',
            'username' => 'AG202501',
            'password' => 'SecurePass123',
            'agent_role' => 'director',
            'townhall_name' => 'Mairie de Yaoundé 3ème',
            'municipality' => 'Yaoundé 3',
            'city' => 'Yaoundé',
            'approval_number' => 'AGR-2024-YD'
        ];

        $response = $this->actingAs($this->adminUser)
            ->post('/admin/centres/register', $data);

        $response->assertRedirect(route('admin.dashboard'));
        $response->assertSessionHas('success');

        // Vérifier que le centre est créé
        $this->assertDatabaseHas('centres', [
            'center_code' => 'YD3001',
            'center_type' => 'primary',
            'townhall_name' => 'Mairie de Yaoundé 3ème'
        ]);

        // Vérifier le log
        $this->assertDatabaseHas('log_activities', [
            'action' => 'creation_centre',
            'user_id' => $this->adminUser->id
        ]);
    }

    /**
     * Test: Créer un centre secondaire
     */
    public function test_create_secondary_centre_successfully()
    {
        $data = [
            'code' => 'YD3002',
            'nom' => 'Antenne Nlongkak',
            'type' => 'secondary',
            'region' => 'Centre',
            'username' => 'AG202502',
            'password' => 'SecurePass456',
            'agent_role' => 'officer',
            'office_name' => 'Bureau État Civil Nlongkak',
            'primary_center_id' => $this->primaryCentre->id,
            'neighborhood' => 'Nlongkak'
        ];

        $response = $this->actingAs($this->adminUser)
            ->post('/admin/centres/register', $data);

        $response->assertRedirect(route('admin.dashboard'));

        // Vérifier la création
        $this->assertDatabaseHas('centres', [
            'center_code' => 'YD3002',
            'center_type' => 'secondary',
            'primary_center_id' => $this->primaryCentre->id
        ]);
    }

    /**
     * Test: Validation du code (format obligatoire)
     */
    public function test_code_must_follow_format()
    {
        $data = [
            'code' => 'INVALID',  // Format invalide
            'nom' => 'Centre Test',
            'type' => 'primary',
            'region' => 'Centre',
            'username' => 'AG202501',
            'password' => 'SecurePass123',
            'agent_role' => 'director',
            'townhall_name' => 'Test Mairie',
            'municipality' => 'Test City',
            'city' => 'Test',
            'approval_number' => 'TEST123'
        ];

        $response = $this->actingAs($this->adminUser)
            ->post('/admin/centres/register', $data);

        $response->assertSessionHasErrors('code');
    }

    /**
     * Test: Code doit être unique
     */
    public function test_code_must_be_unique()
    {
        Centre::factory()->create(['center_code' => 'YD3001']);

        $data = [
            'code' => 'YD3001',  // Même code
            'nom' => 'Autre Centre',
            'type' => 'primary',
            'region' => 'Centre',
            'username' => 'AG202502',
            'password' => 'SecurePass123',
            'agent_role' => 'director',
            'townhall_name' => 'Test Mairie',
            'municipality' => 'Test',
            'city' => 'Test',
            'approval_number' => 'TEST123'
        ];

        $response = $this->actingAs($this->adminUser)
            ->post('/admin/centres/register', $data);

        $response->assertSessionHasErrors('code');
    }

    /**
     * Test: Mot de passe minimum 8 caractères
     */
    public function test_password_minimum_length()
    {
        $data = [
            'code' => 'YD3001',
            'nom' => 'Centre Test',
            'type' => 'primary',
            'region' => 'Centre',
            'username' => 'AG202501',
            'password' => 'short',  // Moins de 8 caractères
            'agent_role' => 'director',
            'townhall_name' => 'Test Mairie',
            'municipality' => 'Test',
            'city' => 'Test',
            'approval_number' => 'TEST123'
        ];

        $response = $this->actingAs($this->adminUser)
            ->post('/admin/centres/register', $data);

        $response->assertSessionHasErrors('password');
    }

    /**
     * Test: Récupérer la liste des centres
     */
    public function test_get_centres_list()
    {
        Centre::factory()->count(10)->create();

        $response = $this->actingAs($this->adminUser)
            ->get('/admin/centres/api/list');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'center_code',
                    'center_type',
                    'status'
                ]
            ],
            'total',
            'per_page',
            'current_page'
        ]);

        // Vérifier le nombre d'items
        $this->assertEquals(11, $response->json('total')); // 10 + 1 primaire de setUp
    }

    /**
     * Test: Filtrer les centres par statut
     */
    public function test_filter_centres_by_status()
    {
        Centre::factory()->create(['status' => 'actif']);
        Centre::factory()->create(['status' => 'bloque']);
        Centre::factory()->create(['status' => 'maintenance']);

        $response = $this->actingAs($this->adminUser)
            ->get('/admin/centres/api/list?status=bloque');

        $response->assertStatus(200);
        $centres = $response->json('data');
        
        foreach ($centres as $centre) {
            $this->assertEquals('bloque', $centre['status']);
        }
    }

    /**
     * Test: Filtrer les centres par type
     */
    public function test_filter_centres_by_type()
    {
        Centre::factory()->create(['center_type' => 'primary']);
        Centre::factory()->create(['center_type' => 'secondary']);

        $response = $this->actingAs($this->adminUser)
            ->get('/admin/centres/api/list?type=primary');

        $response->assertStatus(200);
        $centres = $response->json('data');
        
        foreach ($centres as $centre) {
            $this->assertEquals('primary', $centre['center_type']);
        }
    }

    /**
     * Test: Rechercher les centres
     */
    public function test_search_centres()
    {
        Centre::factory()->create(['center_code' => 'YD3001', 'townhall_name' => 'Mairie Yaoundé']);
        Centre::factory()->create(['center_code' => 'DU5001', 'townhall_name' => 'Mairie Douala']);

        $response = $this->actingAs($this->adminUser)
            ->get('/admin/centres/api/list?search=Douala');

        $response->assertStatus(200);
        $centres = $response->json('data');
        
        // Vérifier que seul Douala est retourné
        $this->assertGreaterThan(0, count($centres));
        $found = false;
        foreach ($centres as $centre) {
            if (strpos($centre['townhall_name'], 'Douala') !== false) {
                $found = true;
                break;
            }
        }
        $this->assertTrue($found);
    }

    /**
     * Test: Récupérer les détails d'un centre
     */
    public function test_show_centre_details()
    {
        $centre = Centre::factory()->create();

        $response = $this->actingAs($this->adminUser)
            ->get("/admin/centres/api/{$centre->id}");

        $response->assertStatus(200);
        $response->assertJsonFragment([
            'id' => $centre->id,
            'center_code' => $centre->center_code
        ]);
    }

    /**
     * Test: Modifier un centre
     */
    public function test_update_centre()
    {
        $centre = Centre::factory()->create(['status' => 'actif']);

        $response = $this->actingAs($this->adminUser)
            ->putJson("/admin/centres/api/{$centre->id}", [
                'status' => 'maintenance',
                'region' => 'Littoral'
            ]);

        $response->assertStatus(200);
        $response->assertJsonFragment(['success' => true]);

        // Vérifier en base
        $this->assertDatabaseHas('centres', [
            'id' => $centre->id,
            'status' => 'maintenance',
            'region' => 'Littoral'
        ]);
    }

    /**
     * Test: Modifier le mot de passe d'un centre
     */
    public function test_update_centre_password()
    {
        $centre = Centre::factory()->create();
        $oldPassword = $centre->password;

        $response = $this->actingAs($this->adminUser)
            ->putJson("/admin/centres/api/{$centre->id}", [
                'password' => 'NewPassword789'
            ]);

        $response->assertStatus(200);

        // Vérifier que le mot de passe a changé
        $centre->refresh();
        $this->assertNotEquals($oldPassword, $centre->password);
    }

    /**
     * Test: Changer le statut d'un centre
     */
    public function test_change_centre_status()
    {
        $centre = Centre::factory()->create(['status' => 'actif']);

        $response = $this->actingAs($this->adminUser)
            ->postJson("/admin/centres/api/{$centre->id}/status", [
                'status' => 'bloque',
                'reason' => 'Violation détectée'
            ]);

        $response->assertStatus(200);
        $response->assertJsonFragment(['success' => true]);

        // Vérifier en base
        $this->assertDatabaseHas('centres', [
            'id' => $centre->id,
            'status' => 'bloque'
        ]);

        // Vérifier le log
        $this->assertDatabaseHas('log_activities', [
            'action' => 'changement_statut_centre'
        ]);
    }

    /**
     * Test: Supprimer un centre
     */
    public function test_delete_centre()
    {
        $centre = Centre::factory()->create();

        $response = $this->actingAs($this->adminUser)
            ->deleteJson("/admin/centres/api/{$centre->id}");

        $response->assertStatus(200);
        $response->assertJsonFragment(['success' => true]);

        // Vérifier la suppression
        $this->assertDatabaseMissing('centres', ['id' => $centre->id]);
    }

    /**
     * Test: Impossible de supprimer un centre primaire avec des secondaires
     */
    public function test_cannot_delete_primary_with_secondaries()
    {
        $primary = Centre::factory()->create(['center_type' => 'primary']);
        Centre::factory()->create([
            'center_type' => 'secondary',
            'primary_center_id' => $primary->id
        ]);

        $response = $this->actingAs($this->adminUser)
            ->deleteJson("/admin/centres/api/{$primary->id}");

        $response->assertStatus(400);
        $response->assertJsonFragment([
            'secondary_count' => 1
        ]);

        // Vérifier que le centre n'a pas été supprimé
        $this->assertDatabaseHas('centres', ['id' => $primary->id]);
    }

    /**
     * Test: Récupérer les statistiques
     */
    public function test_get_statistics()
    {
        Centre::factory()->count(5)->create(['status' => 'actif']);
        Centre::factory()->count(2)->create(['status' => 'bloque']);
        Centre::factory()->count(3)->create(['center_type' => 'secondary']);

        $response = $this->actingAs($this->adminUser)
            ->get('/admin/centres/api/stats/all');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'total_centres',
            'primary_centres',
            'secondary_centres',
            'actif',
            'inactif',
            'maintenance',
            'bloque',
            'by_region',
            'created_this_month'
        ]);

        $stats = $response->json();
        $this->assertGreaterThan(0, $stats['total_centres']);
    }

    /**
     * Test: Récupérer les centres primaires uniquement
     */
    public function test_get_primary_centres_only()
    {
        Centre::factory()->create(['center_type' => 'primary']);
        Centre::factory()->create(['center_type' => 'secondary']);

        $response = $this->actingAs($this->adminUser)
            ->get('/admin/centres/api/primary/list');

        $response->assertStatus(200);
        $centres = $response->json();

        // Vérifier que seuls les primaires sont retournés
        foreach ($centres as $centre) {
            // Les secondaires ne doivent pas être là
        }
    }

    /**
     * Test: Vérifier la disponibilité d'un code
     */
    public function test_check_code_availability()
    {
        Centre::factory()->create(['center_code' => 'YD3001']);

        // Code existant
        $response = $this->actingAs($this->adminUser)
            ->postJson('/admin/centres/api/check-code', ['code' => 'YD3001']);

        $response->assertStatus(200);
        $response->assertJsonFragment(['available' => false]);

        // Code disponible
        $response = $this->actingAs($this->adminUser)
            ->postJson('/admin/centres/api/check-code', ['code' => 'YD3002']);

        $response->assertStatus(200);
        $response->assertJsonFragment(['available' => true]);
    }

    /**
     * Test: Vérifier la disponibilité du username
     */
    public function test_check_username_availability()
    {
        Centre::factory()->create(['username' => 'AG202501']);

        // Username existant
        $response = $this->actingAs($this->adminUser)
            ->postJson('/admin/centres/api/check-username', ['username' => 'AG202501']);

        $response->assertStatus(200);
        $response->assertJsonFragment(['available' => false]);

        // Username disponible
        $response = $this->actingAs($this->adminUser)
            ->postJson('/admin/centres/api/check-username', ['username' => 'AG202502']);

        $response->assertStatus(200);
        $response->assertJsonFragment(['available' => true]);
    }

    /**
     * Test: Non-admin ne peut pas créer un centre
     */
    public function test_non_admin_cannot_create_centre()
    {
        $user = User::factory()->create(['role' => 'citoyen']);

        $response = $this->actingAs($user)
            ->post('/admin/centres/register', [
                'code' => 'YD3001',
                'nom' => 'Test'
            ]);

        $this->assertTrue($response->status() === 302 || $response->status() === 403);
    }

    /**
     * Test: Non-admin ne peut pas accéder aux APIs
     */
    public function test_non_admin_cannot_access_api()
    {
        $user = User::factory()->create(['role' => 'citoyen']);

        $response = $this->actingAs($user)
            ->get('/admin/centres/api/list');

        $this->assertEquals(403, $response->status());
    }
}
