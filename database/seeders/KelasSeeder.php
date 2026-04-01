<?php

namespace Database\Seeders;

use App\Models\DetailSubject;
use App\Models\DetailSubjectClass;
use App\Models\Kelas;
use App\Models\Period;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KelasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kelas = [
            [
                'kelas' => '7',
                'paralel' => 'A',
                'period_id' => Period::where('year', 2024)->where('semester', 2)->first()->id
            ],
            [
                'kelas' => '7',
                'paralel' => 'B',
                'period_id' => Period::where('year', 2024)->where('semester', 2)->first()->id
            ],
            [
                'kelas' => '8',
                'paralel' => 'A',
                'period_id' => Period::where('year', 2024)->where('semester', 2)->first()->id
            ],
            [
                'kelas' => '8',
                'paralel' => 'B',
                'period_id' => Period::where('year', 2024)->where('semester', 2)->first()->id
            ]
        ];

        foreach ($kelas as $k) {
            Kelas::create($k);
        }

        $subjects = ['mat', 'bind', 'fisika', 'bio'];

        foreach ($kelas as $k) {
            $random = rand(0, 3);
            DetailSubjectClass::create([
                'detail_subject_id' => DetailSubject::whereHas('subject', function($query) use ($subjects, $random) {
                    $query->where('slug', $subjects[$random]);
                })->first()->id, 
                'kelas_id' => Kelas::where('kelas', $k['kelas'])->where('paralel', $k['paralel'])->first()->id
            ]);
            $random2 = rand(0, 3);
            while ($random2 == $random) {
                $random2 = rand(0, 3);
            }

            DetailSubjectClass::create([
                'detail_subject_id' => DetailSubject::whereHas('subject', function($query) use ($subjects, $random2) {
                    $query->where('slug', $subjects[$random2]);
                })->first()->id, 
                'kelas_id' => Kelas::where('kelas', $k['kelas'])->where('paralel', $k['paralel'])->first()->id
            ]);
        }
    }
}
