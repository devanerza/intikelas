@extends('layouts.app')

@section('title', 'Ubah Kegiatan')

@section('content')
    <header class="flex flex-col gap-1">
        <h1 class="font-headline text-headline-lg text-light-on-surface">Ubah Kegiatan</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">{{ $event->title }}</p>
    </header>

    <div class="mt-6">
        @include('calendar.form', ['action' => route('calendar.update', $event), 'method' => 'PUT', 'event' => $event])
    </div>
@endsection
