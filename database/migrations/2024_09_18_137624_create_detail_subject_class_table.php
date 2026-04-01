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
        Schema::create('detail_subject_class', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('detail_subject_id');
            $table->uuid('kelas_id');

            $table->foreign('detail_subject_id')->references('id')->on('detail_subjects');
            $table->foreign('kelas_id')->references('id')->on('kelas');
            $table->unique(['detail_subject_id', 'kelas_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_subject_class');
    }
};
