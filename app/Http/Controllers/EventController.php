<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Club;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EventController extends Controller
{
    // DISPLAY ALL EVENTS
    public function index(): View
    {
        $events = Event::with('club')
            ->orderBy('starts_at')
            ->paginate(9);

        return view('Events.index', [
            'events' => $events,
        ]);
    }

    // DISPLAY ONE PARTICULAR EVENT
    public function show(Event $event): View
    {
        $event->load('club');

        return view('Events.show', [
            'event' => $event,
        ]);
    }

    // SHOW CREATE EVENT PAGE
    public function create(): View
    {
        return view('Events.create', [
            'clubs' => Club::orderBy('name')->get(),
        ]);
    }

    // STORE A NEW EVENT
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'club_id' => 'required|exists:clubs,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'venue' => 'required|string|max:255',
            'starts_at' => 'required|date|after:now',
            'capacity' => 'nullable|integer|min:1',
        ]);

        $userId = auth()->id()
            ?? User::where('email', 'campus-events@example.com')->value('id');

        if (!$userId) {
            abort(500, 'Demo user not found. Please run the ClubEventSeeder.');
        }

        $validated['user_id'] = $userId;

        $event = Event::create($validated);

        return redirect()
            ->route('events.show', $event)
            ->with('success', 'Event created successfully!');
    }

    // EDIT AN EXISTING EVENT
    public function edit(Event $event): View
    {
        return view('Events.edit', [
            'event' => $event,
            'clubs' => Club::orderBy('name')->get(),
        ]);
    }

    // UPDATE AN EXISTING EVENT
    public function update(Request $request, Event $event): RedirectResponse
    {
        $validated = $request->validate([
            'club_id' => 'required|exists:clubs,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'venue' => 'required|string|max:255',
            'starts_at' => 'required|date|after:now',
            'capacity' => 'nullable|integer|min:1',
        ]);

        $event->update($validated);

        return redirect()
            ->route('events.show', $event)
            ->with('success', 'Event updated.');
    }

    // DELETE AN EXISTING EVENT
    public function destroy(Event $event): RedirectResponse
    {
        $event->delete();

        return redirect()
            ->route('events.index')
            ->with('deleted', true);
    }
}
