@extends('layouts.app')

@section('title', 'Tambah Pengguna')

@section('content')
    <header class="flex flex-col gap-1">
        <h1 class="font-headline text-headline-lg text-light-on-surface">Tambah Pengguna</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">Pengguna akan diminta mengatur kata sandi saat login pertama.</p>
    </header>

    <div class="mt-6 max-w-2xl">
        @include('users.form', ['action' => route('users.store'), 'method' => null, 'user' => null, 'role' => 'dosen'])
    </div>
@endsection
