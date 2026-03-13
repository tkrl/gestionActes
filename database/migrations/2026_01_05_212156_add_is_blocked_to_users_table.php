<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * La colonne is_blocked est déjà dans create_users_table
     */
    public function up(): void
    {
        // Cette colonne existe déjà, aucune action nécessaire
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Aucune action nécessaire
    }
};
