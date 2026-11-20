<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f7f6f1">
    <title>@yield('title', 'Nexora') · Nexora</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">
    @vite('resources/js/app.js')
</head>
<body class="@yield('body-class', 'min-h-screen')">
    @include('partials.header')

    <main class="mx-auto min-h-[65vh] max-w-7xl px-5 py-8 sm:py-10">
        @yield('content')
    </main>

    @include('partials.footer')
</body>
</html>
