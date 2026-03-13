<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * SQLite: Ajouter le rôle 'sante' en modifiant directement la colonne role
     */
    public function up(): void
    {
        // Pour SQLite, utiliser une approche simple qui ne renomme pas de tables
        // La table users a déjà le rôle 'sante' dans la migration create_users_table
        // Cette migration est maintenant un no-op pour éviter les conflits
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Aucune action de rollback nécessaire
    }
};
