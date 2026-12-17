<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreClassRequest;
use App\Http\Requests\UpdateClassRequest;
use App\Models\AcademicPeriod;
use App\Models\Course;
use App\Models\CourseClass;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class ClassController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $classes = $user->can('classes.manage')
            ? CourseClass::with('course', 'period', 'lecturer')->latest()->get()
            : ($user->can('attendance.manage') || $user->can('materials.manage')
                ? CourseClass::where('lecturer_id', $user->id)->with('course', 'period', 'lecturer')->latest()->get()
                : $user->classes()->with('course', 'period', 'lecturer')->latest()->get());

        return view('class.index', ['classes' => $classes]);
    }

    public function create()
    {
        Gate::authorize('create', CourseClass::class);

        return view('class.create', [
            'courses' => Course::orderBy('code')->get(),
            'periods' => AcademicPeriod::orderByDesc('academic_year')->get(),
            'lecturers' => User::role('dosen')->where('is_active', true)->orderBy('name')->get(),
            'students' => User::role('mahasiswa')->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(StoreClassRequest $request)
    {
        Gate::authorize('create', CourseClass::class);

        $data = $request->validated();
        $lecturer = User::findOrFail($data['lecturer_id']);
        if (! $lecturer->hasRole('dosen') || ! $lecturer->is_active) {
            return back()->withErrors(['lecturer_id' => 'Pengampu harus dosen aktif.'])->withInput();
        }

        $studentIds = array_values(array_unique($data['students'] ?? []));
        if ($studentIds && User::role('mahasiswa')->where('is_active', true)->whereIn('id', $studentIds)->count() !== count($studentIds)) {
            return back()->withErrors(['students' => 'Peserta harus mahasiswa aktif.'])->withInput();
        }

        $students = User::whereIn('id', $studentIds)->get()->keyBy('id');

        DB::transaction(function () use ($data, $studentIds, $students) {
            $class = CourseClass::create([
                'course_id' => $data['course_id'],
                'academic_period_id' => $data['academic_period_id'],
                'lecturer_id' => $data['lecturer_id'],
                'name' => $data['name'],
            ]);

            foreach ($studentIds as $studentId) {
                $class->students()->attach($studentId, $this->enrollmentSnapshot($data, $students->get($studentId)));
            }
        });

        return redirect()->route('classes.index')->with('status', 'Kelas dibuat.');
    }

    public function edit(CourseClass $class)
    {
        Gate::authorize('update', $class);

        return view('class.edit', [
            'class' => $class,
            'courses' => Course::orderBy('code')->get(),
            'periods' => AcademicPeriod::orderByDesc('academic_year')->get(),
            'lecturers' => User::role('dosen')->where('is_active', true)->orderBy('name')->get(),
            'students' => User::role('mahasiswa')->where('is_active', true)->orderBy('name')->get(),
            'selectedStudents' => $class->students()->pluck('users.id')->all(),
        ]);
    }

    public function update(UpdateClassRequest $request, CourseClass $class)
    {
        Gate::authorize('update', $class);

        $data = $request->validated();
        $lecturer = User::findOrFail($data['lecturer_id']);
        if (! $lecturer->hasRole('dosen') || ! $lecturer->is_active) {
            return back()->withErrors(['lecturer_id' => 'Pengampu harus dosen aktif.'])->withInput();
        }

        $studentIds = array_values(array_unique($data['students'] ?? []));
        if ($studentIds && User::role('mahasiswa')->where('is_active', true)->whereIn('id', $studentIds)->count() !== count($studentIds)) {
            return back()->withErrors(['students' => 'Peserta harus mahasiswa aktif.'])->withInput();
        }

        $students = User::whereIn('id', $studentIds)->get()->keyBy('id');

        DB::transaction(function () use ($class, $data, $studentIds, $students) {
            $class->update([
                'course_id' => $data['course_id'],
                'academic_period_id' => $data['academic_period_id'],
                'lecturer_id' => $data['lecturer_id'],
                'name' => $data['name'],
            ]);

            $pivots = DB::table('class_student')->where('course_class_id', $class->id)->get(['id', 'student_id', 'removed_at']);

            foreach ($pivots as $pivot) {
                $keep = in_array($pivot->student_id, $studentIds);
                if ($keep === is_null($pivot->removed_at)) {
                    continue;
                }

                DB::table('class_student')->where('id', $pivot->id)->update(
                    $keep
                        ? ['removed_at' => null, 'enrolled_at' => now()]
                        : ['removed_at' => now()]
                );
            }

            $knownIds = $pivots->pluck('student_id')->all();
            foreach (array_diff($studentIds, $knownIds) as $studentId) {
                $class->students()->attach($studentId, $this->enrollmentSnapshot($data, $students->get($studentId)));
            }
        });

        return redirect()->route('classes.index')->with('status', 'Kelas diperbarui.');
    }

    public function destroy(CourseClass $class)
    {
        Gate::authorize('delete', $class);

        $class->delete();

        return redirect()->route('classes.index')->with('status', 'Kelas dihapus.');
    }

    private function enrollmentSnapshot(array $data, User $student): array
    {
        return [
            'enrolled_at' => now(),
            'semester' => $student->semester,
            'course_id' => $data['course_id'],
            'academic_period_id' => $data['academic_period_id'],
            'lecturer_id' => $data['lecturer_id'],
        ];
    }
}
