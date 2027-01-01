
<x-layout title="Upcoming Events">

    {{-- Page Heading --}}
    <div class="row align-items-center mb-5">
        <div class="col-md-8">
            <h1 class="section-heading">
                Upcoming Campus Events
            </h1>

            <p class="text-muted mb-0">
                Explore activities organised by our campus clubs.
            </p>
        </div>

        <div class="col-md-4 text-md-end mt-3 mt-md-0">
            @can('create', \App\Models\Event::class)
                <a href="{{ route('events.create') }}"
                    class="btn btn-primary btn-lg">
                      + New Event
                </a>
            @endcan
        </div>
    </div>

    {{-- Event Cards --}}
    <div class="row">

        @forelse ($events as $event)

            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card event-card h-100 shadow-sm">

                    <div class="card-body p-4">

                        {{-- Club Name --}}
                        <span class="badge text-bg-warning mb-3">
                            {{ $event->club->name }}
                        </span>

                        {{-- Clickable Event Title --}}
                        <h4 class="card-title fw-bold">
                            <a href="{{ route('events.show', $event) }}"
                               class="text-dark text-decoration-none">
                                {{ $event->title }}
                            </a>
                        </h4>

                        {{-- Description --}}
                        <p class="text-muted">
                            {{ Str::limit($event->description, 100) }}
                        </p>

                        <hr>

                        {{-- Event Date --}}
                        <p class="mb-2">
                            <strong>When:</strong>
                            {{ $event->starts_at->format('d M Y, g:i A') }}
                        </p>

                        {{-- Event Venue --}}
                        <p class="mb-2">
                            <strong>Where:</strong>
                            {{ $event->venue }}
                        </p>

                        {{-- Registered People --}}
                        <p class="mb-3">
                            <strong>Registered:</strong>

                            @if ($event->capacity !== null)
                                {{ $event->attendees_count }} / {{ $event->capacity }}
                            @else
                                {{ $event->attendees_count }} / (No limit)
                            @endif
                        </p>

                    </div>
                </div>
            </div>

        @empty

            <div class="col-12">
                <div class="alert alert-info text-center">
                    No upcoming events are available at the moment.
                </div>
            </div>

        @endforelse

    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $events->links() }}
    </div>

</x-layout>
