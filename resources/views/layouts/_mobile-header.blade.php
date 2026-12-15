<header class="fixed inset-x-0 top-0 z-30 flex h-16 items-center justify-between gap-3 border-b border-light-outline-variant bg-light-surface-container-lowest px-4 lg:hidden">
    <div class="flex min-w-0 items-center">
        @include('layouts._logo')
    </div>
    <div class="flex items-center gap-2">
        @if ($activePeriod ?? null)
            <span class="hidden whitespace-nowrap rounded-full bg-pastel-green px-2.5 py-1 font-label text-label-sm text-on-pastel-green sm:inline-flex">{{ $activePeriod->academic_year }} {{ ucfirst($activePeriod->term) }}</span>
        @endif
        <button type="button" id="menu-btn" class="flex size-11 items-center justify-center rounded-md text-light-on-surface transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-low" aria-label="Buka menu" aria-controls="mobile-drawer" aria-expanded="false">
            <span class="material-symbols-outlined text-2xl" aria-hidden="true">menu</span>
        </button>
    </div>
</header>
