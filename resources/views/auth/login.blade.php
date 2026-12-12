<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk · IntiKelas</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,400,0,0&display=block" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="flex min-h-screen items-center justify-center bg-light-background p-6 font-body text-light-on-surface">
    <main class="w-full max-w-md ui-card rounded-lg p-8">
        <header class="flex flex-col gap-4">
            @include('layouts._logo', ['class' => 'w-fit'])
            <div class="flex flex-col gap-1">
                <h1 class="font-headline text-headline-md text-light-on-surface">Masuk ke IntiKelas</h1>
                <p class="font-body text-body-md text-light-on-surface-variant">Portal perkuliahan terpusat untuk Admin, Dosen, dan Mahasiswa.</p>
            </div>
        </header>

        @if ($errors->any())
            <div class="ui-alert mt-6" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        @if (session('status'))
            <div class="ui-status mt-6 border-pastel-green bg-pastel-green text-on-pastel-green" role="status">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="mt-6 flex flex-col gap-4">
            @csrf

            <label class="flex flex-col gap-1.5" for="email">
                <span class="font-label text-label-md text-light-on-surface">Email Institusi</span>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="nama@kampus.ac.id" class="ui-input">
            </label>

            <label class="flex flex-col gap-1.5" for="password">
                <span class="font-label text-label-md text-light-on-surface">Password</span>
                <input id="password" name="password" type="password" required autocomplete="current-password" placeholder="Masukkan password Anda" class="ui-input">
            </label>

            <button type="submit" class="ui-btn-primary mt-2 w-full">Masuk</button>
        </form>

        <p class="mt-6 border-t border-light-outline-variant pt-4 font-body text-body-sm text-light-on-surface-variant">
            Akun dibuat oleh Admin akademik. Lupa password atau akun terkunci? Hubungi bagian Admin untuk reset password sementara.
        </p>
    </main>
</body>
</html>
