<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('users.manage');

        $query = User::query()->with('roles');

        if ($search = $request->string('q')->toString()) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('identity_number', 'like', "%{$search}%");
            });
        }

        if ($role = $request->string('role')->toString()) {
            $query->role($role);
        }

        $status = $request->string('status')->toString();
        if ($status === 'aktif' || $status === 'nonaktif') {
            $query->where('is_active', $status === 'aktif');
        }

        return view('users.index', [
            'users' => $query->orderBy('name')->paginate(15)->withQueryString(),
            'q' => $search ?? '',
            'role' => $role ?? '',
            'status' => $status,
        ]);
    }

    public function create()
    {
        Gate::authorize('users.manage');

        return view('users.create');
    }

    public function store(StoreUserRequest $request)
    {
        Gate::authorize('users.manage');

        $data = $request->validated();
        $temporaryPassword = Str::password(12, symbols: false);
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'identity_number' => ($data['identity_number'] ?? null) ?: null,
            'semester' => $data['role'] === 'mahasiswa' ? ($data['semester'] ?? null) : null,
            'password' => Hash::make($temporaryPassword),
            'is_active' => true,
            'must_change_password' => true,
        ]);
        $user->syncRoles($data['role']);

        return redirect()->route('users.index')
            ->with('status', 'Akun dibuat. Kata sandi sementara hanya ditampilkan sekali.')
            ->with('new_account', ['email' => $user->email, 'password' => $temporaryPassword]);
    }

    public function edit(User $user)
    {
        Gate::authorize('users.manage');

        return view('users.edit', ['user' => $user, 'role' => $user->getRoleNames()->first()]);
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        Gate::authorize('users.manage');

        $data = $request->validated();
        $currentRole = $user->getRoleNames()->first();

        if ($currentRole !== $data['role'] && $this->hasAcademicData($user)) {
            return back()->withErrors(['role' => 'Role tidak dapat diubah karena akun sudah memiliki data akademik.'])->withInput();
        }

        $user->update([
            'name' => $data['name'],
            'email' => $data['email'],
            'identity_number' => ($data['identity_number'] ?? null) ?: null,
            'semester' => $data['role'] === 'mahasiswa' ? ($data['semester'] ?? null) : null,
        ]);

        if ($currentRole !== $data['role']) {
            $user->syncRoles($data['role']);
        }

        return redirect()->route('users.index')->with('status', 'Akun diperbarui.');
    }

    public function deactivate(User $user)
    {
        Gate::authorize('users.manage');

        if ($user->is(auth()->user())) {
            return redirect()->route('users.index')
                ->withErrors(['user' => 'Anda tidak dapat menonaktifkan akun sendiri.']);
        }

        if ($user->hasRole('admin') && User::role('admin')->where('is_active', true)->count() <= 1) {
            return redirect()->route('users.index')
                ->withErrors(['user' => 'Admin aktif terakhir tidak dapat dinonaktifkan.']);
        }

        $user->update(['is_active' => false]);

        return redirect()->route('users.index')->with('status', 'Akun dinonaktifkan.');
    }

    private function hasAcademicData(User $user): bool
    {
        return \Illuminate\Support\Facades\DB::table('class_student')->where('student_id', $user->id)->exists()
            || \App\Models\AttendanceRecord::where('student_id', $user->id)->exists()
            || \App\Models\CourseClass::where('lecturer_id', $user->id)->exists()
            || $user->submissions()->exists();
    }
}
