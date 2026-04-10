<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@admin.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Tutor
        User::create([
            'name' => 'Tutor Matematika',
            'email' => 'tutor1@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'tutor',
        ]);

        User::create([
            'name' => 'Tutor Bahasa Inggris',
            'email' => 'tutor2@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'tutor',
        ]);

        // Students
        User::create([
            'name' => 'Siswa A',
            'email' => 'siswa1@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'student',
        ]);

        User::create([
            'name' => 'Siswa B',
            'email' => 'siswa2@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'student',
        ]);

        User::create([
            'name' => 'Siswa C',
            'email' => 'siswa3@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'student',
        ]);
    }
}