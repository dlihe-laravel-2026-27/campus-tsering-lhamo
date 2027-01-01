<x-layout title="Clubs">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}

            <button type="button" class="btn-close"
                data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
   
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Clubs</h1>
       @can('create', \App\Models\Club::class)
            <a href="{{ route('clubs.create') }}" class="btn btn-primary">
                Create Club
            </a>
        @endcan
    </div>

    <div class="row">
        @forelse ($clubs as $club)
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">

                        <a href="{{ route('clubs.show', $club) }}" style="text-decoration: none;">
                                <mark style="background-color: #D4A017; color: black;
                                    border-radius: 6px; padding: 4px 8px;">
                                    {{ $club->name }}
                                </mark>
                        </a>

                       
                        <p class="card-text" style="color: #8B0000;">
                            {{ $club->slug }}
                            {{ $club->description }}
                        </p>
                         <p class="mb-3">
                            <strong>Places:</strong>
                            {{ $event->capacity ?? 'Unlimited' }}
                        </p>


                    </div>
                </div>
            </div>
        @empty
            <div class="col">
                <div class="alert alert-info">
                    There are no clubs yet.
                </div>
            </div>
        @endforelse
    </div>

</x-layout>
