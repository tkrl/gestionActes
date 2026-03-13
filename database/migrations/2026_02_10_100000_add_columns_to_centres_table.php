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
        // Ajouter les colonnes manquantes à la table centres si elle existe
        if (Schema::hasTable('centres')) {
            Schema::table('centres', function (Blueprint $table) {
                // Ajouter user_id s'il n'existe pas
                if (!Schema::hasColumn('centres', 'user_id')) {
                    $table->unsignedBigInteger('user_id')->nullable()->after('id');
                    $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
                }

                // Ajouter status s'il n'existe pas
                if (!Schema::hasColumn('centres', 'status')) {
                    $table->enum('status', ['actif', 'inactif', 'suspendu', 'bloque'])->default('actif')->after('neighborhood');
                }

                // Ajouter nom s'il n'existe pas
                if (!Schema::hasColumn('centres', 'nom')) {
                    $table->string('nom')->nullable()->after('center_code');
                }

                // Ajouter commune s'il n'existe pas
                if (!Schema::hasColumn('centres', 'commune')) {
                    $table->string('commune')->nullable()->after('city');
                }

                // Ajouter type s'il n'existe pas (peut être redondant avec center_type)
                if (!Schema::hasColumn('centres', 'type')) {
                    $table->string('type')->nullable()->after('center_type');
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
                // Supprimer les colonnes ajoutées
                if (Schema::hasColumn('centres', 'user_id')) {
                    $table->dropForeign(['user_id']);
                    $table->dropColumn('user_id');
                }

                if (Schema::hasColumn('centres', 'status')) {
                    $table->dropColumn('status');
                }

                if (Schema::hasColumn('centres', 'nom')) {
                    $table->dropColumn('nom');
                }

                if (Schema::hasColumn('centres', 'commune')) {
                    $table->dropColumn('commune');
                }

                if (Schema::hasColumn('centres', 'type')) {
                    $table->dropColumn('type');
                }
            });
        }
    }
};
