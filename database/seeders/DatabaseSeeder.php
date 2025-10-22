<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Team;
use App\Models\Setting;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create or update Admin User
        $admin = User::updateOrCreate(
            ['email' => 'admin@tournament.com'],
            [
                'name' => 'Admin Referee',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // Check if teams already exist
        if (Team::count() > 0) {
            $this->command->info('Teams already exist. Skipping team creation.');
            return;
        }

        // Create Sample Teams
        $team1 = Team::create([
            'name' => 'Warriors',
            'description' => 'The mighty warriors team',
            'points' => 0,
        ]);

        $team2 = Team::create([
            'name' => 'Champions',
            'description' => 'The champion league team',
            'points' => 0,
        ]);

        // Create Sample Members for Team 1
        $team1Members = [
            ['name' => 'John Smith', 'email' => 'john@warriors.com', 'is_leader' => true],
            ['name' => 'Alice Johnson', 'email' => 'alice@warriors.com', 'is_leader' => false],
            ['name' => 'Bob Williams', 'email' => 'bob@warriors.com', 'is_leader' => false],
            ['name' => 'Carol Davis', 'email' => 'carol@warriors.com', 'is_leader' => false],
            ['name' => 'David Brown', 'email' => 'david@warriors.com', 'is_leader' => false],
        ];

        foreach ($team1Members as $member) {
            User::create([
                'name' => $member['name'],
                'email' => $member['email'],
                'password' => Hash::make('password'),
                'role' => 'member',
                'team_id' => $team1->id,
                'is_team_leader' => $member['is_leader'],
                'points' => 0,
            ]);
        }

        // Create Sample Members for Team 2
        $team2Members = [
            ['name' => 'Emma Wilson', 'email' => 'emma@champions.com', 'is_leader' => true],
            ['name' => 'Frank Miller', 'email' => 'frank@champions.com', 'is_leader' => false],
            ['name' => 'Grace Taylor', 'email' => 'grace@champions.com', 'is_leader' => false],
            ['name' => 'Henry Anderson', 'email' => 'henry@champions.com', 'is_leader' => false],
            ['name' => 'Isabel Thomas', 'email' => 'isabel@champions.com', 'is_leader' => false],
        ];

        foreach ($team2Members as $member) {
            User::create([
                'name' => $member['name'],
                'email' => $member['email'],
                'password' => Hash::make('password'),
                'role' => 'member',
                'team_id' => $team2->id,
                'is_team_leader' => $member['is_leader'],
                'points' => 0,
            ]);
        }

        $this->command->info('Database seeded successfully!');
        $this->command->info('Admin credentials: admin@tournament.com / password');
        $this->command->info('Sample teams created: Warriors and Champions');
    }
}
