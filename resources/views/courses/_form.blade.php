@if ($errors->any())
    <div class="ui-alert mb-6" role="alert">
        <p class="font-semibold">Periksa kembali isian berikut.</p>
        <ul class="mt-2 list-inside list-disc">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@php $course = $course ?? null; @endphp

<form method="POST" action="{{ $action }}" class="ui-card flex max-w-2xl flex-col gap-5 p-6">
    @csrf
    @if ($method ?? null) @method($method) @endif

    <label class="flex flex-col gap-1.5" for="code">
        <span class="ui-label text-light-on-surface">Kode</span>
        <input class="ui-input" id="code" name="code" type="text" maxlength="20" required value="{{ old('code', $course->code ?? '') }}" placeholder="IF101">
    </label>

    <label class="flex flex-col gap-1.5" for="name">
        <span class="ui-label text-light-on-surface">Nama mata kuliah</span>
        <input class="ui-input" id="name" name="name" type="text" maxlength="150" required value="{{ old('name', $course->name ?? '') }}" placeholder="Dasar Pemrograman">
    </label>

    <div class="flex items-center gap-3 border-t border-light-outline-variant pt-5">
        <button type="submit" class="ui-btn-primary">Simpan</button>
        <a href="{{ route('courses.index') }}" class="ui-btn-secondary">Batal</a>
    </div>
</form>
