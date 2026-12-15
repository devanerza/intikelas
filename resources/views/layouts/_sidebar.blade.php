<aside class="fixed inset-y-0 left-0 z-40 hidden w-64 flex-col overflow-y-auto overscroll-contain border-r border-light-outline-variant bg-light-surface-container-lowest lg:flex" aria-label="Panel navigasi">
    @php
        $role = auth()->user()->getRoleNames()->first();
        $roleLabel = ['admin' => 'Admin Akademik', 'dosen' => 'Dosen', 'mahasiswa' => 'Mahasiswa'][$role] ?? 'Pengguna';
    @endphp

    <div class="flex flex-col gap-6 p-4">
        <div class="flex min-w-0 flex-col gap-0.5 px-2 py-1">
            @include('layouts._logo')
            <span class="truncate font-label text-label-sm text-light-on-surface-variant">
                {{ $activePeriod ? $activePeriod->academic_year.' · '.ucfirst($activePeriod->term) : 'Periode belum ditetapkan' }}
            </span>
        </div>

        <nav class="flex flex-col gap-5" aria-label="Menu utama">
            <div class="flex flex-col gap-1">
                <span class="px-3 font-label text-label-sm uppercase text-light-outline">Umum</span>
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 rounded-md px-3 py-2 font-label text-label-lg {{ request()->routeIs('dashboard') ? 'bg-pastel-blue text-on-pastel-blue' : 'text-light-on-surface-variant transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-low hover:text-light-on-surface' }}">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">dashboard</span>
                    Dashboard
                </a>
                <a href="{{ route('calendar.index') }}" class="flex items-center gap-3 rounded-md px-3 py-2 font-label text-label-lg {{ request()->routeIs('calendar.*') ? 'bg-pastel-blue text-on-pastel-blue' : 'text-light-on-surface-variant transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-low hover:text-light-on-surface' }}">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">calendar_month</span>
                    Kalender Akademik
                </a>
            </div>

            @can('classes.manage')
                <div class="flex flex-col gap-1">
                    <span class="px-3 font-label text-label-sm uppercase text-light-outline">Administrasi</span>
                    <a href="{{ route('periods.index') }}" class="flex items-center gap-3 rounded-md px-3 py-2 font-label text-label-lg {{ request()->routeIs('periods.*') ? 'bg-pastel-blue text-on-pastel-blue' : 'text-light-on-surface-variant transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-low hover:text-light-on-surface' }}">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">date_range</span>
                        Periode Akademik
                    </a>
                    <a href="{{ route('users.index') }}" class="flex items-center gap-3 rounded-md px-3 py-2 font-label text-label-lg {{ request()->routeIs('users.*') ? 'bg-pastel-blue text-on-pastel-blue' : 'text-light-on-surface-variant transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-low hover:text-light-on-surface' }}">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">group</span>
                        Pengguna
                    </a>
                    <a href="{{ route('courses.index') }}" class="flex items-center gap-3 rounded-md px-3 py-2 font-label text-label-lg {{ request()->routeIs('courses.*') ? 'bg-pastel-blue text-on-pastel-blue' : 'text-light-on-surface-variant transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-low hover:text-light-on-surface' }}">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">menu_book</span>
                        Mata Kuliah
                    </a>
                    <a href="{{ route('classes.index') }}" class="flex items-center gap-3 rounded-md px-3 py-2 font-label text-label-lg {{ request()->routeIs('classes.*') ? 'bg-pastel-blue text-on-pastel-blue' : 'text-light-on-surface-variant transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-low hover:text-light-on-surface' }}">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">school</span>
                        Kelas &amp; Peserta<span class="sr-only">Kelas Saya</span>
                    </a>
                </div>
            @endcan

            @can('attendance.view')
                <div class="flex flex-col gap-1">
                    <span class="px-3 font-label text-label-sm uppercase text-light-outline">Akademik</span>
                    <a href="{{ route('attendance.recap') }}" class="flex items-center gap-3 rounded-md px-3 py-2 font-label text-label-lg {{ request()->routeIs('attendance.recap') ? 'bg-pastel-blue text-on-pastel-blue' : 'text-light-on-surface-variant transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-low hover:text-light-on-surface' }}">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">fact_check</span>
                        Rekap Presensi
                    </a>
                    <a href="{{ route('history.index') }}" class="flex items-center gap-3 rounded-md px-3 py-2 font-label text-label-lg {{ request()->routeIs('history.*') ? 'bg-pastel-blue text-on-pastel-blue' : 'text-light-on-surface-variant transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-low hover:text-light-on-surface' }}">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">history_edu</span>
                        Riwayat Pengambilan
                    </a>
                </div>
            @endcan

            @if ($sidebarClasses->isNotEmpty())
                <div class="flex flex-col gap-1">
                    <span class="px-3 font-label text-label-sm uppercase text-light-outline">{{ $role === 'admin' ? 'Akses Cepat Kelas' : 'Detail Mata Kuliah' }}</span>
                    @foreach ($sidebarClasses as $sidebarClass)
                        <details class="group [&>summary]:list-none" @if ($sidebarClasses->count() === 1) open @endif>
                            <summary class="flex cursor-pointer items-center gap-2 rounded-md px-3 py-2 font-body text-body-md text-light-on-surface-variant transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-low hover:text-light-on-surface">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">menu_book</span>
                                <span class="min-w-0 flex-1 truncate">{{ $sidebarClass->course->code }} · Kelas {{ $sidebarClass->name }}</span>
                                <span class="material-symbols-outlined text-body-sm" aria-hidden="true">expand_more</span>
                            </summary>
                            <ul class="ml-6 flex flex-col gap-0.5 border-l border-light-outline-variant pl-2">
                                @if ($role !== 'mahasiswa')
                                    <li><a href="{{ route('dosen.classes.show', $sidebarClass) }}" class="block rounded-md px-2 py-1.5 font-body text-body-sm text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface">Peserta</a></li>
                                @endif
                                <li><a href="{{ route('attendance.index', $sidebarClass) }}" class="block rounded-md px-2 py-1.5 font-body text-body-sm text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface">Presensi</a></li>
                                <li><a href="{{ route('materials.index', $sidebarClass) }}" class="block rounded-md px-2 py-1.5 font-body text-body-sm text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface">Materi</a></li>
                                <li><a href="{{ route('assignments.index', $sidebarClass) }}" class="block rounded-md px-2 py-1.5 font-body text-body-sm text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface">{{ $role === 'dosen' ? 'Tugas' : 'Tugas & Nilai' }}</a></li>
                            </ul>
                        </details>
                    @endforeach
                </div>
            @endif
        </nav>
    </div>

    <div class="flex flex-col gap-2 border-t border-light-outline-variant p-4 pt-4">
        <div class="px-3 py-2">
            <span class="block font-label text-label-md text-light-on-surface">{{ auth()->user()->name }}</span>
            <span class="block font-body text-body-sm text-light-on-surface-variant">{{ $roleLabel }}</span>
        </div>
        <a href="{{ route('password.change') }}" class="flex items-center gap-3 rounded-md px-3 py-2 font-body text-body-sm text-light-on-surface-variant transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-low">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">lock_reset</span>
            Ganti Password
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="flex w-full items-center gap-3 rounded-md px-3 py-2 text-left font-body text-body-sm text-on-pastel-red transition-colors duration-state-change ease-state-change hover:bg-pastel-red">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
                Keluar
            </button>
        </form>
    </div>
</aside>
