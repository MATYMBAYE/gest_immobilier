<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Agent;
use App\Models\User;
use App\Models\Client;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ADMIN
        User::updateOrCreate(
            ['email' => 'admin@senhabit.com'],
            [
                'name'              => 'Administrateur',
                'password'          => Hash::make('password'),
                'role'              => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // AGENT
        $agentUser = User::updateOrCreate(
            ['email' => 'agent@senhabit.com'],
            [
                'name'              => 'Agent Test',
                'password'          => Hash::make('password'),
                'role'              => 'agent',
                'email_verified_at' => now(),
            ]
        );

        Agent::updateOrCreate(
            ['user_id' => $agentUser->id],
            ['phone'   => '770000000']
        );

        // CLIENT
        $clientUser = User::updateOrCreate(
            ['email' => 'client@senhabit.com'],
            [
                'name'              => 'Client Test',
                'password'          => Hash::make('password'),
                'role'              => 'client',
                'email_verified_at' => now(),
            ]
        );

        // ← ligne manquante qui causait le problème
        Client::updateOrCreate(
            ['user_id' => $clientUser->id],
            [
                'nom'       => 'Test',
                'prenom'    => 'Client',
                'email'     => 'client@senhabit.com',
                'telephone' => '77 000 00 00',
                'agent_id'  => null,
            ]
        );
    }
    }

