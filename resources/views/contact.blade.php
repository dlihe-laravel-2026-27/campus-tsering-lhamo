
<x-layout title="Contact Us">

    <div class="text-center mb-5">
        <h1 class="section-heading">Contact Us</h1>
        <p class="lead text-muted">
            Have a question about an event or campus club?
            We would love to hear from you.
        </p>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4 p-md-5 text-center">

            <h3 class="fw-bold mb-3">Get in Touch</h3>

            <p>
                Contact your campus event coordinator for information
                about upcoming activities, event participation and clubs.
            </p>

            <a href="{{ route('events.index') }}" class="btn btn-primary mt-3">
                Explore Campus Events
            </a>

        </div>
    </div>

</x-layout>
