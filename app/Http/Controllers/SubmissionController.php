<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class SubmissionController extends Controller
{
    public function show(Assignment $assignment)
    {
        Gate::authorize('view', $assignment);

        $submission = $assignment->submissions()->where('student_id', auth()->id())->first();

        return view('submissions.show', [
            'assignment' => $assignment,
            'class' => $assignment->courseClass,
            'submission' => $submission,
        ]);
    }

    public function store(Request $request, Assignment $assignment)
    {
        Gate::authorize('create', [Submission::class, $assignment]);

        $data = $this->validateSubmission($request, $assignment);
        $file = $request->file('file');
        $newPath = $file?->store('submissions', 'local') ?: null;

        $existing = $assignment->submissions()->where('student_id', auth()->id())->first();

        $submission = $assignment->submissions()->updateOrCreate(
            ['student_id' => auth()->id()],
            [
                'submitted_at' => now(),
                'file_path' => $newPath ?? $existing?->file_path,
                'original_name' => $file?->getClientOriginalName() ?? $existing?->original_name,
                'mime_type' => $file?->getMimeType() ?? $existing?->mime_type,
                'file_size' => $file?->getSize() ?? $existing?->file_size,
            ]
        );

        if ($assignment->type === 'essay') {
            $submission->answers()->delete();
            foreach ($data['answers'] as $questionId => $answer) {
                $submission->answers()->create([
                    'assignment_question_id' => $questionId,
                    'answer' => $answer,
                ]);
            }
        }

        return redirect()->route('submissions.show', $assignment)->with('status', 'Jawaban tersimpan.');
    }

    public function grade(Request $request, Submission $submission)
    {
        Gate::authorize('grade', $submission);

        $data = $request->validate([
            'score' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        $submission->update([
            'score' => $data['score'],
            'graded_at' => now(),
        ]);

        return back()->with('status', 'Nilai tersimpan.');
    }

    public function publish(Assignment $assignment)
    {
        Gate::authorize('publish', $assignment);

        $assignment->update(['grades_published_at' => now()]);

        return back()->with('status', 'Nilai dipublikasikan.');
    }

    public function results(Assignment $assignment)
    {
        Gate::authorize('viewAll', [Submission::class, $assignment]);

        return view('submissions.results', [
            'assignment' => $assignment,
            'class' => $assignment->courseClass,
            'submissions' => $assignment->submissions()->with('student')->get(),
        ]);
    }

    public function download(Submission $submission)
    {
        Gate::authorize('download', $submission);

        if (! $submission->file_path || ! Storage::disk('local')->exists($submission->file_path)) {
            abort(404, 'File jawaban tidak ditemukan.');
        }

        return Storage::disk('local')->download($submission->file_path, $submission->original_name ?? basename($submission->file_path));
    }

    private function validateSubmission(Request $request, Assignment $assignment): array
    {
        if ($assignment->type === 'essay') {
            return $request->validate([
                'answers' => ['required', 'array', 'min:1'],
                'answers.*' => ['required', 'string'],
            ]);
        }

        return $request->validate([
            'file' => ['required', 'file'],
        ]);
    }
}
