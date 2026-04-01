<?php

namespace Database\Seeders;

use App\Models\DetailSubject;
use App\Models\Period;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subjects = [
            [
                'name' => 'Matematika',
                'slug' => 'mat'
            ],
            [
                'name' => 'Bahasa Indonesia',
                'slug' => 'bind'
            ],
            [
                'name' => 'Bahasa Inggris',
                'slug' => 'bing'
            ],
            [
                'name' => 'Fisika',
                'slug' => 'fisika'
            ],
            [
                'name' => 'Biologi',
                'slug' => 'bio'
            ]
        ];

        foreach ($subjects as $subject) {
            Subject::create($subject);
        }

        $index = 0;
        foreach ($subjects as $subject) {
            DetailSubject::create([
                'subject_id' => Subject::where('slug', $subject['slug'])->first()->id,
                'teacher_id' => Teacher::all()[$index++]->id
            ]);
        }
    }
}
