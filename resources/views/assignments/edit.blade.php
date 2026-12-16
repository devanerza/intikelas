@extends('layouts.app')

@section('title', 'Ubah Tugas')

@section('content')
    <header class="flex flex-col gap-1">
        <span class="ui-badge ui-badge-blue w-fit">{{ $class->course->code }} · Kelas {{ $class->name }}</span>
        <h1 class="font-headline text-headline-lg text-light-on-surface">Ubah Tugas</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">{{ $assignment->title }}</p>
    </header>

    <div class="mt-6">
        @include('assignments.form', ['class' => $class, 'assignment' => $assignment])
    </div>
@endsection
