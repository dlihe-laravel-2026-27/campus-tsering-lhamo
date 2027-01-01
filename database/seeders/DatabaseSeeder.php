<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Club;
use App\Models\Event;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create an admin user.
        User::factory()->create([
            'name' => 'Ada Admin',
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);

        // Create the first organizer.
        $organizer = User::factory()->create([
            'name' => 'Olivia Organizer',
            'email' => 'organizer@example.com',
            'role' => 'organizer',
        ]);

        // Create the second organizer.
        $otherOrganizer = User::factory()->create([
            'name' => 'Omar Organizer',
            'email' => 'organizer2@example.com',
            'role' => 'organizer',
        ]);

        // Create a student.
        User::factory()->create([
            'name' => 'same student',
            'email' => 'student@example.com',
            'role' => 'student',
        ]);

        // Create clubs.
        $clubs = collect([
            Club::create([
                'name' => 'Robotics Club',
                'slug' => 'robotics-club',
                'description' => 'Build and program robots.',
            ]),

            Club::create([
                'name' => 'Music Club',
                'slug' => 'music-club',
                'description' => 'Jam sessions, concerts and open mics.',
            ]),

            Club::create([
                'name' => 'Debate Society',
                'slug' => 'debate-society',
                'description' => 'Weekly debates on current topics.',
            ]),
        ]);

        // Create 15 events by Olivia.
        Event::factory()->count(15)->create([
            'user_id' => $organizer->id,
            'club_id' => fn () => $clubs->random()->id,
        ]);

        // Create 5 events by Omar.
        Event::factory()->count(5)->create([
            'user_id' => $otherOrganizer->id,
            'club_id' => fn () => $clubs->random()->id,
        ]);
    }
}
