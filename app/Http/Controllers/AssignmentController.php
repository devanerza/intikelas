<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\CourseClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class AssignmentController extends Controller
{
    public function index(CourseClass $class)
    {
        Gate::authorize('viewAny', Assignment::class);
        Gate::authorize('view', $class);

        return view('assignments.index', [
            'class' => $class,
            'assignments' => $class->assignments()->withCount('submissions')->latest('due_at')->get(),
        ]);
    }

    public function create(CourseClass $class)
    {
        Gate::authorize('create', [Assignment::class, $class]);

        return view('assignments.create', ['class' => $class]);
    }

    public function store(Request $request, CourseClass $class)
    {
        Gate::authorize('create', [Assignment::class, $class]);

        $data = $this->validateAssignment($request);
        $questions = $this->validateQuestions($request, $data['type']);

        $assignment = $class->assignments()->create([
            'title' => $data['title'],
            'instructions' => $data['instructions'] ?? null,
            'type' => $data['type'],
            'due_at' => $data['due_at'],
        ]);

        foreach ($questions as $question) {
            $assignment->questions()->create($question);
        }

        return redirect()->route('assignments.index', $class)->with('status', 'Tugas dibuat.');
    }

    public function edit(Assignment $assignment)
    {
        Gate::authorize('update', $assignment);

        return view('assignments.edit', [
            'assignment' => $assignment,
            'class' => $assignment->courseClass,
        ]);
    }

    public function update(Request $request, Assignment $assignment)
    {
        Gate::authorize('update', $assignment);

        $data = $this->validateAssignment($request);

        if ($assignment->isLocked() && $data['type'] !== $assignment->type) {
            return back()->withErrors(['type' => 'Jenis tugas terkunci setelah ada submission.'])->withInput();
        }

        if ($assignment->isPublished() && ! \Illuminate\Support\Carbon::parse($data['due_at'])->equalTo($assignment->due_at)) {
            return back()->withErrors(['due_at' => 'Deadline tidak bisa diubah setelah nilai dipublikasikan.'])->withInput();
        }

        $assignment->update([
            'title' => $data['title'],
            'instructions' => $data['instructions'] ?? null,
            'type' => $data['type'],
            'due_at' => $data['due_at'],
        ]);

        if (! $assignment->isLocked() && $assignment->type === 'essay') {
            $questions = $this->validateQuestions($request, 'essay');
            $assignment->questions()->delete();
            foreach ($questions as $question) {
                $assignment->questions()->create($question);
            }
        }

        return redirect()->route('assignments.index', $assignment->course_class_id)
            ->with('status', 'Tugas diperbarui.');
    }

    public function destroy(Assignment $assignment)
    {
        Gate::authorize('delete', $assignment);

        $classId = $assignment->course_class_id;

        if ($assignment->submissions()->exists()) {
            return redirect()->route('assignments.index', $classId)
                ->withErrors(['assignment' => 'Tugas tidak dapat dihapus karena sudah ada jawaban mahasiswa.']);
        }

        $assignment->delete();

        return redirect()->route('assignments.index', $classId)->with('status', 'Tugas dihapus.');
    }

    private function validateAssignment(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'instructions' => ['nullable', 'string'],
            'type' => ['required', 'in:essay,file'],
            'due_at' => ['required', 'date'],
        ]);
    }

    private function validateQuestions(Request $request, string $type): array
    {
        if ($type !== 'essay') {
            return [];
        }

        $data = $request->validate([
            'questions' => ['required', 'array', 'min:1', 'max:10'],
            'questions.*' => ['required', 'string'],
        ], [
            'questions.min' => 'Tugas esai minimal punya 1 pertanyaan.',
            'questions.max' => 'Tugas esai maksimal 10 pertanyaan.',
        ]);

        $result = [];
        foreach (array_values($data['questions']) as $index => $question) {
            $result[] = ['position' => $index + 1, 'question' => $question];
        }

        return $result;
    }
}
