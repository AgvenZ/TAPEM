<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@tapem.com'], // Cek apakah email ini sudah ada
            [
                'name' => 'admin',
                'password' => Hash::make('admin123') // Jika ada, update passwordnya. Jika belum ada, buat baru.
            ]
        );
    }
}
