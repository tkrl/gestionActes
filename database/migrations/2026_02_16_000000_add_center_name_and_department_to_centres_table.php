<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Ajouter les colonnes manquantes à la table centres pour le nouvel enregistrement simplifié
        if (Schema::hasTable('centres')) {
            Schema::table('centres', function (Blueprint $table) {
                // Ajouter center_name s'il n'existe pas (pour les centres d'état civil)
                if (!Schema::hasColumn('centres', 'center_name')) {
                    $table->string('center_name')->nullable()->after('center_code');
                }

                // Ajouter department s'il n'existe pas (pour les centres d'état civil)
                if (!Schema::hasColumn('centres', 'department')) {
                    $table->string('department')->nullable()->after('region');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('centres')) {
            Schema::table('centres', function (Blueprint $table) {
                if (Schema::hasColumn('centres', 'center_name')) {
                    $table->dropColumn('center_name');
                }

                if (Schema::hasColumn('centres', 'department')) {
                    $table->dropColumn('department');
                }
            });
        }
    }
};
