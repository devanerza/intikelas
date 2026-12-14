@extends('layouts.app')

@section('title', 'Ubah Pengguna')

@section('content')
    <header class="flex flex-col gap-1">
        <h1 class="font-headline text-headline-lg text-light-on-surface">Ubah Pengguna</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">{{ $user->name }}</p>
    </header>

    <div class="mt-6 max-w-2xl">
        @include('users.form', ['action' => route('users.update', $user), 'method' => 'PUT', 'user' => $user, 'role' => $role])
    </div>
@endsection
