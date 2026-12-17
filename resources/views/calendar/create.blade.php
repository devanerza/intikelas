@extends('layouts.app')

@section('title', 'Tambah Kegiatan')

@section('content')
    <header class="flex flex-col gap-1">
        <h1 class="font-headline text-headline-lg text-light-on-surface">Tambah Kegiatan</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">Kegiatan tanpa kelas tampil untuk semua pengguna.</p>
    </header>

    <div class="mt-6">
        @include('calendar.form', ['action' => route('calendar.store'), 'method' => null, 'event' => null])
    </div>
@endsection
