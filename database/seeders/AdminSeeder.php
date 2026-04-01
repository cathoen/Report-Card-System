<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admins = [
            [
                'no_induk' => '12345',
                'nama' => 'tebaksapa', 
                'password' => Hash::make('manprolawak')
            ]
        ];

        foreach ($admins as $admin) 
            Admin::create($admin);
    }
}
