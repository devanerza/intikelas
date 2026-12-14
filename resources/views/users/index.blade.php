@extends('layouts.app')

@section('title', 'Manajemen Pengguna')

@section('content')
    <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-col gap-1">
            <h1 class="font-headline text-headline-lg text-light-on-surface">Manajemen Pengguna</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">Kelola akun Dosen, Mahasiswa, dan Admin beserta status aktif akun.</p>
        </div>
        <a href="{{ route('users.create') }}" class="ui-btn-primary self-start"><span class="material-symbols-outlined text-title-md" aria-hidden="true">person_add</span>Tambah Pengguna</a>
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

    @if (session('new_account'))
        <div class="ui-card mt-6 border-pastel-yellow p-6" role="status">
            <p class="font-label text-label-md text-light-on-surface">Akun baru: {{ session('new_account.email') }}</p>
            <p class="mt-2 font-body text-body-md text-light-on-surface-variant">Kata sandi sementara:</p>
            <p class="mt-1 select-all font-display text-title-md tracking-wide text-light-on-surface">{{ session('new_account.password') }}</p>
            <p class="mt-2 font-body text-body-sm text-light-on-surface-variant">Serahkan kata sandi ini ke pengguna. Pengguna wajib menggantinya saat login pertama.</p>
        </div>
    @endif

    <form method="GET" action="{{ route('users.index') }}" class="ui-card mt-6 flex flex-wrap gap-3 p-4" role="search">
        <label class="min-w-56 flex-1">
            <span class="sr-only">Cari pengguna</span>
            <input class="ui-input" type="search" name="q" placeholder="Cari nama, email, atau NIM/NIDN..." value="{{ $q }}">
        </label>
        <label>
            <span class="sr-only">Filter role pengguna</span>
            <select class="ui-input" name="role">
                <option value="">Semua Role</option>
                @foreach (['dosen' => 'Dosen', 'mahasiswa' => 'Mahasiswa', 'admin' => 'Admin'] as $value => $label)
                    <option value="{{ $value }}" @selected($role === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <label>
            <span class="sr-only">Filter status akun</span>
            <select class="ui-input" name="status">
                <option value="">Semua Status</option>
                <option value="aktif" @selected($status === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected($status === 'nonaktif')>Nonaktif</option>
            </select>
        </label>
        <button type="submit" class="ui-btn-secondary">Cari</button>
    </form>

    @if ($users->isEmpty())
        <div class="ui-card mt-6 p-6">
            <p class="font-body text-body-md text-light-on-surface-variant">Tidak ada akun yang cocok. Ubah pencarian atau buat akun baru.</p>
        </div>
    @else
        <section class="ui-card mt-6 overflow-hidden" aria-label="Daftar pengguna">
            <div class="overflow-x-auto">
                <table class="ui-table">
                    <thead>
                        <tr>
                            <th class="ui-th">Nomor Induk</th>
                            <th class="ui-th">Semester</th>
                            <th class="ui-th">Nama &amp; Email</th>
                            <th class="ui-th">Role</th>
                            <th class="ui-th">Status</th>
                            <th class="ui-th text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @foreach ($users as $account)
                            @php
                                $accountRole = $account->getRoleNames()->first();
                                $roleTone = ['admin' => 'ui-badge-yellow', 'dosen' => 'ui-badge-blue', 'mahasiswa' => 'ui-badge-green'][$accountRole] ?? 'ui-badge-neutral';
                            @endphp
                            <tr class="transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-low">
                                <td class="ui-td tabular-nums">{{ $account->identity_number ?? '—' }}</td>
                                <td class="ui-td tabular-nums">{{ $account->semester ?? '—' }}</td>
                                <td class="ui-td">
                                    <p class="font-label text-label-md text-light-on-surface">{{ $account->name }}</p>
                                    <p class="font-body text-body-sm text-light-on-surface-variant">{{ $account->email }}</p>
                                </td>
                                <td class="ui-td"><span class="ui-badge {{ $roleTone }} capitalize">{{ $accountRole ?? '—' }}</span></td>
                                <td class="ui-td">
                                    <span class="ui-badge {{ $account->is_active ? 'ui-badge-green' : 'ui-badge-red' }}">{{ $account->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                </td>
                                <td class="ui-td text-right">
                                    <a class="font-label text-label-md text-light-primary hover:underline" href="{{ route('users.edit', $account) }}">Ubah</a>
                                    @if ($account->is_active)
                                        <form class="mt-2" method="POST" action="{{ route('users.deactivate', $account) }}">
                                            @csrf
                                            <button type="submit" class="font-label text-label-md text-on-pastel-red hover:underline">Nonaktifkan</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
        <div class="mt-6">{{ $users->links() }}</div>
    @endif
@endsection
