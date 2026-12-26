
<x-layout title="Events">

    <style>
        body {
            background-color: #ffffff;
        }

        .events-heading {
            font-size: 42px;
            font-weight: 700;
            color: #292929;
            margin-bottom: 18px;
        }

        .event-card {
            background: #ffffff;
            border: 1px solid #dddddd;
            border-radius: 6px;
            min-height: 312px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.08);
        }

        .event-card .card-body {
            padding: 14px;
        }

        .event-card h4 {
            font-size: 25px;
            color: #222222;
            margin-bottom: 8px;
        }

        .event-card p {
            font-size: 14px;
            margin-bottom: 16px;
            color: #333333;
        }
    </style>

    <main class="container py-5">

        <h1 class="events-heading">
            Campus Events
        </h1>

        <div class="row g-4">

            @foreach ($events as $event)

                <div class="col-md-4">

                    <div class="card event-card h-100">

                        <div class="card-body">

                            <h4 class="card-title">
                                {{ $event->title }}
                            </h4>

                            <p>
                                {{ $event->description }}
                            </p>

                            <p>
                                <strong>Club:</strong>
                                {{ $event->club->name }}
                            </p>

                            <p>
                                <strong>Venue:</strong>
                                {{ $event->venue }}
                            </p>

                            <p>
                                <strong>Date:</strong>
                                {{ $event->starts_at->format('d M Y') }}
                            </p>

                            <p>
                                <strong>Time:</strong>
                                {{ $event->starts_at->format('h:i A') }}
                            </p>

                            <p>
                                <strong>Capacity:</strong>
                                {{ $event->capacity }}
                            </p>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    </main>

</x-layout>
