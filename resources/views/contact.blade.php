<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Contact - Campus Events</title>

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

    <!-- Contact Page Content -->
    <main class="container text-center py-5">

        <h1 class="fw-bold">Contact Us</h1>

        <p class="text-muted mt-3">
            Have a question? Get in touch with us.
        </p>

        <form class="mx-auto mt-4" style="max-width: 500px;">

            <div class="mb-3">
                <input type="text" class="form-control"
                       placeholder="Your Name">
            </div>

            <div class="mb-3">
                <input type="email" class="form-control"
                       placeholder="Your Email">
            </div>

            <div class="mb-3">
                <textarea class="form-control" rows="5"
                          placeholder="Your Message"></textarea>
            </div>

            <button type="button" class="btn btn-danger">
                Send Message
            </button>

        </form>

    </main>

</body>
</html>