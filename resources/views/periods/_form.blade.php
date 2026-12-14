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

@php $period = $period ?? null; @endphp

<form method="POST" action="{{ $action }}" class="ui-card flex max-w-2xl flex-col gap-5 p-6">
    @csrf
    @if ($method ?? null) @method($method) @endif

    <div class="grid gap-5 sm:grid-cols-2">
        <label class="flex flex-col gap-1.5" for="academic_year">
            <span class="ui-label text-light-on-surface">Tahun ajaran</span>
            <input class="ui-input tabular-nums" id="academic_year" name="academic_year" type="text" maxlength="9" required value="{{ old('academic_year', $period->academic_year ?? '') }}" placeholder="2026/2027">
        </label>

        <label class="flex flex-col gap-1.5" for="term">
            <span class="ui-label text-light-on-surface">Semester</span>
            <select class="ui-input" id="term" name="term" required>
                @foreach (['ganjil' => 'Ganjil', 'genap' => 'Genap'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('term', $period->term ?? 'ganjil') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <label class="flex flex-col gap-1.5" for="starts_on">
            <span class="ui-label text-light-on-surface">Tanggal mulai</span>
            <input class="ui-input tabular-nums" id="starts_on" name="starts_on" type="date" required value="{{ old('starts_on', $period && $period->starts_on ? $period->starts_on->format('Y-m-d') : '') }}">
        </label>

        <label class="flex flex-col gap-1.5" for="ends_on">
            <span class="ui-label text-light-on-surface">Tanggal selesai</span>
            <input class="ui-input tabular-nums" id="ends_on" name="ends_on" type="date" required value="{{ old('ends_on', $period && $period->ends_on ? $period->ends_on->format('Y-m-d') : '') }}">
        </label>
    </div>

    <label class="flex items-center gap-2" for="is_active">
        <input type="hidden" name="is_active" value="0">
        <input id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', $period?->is_active ?? false))>
        <span class="ui-label text-light-on-surface">Jadikan periode aktif</span>
    </label>

    <div class="flex items-center gap-3 border-t border-light-outline-variant pt-5">
        <button type="submit" class="ui-btn-primary">Simpan</button>
        <a href="{{ route('periods.index') }}" class="ui-btn-secondary">Batal</a>
    </div>
</form>
