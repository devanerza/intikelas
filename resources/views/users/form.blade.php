@php $selectedRole = old('role', $role ?? 'dosen'); @endphp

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

<form method="POST" action="{{ $action }}" class="ui-card flex flex-col gap-5 p-6">
    @csrf
    @if ($method ?? null) @method($method) @endif

    <label class="flex flex-col gap-1.5" for="name">
        <span class="ui-label text-light-on-surface">Nama</span>
        <input class="ui-input" id="name" name="name" type="text" required value="{{ old('name', $user->name ?? '') }}">
    </label>

    <label class="flex flex-col gap-1.5" for="email">
        <span class="ui-label text-light-on-surface">Email</span>
        <input class="ui-input" id="email" name="email" type="email" required value="{{ old('email', $user->email ?? '') }}" placeholder="nama@kampus.ac.id">
    </label>

    <label class="flex flex-col gap-1.5" for="identity_number">
        <span class="ui-label text-light-on-surface">Nomor induk (opsional)</span>
        <input class="ui-input tabular-nums" id="identity_number" name="identity_number" type="text" value="{{ old('identity_number', $user->identity_number ?? '') }}">
    </label>

    <label class="flex flex-col gap-1.5" for="semester">
        <span class="ui-label text-light-on-surface">Semester <span class="font-body text-body-sm text-light-on-surface-variant">(wajib untuk mahasiswa)</span></span>
        <input class="ui-input tabular-nums" id="semester" name="semester" type="number" min="1" max="14" value="{{ old('semester', $user->semester ?? '') }}" @disabled($selectedRole !== 'mahasiswa')>
    </label>

    <label class="flex flex-col gap-1.5" for="role">
        <span class="ui-label text-light-on-surface">Role</span>
        <select class="ui-input" id="role" name="role" required>
            @foreach (['dosen' => 'Dosen', 'mahasiswa' => 'Mahasiswa'] as $value => $label)
                <option value="{{ $value }}" @selected($selectedRole === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @if (isset($user) && $user->classes()->exists())
            <span class="font-body text-body-sm text-light-on-surface-variant">Role terkunci karena akun sudah memiliki data akademik.</span>
        @endif
    </label>

    <div class="flex items-center gap-3 border-t border-light-outline-variant pt-5">
        <button type="submit" class="ui-btn-primary">Simpan</button>
        <a href="{{ route('users.index') }}" class="ui-btn-secondary">Batal</a>
    </div>
</form>

<script>
    const roleSelect = document.getElementById('role');
    const semesterInput = document.getElementById('semester');
    const syncSemester = () => {
        semesterInput.disabled = roleSelect.value !== 'mahasiswa';
        if (semesterInput.disabled) semesterInput.value = '';
    };
    roleSelect.addEventListener('change', syncSemester);
    syncSemester();
</script>
