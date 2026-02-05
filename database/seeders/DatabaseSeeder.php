<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create PGO User
        User::factory()->create([
            'first_name' => 'PGO',
            'last_name' => 'Admin',
            'email' => 'pgo@gmail.com',
            'office' => 'pgo',
            'role' => 'admin',
            'password' => Hash::make('123456'),
            'status' => 'active',
        ]);

        // Create PPDO User
        User::factory()->create([
            'first_name' => 'PPDO',
            'last_name' => 'Admin',
            'email' => 'ppdo@gmail.com',
            'office' => 'ppdo',
            'role' => 'admin',
            'password' => Hash::make('123456'),
            'status' => 'active',
        ]);

        // Create PSOC User
        User::factory()->create([
            'first_name' => 'PSOC',
            'last_name' => 'Admin',
            'email' => 'psoc@gmail.com',
            'office' => 'psoc',
            'role' => 'admin',
            'password' => Hash::make('123456'),
            'status' => 'active',
        ]);
    }
}
