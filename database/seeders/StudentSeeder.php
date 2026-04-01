<?php

namespace Database\Seeders;

use App\Models\Extracurricular;
use App\Models\Period;
use App\Models\Student;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Student::factory(100)->create();

        $students = Student::all();
        foreach ($students as $student) {
            $student->extracurriculars()->attach(Extracurricular::all()->shuffle()->first()->id);
        }
    }
}
