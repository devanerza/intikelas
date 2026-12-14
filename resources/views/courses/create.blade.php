@extends('layouts.app')

@section('title', 'Tambah Mata Kuliah')

@section('content')
    <header class="flex flex-col gap-1">
        <h1 class="font-headline text-headline-lg text-light-on-surface">Tambah Mata Kuliah</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">Kode mata kuliah harus unik.</p>
    </header>

    <div class="mt-6">
        @include('courses._form', ['action' => route('courses.store'), 'method' => null, 'course' => null])
    </div>
@endsection
