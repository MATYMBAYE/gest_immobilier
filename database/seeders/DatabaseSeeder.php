<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Appelle le UserSeeder pour créer Admin, Agent, Client
        $this->call(UserSeeder::class);

        // Optionnel : créer un utilisateur de test supplémentaire
        // factory() n’est pas obligatoire si tu veux juste tes 3 rôles
        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}
