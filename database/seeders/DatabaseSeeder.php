<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(PeriodSeeder::class);
        $this->call(TeacherSeeder::class);
        $this->call(SubjectSeeder::class);
        $this->call(KelasSeeder::class);
        $this->call(ExtracurricularSeeder::class);
        $this->call(StudentSeeder::class);
        $this->call(AdminSeeder::class);
        $this->call(GradeSeeder::class);
    }
}
