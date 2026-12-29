
<x-layout title="Upcoming Events">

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
            <a href="{{ route('events.create') }}"
               class="btn btn-primary btn-lg">
                + New Event
            </a>
        </div>

    </div>

    <div class="row">

        @forelse ($events as $event)

            <div class="col-md-6 col-lg-4 mb-4">

                <div class="card event-card h-100">

                    <div class="card-body p-4">

                        <!-- Club Name -->
                        <span class="badge text-bg-warning mb-3">
                            {{ $event->club->name }}
                        </span>

                        <!-- Event Title -->
                        <h4 class="card-title fw-bold">
                            <a href="{{ route('events.show', $event) }}"
                               style="color: #212529; text-decoration: none; cursor: pointer;">
                                {{ $event->title }}
                            </a>
                        </h4>

                        <!-- Event Description -->
                        <p class="text-muted">
                            {{ Str::limit($event->description, 100) }}
                        </p>

                        <hr>

                        <!-- Event Date -->
                        <p class="mb-2">
                            <strong>When:</strong>
                            {{ $event->starts_at->format('d M Y, g:i A') }}
                        </p>

                        <!-- Event Venue -->
                        <p class="mb-2">
                            <strong>Where:</strong>
                            {{ $event->venue }}
                        </p>

                        <!-- Event Capacity -->
                        <p class="mb-3">
                            <strong>Places:</strong>
                            {{ $event->capacity ?? 'Unlimited' }}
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

    <!-- Pagination -->
    <div class="mt-4">
        {{ $events->links() }}
    </div>

</x-layout>
