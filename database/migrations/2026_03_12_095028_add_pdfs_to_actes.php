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
        Schema::table('actes', function (Blueprint $table) {
            $table->string('pdf_1')->nullable()->after('fichier_num');
            $table->string('pdf_2')->nullable()->after('pdf_1');
            $table->string('pdf_3')->nullable()->after('pdf_2');
            $table->string('pdf_4')->nullable()->after('pdf_3');
            $table->string('pdf_5')->nullable()->after('pdf_4');
            $table->string('pdf_6')->nullable()->after('pdf_5');
            $table->string('pdf_7')->nullable()->after('pdf_6');
            $table->string('pdf_8')->nullable()->after('pdf_7');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('actes', function (Blueprint $table) {
            $table->dropColumn('pdf_1');
            $table->dropColumn('pdf_2');
            $table->dropColumn('pdf_3');
            $table->dropColumn('pdf_4');
            $table->dropColumn('pdf_5');
            $table->dropColumn('pdf_6');
            $table->dropColumn('pdf_7');
            $table->dropColumn('pdf_8');
        });
    }
};
