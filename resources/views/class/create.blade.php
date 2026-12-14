@extends('layouts.app')

@section('title', 'Buat Kelas Baru')

@section('content')
    <header class="flex flex-col gap-1">
        <h1 class="font-headline text-headline-lg text-light-on-surface">Buat Kelas Baru</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">Pilih mata kuliah, periode, dosen pengampu, dan mahasiswa peserta.</p>
    </header>

    @include('class._form', [
        'action' => route('classes.store'),
        'method' => null,
        'class' => null,
        'courses' => $courses,
        'periods' => $periods,
        'lecturers' => $lecturers,
        'students' => $students,
        'selectedStudents' => [],
    ])
@endsection
