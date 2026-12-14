@extends('layouts.app')

@section('title', 'Tambah Periode Akademik')

@section('content')
    <header class="flex flex-col gap-1">
        <h1 class="font-headline text-headline-lg text-light-on-surface">Tambah Periode Akademik</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">Satu tahun ajaran terdiri dari semester ganjil dan genap.</p>
    </header>

    <div class="mt-6">
        @include('periods._form', ['action' => route('periods.store'), 'method' => null, 'period' => null])
    </div>
@endsection
