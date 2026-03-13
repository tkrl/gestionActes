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
        Schema::create('actes', function (Blueprint $table) {
            $table->id();
            $table->string('numero_acte')->unique();
            $table->string('type_acte')->default('naissance');
            $table->date('date_naissance');
            $table->string('lieu_naissance');
            $table->string('nom_enfant');
            $table->string('prenom_enfant');
            $table->enum('sexe', ['M', 'F']);
            $table->string('nom_pere')->nullable();
            $table->string('prenom_pere')->nullable();
            $table->string('nom_mere');
            $table->string('prenom_mere');
            $table->date('date_declaration');
            $table->unsignedBigInteger('centre_id');
            $table->enum('status', ['en_attente', 'valide', 'rejete'])->default('en_attente');
            $table->string('fichier_num')->nullable(); // for scanned documents
            $table->timestamps();

            $table->foreign('centre_id')->references('id')->on('centres')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('actes');
    }
};
