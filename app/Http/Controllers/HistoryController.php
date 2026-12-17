<?php

namespace App\Http\Controllers;

use App\Models\AcademicPeriod;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HistoryController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $role = $user->getRoleNames()->first();

        $query = DB::table('class_student as cs')
            ->join('users as students', 'students.id', '=', 'cs.student_id')
            ->leftJoin('courses', 'courses.id', '=', 'cs.course_id')
            ->leftJoin('academic_periods', 'academic_periods.id', '=', 'cs.academic_period_id')
            ->leftJoin('users as lecturers', 'lecturers.id', '=', 'cs.lecturer_id')
            ->select([
                'cs.id',
                'cs.student_id',
                'cs.semester',
                'cs.enrolled_at',
                'cs.removed_at',
                'students.name as student_name',
                'students.identity_number as student_number',
                'courses.code as course_code',
                'courses.name as course_name',
                'academic_periods.academic_year',
                'academic_periods.term',
                'lecturers.name as lecturer_name',
            ]);

        if ($role === 'dosen') {
            $query->where('cs.lecturer_id', $user->id);
        } elseif ($role !== 'admin') {
            $query->where('cs.student_id', $user->id);
        }

        $tahun = $request->string('tahun')->toString();
        if ($tahun !== '') {
            $query->where('academic_periods.academic_year', $tahun);
        }

        $mahasiswaId = $role === 'admin' && $request->filled('mahasiswa') ? $request->integer('mahasiswa') : null;
        if ($mahasiswaId) {
            $query->where('cs.student_id', $mahasiswaId);
        }

        $courseId = $request->filled('mata_kuliah') ? $request->integer('mata_kuliah') : null;
        if ($courseId) {
            $query->where('cs.course_id', $courseId);
        }

        return view('history.index', [
            'history' => $query
                ->orderByDesc('academic_periods.academic_year')
                ->orderByDesc('cs.enrolled_at')
                ->orderBy('students.name')
                ->paginate(15)
                ->withQueryString(),
            'role' => $role,
            'tahun' => $tahun,
            'mahasiswaId' => $mahasiswaId,
            'courseId' => $courseId,
            'years' => AcademicPeriod::orderByDesc('academic_year')->pluck('academic_year')->unique()->values(),
            'students' => $role === 'admin' ? User::role('mahasiswa')->orderBy('name')->get() : collect(),
            'courses' => Course::orderBy('code')->get(),
        ]);
    }
}
