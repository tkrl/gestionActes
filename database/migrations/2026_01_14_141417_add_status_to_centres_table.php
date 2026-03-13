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
        Schema::table('centres', function (Blueprint $table) {
            if (!Schema::hasColumn('centres', 'email')) {
                $table->string('email')->nullable();
            }
            if (!Schema::hasColumn('centres', 'phone')) {
                $table->string('phone')->nullable();
            }
            if (!Schema::hasColumn('centres', 'code')) {
                $table->string('code')->nullable();
            }
            if (!Schema::hasColumn('centres', 'status')) {
                $table->enum('status', ['actif', 'inactif'])->default('actif');
            }
            if (!Schema::hasColumn('centres', 'is_blocked')) {
                $table->boolean('is_blocked')->default(false);
            }
            if (!Schema::hasColumn('centres', 'address')) {
                $table->text('address')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('centres', function (Blueprint $table) {
            $columns = [];
            if (Schema::hasColumn('centres', 'email')) $columns[] = 'email';
            if (Schema::hasColumn('centres', 'phone')) $columns[] = 'phone';
            if (Schema::hasColumn('centres', 'code')) $columns[] = 'code';
            if (Schema::hasColumn('centres', 'status')) $columns[] = 'status';
            if (Schema::hasColumn('centres', 'is_blocked')) $columns[] = 'is_blocked';
            if (Schema::hasColumn('centres', 'address')) $columns[] = 'address';
            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
