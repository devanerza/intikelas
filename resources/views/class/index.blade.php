@extends('layouts.app')

@section('title', 'Kelas & Peserta')

@section('content')
    <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-col gap-1">
            <h1 class="font-headline text-headline-lg text-light-on-surface">Kelas &amp; Peserta<span class="sr-only">Kelas Saya</span></h1>
            <p class="font-body text-body-md text-light-on-surface-variant">Daftar kelas yang dapat Anda lihat pada periode akademik berjalan.</p>
        </div>
        @can('create', App\Models\CourseClass::class)
            <a href="{{ route('classes.create') }}" class="ui-btn-primary self-start"><span class="material-symbols-outlined text-title-md" aria-hidden="true">add_box</span>Buat Kelas Baru</a>
        @endcan
    </header>

    @if (session('status'))
        <p class="ui-status mt-6" role="status">{{ session('status') }}</p>
    @endif

    @if ($classes->isEmpty())
        <div class="ui-card mt-8 flex flex-col items-start gap-3 p-6">
            <p class="font-body text-body-md text-light-on-surface-variant">Belum ada kelas yang ditampilkan.</p>
            @can('create', App\Models\CourseClass::class)
                <a href="{{ route('classes.create') }}" class="ui-btn-primary">Buat kelas pertama</a>
            @endcan
        </div>
    @else
        <section class="ui-card mt-8 overflow-hidden" aria-label="Daftar kelas">
            <table class="ui-table">
                <thead>
                    <tr>
                        <th class="ui-th">Kelas</th>
                        <th class="ui-th">Dosen Pengampu</th>
                        <th class="ui-th">Periode</th>
                        <th class="ui-th text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @foreach ($classes as $class)
                        <tr class="transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-low">
                            <td class="ui-td">
                                <p class="font-title text-title-md text-light-on-surface">{{ $class->course->code }} · {{ $class->course->name }}</p>
                                <p class="font-body text-body-sm text-light-on-surface-variant">Kelas {{ $class->name }}</p>
                            </td>
                            <td class="ui-td">{{ $class->lecturer->name }}</td>
                            <td class="ui-td tabular-nums">{{ $class->period->academic_year }} {{ ucfirst($class->period->term) }}</td>
                            <td class="ui-td text-right">
                                <a class="font-label text-label-md text-light-primary hover:underline" href="{{ route('dosen.classes.show', $class) }}">Detail</a>
                                <a class="ml-3 font-label text-label-md text-light-primary hover:underline" href="{{ route('attendance.index', $class) }}">Presensi</a>
                                @can('update', $class)
                                    <a class="ml-3 font-label text-label-md text-light-primary hover:underline" href="{{ route('classes.edit', $class) }}">Ubah</a>
                                @endcan
                                @can('delete', $class)
                                    <form class="ml-3 inline" method="POST" action="{{ route('classes.destroy', $class) }}" onsubmit="return confirm('Hapus kelas ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="font-label text-label-md text-on-pastel-red hover:underline">Hapus</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>
    @endif
@endsection
