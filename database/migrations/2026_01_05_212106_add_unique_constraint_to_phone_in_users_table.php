<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Cette migration est désactivée pour SQLite car elle cause des problèmes
     */
    public function up(): void
    {
        // Désactivée - SQLite ne gère pas bien les modifications d'index après création
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Rien à faire
    }
};

