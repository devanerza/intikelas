@php
    $isEdit = isset($assignment);
    $action = $isEdit ? route('assignments.update', $assignment) : route('assignments.store', $class);
@endphp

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
    @if ($isEdit) @method('PUT') @endif

    <label class="flex flex-col gap-1.5" for="title">
        <span class="ui-label text-light-on-surface">Judul</span>
        <input class="ui-input" id="title" name="title" value="{{ old('title', $assignment->title ?? '') }}" required maxlength="150">
    </label>

    <label class="flex flex-col gap-1.5" for="instructions">
        <span class="ui-label text-light-on-surface">Instruksi</span>
        <textarea class="ui-input" id="instructions" name="instructions" rows="4">{{ old('instructions', $assignment->instructions ?? '') }}</textarea>
    </label>

    <label class="flex flex-col gap-1.5" for="type">
        <span class="ui-label text-light-on-surface">Jenis tugas</span>
        <select class="ui-input" id="type" name="type" @if ($isEdit && $assignment->isLocked()) disabled @endif>
            <option value="essay" @selected(old('type', $assignment->type ?? 'essay') === 'essay')>Esai</option>
            <option value="file" @selected(old('type', $assignment->type ?? '') === 'file')>File</option>
        </select>
        @if ($isEdit && $assignment->isLocked())
            <span class="font-body text-body-sm text-light-on-surface-variant">Jenis terkunci setelah ada submission.</span>
            <input type="hidden" name="type" value="{{ $assignment->type }}">
        @endif
    </label>

    <label class="flex flex-col gap-1.5" for="due_at">
        <span class="ui-label text-light-on-surface">Deadline</span>
        <input class="ui-input tabular-nums" id="due_at" name="due_at" type="datetime-local" value="{{ old('due_at', isset($assignment) ? $assignment->due_at->format('Y-m-d\TH:i') : '') }}" required @if ($isEdit && $assignment->isPublished()) disabled @endif>
        @if ($isEdit && $assignment->isPublished())
            <span class="font-body text-body-sm text-light-on-surface-variant">Deadline terkunci setelah nilai dipublikasikan.</span>
            <input type="hidden" name="due_at" value="{{ $assignment->due_at->format('Y-m-d H:i:s') }}">
        @endif
    </label>

    @php
        $questions = old('questions', $isEdit ? $assignment->questions->pluck('question')->all() : ['']);
        if (! is_array($questions) || $questions === []) {
            $questions = [''];
        }
        $questions = array_values(array_slice($questions, 0, 10));
    @endphp
    <div id="questions" @if (old('type', $assignment->type ?? 'essay') !== 'essay') hidden @endif>
        <h2 class="font-title text-title-md text-light-on-surface">Pertanyaan esai</h2>
        <p class="mt-1 font-body text-body-sm text-light-on-surface-variant">Minimal 1, maksimal 10 pertanyaan.</p>
        <div id="question-list" class="mt-3 flex flex-col gap-3">
            @foreach ($questions as $index => $question)
                <div class="flex items-start gap-3" data-question-row>
                    <span class="mt-3 w-6 shrink-0 font-body text-body-md tabular-nums text-light-on-surface-variant" data-question-number>{{ $index + 1 }}.</span>
                    <input class="ui-input" name="questions[]" value="{{ $question }}" placeholder="Tulis pertanyaan">
                    <button type="button" class="flex size-11 shrink-0 items-center justify-center rounded-md text-light-on-surface-variant hover:bg-light-surface-container-low" data-question-remove aria-label="Hapus pertanyaan" @if (count($questions) === 1) hidden @endif>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
                    </button>
                </div>
            @endforeach
        </div>
        <button type="button" id="add-question" class="ui-btn-secondary mt-3" data-question-add aria-controls="question-list" @if (count($questions) >= 10) disabled @endif>
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>Tambah Pertanyaan
        </button>
        @error('questions') <p class="font-body text-body-sm text-on-pastel-red" role="alert">{{ $message }}</p> @enderror
        @error('questions.*') <p class="font-body text-body-sm text-on-pastel-red" role="alert">{{ $message }}</p> @enderror
    </div>

    <div class="flex items-center gap-3 border-t border-light-outline-variant pt-5">
        <button type="submit" class="ui-btn-primary">Simpan</button>
        <a href="{{ route('assignments.index', $class) }}" class="ui-btn-secondary">Batal</a>
    </div>
</form>

<script>
    (() => {
        const type = document.getElementById('type');
        const questions = document.getElementById('questions');
        const list = document.getElementById('question-list');
        const add = document.querySelector('[data-question-add]');
        const max = 10;

        const sync = () => {
            const rows = [...list.querySelectorAll('[data-question-row]')];
            rows.forEach((row, index) => {
                row.querySelector('[data-question-number]').textContent = `${index + 1}.`;
                row.querySelector('[data-question-remove]').hidden = rows.length === 1;
            });
            add.disabled = rows.length >= max;
        };

        add.addEventListener('click', () => {
            const rows = list.querySelectorAll('[data-question-row]');
            if (rows.length >= max || rows.length === 0) return;
            const row = rows[0].cloneNode(true);
            row.querySelector('input').value = '';
            list.appendChild(row);
            row.querySelector('input').focus();
            sync();
        });

        list.addEventListener('click', (event) => {
            const button = event.target.closest('[data-question-remove]');
            if (! button) return;
            if (list.querySelectorAll('[data-question-row]').length <= 1) return;
            button.closest('[data-question-row]').remove();
            sync();
        });

        type.addEventListener('change', () => { questions.hidden = type.value !== 'essay'; });
        sync();
    })();
</script>
