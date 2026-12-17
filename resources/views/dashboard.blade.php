@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    @php
        $stats = match ($role) {
            'admin' => [
                ['label' => 'Total Dosen Aktif', 'value' => $data['dosen'], 'icon' => 'co_present', 'tone' => 'bg-pastel-blue text-on-pastel-blue'],
                ['label' => 'Total Mahasiswa Aktif', 'value' => $data['mahasiswa'], 'icon' => 'groups', 'tone' => 'bg-pastel-green text-on-pastel-green'],
                ['label' => 'Kelas Periode Aktif', 'value' => $data['kelas'], 'icon' => 'class', 'tone' => 'bg-pastel-yellow text-on-pastel-yellow'],
            ],
            'dosen' => [
                ['label' => 'Kelas Diampu', 'value' => $data['kelas'], 'icon' => 'menu_book', 'tone' => 'bg-pastel-blue text-on-pastel-blue'],
                ['label' => 'Sesi Presensi Open', 'value' => $data['sesiOpen'], 'icon' => 'fact_check', 'tone' => 'bg-pastel-green text-on-pastel-green'],
                ['label' => 'Submission Belum Dinilai', 'value' => $data['belumDinilai'], 'icon' => 'grading', 'tone' => 'bg-pastel-yellow text-on-pastel-yellow'],
            ],
            default => [
                ['label' => 'Kelas Diikuti', 'value' => $data['kelas'], 'icon' => 'menu_book', 'tone' => 'bg-pastel-blue text-on-pastel-blue'],
                ['label' => 'Presensi Sedang Open', 'value' => $data['presensiOpen'], 'icon' => 'how_to_reg', 'tone' => 'bg-pastel-green text-on-pastel-green'],
                ['label' => 'Tugas Mendekati Tenggat', 'value' => $data['tugasDekat'], 'icon' => 'assignment_late', 'tone' => 'bg-pastel-red text-on-pastel-red'],
            ],
        };
    @endphp

    <header class="flex flex-col gap-1">
        <h1 class="font-headline text-headline-lg text-light-on-surface">Dashboard</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">
            Ringkasan aktivitas dan pintasan utama
            @if ($data['periode'] ?? null)
                pada periode aktif {{ $data['periode']->academic_year }} {{ ucfirst($data['periode']->term) }}.
            @else
                pada periode akademik berjalan.
            @endif
        </p>
    </header>

    @if ($role === 'admin')
        <p class="sr-only">{{ $data['dosen'] }} dosen, {{ $data['mahasiswa'] }} mahasiswa, {{ $data['kelas'] }} kelas</p>
    @elseif ($role === 'dosen')
        <p class="sr-only">{{ $data['kelas'] }} kelas diampu</p>
    @else
        <p class="sr-only">{{ $data['kelas'] }} kelas diikuti</p>
        <p class="sr-only">{{ $data['tugasDekat'] }} tugas dalam tujuh hari ke depan</p>
    @endif

    <section aria-label="Ringkasan" class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-3">
        @foreach ($stats as $stat)
            <article class="ui-card flex items-center justify-between gap-4 p-6">
                <div class="flex flex-col gap-1">
                    <span class="ui-label">{{ $stat['label'] }}</span>
                    <span class="font-display text-display-lg-mobile tabular-nums text-light-on-surface sm:text-display-lg">{{ $stat['value'] }}</span>
                </div>
                <div class="flex size-12 shrink-0 items-center justify-center rounded-md {{ $stat['tone'] }}">
                    <span class="material-symbols-outlined text-headline-md" aria-hidden="true">{{ $stat['icon'] }}</span>
                </div>
            </article>
        @endforeach
    </section>

    @if (($data['openSession'] ?? null) || ($data['pendingAssignment'] ?? null) || ($data['nextAssignment'] ?? null))
        <section class="mt-6 grid grid-cols-1 gap-6 md:grid-cols-2" aria-label="Status terkini">
            @if ($data['openSession'] ?? null)
                <article class="ui-card flex flex-col gap-3 p-6">
                    <div class="flex items-center justify-between gap-3">
                        <h2 class="font-title text-title-lg text-light-on-surface">{{ $role === 'dosen' ? 'Sesi Presensi Sedang Open' : 'Presensi Aktif Sekarang' }}</h2>
                        <span class="ui-badge ui-badge-green">Open</span>
                    </div>
                    <p class="font-body text-body-md text-light-on-surface-variant">
                        {{ $data['openSession']->courseClass->course->code }} · {{ $data['openSession']->courseClass->course->name }}
                        (Kelas {{ $data['openSession']->courseClass->name }}) — {{ $data['openSession']->title }}
                    </p>
                    <a href="{{ route('attendance.index', $data['openSession']->courseClass) }}" class="ui-btn-secondary self-start">{{ $role === 'dosen' ? 'Kelola & Tutup Sesi' : 'Isi Presensi Hadir' }}</a>
                </article>
            @endif

            @if ($role === 'dosen' && ($data['pendingAssignment'] ?? null))
                <article class="ui-card flex flex-col gap-3 p-6">
                    <div class="flex items-center justify-between gap-3">
                        <h2 class="font-title text-title-lg text-light-on-surface">Menunggu Penilaian</h2>
                        <span class="ui-badge ui-badge-yellow">{{ $data['belumDinilai'] }} berkas</span>
                    </div>
                    <p class="font-body text-body-md text-light-on-surface-variant">{{ $data['pendingAssignment']->title }} — {{ $data['pendingAssignment']->courseClass->course->code }} Kelas {{ $data['pendingAssignment']->courseClass->name }}</p>
                    <a href="{{ route('submissions.results', $data['pendingAssignment']) }}" class="ui-btn-primary self-start">Nilai Submission</a>
                </article>
            @endif

            @if ($role !== 'dosen' && ($data['nextAssignment'] ?? null))
                <article class="ui-card flex flex-col gap-3 p-6">
                    <div class="flex items-center justify-between gap-3">
                        <h2 class="font-title text-title-lg text-light-on-surface">Tenggat Terdekat</h2>
                        <span class="ui-badge ui-badge-red tabular-nums">{{ $data['nextAssignment']->due_at->translatedFormat('d M Y, H:i') }}</span>
                    </div>
                    <p class="font-body text-body-md text-light-on-surface-variant">{{ $data['nextAssignment']->title }} — {{ $data['nextAssignment']->courseClass->course->code }} {{ $data['nextAssignment']->courseClass->course->name }}</p>
                    <a href="{{ route('assignments.index', $data['nextAssignment']->courseClass) }}" class="ui-btn-secondary self-start">Buka Tugas</a>
                </article>
            @endif
        </section>
    @endif

    <section class="ui-card mt-8 flex flex-col gap-4 p-6" aria-labelledby="shortcut-heading">
        <h2 class="font-title text-title-lg text-light-on-surface" id="shortcut-heading">Pintasan Cepat {{ ucfirst($role) }}</h2>
        <div class="flex flex-wrap gap-3">
            @can('users.manage')
                <a href="{{ route('users.create') }}" class="ui-btn-primary"><span class="material-symbols-outlined text-title-md" aria-hidden="true">person_add</span>Buat Akun Pengguna</a>
                <a href="{{ route('classes.create') }}" class="ui-btn-secondary"><span class="material-symbols-outlined text-title-md" aria-hidden="true">add_box</span>Buat Kelas Baru</a>
            @else
                <a href="{{ route('classes.index') }}" class="ui-btn-primary"><span class="material-symbols-outlined text-title-md" aria-hidden="true">school</span>Kelas Saya</a>
                <a href="{{ route('calendar.index') }}" class="ui-btn-secondary"><span class="material-symbols-outlined text-title-md" aria-hidden="true">calendar_month</span>Kalender Akademik</a>
                <a href="{{ route('attendance.recap') }}" class="ui-btn-secondary"><span class="material-symbols-outlined text-title-md" aria-hidden="true">fact_check</span>Rekap Presensi</a>
            @endcan
        </div>
    </section>
@endsection
