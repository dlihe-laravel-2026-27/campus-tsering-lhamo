
<x-layout title="{{ $event->title }}">

    {{-- Show notification only after a successful action --}}
   @if (session('success'))
    <div class="alert alert-success mb-4" role="alert">
        Event updated.
    </div>
@endif
    <div class="mb-4">
        <a href="{{ route('events.index') }}"
           class="text-danger text-decoration-none">
            ← All Events
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-body p-4 p-md-5">

            <!-- Club Name -->
            <span class="badge text-bg-warning mb-3">
                {{ $event->club->name }}
            </span>

            <!-- Event Title -->
            <h1 class="section-heading mb-3">
                {{ $event->title }}
            </h1>

            <!-- Event Description -->
            <p class="text-muted fs-5">
                {{ $event->description }}
            </p>

            <hr class="my-4">

            <!-- Event Information -->
            <h4 class="fw-bold mb-3">Event Information</h4>

            <p>
                <strong>Date:</strong>
                {{ $event->starts_at->format('d F Y') }}
            </p>

            <p>
                <strong>Time:</strong>
                {{ $event->starts_at->format('g:i A') }}
            </p>

            <p>
                <strong>Venue:</strong>
                {{ $event->venue }}
            </p>

            <p>
                <strong>Organised by:</strong>
                {{ $event->club->name }}
            </p>

            <p>
                <strong>Available capacity:</strong>
                {{ $event->capacity ?? 'Unlimited' }}
            </p>

            <hr class="my-4">

            <!-- Edit and Delete Buttons -->
            <div class="d-flex gap-2 flex-wrap">

                <!-- Edit Button -->
                <a href="{{ route('events.edit', $event) }}"
                   class="btn btn-outline-primary">
                    Edit
                </a>

                <!-- Delete Button -->
                <form action="{{ route('events.destroy', $event) }}"
                      method="POST"
                      onsubmit="return confirm('Are you sure you want to delete this event?');">

                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger">
                        Delete
                    </button>

                </form>

            </div>

        </div>
    </div>

</x-layout>
