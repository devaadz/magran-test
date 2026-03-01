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
        // change column to decimal and add a check constraint <= 100
        Schema::table('evaluations', function (Blueprint $table) {
            $table->decimal('total_score', 5, 2)->default(0)->change();
        });

        // Add check constraint only on databases where statement is supported (e.g. mysql)
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE evaluations ADD CONSTRAINT chk_total_score CHECK (total_score >= 0 AND total_score <= 100)');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('evaluations', function (Blueprint $table) {
            $table->integer('total_score')->nullable()->change();
        });
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE evaluations DROP CONSTRAINT chk_total_score');
        }
    }
};