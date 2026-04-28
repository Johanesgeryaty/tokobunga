<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::create([
            'name' => 'Radut Dasar Pemrograman',
            'username' => 'raditdp',
            'password' => bcrypt('1234567'),
            'role' => '1',
            'status' => '1'
        ]);

        User::create([
            'name' => 'Jelenco',
            'username' => 'kuatidaman',
            'password' => bcrypt('1234567'),
            'role' => '0',
            'status' => '0'
        ]);
    }
}
