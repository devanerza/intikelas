<?php

namespace App\Http\Controllers;

use App\Models\AttendanceSession;
use App\Models\CourseClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class AttendanceController extends Controller
{
    public function index(CourseClass $class)
    {
        Gate::authorize('view', $class);

        return view('attendance.index', [
            'class' => $class,
            'sessions' => $class->attendanceSessions()->withCount('records')->latest('opened_at')->get(),
        ]);
    }

    public function store(Request $request, CourseClass $class)
    {
        Gate::authorize('create', [AttendanceSession::class, $class]);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
        ]);

        if ($class->attendanceSessions()->whereNull('closed_at')->exists()) {
            abort(409, 'Masih ada sesi Open. Tutup sesi tersebut sebelum membuka yang baru.');
        }

        $session = $class->attendanceSessions()->create([
            'title' => $data['title'],
            'opened_at' => now(),
        ]);

        return redirect()->route('attendance.index', $class)->with('status', "Sesi {$session->title} dibuka.");
    }

    public function close(AttendanceSession $session)
    {
        Gate::authorize('close', $session);

        $session->update(['closed_at' => now()]);

        return redirect()->route('attendance.index', $session->course_class_id)
            ->with('status', "Sesi {$session->title} ditutup.");
    }

    public function checkin(Request $request, AttendanceSession $session)
    {
        Gate::authorize('checkin', $session);

        $user = $request->user();

        if (! $session->isOpen()) {
            abort(409, 'Sesi sudah ditutup.');
        }

        if (! $session->courseClass->students()->whereKey($user->id)->exists()) {
            abort(403);
        }

        $session->records()->firstOrCreate([
            'attendance_session_id' => $session->id,
            'student_id' => $user->id,
        ], [
            'checked_in_at' => now(),
        ]);

        return redirect()->route('attendance.index', $session->course_class_id)
            ->with('status', 'Kehadiran tercatat.');
    }

    public function recap(Request $request)
    {
        $user = $request->user();

        $query = $user->can('classes.manage')
            ? CourseClass::query()
            : ($user->can('attendance.manage')
                ? CourseClass::where('lecturer_id', $user->id)
                : $user->classes());

        $classes = $query->withCount('students')
            ->with('course', 'attendanceSessions.records')
            ->get();

        return view('attendance.recap', ['classes' => $classes]);
    }
}
