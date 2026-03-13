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
        Schema::create('demandes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('type')->default('naissance');
            $table->enum('status', ['en_attente', 'en_cours', 'validee', 'rejetee'])->default('en_attente');
            $table->json('details')->nullable();
            $table->json('documents')->nullable();
            $table->unsignedBigInteger('centre_id')->nullable();
            $table->unsignedBigInteger('acte_id')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('centre_id')->references('id')->on('centres')->onDelete('set null');
            $table->foreign('acte_id')->references('id')->on('actes')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('demandes');
    }
};
