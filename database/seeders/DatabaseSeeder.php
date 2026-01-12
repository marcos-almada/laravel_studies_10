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

        // User::factory()->create([
        //     'name' => 'Usuário',
        //     'email' => 'user@example.com',
        //     'password' => bcrypt('123456'),
        //     'role' => 'user',
        //     'permissions' => 'user'
        // ]);

        User::factory()->create([
            'name' => 'Administrador',
            'email' => 'admin@example.com',
            'password' => bcrypt('123456'),
            'role' => 'admin',
            'permissions' => '["create", "read", "update", "delete"]',
        ]);
    }
}
