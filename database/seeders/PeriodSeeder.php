<?php

namespace Database\Seeders;

use App\Models\Period;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PeriodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $periods = [
            [
                'year' => 2023,
                'semester' => 1
            ],
            [
                'year' => 2023,
                'semester' => 2
            ],
            [
                'year' => 2024,
                'semester' => 1,
            ],
            [
                'year' => 2024,
                'semester' => 2,
            ],
            [
                'year' => 2025,
                'semester' => 1,
                'default' => true
            ]
        ];

        foreach ($periods as $period) {
            Period::create($period);
        }
    }
}
