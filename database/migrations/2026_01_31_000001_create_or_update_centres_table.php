<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('centres')) {
            Schema::create('centres', function (Blueprint $table) {
                $table->id();
                $table->string('code', 30)->nullable()->index();
                $table->string('name', 190);
                $table->string('region', 120)->nullable()->index();
                $table->string('department', 120)->nullable()->index();
                $table->string('commune', 120)->nullable()->index();
                $table->string('locality', 120)->nullable()->index();
                $table->string('address', 190)->nullable();
                $table->string('phone', 40)->nullable();
                $table->boolean('is_active')->default(true)->index();
                $table->timestamps();
            });
            return;
        }

        Schema::table('centres', function (Blueprint $table) {
            if (!Schema::hasColumn('centres', 'code')) {
                $table->string('code', 30)->nullable()->index();
            }
            if (!Schema::hasColumn('centres', 'name')) {
                $table->string('name', 190)->nullable();
            }
            if (!Schema::hasColumn('centres', 'region')) {
                $table->string('region', 120)->nullable()->index();
            }
            if (!Schema::hasColumn('centres', 'department')) {
                $table->string('department', 120)->nullable()->index();
            }
            if (!Schema::hasColumn('centres', 'commune')) {
                $table->string('commune', 120)->nullable()->index();
            }
            if (!Schema::hasColumn('centres', 'locality')) {
                $table->string('locality', 120)->nullable()->index();
            }
            if (!Schema::hasColumn('centres', 'address')) {
                $table->string('address', 190)->nullable();
            }
            if (!Schema::hasColumn('centres', 'phone')) {
                $table->string('phone', 40)->nullable();
            }
            if (!Schema::hasColumn('centres', 'is_active')) {
                $table->boolean('is_active')->default(true)->index();
            }
        });
    }

    public function down(): void
    {
        // Ne pas drop: peut être déjà utilisé dans votre projet.
    }
};
