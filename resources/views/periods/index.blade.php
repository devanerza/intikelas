@extends('layouts.app')

@section('title', 'Periode Akademik')

@section('content')
    <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-col gap-1">
            <h1 class="font-headline text-headline-lg text-light-on-surface">Periode Akademik</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">Kelola tahun ajaran dan semester. Hanya satu periode yang dapat aktif.</p>
        </div>
        <a href="{{ route('periods.create') }}" class="ui-btn-primary self-start"><span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>Tambah Periode</a>
    </header>

    @if (session('status'))
        <p class="ui-status mt-6" role="status">{{ session('status') }}</p>
    @endif

    @if ($errors->any())
        <div class="ui-alert mt-6" role="alert">
            <p class="font-semibold">Periksa kembali isian berikut.</p>
            <ul class="mt-2 list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($periods->isEmpty())
        <div class="ui-card mt-8 flex flex-col items-start gap-3 p-6">
            <p class="font-body text-body-md text-light-on-surface-variant">Belum ada periode akademik. Tambahkan periode pertama sebelum membuat kelas.</p>
            <a href="{{ route('periods.create') }}" class="ui-btn-primary">Tambah periode pertama</a>
        </div>
    @else
        <section class="ui-card mt-8 overflow-hidden" aria-label="Daftar periode akademik">
            <div class="overflow-x-auto">
                <table class="ui-table">
                    <thead>
                        <tr>
                            <th class="ui-th">Tahun Ajaran</th>
                            <th class="ui-th">Semester</th>
                            <th class="ui-th">Mulai</th>
                            <th class="ui-th">Selesai</th>
                            <th class="ui-th">Status</th>
                            <th class="ui-th text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @foreach ($periods as $period)
                            <tr class="transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-low">
                                <td class="ui-td font-label text-label-md tabular-nums text-light-on-surface">{{ $period->academic_year }}</td>
                                <td class="ui-td capitalize">{{ $period->term }}</td>
                                <td class="ui-td tabular-nums">{{ $period->starts_on->translatedFormat('d M Y') }}</td>
                                <td class="ui-td tabular-nums">{{ $period->ends_on->translatedFormat('d M Y') }}</td>
                                <td class="ui-td">
                                    <span class="ui-badge {{ $period->is_active ? 'ui-badge-green' : 'ui-badge-neutral' }}">{{ $period->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                </td>
                                <td class="ui-td text-right">
                                    <a class="font-label text-label-md text-light-primary hover:underline" href="{{ route('periods.edit', $period) }}">Ubah</a>
                                    @unless ($period->is_active)
                                        <form class="ml-3 inline" method="POST" action="{{ route('periods.activate', $period) }}">
                                            @csrf
                                            <button type="submit" class="font-label text-label-md text-light-primary hover:underline">Aktifkan</button>
                                        </form>
                                        <form class="ml-3 inline" method="POST" action="{{ route('periods.destroy', $period) }}" onsubmit="return confirm('Hapus periode ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="font-label text-label-md text-on-pastel-red hover:underline" @disabled($period->classes_count > 0)>Hapus</button>
                                        </form>
                                    @endunless
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif
@endsection
