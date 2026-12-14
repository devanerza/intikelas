@extends('layouts.app')

@section('title', 'Ubah Kelas '.$class->name)

@section('content')
    <header class="flex flex-col gap-1">
        <h1 class="font-headline text-headline-lg text-light-on-surface">Ubah Kelas</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">{{ $class->course->code }} · {{ $class->course->name }}</p>
    </header>

    @include('class._form', [
        'action' => route('classes.update', $class),
        'method' => 'PUT',
        'class' => $class,
        'courses' => $courses,
        'periods' => $periods,
        'lecturers' => $lecturers,
        'students' => $students,
        'selectedStudents' => $selectedStudents,
    ])
@endsection
