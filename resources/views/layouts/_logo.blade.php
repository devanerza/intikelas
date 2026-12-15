@php
    $compact = $compact ?? false;
    $class = $class ?? '';
@endphp

<span class="inline-flex items-center gap-1.5 {{ $class }}" role="img" aria-label="IntiKelas">
    <svg class="size-9 shrink-0" viewBox="0 0 64 64" fill="none" aria-hidden="true">
        <path d="M8 34.5C16.8 32.5 25.4 35.5 32 42.5C38.6 35.5 47.2 32.5 56 34.5V49.5C46.9 47.5 38.3 50.5 32 57.5C25.7 50.5 17.1 47.5 8 49.5V34.5Z" fill="var(--color-on-pastel-green)"/>
        <path d="M10 31V21.5C10 19.8 10.8 18.2 12.2 17.3L28.2 8.1C30.5 6.8 33.5 6.8 35.8 8.1L51.8 17.3C53.2 18.2 54 19.8 54 21.5V31" stroke="var(--color-light-primary)" stroke-width="8" stroke-linecap="round" stroke-linejoin="round"/>
        <circle cx="32" cy="31" r="7" fill="var(--color-light-primary)"/>
    </svg>
    @unless ($compact)
        <span class="font-display text-title-md font-extrabold tracking-tight text-light-primary">Int<span class="relative inline-block">i<span class="absolute left-1/2 rounded-full bg-on-pastel-green" style="top: 0.06em; width: 0.22em; height: 0.22em; translate: -50% 0;"></span></span>Kelas</span>
    @endunless
</span>
