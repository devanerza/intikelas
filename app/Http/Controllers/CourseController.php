<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Models\Course;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    public function index()
    {
        Gate::authorize('academics.manage');

        return view('courses.index', ['courses' => Course::withCount('classes')->orderBy('code')->get()]);
    }

    public function create()
    {
        Gate::authorize('academics.manage');

        return view('courses.create');
    }

    public function store(StoreCourseRequest $request)
    {
        Gate::authorize('academics.manage');

        Course::create($request->validated());

        return redirect()->route('courses.index')->with('status', 'Mata kuliah dibuat.');
    }

    public function edit(Course $course)
    {
        Gate::authorize('academics.manage');

        return view('courses.edit', ['course' => $course]);
    }

    public function update(StoreCourseRequest $request, Course $course)
    {
        Gate::authorize('academics.manage');

        $course->update($request->validated());

        return redirect()->route('courses.index')->with('status', 'Mata kuliah diperbarui.');
    }

    public function destroy(Course $course)
    {
        Gate::authorize('academics.manage');

        if ($course->classes()->exists()) {
            return redirect()->route('courses.index')
                ->withErrors(['course' => 'Mata kuliah tidak dapat dihapus karena sudah dipakai kelas.']);
        }

        $course->delete();

        return redirect()->route('courses.index')->with('status', 'Mata kuliah dihapus.');
    }
}
