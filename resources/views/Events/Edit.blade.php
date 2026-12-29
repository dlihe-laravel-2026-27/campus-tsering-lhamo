
<x-layout title="Edit Event">

    <h1 class="section-heading mb-4">Edit Event</h1>

    <div class="row">
        <div class="col-md-8 col-lg-6">

            <form action="{{ route('events.update', $event) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Club -->
                <div class="mb-3">
                    <label for="club_id" class="form-label">Club</label>

                    <select
                        name="club_id"
                        id="club_id"
                        class="form-select @error('club_id') is-invalid @enderror"
                        required
                    >
                        <option value="">Choose a club</option>

                        @foreach ($clubs as $club)
                            <option
                                value="{{ $club->id }}"
                                @selected(old('club_id', $event->club_id) == $club->id)
                            >
                                {{ $club->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('club_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Title -->
                <div class="mb-3">
                    <label for="title" class="form-label">Event Title</label>

                    <input
                        type="text"
                        name="title"
                        id="title"
                        class="form-control @error('title') is-invalid @enderror"
                        value="{{ old('title', $event->title) }}"
                        required
                    >

                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Description -->
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>

                    <textarea
                        name="description"
                        id="description"
                        rows="4"
                        class="form-control @error('description') is-invalid @enderror"
                        required
                    >{{ old('description', $event->description) }}</textarea>

                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Venue -->
                <div class="mb-3">
                    <label for="venue" class="form-label">Venue</label>

                    <input
                        type="text"
                        name="venue"
                        id="venue"
                        class="form-control @error('venue') is-invalid @enderror"
                        value="{{ old('venue', $event->venue) }}"
                        required
                    >

                    @error('venue')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Date and Time -->
                <div class="mb-3">
                    <label for="starts_at" class="form-label">Date and Time</label>

                    <input
                        type="datetime-local"
                        name="starts_at"
                        id="starts_at"
                        class="form-control @error('starts_at') is-invalid @enderror"
                        min="{{ now()->format('Y-m-d\TH:i') }}"
                        value="{{ old('starts_at', $event->starts_at->format('Y-m-d\TH:i')) }}"
                        required
                    >

                    @error('starts_at')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Capacity -->
                <div class="mb-3">
                    <label for="capacity" class="form-label">
                        Capacity (leave empty for unlimited)
                    </label>

                    <input
                        type="number"
                        name="capacity"
                        id="capacity"
                        class="form-control @error('capacity') is-invalid @enderror"
                        value="{{ old('capacity', $event->capacity) }}"
                        min="1"
                    >

                    @error('capacity')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Buttons -->
                <button type="submit" class="btn btn-primary">
                    Save Changes
                </button>

                <a href="{{ route('events.index') }}" class="btn btn-link">
                    Cancel
                </a>

            </form>

        </div>
    </div>

</x-layout>
