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
        Schema::create('centre_santes', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('type')->default('hopital');
            $table->string('code_agrement')->unique();
            $table->string('directeur');
            $table->string('telephone')->unique();
            $table->string('email')->unique();
            $table->string('region');
            $table->string('ville');
            $table->string('quartier')->nullable();
            $table->enum('status', ['actif', 'inactif'])->default('actif');
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('centre_santes');
    }
};
