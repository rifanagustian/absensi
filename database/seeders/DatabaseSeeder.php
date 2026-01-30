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

        \App\Models\Division::create(['name' => 'Tenaga Kesehatan (Nakes)']);
        \App\Models\Division::create(['name' => 'Tenaga IT']);
        \App\Models\Division::create(['name' => 'Administrasi']);

        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);

        User::factory()->create([
            'name' => 'User Magang',
            'email' => 'magang@example.com',
            'role' => 'user',
        ]);
    }
}
