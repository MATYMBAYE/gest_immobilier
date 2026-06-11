<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Agent;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   
       
public function run(): void
{


User::updateOrCreate(
    ['email' => 'admin@senhabit.com'],
    [
        'name' => 'Administrateur',
        'password' => Hash::make('password'),
        'role' => 'admin',
        'email_verified_at' => now()
    ]
);

$agentUser = User::updateOrCreate(
    ['email' => 'agent@senhabit.com'],
    [
        'name' => 'Agent Test',
        'password' => Hash::make('password'),
        'role' => 'agent',
        'email_verified_at' => now()
    ]
);

Agent::updateOrCreate(
    ['user_id' => $agentUser->id],
    [
        'phone' => '770000000',
    ]
);

User::updateOrCreate(
    ['email' => 'client@senhabit.com'],
    [
        'name' => 'Client Test',
        'password' => Hash::make('password'),
        'role' => 'client',
        'email_verified_at' => now()
    ]
);





    // User::create([
    //     'name' => 'Administrateur',
    //     'email' => 'admin@senhabit.com',
    //     'password' => Hash::make('password'),
    //     'role' => 'admin'
    // ]);

    // User::create([
    //     'name' => 'Agent Test',
    //     'email' => 'agent@senhabit.com',
    //     'password' => Hash::make('password'),
    //     'role' => 'agent'
    // ]);

    // User::create([
    //     'name' => 'Client Test',
    //     'email' => 'client@senhabit.com',
    //     'password' => Hash::make('password'),
    //     'role' => 'client'
    // ]);
}
    }

