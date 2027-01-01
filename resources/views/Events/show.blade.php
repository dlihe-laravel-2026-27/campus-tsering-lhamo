<x-layout title="{{ $event->title }}">

    {{-- Notifications --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- Back to Events --}}
    <div class="mb-4">
        <a href="{{ route('events.index') }}"
           class="text-danger text-decoration-none">
            &larr; All Events
        </a>
    </div>

    {{-- Main Event Box --}}
    <div class="card p-4 mb-3">

        {{-- Event Title --}}
        <h1 class="text-dark d-inline-block px-2 py-1 rounded"
            style="background-color: #d4a017;">
            {{ $event->title }}
        </h1>

        {{-- Event Description --}}
        <p class="mt-3">
            {{ $event->description }}
        </p>

        <hr>

        {{-- Event Information --}}
        <h3>Event Information</h3>

        <p>
            <strong>When:</strong>
            {{ $event->starts_at->format('d F Y, g:i A') }}
        </p>

        <p>
            <strong>Where:</strong>
            {{ $event->venue }}
        </p>

        <p>
            <strong>Organised by:</strong>
            {{ $event->club->name }}
        </p>

        <p>
            <strong>Places:</strong>
            {{ $event->capacity ?? 'Unlimited' }}
        </p>

        <hr>

        {{-- Registered People Count --}}
        <h4 class="mb-3">
            Registered People:
            <span class="text-primary">
                {{ $event->attendees->count() }}
            </span>
        </h4>

        {{-- Who's Coming --}}
        <h3>Who's Coming?</h3>

        <ul>
            @forelse ($event->attendees as $attendee)
                <li>{{ $attendee->name }}</li>
            @empty
                <li class="text-muted">
                    No one has registered for this event yet.
                </li>
            @endforelse
        </ul>

        <hr>

        {{-- Registration Buttons --}}
        <div class="d-flex gap-2 mb-3 flex-wrap">

            @auth
                @if ($isRegistered)

                    {{-- Cancel Registration --}}
                    <form action="{{ route('registration.destroy', $event) }}"
                          method="POST">
                        @csrf
                        @method('DELETE')

                        <span class="badge text-bg-success me-2">
                            You are registered
                        </span>

                        <button type="submit"
                                class="btn btn-outline-secondary btn-sm">
                            Cancel Registration
                        </button>
                    </form>

                @elseif ($event->isFull())

                    {{-- Event Full --}}
                    <button type="button"
                            class="btn btn-secondary"
                            disabled>
                        This event is full
                    </button>

                @else

                    {{-- Register --}}
                    <form action="{{ route('registration.store', $event) }}"
                          method="POST">
                        @csrf

                        <button type="submit" class="btn btn-success">
                            Register
                        </button>
                    </form>

                @endif

            @else

                {{-- Guest Login Link --}}
                <a href="{{ route('login') }}"
                   class="btn btn-primary">
                    Log in to Register
                </a>

            @endauth

        </div>

    </div>

    {{-- Edit and Delete Buttons --}}
    @can('update', $event)
        <div class="d-flex gap-2 mt-3">

            {{-- Edit Event --}}
            <a href="{{ route('events.edit', $event) }}"
               class="btn btn-primary">
                Edit
            </a>

            {{-- Delete Event --}}
            <form action="{{ route('events.destroy', $event) }}"
                  method="POST"
                  onsubmit="return confirm('Delete this event?')">

                @csrf
                @method('DELETE')

                <button type="submit" class="btn btn-outline-danger">
                    Delete
                </button>

            </form>

        </div>
    @endcan

</x-layout>
