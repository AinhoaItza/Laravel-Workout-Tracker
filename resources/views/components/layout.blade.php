<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <link href="{{ asset('css/style.css') }}" type="text/css" rel="stylesheet" />
</head>

<body>
    <nav>
        <ul>
            <li><a href="/workouts">Home</a></li>
            <li><a href="/workouts/about">About</a></li>
            <li><a href="/workouts/create">Add New Workout</a></li>
        </ul>
    </nav>

    <main>
        {{ $slot }}
    </main>
    <footer class="footer">
        &copy; Ainhoa Itza Casero 2025
    </footer>
</body>

</html>
