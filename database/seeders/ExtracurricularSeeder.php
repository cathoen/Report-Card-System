<?php

namespace Database\Seeders;

use App\Models\Extracurricular;
use App\Models\Period;
use App\Models\Teacher;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ExtracurricularSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $extras = [
            [
                'name' => 'Badminton',
                'slug' => 'badminton',
                'teacher_id' => Teacher::all()[0]->id,
                'period_id' => Period::where('default', 1)->first()->id
            ],
            [
                'name' => 'Basket',
                'slug' => 'basket',
                'teacher_id' => Teacher::all()[1]->id,
                'period_id' => Period::where('default', 1)->first()->id
            ],
            [
                'name' => 'Bahasa Mandarin',
                'slug' => 'mandarin',
                'teacher_id' => Teacher::all()[0]->id,
                'period_id' => Period::where('default', 1)->first()->id
            ]
        ];

        foreach ($extras as $extra) {
            Extracurricular::create($extra);
        }
    }
}
