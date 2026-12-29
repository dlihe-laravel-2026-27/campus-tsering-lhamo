
<x-layout title="Home">

    <section class="py-4">
        <h1 class="display-2 fw-bold mb-4">
            Welcome to Campus Events
        </h1>

        <p class="lead mb-5">
            Discover exciting activities, explore student clubs and be part of your campus community.
        </p>

        <a href="{{ route('events.index') }}"
           class="btn btn-warning btn-lg fw-bold px-4 py-3">
            Explore Events
        </a>
    </section>

</x-layout>
