<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ganti Password · IntiKelas</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,400,0,0&display=block" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="flex min-h-screen items-center justify-center bg-light-background p-6 font-body text-light-on-surface">
    <main class="w-full max-w-md ui-card rounded-lg p-8">
        <header class="flex flex-col gap-3">
            <div class="flex items-center justify-between">
                <div class="flex size-10 items-center justify-center rounded-md bg-pastel-yellow text-on-pastel-yellow">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">key</span>
                </div>
                @if (auth()->user()->must_change_password)
                    <span class="ui-badge ui-badge-yellow px-2.5 py-1">Wajib Diperbarui</span>
                @endif
            </div>
            <div class="flex flex-col gap-1">
                <h1 class="font-headline text-headline-md text-light-on-surface">Ganti Password Sementara</h1>
                <p class="font-body text-body-md text-light-on-surface-variant">Demi keamanan akun, Anda wajib mengganti password sementara sebelum mengakses Dashboard.</p>
            </div>
        </header>

        @if ($errors->any())
            <div class="ui-alert mt-6" role="alert">
                <p class="font-semibold">Periksa kembali isian berikut.</p>
                <ul class="mt-2 list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('status'))
            <div class="ui-status mt-6" role="status">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('user-password.update') }}" class="mt-6 flex flex-col gap-4">
            @csrf
            @method('PUT')

            <label class="flex flex-col gap-1.5" for="current_password">
                <span class="font-label text-label-md text-light-on-surface">Password Saat Ini</span>
                <input id="current_password" name="current_password" type="password" required autocomplete="current-password" placeholder="Masukkan password sementara" class="ui-input">
            </label>

            <label class="flex flex-col gap-1.5" for="password">
                <span class="font-label text-label-md text-light-on-surface">Password Baru</span>
                <input id="password" name="password" type="password" required autocomplete="new-password" placeholder="Minimal 8 karakter" class="ui-input">
                <span class="font-body text-body-sm text-light-on-surface-variant">Gunakan kombinasi huruf dan angka yang mudah Anda ingat.</span>
            </label>

            <label class="flex flex-col gap-1.5" for="password_confirmation">
                <span class="font-label text-label-md text-light-on-surface">Konfirmasi Password Baru</span>
                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" placeholder="Ulangi password baru" class="ui-input">
            </label>

            <button type="submit" class="ui-btn-primary mt-2 w-full">Simpan Password Baru</button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="mt-3">
            @csrf
            <button type="submit" class="ui-btn-secondary w-full">Keluar</button>
        </form>
    </main>
</body>
</html>
