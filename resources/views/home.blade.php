
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Campus Events</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: white;
            color: #292929;
        }

        /* Navigation bar */
        .navbar {
            width: 100%;
            height: 68px;
            background-color: #b51f40;
        }

        .nav-container {
            max-width: 950px;
            height: 100%;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            color: white;
            font-size: 24px;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            gap: 20px;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-size: 18px;
        }

        .nav-links a:hover {
            text-decoration: underline;
        }

        /* Homepage content */
        .content {
            max-width: 950px;
            margin: 20px auto;
        }

        h1 {
            font-size: 34px;
            margin-bottom: 14px;
        }

        p {
            font-size: 18px;
            color: #777;
        }

        @media (max-width: 980px) {
            .nav-container,
            .content {
                margin-left: 15px;
                margin-right: 15px;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <div class="nav-container">

            <a href="/" class="logo">
                Campus Events
            </a>

            <div class="nav-links">
                <a href="/">Home</a>
                <a href="/about">About</a>
                <a href="/contact">Contact</a>
            </div>

        </div>
    </nav>

    <main class="content">

        <h1>Welcome to Campus Events</h1>

        <p>Find out what is happening on campus.</p>

    </main>

</body>
</html>
