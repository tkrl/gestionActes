<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('users')) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'nom')) {
                $table->string('nom', 120)->nullable()->after('id');
            }
            if (!Schema::hasColumn('users', 'prenom')) {
                $table->string('prenom', 120)->nullable()->after('nom');
            }
            if (!Schema::hasColumn('users', 'telephone')) {
                $table->string('telephone', 40)->nullable()->after('email');
            }
            if (!Schema::hasColumn('users', 'adresse')) {
                $table->string('adresse', 190)->nullable()->after('telephone');
            }
            if (!Schema::hasColumn('users', 'avatar_path')) {
                $table->string('avatar_path')->nullable()->after('adresse');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('users')) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            // On ne drop pas par sécurité (peut être utilisé ailleurs).
        });
    }
};
