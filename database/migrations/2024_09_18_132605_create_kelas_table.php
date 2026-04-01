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
        Schema::create('kelas', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('kelas');
            $table->char('paralel');
            $table->uuid('wali_kelas')->nullable();
            $table->uuid('period_id');
            $table->timestamps();

            $table->foreign('wali_kelas')->references('id')->on('teachers');
            $table->foreign('period_id')->references('id')->on('periods');

            $table->unique(['kelas', 'paralel', 'period_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kelas');
    }
};
