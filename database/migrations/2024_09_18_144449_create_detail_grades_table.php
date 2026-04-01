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
        Schema::create('detail_grades', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('detail_subject_class_id');
            $table->uuid('grade_id');
            $table->text('high_description')->comment('Deskripsi untuk nilai tertinggi')->nullable();
            $table->text('low_description')->comment('Deskripsi untuk nilai terendah')->nullable();
            $table->timestamps();


            $table->foreign('detail_subject_class_id')->references('id')->on('detail_subject_class')->onDelete('cascade');
            $table->foreign('grade_id')->references('id')->on('grades');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_grades');
    }
};
