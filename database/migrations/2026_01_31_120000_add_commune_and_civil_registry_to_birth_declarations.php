<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('birth_declarations', function (Blueprint $table) {
            $table->string('commune')->nullable()->after('department');
            $table->foreignId('civil_registry_id')->nullable()->after('commune')->constrained('centres')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('birth_declarations', function (Blueprint $table) {
            $table->dropColumn('commune');
            $table->dropForeignIdFor('civil_registry_id');
            $table->dropColumn('civil_registry_id');
        });
    }
};
