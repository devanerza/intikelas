<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') · IntiKelas</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,400,0,0&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-light-background font-body text-light-on-surface">
    @include('layouts._mobile-header')

    <div class="lg:pl-64">
        @include('layouts._sidebar')

        <main id="main" class="mx-auto w-full max-w-6xl px-4 py-6 pt-20 lg:px-8 lg:py-8 lg:pt-8">
            @yield('content')
        </main>
    </div>

    @include('layouts._mobile-drawer')
</body>
</html>
