@php
    $selectedStudents = is_array(old('students')) ? old('students') : ($selectedStudents ?? []);
@endphp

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

<form method="POST" action="{{ $action }}" class="ui-card mt-6 flex max-w-2xl flex-col gap-5 p-6">
    @csrf
    @if ($method ?? null) @method($method) @endif

    <label class="flex flex-col gap-1.5" for="course_id">
        <span class="ui-label text-light-on-surface">Mata kuliah</span>
        <select class="ui-input" id="course_id" name="course_id" required>
            @foreach ($courses as $course)
                <option value="{{ $course->id }}" @selected(old('course_id', $class->course_id ?? '') == $course->id)>{{ $course->code }} · {{ $course->name }}</option>
            @endforeach
        </select>
    </label>

    <label class="flex flex-col gap-1.5" for="academic_period_id">
        <span class="ui-label text-light-on-surface">Periode</span>
        <select class="ui-input" id="academic_period_id" name="academic_period_id" required>
            @foreach ($periods as $period)
                <option value="{{ $period->id }}" @selected(old('academic_period_id', $class->academic_period_id ?? '') == $period->id)>{{ $period->academic_year }} {{ ucfirst($period->term) }}</option>
            @endforeach
        </select>
    </label>

    <label class="flex flex-col gap-1.5" for="lecturer_id">
        <span class="ui-label text-light-on-surface">Dosen pengampu</span>
        <select class="ui-input" id="lecturer_id" name="lecturer_id" required>
            @foreach ($lecturers as $lecturer)
                <option value="{{ $lecturer->id }}" @selected(old('lecturer_id', $class->lecturer_id ?? '') == $lecturer->id)>{{ $lecturer->name }}</option>
            @endforeach
        </select>
    </label>

    <label class="flex flex-col gap-1.5" for="students">
        <span class="ui-label text-light-on-surface">Mahasiswa peserta <span class="font-body text-body-sm text-light-on-surface-variant">(opsional, pilih banyak dengan Ctrl/Shift)</span></span>
        <select class="ui-input min-h-32" id="students" name="students[]" multiple size="6">
            @foreach ($students as $student)
                <option value="{{ $student->id }}" @selected(in_array($student->id, $selectedStudents))>
                    {{ $student->identity_number ?? '—' }} · {{ $student->name }} · Semester {{ $student->semester ?? '—' }}
                </option>
            @endforeach
        </select>
        @if ($students->isEmpty())
            <span class="font-body text-body-sm text-light-on-surface-variant">Belum ada mahasiswa. Tambahkan mahasiswa terlebih dahulu.</span>
        @endif
    </label>

    <label class="flex flex-col gap-1.5" for="name">
        <span class="ui-label text-light-on-surface">Nama kelas</span>
        <input class="ui-input" id="name" name="name" type="text" maxlength="50" required value="{{ old('name', $class->name ?? '') }}">
    </label>

    <div class="flex items-center gap-3 border-t border-light-outline-variant pt-5">
        <button type="submit" class="ui-btn-primary">Simpan</button>
        <a href="{{ route('classes.index') }}" class="ui-btn-secondary">Batal</a>
    </div>
</form>
