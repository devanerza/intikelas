@extends('layouts.app')

@section('title', 'Ubah Periode Akademik')

@section('content')
    <header class="flex flex-col gap-1">
        <h1 class="font-headline text-headline-lg text-light-on-surface">Ubah Periode Akademik</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">{{ $period->academic_year }} · {{ ucfirst($period->term) }}</p>
    </header>

    <div class="mt-6">
        @include('periods._form', ['action' => route('periods.update', $period), 'method' => 'PUT', 'period' => $period])
    </div>
@endsection
