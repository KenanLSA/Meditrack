<?php

namespace Database\Seeders;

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
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'admin',
            'email' => 'admin@meditrack.com',
            'password' => 'banana12'
        ]);

        User::factory()->create([
            'name' => 'Dr. Purahoo',
            'email' => 'drpurahoo@meditrack.com',
            'password' => 'secret123',
            'role' => 'Doctor'
        ]);
    }
}
