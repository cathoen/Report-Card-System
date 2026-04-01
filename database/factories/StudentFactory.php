<?php

namespace Database\Factories;

use App\Models\Kelas;
use App\Models\Period;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Student>
 */
class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $gender = fake()->randomElement(['Perempuan', 'Laki-laki']);
        return [
            'no_absen' => 1,
            'no_induk' => fake()->unique()->randomNumber(5, true),
            'gender' => $gender,
            'nama' => fake()->name(),
            'kelas_id' => Kelas::all()->shuffle()->first()->id
        ];
    }
}
