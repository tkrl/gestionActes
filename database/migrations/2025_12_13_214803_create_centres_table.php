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
        Schema::create('centres', function (Blueprint $table) {
            $table->id();
            $table->string('center_code')->unique();
            $table->enum('center_type', ['primary', 'secondary']);
            $table->string('username')->unique()->nullable(); // matricule
            $table->string('password')->nullable();
            $table->enum('agent_role', ['officer', 'assistant', 'archivist', 'cashier', 'maire', 'director'])->nullable();
            // For primary
            $table->string('townhall_name')->nullable();
            $table->string('municipality')->nullable();
            $table->string('approval_number')->nullable();
            $table->string('region')->nullable();
            $table->string('city')->nullable();
            // For secondary
            $table->string('office_name')->nullable();
            $table->unsignedBigInteger('primary_center_id')->nullable();
            $table->string('neighborhood')->nullable();
            $table->timestamps();

            $table->foreign('primary_center_id')->references('id')->on('centres')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('centres');
    }
};
