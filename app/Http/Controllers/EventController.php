<?php

namespace App\Http\Controllers;

use Illuminate\Support\Carbon;

class EventController extends Controller
{
    public function index()
    {
        $events = collect([
            (object) [
                'title' => 'Annual Cultural Fest',
                'description' => 'A celebration of music, dance and culture.',
                'club' => (object) ['name' => 'Cultural Club'],
                'venue' => 'College Auditorium',
                'starts_at' => Carbon::parse('2026-12-28 10:00:00'),
                'capacity' => 200,
            ],
            (object) [
                'title' => 'Web Development Workshop',
                'description' => 'Learn HTML, CSS, JavaScript and Laravel.',
                'club' => (object) ['name' => 'Technical Club'],
                'venue' => 'Computer Lab',
                'starts_at' => Carbon::parse('2026-12-29 11:30:00'),
                'capacity' => 50,
            ],
            (object) [
                'title' => 'Sports Day',
                'description' => 'Inter-college sports competitions.',
                'club' => (object) ['name' => 'Sports Club'],
                'venue' => 'College Ground',
                'starts_at' => Carbon::parse('2027-01-05 09:00:00'),
                'capacity' => 300,
            ],
            (object) [
                'title' => 'AI and Machine Learning Seminar',
                'description' => 'An introduction to AI and ML applications.',
                'club' => (object) ['name' => 'AI Club'],
                'venue' => 'Seminar Hall',
                'starts_at' => Carbon::parse('2027-01-08 14:00:00'),
                'capacity' => 100,
            ],
        ]);

        return view('events.index', compact('events'));
    }
}