@extends('layouts.app')

@section('title', 'Ubah Mata Kuliah')

@section('content')
    <header class="flex flex-col gap-1">
        <h1 class="font-headline text-headline-lg text-light-on-surface">Ubah Mata Kuliah</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">{{ $course->code }} · {{ $course->name }}</p>
    </header>

    <div class="mt-6">
        @include('courses._form', ['action' => route('courses.update', $course), 'method' => 'PUT', 'course' => $course])
    </div>
@endsection
