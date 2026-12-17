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

<form method="POST" action="{{ $action }}" class="ui-card flex max-w-2xl flex-col gap-5 p-6">
    @csrf
    @if ($method ?? null) @method($method) @endif

    <label class="flex flex-col gap-1.5" for="title">
        <span class="ui-label text-light-on-surface">Judul</span>
        <input class="ui-input" id="title" name="title" type="text" maxlength="150" required value="{{ old('title', $event->title ?? '') }}">
    </label>

    <label class="flex flex-col gap-1.5" for="type">
        <span class="ui-label text-light-on-surface">Jenis</span>
        <select class="ui-input" id="type" name="type" required @disabled(! auth()->user()->hasRole('admin'))>
            @foreach (['akademik' => 'Akademik', 'perkuliahan' => 'Perkuliahan', 'uts' => 'UTS', 'uas' => 'UAS', 'pengumuman' => 'Pengumuman'] as $value => $label)
                <option value="{{ $value }}" @selected(old('type', $event->type ?? 'akademik') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @if (! auth()->user()->hasRole('admin'))
            <input name="type" type="hidden" value="perkuliahan">
            <span class="font-body text-body-sm text-light-on-surface-variant">Dosen hanya dapat membuat kegiatan perkuliahan.</span>
        @endif
    </label>

    @php
        $canPickClass = auth()->user()->hasRole('admin') || (! $event && auth()->user()->hasRole('dosen'));
    @endphp
    <label class="flex flex-col gap-1.5" for="course_class_id">
        <span class="ui-label text-light-on-surface">Kelas</span>
        <select class="ui-input" id="course_class_id" name="course_class_id" @disabled(! $canPickClass)>
            @if (auth()->user()->hasRole('admin'))
                <option value="">Semua pengguna</option>
            @endif
            @foreach ($classes as $class)
                <option value="{{ $class->id }}" @selected((string) old('course_class_id', $event->course_class_id ?? ($classes->first()->id ?? '')) === (string) $class->id)>{{ $class->course->code }} · Kelas {{ $class->name }}</option>
            @endforeach
        </select>
        @if (! $canPickClass)
            <input name="course_class_id" type="hidden" value="{{ $event->course_class_id ?? ($classes->first()->id ?? '') }}">
        @endif
    </label>

    <div class="grid gap-5 sm:grid-cols-2">
        <label class="flex flex-col gap-1.5" for="starts_at">
            <span class="ui-label text-light-on-surface">Mulai</span>
            <input class="ui-input tabular-nums" id="starts_at" name="starts_at" type="datetime-local" required value="{{ old('starts_at', isset($event) && $event->starts_at ? $event->starts_at->format('Y-m-d\TH:i') : '') }}">
        </label>
        <label class="flex flex-col gap-1.5" for="ends_at">
            <span class="ui-label text-light-on-surface">Selesai (opsional)</span>
            <input class="ui-input tabular-nums" id="ends_at" name="ends_at" type="datetime-local" value="{{ old('ends_at', isset($event) && $event->ends_at ? $event->ends_at->format('Y-m-d\TH:i') : '') }}">
        </label>
    </div>

    <label class="flex flex-col gap-1.5" for="description">
        <span class="ui-label text-light-on-surface">Keterangan (opsional)</span>
        <textarea class="ui-input" id="description" name="description" rows="3">{{ old('description', $event->description ?? '') }}</textarea>
    </label>

    <div class="flex items-center gap-3 border-t border-light-outline-variant pt-5">
        <button type="submit" class="ui-btn-primary">Simpan</button>
        <a href="{{ route('calendar.index') }}" class="ui-btn-secondary">Batal</a>
    </div>
</form>
