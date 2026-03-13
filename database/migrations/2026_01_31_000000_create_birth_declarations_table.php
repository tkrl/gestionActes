<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('birth_declarations', function (Blueprint $table) {
            $table->id();

            // Lien vers l'utilisateur (centre/hôpital) qui crée la déclaration
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Identifiant métier affiché dans le dashboard (ex: H-2026-00001)
            $table->string('dossier_number')->nullable()->unique();

            // Mère
            $table->string('mother_full_name');
            $table->string('mother_cni_number');

            // Enfant
            $table->enum('child_sex', ['M', 'F']);
            $table->decimal('child_weight_kg', 4, 1)->nullable();
            $table->enum('delivery_type', ['normal', 'cesarienne', 'instrumental'])->default('normal');
            $table->date('birth_date');
            $table->string('birth_time', 5); // HH:MM

            // Médical
            $table->string('doctor_name');
            $table->string('department')->nullable();

            // Pièce jointe (certificat)
            $table->string('certificate_path')->nullable();

            // Workflow / Statut
            $table->enum('status', ['draft', 'awaiting_signature', 'sending', 'validated', 'rejected'])->default('draft');
            $table->string('rejection_reason')->nullable();

            $table->timestamp('transmitted_at')->nullable();
            $table->timestamp('validated_at')->nullable();

            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index(['birth_date']);
            $table->index(['mother_full_name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('birth_declarations');
    }
};
