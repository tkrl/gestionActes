<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration de référence pour la table 'centres'
 * 
 * Cette migration montre la structure complète requise pour le CentreManagementController
 * Si vous devez ajouter des champs, créez une nouvelle migration!
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('centres', function (Blueprint $table) {
            $table->id();
            
            // ==========================================
            // CHAMPS COMMUNS
            // ==========================================
            
            // Code unique du centre (YD3001 - 2 lettres + 4 chiffres)
            $table->string('center_code')->unique();
            
            // Type de centre: primary ou secondary
            $table->enum('center_type', ['primary', 'secondary']);
            
            // Authentification
            $table->string('username')->unique();
            $table->string('password');
            
            // Rôle de l'agent
            $table->enum('agent_role', [
                'officer',      // Agent
                'assistant',    // Assistant
                'archivist',    // Archiviste
                'cashier',      // Caissier
                'maire',        // Maire
                'director'      // Directeur
            ]);
            
            // Région du centre
            $table->string('region')->nullable();
            
            // Statut du centre
            $table->enum('status', [
                'actif',        // Centre actif
                'inactif',      // Temporairement fermé
                'maintenance',  // En maintenance
                'bloque'        // Bloqué (accès interdit)
            ])->default('actif');
            
            // ==========================================
            // CHAMPS POUR CENTRES PRIMAIRES
            // ==========================================
            
            // Nom de la mairie
            $table->string('townhall_name')->nullable();
            
            // Municipalité
            $table->string('municipality')->nullable();
            
            // Numéro d'agrément
            $table->string('approval_number')->nullable();
            
            // Ville
            $table->string('city')->nullable();
            
            // ==========================================
            // CHAMPS POUR CENTRES SECONDAIRES
            // ==========================================
            
            // Nom du bureau/antenne
            $table->string('office_name')->nullable();
            
            // Quartier ou localité
            $table->string('neighborhood')->nullable();
            
            // Lien vers le centre primaire parent
            $table->unsignedBigInteger('primary_center_id')->nullable();
            $table->foreign('primary_center_id')
                  ->references('id')
                  ->on('centres')
                  ->onDelete('set null')
                  ->comment('Lien vers le centre primaire parent');
            
            // ==========================================
            // TIMESTAMPS
            // ==========================================
            
            $table->timestamps();
            
            // ==========================================
            // INDEX POUR PERFORMANCE
            // ==========================================
            
            $table->index('center_code');
            $table->index('center_type');
            $table->index('status');
            $table->index('region');
            $table->index('primary_center_id');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('centres');
    }
};


// ==========================================
// MIGRATION OPTIONNELLE: AJOUTER DES CHAMPS
// ==========================================

// Si vous devez ajouter des champs, créez une nouvelle migration:
// php artisan make:migration add_fields_to_centres_table

/*
return new class extends Migration {
    public function up(): void
    {
        Schema::table('centres', function (Blueprint $table) {
            // Exemple: ajouter un champ email
            $table->string('email')->nullable()->after('username');
            
            // Exemple: ajouter un numéro de téléphone
            $table->string('phone')->nullable()->after('email');
            
            // Exemple: ajouter une adresse
            $table->text('address')->nullable()->after('phone');
        });
    }

    public function down(): void
    {
        Schema::table('centres', function (Blueprint $table) {
            $table->dropColumn(['email', 'phone', 'address']);
        });
    }
};
*/
