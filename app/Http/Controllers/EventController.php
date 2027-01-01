<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Club;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
class EventController extends Controller
{
    // DISPLAY ALL EVENTS
    public function index(): View
    {
         $events = Event::with('club')->withcount('attendees')->orderBy('starts_at')->paginate(9);


        return view('Events.index', [
            'events' => $events,
        ]);
    }

    // DISPLAY ONE PARTICULAR EVENT
   // DISPLAY ONE PARTICULAR EVENT
// DISPLAY ONE PARTICULAR EVENT
// DISPLAY ONE PARTICULAR EVENT
public function show(Event $event): View
{
    $event->load(['club', 'attendees']);

   $isRegistered = $event->attendees()->where('user_id', Auth::id())->exists();
    return view('Events.show', [
        'event' => $event,
        'isRegistered' => $isRegistered,
    ]);
}
    // SHOW CREATE EVENT PAGE
    public function create(): View
    {
        Gate::authorize('create', Event::class);
        return view('Events.create', [
            'clubs' => Club::orderBy('name')->get(),
        ]);
    }

    // STORE A NEW EVENT
    public function store(Request $request): RedirectResponse
    {   
        Gate::authorize('create', Event::class);
        $validated = $request->validate([
            'club_id' => 'required|exists:clubs,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'venue' => 'required|string|max:255',
            'starts_at' => 'required|date|after:now',
            'capacity' => 'nullable|integer|min:1',
        ]);

       $validated['user_id'] = Auth::id();

        $event = Event::create($validated);

        return redirect()
            ->route('events.show', $event)
            ->with('success', 'Event created successfully!');
    }

    // EDIT AN EXISTING EVENT
    public function edit(Event $event): View
    {
        Gate::authorize('update', $event);
        return view('Events.edit', [
            'event' => $event,
            'clubs' => Club::orderBy('name')->get(),
        ]);
    }

    // UPDATE AN EXISTING EVENT
    public function update(Request $request, Event $event): RedirectResponse
    {
        Gate::authorize('update', $event);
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
         Gate::authorize('destroy', $event);
        $event->delete();

        return redirect()
            ->route('events.index')
            ->with('deleted', true);
    }
}
