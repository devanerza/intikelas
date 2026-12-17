<?php

namespace App\Http\Controllers;

use App\Models\AcademicPeriod;
use App\Models\Assignment;
use App\Models\AttendanceSession;
use App\Models\CourseClass;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();
        $period = AcademicPeriod::where('is_active', true)->first();

        if ($user->hasRole('admin')) {
            $data = [
                'dosen' => User::role('dosen')->where('is_active', true)->count(),
                'mahasiswa' => User::role('mahasiswa')->where('is_active', true)->count(),
                'kelas' => $period ? CourseClass::where('academic_period_id', $period->id)->count() : 0,
                'periode' => $period,
            ];
        } elseif ($user->hasRole('dosen')) {
            $classIds = CourseClass::where('lecturer_id', $user->id)->pluck('id');
            $data = [
                'kelas' => $classIds->count(),
                'sesiOpen' => AttendanceSession::whereIn('course_class_id', $classIds)->whereNull('closed_at')->count(),
                'belumDinilai' => Submission::whereNull('score')
                    ->whereHas('assignment', fn ($q) => $q->whereIn('course_class_id', $classIds))
                    ->count(),
                'openSession' => AttendanceSession::whereIn('course_class_id', $classIds)->whereNull('closed_at')
                    ->with('courseClass.course')->first(),
                'pendingAssignment' => Assignment::whereIn('course_class_id', $classIds)
                    ->whereHas('submissions', fn ($q) => $q->whereNull('score'))
                    ->with('courseClass.course')->first(),
            ];
        } else {
            $classIds = $user->classes()->pluck('course_classes.id');
            $data = [
                'kelas' => $classIds->count(),
                'presensiOpen' => AttendanceSession::whereIn('course_class_id', $classIds)->whereNull('closed_at')->count(),
                'tugasDekat' => Assignment::whereIn('course_class_id', $classIds)
                    ->whereNull('grades_published_at')
                    ->where('due_at', '>=', now())
                    ->where('due_at', '<=', now()->addDays(7))
                    ->count(),
                'openSession' => AttendanceSession::whereIn('course_class_id', $classIds)->whereNull('closed_at')
                    ->with('courseClass.course')->first(),
                'nextAssignment' => Assignment::whereIn('course_class_id', $classIds)
                    ->where('due_at', '>=', now())
                    ->with('courseClass.course')->orderBy('due_at')->first(),
            ];
        }

        return view('dashboard', [
            'user' => $user,
            'role' => $user->getRoleNames()->first() ?? 'Pengguna',
            'data' => $data,
        ]);
    }
}
