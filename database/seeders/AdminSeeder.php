<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
        public function run(): void
    {
        \App\Models\User::factory()->create([
           'name' => 'Test Admin',
            'email' => 'testuser@example.com',
            'role' => 'admin',
            'password' => bcrypt('word'),
            'email_verified_at' => now(),
            'remember_token' => null,
        ]);

        \App\Models\User::factory()->create([
            'name' => 'Krian manota',
            'email' => 'Krian.manota@example.com',
            'role' => 'user',
            'password' => bcrypt('password123'),
            'email_verified_at' => now(),
            'remember_token' => null,
        ]);

        \App\Models\User::factory()->create([
            'name' => 'francisco',
            'email' => 'Manibad.francis@example.com',
            'role' => 'user',
            'password' => bcrypt('password123'),
            'email_verified_at' => now(),
            'remember_token' => null,
        ]);

        \App\Models\User::factory()->create([
            'name' => 'carlo',
            'email' => 'cocamis@example.com',
            'role' => 'user',
            'password' => bcrypt('password123'),
            'email_verified_at' => now(),
            'remember_token' => null,
        ]);

        \App\Models\User::factory()->create([
            'name' => 'Cocamas',
            'email' => 'Carl@gmail.com',
            'role' => 'user',
            'password' => bcrypt('password123'),
            'email_verified_at' => now(),
            'remember_token' => null,
        ]);

        \App\Models\User::factory()->create([
            'name' => 'Fulgencio',
            'email' => 'Basil@gmail.com',
            'role' => 'user',
            'password' => bcrypt('password123'),
            'email_verified_at' => now(),
            'remember_token' => null,
        ]);
    }
}
