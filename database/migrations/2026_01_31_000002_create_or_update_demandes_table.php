<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('demandes')) {
            Schema::create('demandes', function (Blueprint $table) {
                $table->id();
                $table->string('reference', 40)->unique();
                $table->string('tracking_number', 40)->unique();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('type', 30)->index(); // acte_naissance | duplicata
                $table->string('status', 30)->index(); // en_attente | en_cours | pieces_manquantes | validee | rejetee | disponible
                $table->foreignId('centre_id')->nullable()->constrained('centres')->nullOnDelete();

                $table->json('payload')->nullable();
                $table->json('required_documents')->nullable();

                $table->string('uploaded_documents_path')->nullable();
                $table->string('extra_documents_path')->nullable();

                $table->json('missing_documents')->nullable();
                $table->text('rejection_reason')->nullable();

                $table->timestamp('validated_at')->nullable();
                $table->timestamp('available_at')->nullable();

                $table->timestamps();
            });

            return;
        }

        Schema::table('demandes', function (Blueprint $table) {
            if (!Schema::hasColumn('demandes', 'reference')) {
                $table->string('reference', 40)->nullable()->index();
            }
            if (!Schema::hasColumn('demandes', 'tracking_number')) {
                $table->string('tracking_number', 40)->nullable()->index();
            }
            if (!Schema::hasColumn('demandes', 'type')) {
                $table->string('type', 30)->nullable()->index();
            }
            if (!Schema::hasColumn('demandes', 'status')) {
                $table->string('status', 30)->nullable()->index();
            }
            if (!Schema::hasColumn('demandes', 'centre_id')) {
                $table->unsignedBigInteger('centre_id')->nullable()->index();
            }
            if (!Schema::hasColumn('demandes', 'payload')) {
                $table->json('payload')->nullable();
            }
            if (!Schema::hasColumn('demandes', 'required_documents')) {
                $table->json('required_documents')->nullable();
            }
            if (!Schema::hasColumn('demandes', 'uploaded_documents_path')) {
                $table->string('uploaded_documents_path')->nullable();
            }
            if (!Schema::hasColumn('demandes', 'extra_documents_path')) {
                $table->string('extra_documents_path')->nullable();
            }
            if (!Schema::hasColumn('demandes', 'missing_documents')) {
                $table->json('missing_documents')->nullable();
            }
            if (!Schema::hasColumn('demandes', 'rejection_reason')) {
                $table->text('rejection_reason')->nullable();
            }
            if (!Schema::hasColumn('demandes', 'validated_at')) {
                $table->timestamp('validated_at')->nullable();
            }
            if (!Schema::hasColumn('demandes', 'available_at')) {
                $table->timestamp('available_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        // Ne pas drop: peut être déjà utilisé.
    }
};
