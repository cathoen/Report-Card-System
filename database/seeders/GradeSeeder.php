<?php

namespace Database\Seeders;

use App\Models\DetailGrade;
use App\Models\DetailSubjectClass;
use App\Models\Grade;
use App\Models\Student;
use App\Models\StudentGrade;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GradeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $grades = [
            [
                'nama' => 'Sumatif 1',
                'slug' => 'SUM1',
            ],
            [
                'nama' => 'Sumatif 2',
                'slug' => 'SUM2',
            ],
            [
                'nama' => 'Sumatif 3',
                'slug' => 'SUM3',
            ],
            [
                'nama' => 'Sumatif 4',
                'slug' => 'SUM4',
            ],
            [
                'nama' => 'Sumatif 5',
                'slug' => 'SUM5',
            ],
            [
                'nama' => 'Sumatif 6',
                'slug' => 'SUM6',
            ],
            [
                'nama' => 'Sumatif 7',
                'slug' => 'SUM7',
            ],
            [
                'nama' => 'Sumatif 8',
                'slug' => 'SUM8',
            ],
            [
                'nama' => 'Sumatif 9',
                'slug' => 'SUM9',
            ],
            [
                'nama' => 'Sumatif 10',
                'slug' => 'SUM10',
            ],
            [
                'nama' => 'SAS',
                'slug' => 'SAS',
            ]
        ];

        foreach ($grades as $grade) {
            Grade::create($grade);
        }

        $detail_subject_classes = DetailSubjectClass::all();

        foreach ($detail_subject_classes as $detail_subject_class) {
            $index = rand(2, 4);

            while ($index != -1) {
                DetailGrade::create([
                    'detail_subject_class_id' => $detail_subject_class->id,
                    'grade_id' => Grade::orderBy('id')->get()[$index--]->id
                ]);
            }

            DetailGrade::create([
                'detail_subject_class_id' => $detail_subject_class->id,
                'grade_id' => Grade::where('slug', 'SAS')->first()->id
            ]);
        }

        $detail_grades = DetailGrade::with('detailSubjectClass')->get();

        foreach ($detail_grades as $detail_grade) {
            $students = Student::where('kelas_id', $detail_grade->detailSubjectClass->kelas_id)->get();

            foreach ($students as $student) {
                StudentGrade::create([
                    'detail_grades_id' => $detail_grade->id,
                    'student_id' => $student->id,
                    'grade' => rand(70, 90)
                ]);
            }
        }
    }
}
