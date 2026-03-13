<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('centres', function (Blueprint $table) {
            // Ajouter un champ 'nom' pour les centres d'état civil si absent
            if (!Schema::hasColumn('centres', 'nom')) {
                $table->string('nom')->nullable()->after('townhall_name');
            }
            // Ajouter un champ 'commune' pour router les déclarations si absent
            if (!Schema::hasColumn('centres', 'commune')) {
                $table->string('commune')->nullable()->after('municipality');
            }
            // Ajouter un champ 'type' pour différencier les centres d'état civil
            if (!Schema::hasColumn('centres', 'type')) {
                $table->string('type')->nullable()->after('center_type'); // 'state_civil_registry' pour les centres d'état civil
            }
        });
    }

    public function down(): void
    {
        Schema::table('centres', function (Blueprint $table) {
            $table->dropColumn('nom');
            $table->dropColumn('commune');
            $table->dropColumn('type');
        });
    }
};
