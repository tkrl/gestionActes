<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // This migration duplicates earlier centre creation logic; guard against running
        if (!Schema::hasTable('centres')) {
            Schema::create('centres', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('center_code')->unique();
                $table->string('center_type')->nullable(); // primary | secondary
                $table->string('nom')->nullable();
                $table->string('townhall_name')->nullable();
                $table->string('office_name')->nullable();
                $table->string('municipality')->nullable();
                $table->string('departement')->nullable();
                $table->string('region')->nullable();
                $table->string('city')->nullable();
                $table->string('commune')->nullable();
                $table->string('neighborhood')->nullable();
                $table->unsignedBigInteger('primary_center_id')->nullable();
                $table->string('approval_number')->nullable();
                $table->string('username')->nullable()->unique();
                $table->string('password')->nullable();
                $table->string('agent_role')->nullable();
                $table->string('status')->default('actif');
                $table->unsignedBigInteger('user_id')->nullable();
                $table->timestamps();
                $table->softDeletes();

                $table->foreign('primary_center_id')->references('id')->on('centres')->onDelete('set null');
                $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('centres', function (Blueprint $table) {
            $table->dropForeign(['primary_center_id']);
            $table->dropForeign(['user_id']);
        });
        Schema::dropIfExists('centres');
    }
};
