@props([
    'title' => 'Default',
])

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title }}</title>
    <link rel="stylesheet" href="normalize.css">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            color-scheme: light dark;
        }

        body {
            color: light-dark(#af1e1e, #bb4444);
            padding: 0;
            margin: 0
        }

        .card {
            background-color: #e9e9e9;
        }

        .w-44 {
            width: 400px;
        }
    </style>
</head>

<body>
    <header class="p-4 text-center">
        <nav>
            <a href="/">Home</a>
            <a href="/about">About</a>
            <a href="/ideas">Ideas</a>
        </nav>
    </header>

    <main class="p-4">
        {{ $slot }}
    </main>
</body>

</html>
