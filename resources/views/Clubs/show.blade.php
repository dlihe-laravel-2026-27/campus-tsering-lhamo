
<x-layout :title="$club->name">

    {{-- Show success notification --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}

            <button type="button" class="btn-close"
                    data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <a href="{{ route('clubs.index') }}" class="btn btn-link px-0 mb-3">&larr; All clubs</a>

    <h1>
    <mark style="background-color: #D4A017; color: black;">
        {{ $club->name }}
    </mark>
</h1>
    <p class="text-muted">{{ $club->slug }}</p>
    <p>{{ $club->description }}</p>

<p>
    <strong>Places:</strong> {{ $club->capacity ?? 'Unlimited' }}
</p>

<div class="d-flex gap-2 mb-4">

    {{-- Edit button --}}
    @can('update', $club)
        <a href="{{ route('clubs.edit', $club) }}" class="btn btn-primary">
            Edit Club
        </a>
    @endcan

    {{-- Delete button --}}
    @can('delete', $club)
        <form action="{{ route('clubs.destroy', $club) }}" method="POST"
              onsubmit="return confirm('Delete this club and all its events?')">
            @csrf
            @method('DELETE')
            <button class="btn btn-outline-danger">Delete</button>
        </form>
    @endcan

</div>

   
    </ul>

</x-layout>
