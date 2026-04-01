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
        Schema::create('student_grades', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('detail_grades_id');
            $table->uuid('student_id');
            $table->integer('grade')->default(0);
            $table->timestamps();
            
            $table->foreign('student_id')->references('id')->on('students');
            $table->foreign('detail_grades_id')->references('id')->on('detail_grades');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_grades');
    }
};
