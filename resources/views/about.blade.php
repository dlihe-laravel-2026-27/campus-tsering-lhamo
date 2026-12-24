<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>About - Campus Events</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body style="background-color: white;">

    <!-- Navigation Bar -->
    <nav class="navbar navbar-dark"
         style="background-color: #b32340; padding: 15px 0;">

        <div class="container">

            <a class="navbar-brand fw-bold" href="{{ route('home') }}">
                Campus Events
            </a>

            <div class="d-flex gap-4">

                <a class="text-white text-decoration-none"
                   href="{{ route('home') }}">Home</a>

                <a class="text-white text-decoration-none"
                   href="{{ route('about') }}">About</a>

                <a class="text-white text-decoration-none"
                   href="{{ route('contact') }}">Contact</a>

            </div>

        </div>
    </nav>

    <!-- About Page Content -->
    <main class="container text-center py-5">

        <h1 class="fw-bold">About Campus Events</h1>

        <p class="text-muted mt-3">
            Welcome to Campus Events. Our website helps students
            discover activities, programs and events happening
            on campus.
        </p>

        <h2 class="mt-4">Our Mission</h2>

        <p class="text-muted">
            Our mission is to keep students informed and connected
            through campus activities and events.
        </p>

    </main>

</body>
</html>