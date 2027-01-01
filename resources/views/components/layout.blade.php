@props(['title' => 'CAMPUS EVENTS'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
          crossorigin="anonymous">

    {{-- Our colours (red and gold) --}}
    <link href="{{ asset('css/theme.css') }}" rel="stylesheet">
</head>

<body class="d-flex flex-column min-vh-100">

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">

            <a class="navbar-brand" href="{{ route('home') }}">
                Campus Events
            </a>

            {{-- Mobile navigation button --}}
            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#mainNav"
                    aria-controls="mainNav"
                    aria-expanded="false"
                    aria-label="Toggle navigation">

                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">

                <ul class="navbar-nav ms-auto">

                    {{-- Home --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                           href="{{ route('home') }}">
                            Home
                        </a>
                    </li>

                    {{-- About --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}"
                           href="{{ route('about') }}">
                            About
                        </a>
                    </li>

                    {{-- My Events --}}
                    @auth
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('registration.index') ? 'active' : '' }}"
                               href="{{ route('registration.index') }}">
                                My Events
                            </a>
                        </li>
                    @endauth

                    {{-- Events --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('events.*') ? 'active' : '' }}"
                           href="{{ route('events.index') }}">
                            Events
                        </a>
                    </li>

                    {{-- Clubs --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('clubs.*') ? 'active' : '' }}"
                           href="{{ route('clubs.index') }}">
                            Clubs
                        </a>
                    </li>

                    {{-- Contact --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}"
                           href="{{ route('contact') }}">
                            Contact
                        </a>
                    </li>

                    {{-- Links for guests --}}
                    @guest
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}"
                               href="{{ route('login') }}">
                                Log in
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('register') ? 'active' : '' }}"
                               href="{{ route('register') }}">
                                Register
                            </a>
                        </li>
                    @endguest

                    {{-- Links for logged-in users --}}
                    @auth
                        <li class="nav-item">
                            <span class="navbar-text d-inline-block mx-2">
                                {{ Auth::user()->name }}
                            </span>
                        </li>

                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf

                                <button type="submit"
                                        class="btn btn-outline-light btn-sm mt-1">
                                    Log out
                                </button>
                            </form>
                        </li>
                    @endauth

                </ul>
            </div>
        </div>
    </nav>

    {{-- Main content --}}
    <main class="container py-4 flex-grow-1">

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

        {{ $slot }}

    </main>

    {{-- Footer --}}
    <footer class="bg-light py-3 border-top">
        <div class="container text-center text-muted">
            &copy; {{ date('Y') }} Campus Events
        </div>
    </footer>

    {{-- Bootstrap JavaScript --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
            crossorigin="anonymous"></script>

</body>
</html>
