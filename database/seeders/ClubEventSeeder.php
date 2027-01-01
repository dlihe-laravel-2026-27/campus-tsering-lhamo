<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Club;
use App\Models\Event;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
class ClubEventSeeder extends Seeder
{
    public function run(): void
    {
        // Create a user to organise the events.
        $user = User::firstOrCreate(
            ['email' => 'campus-events@example.com'],
            [
                'name' => 'Campus Admin',
                'password' => Hash::make('Campus@12345'),
            ]
        );
        // Create a student for event registration.
        $student = User::firstOrCreate(
            ['email' => 'student@example.com'],
            [
                'name' => 'Demo Student',
                'password' => Hash::make('Student@12345'),
            ]  
        );

        // Create clubs.
        $clubs = [
            [
                'name' => 'Music Club',
                'slug' => 'music-club',
                'description' => 'A club for music lovers and performers.',
            ],
            [
                'name' => 'Debate Society',
                'slug' => 'debate-society',
                'description' => 'A club for discussions and debates.',
            ],
            [
                'name' => 'Coding Club',
                'slug' => 'coding-club',
                'description' => 'A club for programming and technology.',
            ],
            [
                'name' => 'Photography Club',
                'slug' => 'photography-club',
                'description' => 'A club for photography enthusiasts.',
            ],
            [
                'name' => 'Dance Club',
                'slug' => 'dance-club',
                'description' => 'A club for dance and cultural activities.',
            ],
            [
                'name' => 'Sports Club',
                'slug' => 'sports-club',
                'description' => 'A club for sports and fitness activities.',
            ],
        ];

        foreach ($clubs as $clubData) {
            $club = Club::updateOrCreate(
                ['slug' => $clubData['slug']],
                $clubData
            );

            // Create events for each club.
            $events = match ($club->slug) {
                'music-club' => [
                    [
                        'title' => 'Annual Music Fest',
                        'description' => 'Enjoy live music, singing and performances.',
                        'venue' => 'College Auditorium',
                        'starts_at' => '2026-12-28 10:00:00',
                        'capacity' => 200,
                    ],
                ],

                'debate-society' => [
                    [
                        'title' => 'Inter-College Debate',
                        'description' => 'Students discuss important current topics.',
                        'venue' => 'Seminar Hall',
                        'starts_at' => '2026-12-29 11:00:00',
                        'capacity' => 100,
                    ],
                ],

                'coding-club' => [
                    [
                        'title' => 'Web Development Workshop',
                        'description' => 'Learn the basics of building websites.',
                        'venue' => 'Computer Lab',
                        'starts_at' => '2026-12-30 14:00:00',
                        'capacity' => 50,
                    ],
                ],

                'photography-club' => [
                    [
                        'title' => 'Photography Exhibition',
                        'description' => 'Showcase creative photographs taken by students.',
                        'venue' => 'College Art Gallery',
                        'starts_at' => '2026-12-31 12:00:00',
                        'capacity' => 80,
                    ],
                ],

                'dance-club' => [
                    [
                        'title' => 'Cultural Dance Competition',
                        'description' => 'A celebration of dance and cultural talent.',
                        'venue' => 'Open Air Theatre',
                        'starts_at' => '2027-01-02 15:00:00',
                        'capacity' => 150,
                    ],
                ],

                'sports-club' => [
                    [
                        'title' => 'Annual Sports Meet',
                        'description' => 'A day of sports competitions and activities.',
                        'venue' => 'College Sports Ground',
                        'starts_at' => '2027-01-03 09:00:00',
                        'capacity' => 300,
                    ],
                ],

                default => [],
            };

            foreach ($events as $eventData) {
                Event::updateOrCreate(
                    [
                        'club_id' => $club->id,
                        'title' => $eventData['title'],
                    ],
                    array_merge($eventData, [
                        'club_id' => $club->id,
                        'user_id' => $user->id,
                    ])
                );
            }
        }
    }
}
