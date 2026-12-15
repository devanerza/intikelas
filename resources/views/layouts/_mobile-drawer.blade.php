<div id="mobile-drawer" class="fixed inset-0 z-50 hidden lg:hidden [&_aside]:!static [&_aside]:!flex [&_aside]:!h-full [&_aside]:!w-72 [&_aside]:!max-w-[85vw] [&_aside]:!border-r-0" role="dialog" aria-modal="true" aria-label="Menu navigasi">
    <div class="absolute inset-0 bg-black/40" data-drawer-close></div>
    <button type="button" class="absolute right-3 top-3 z-10 flex size-11 items-center justify-center rounded-md text-light-on-surface hover:bg-light-surface-container-low" data-drawer-close aria-label="Tutup menu">
        <span class="material-symbols-outlined text-2xl" aria-hidden="true">close</span>
    </button>
    @include('layouts._sidebar')
</div>
