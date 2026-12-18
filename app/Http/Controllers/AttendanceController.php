<?php

namespace App\Http\Controllers;

use App\Models\AttendanceSession;
use App\Models\CourseClass;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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

        try {
            $session = DB::transaction(function () use ($class, $data) {
                if ($class->attendanceSessions()->whereNull('closed_at')->exists()) {
                    abort(409, 'Masih ada sesi Open. Tutup sesi tersebut sebelum membuka yang baru.');
                }

                return $class->attendanceSessions()->create([
                    'title' => $data['title'],
                    'opened_at' => now(),
                ]);
            });
        } catch (QueryException $e) {
            if (! $this->isDuplicateKey($e)) {
                throw $e;
            }

            abort(409, 'Masih ada sesi Open. Tutup sesi tersebut sebelum membuka yang baru.');
        }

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

        try {
            DB::transaction(function () use ($session, $user) {
                $locked = AttendanceSession::whereKey($session->id)->lockForUpdate()->firstOrFail();

                if (! $locked->isOpen()) {
                    abort(409, 'Sesi sudah ditutup.');
                }

                if (! $locked->courseClass->students()->whereKey($user->id)->exists()) {
                    abort(403);
                }

                $locked->records()->firstOrCreate([
                    'attendance_session_id' => $locked->id,
                    'student_id' => $user->id,
                ], [
                    'checked_in_at' => now(),
                ]);
            });
        } catch (QueryException $e) {
            if (! $this->isDuplicateKey($e)) {
                throw $e;
            }
        }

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

    private function isDuplicateKey(QueryException $e): bool
    {
        $sqlState = (string) $e->getCode();

        if ($sqlState === '23505') {
            return true;
        }

        if ($sqlState !== '23000') {
            return false;
        }

        return (int) ($e->errorInfo[1] ?? 0) === 1062
            || str_contains(strtolower($e->getMessage()), 'unique constraint');
    }
}
