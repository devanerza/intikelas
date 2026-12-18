<?php

namespace Tests\Feature;

use App\Models\AcademicPeriod;
use App\Models\Assignment;
use App\Models\Course;
use App\Models\CourseClass;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PhaseFourTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);
    }

    private function classWith(array $roles): array
    {
        $users = [];
        foreach ($roles as $role) {
            $user = User::factory()->create(['name' => ucfirst($role)]);
            $user->syncRoles($role);
            $users[$role] = $user;
        }

        $period = AcademicPeriod::create([
            'academic_year' => '2026/2027',
            'term' => 'ganjil',
            'starts_on' => '2026-09-01',
            'ends_on' => '2026-12-31',
        ]);
        $course = Course::create(['code' => 'IF101', 'name' => 'Dasar Pemrograman']);
        $class = CourseClass::create([
            'course_id' => $course->id,
            'academic_period_id' => $period->id,
            'lecturer_id' => $users['dosen']->id,
            'name' => 'A',
        ]);

        if (isset($users['mahasiswa'])) {
            $class->students()->attach($users['mahasiswa']->id, ['enrolled_at' => now()]);
        }

        return [$class, $users];
    }

    private function assignment(CourseClass $class, string $type = 'essay', int $questions = 2): Assignment
    {
        $assignment = $class->assignments()->create([
            'title' => 'Tugas 1',
            'instructions' => 'Jawab dengan benar',
            'type' => $type,
            'due_at' => now()->addDays(2),
        ]);

        for ($i = 1; $i <= $questions; $i++) {
            $assignment->questions()->create(['position' => $i, 'question' => "Pertanyaan {$i}?"]);
        }

        return $assignment;
    }

    public function test_eleven_questions_are_rejected(): void
    {
        [$class, $users] = $this->classWith(['dosen', 'mahasiswa']);

        $this->actingAs($users['dosen'])
            ->post(route('assignments.store', $class), [
                'title' => 'Tugas 11',
                'type' => 'essay',
                'due_at' => now()->addDay()->format('Y-m-d H:i:s'),
                'questions' => array_fill(0, 11, 'Pertanyaan?'),
            ])
            ->assertSessionHasErrors('questions');

        $this->assertSame(0, $class->assignments()->count());
    }

    public function test_submit_after_deadline_is_rejected(): void
    {
        [$class, $users] = $this->classWith(['dosen', 'mahasiswa']);
        $assignment = $this->assignment($class);
        $assignment->update(['due_at' => now()->subHour()]);

        $answers = $assignment->questions->mapWithKeys(fn ($q) => [$q->id => 'Jawaban'])->all();

        $this->actingAs($users['mahasiswa'])
            ->post(route('submissions.store', $assignment), ['answers' => $answers])
            ->assertStatus(409);

        $this->assertSame(0, $assignment->submissions()->count());
    }

    public function test_upload_over_five_megabytes_is_rejected(): void
    {
        [$class, $users] = $this->classWith(['dosen', 'mahasiswa']);
        $assignment = $this->assignment($class, 'file', 0);
        Storage::fake('local');

        $this->actingAs($users['mahasiswa'])
            ->post(route('submissions.store', $assignment), [
                'file' => UploadedFile::fake()->create('besar.pdf', 5121, 'application/pdf'),
            ])
            ->assertSessionHasErrors('file');

        $this->assertSame(0, $assignment->submissions()->count());
    }

    public function test_submission_file_can_be_downloaded_by_owner_and_lecturer_only(): void
    {
        [$class, $users] = $this->classWith(['dosen', 'mahasiswa']);
        $assignment = $this->assignment($class, 'file', 0);
        Storage::fake('local');

        $submission = $assignment->submissions()->create([
            'student_id' => $users['mahasiswa']->id,
            'submitted_at' => now(),
            'file_path' => 'submissions/jawaban.pdf',
            'original_name' => 'jawaban.pdf',
            'mime_type' => 'application/pdf',
            'file_size' => 100,
        ]);
        Storage::disk('local')->put('submissions/jawaban.pdf', 'isi');

        $this->actingAs($users['mahasiswa'])
            ->get(route('submissions.download', $submission))
            ->assertOk();

        $this->actingAs($users['dosen'])
            ->get(route('submissions.download', $submission))
            ->assertOk();

        $other = User::factory()->create();
        $other->syncRoles('mahasiswa');

        $this->actingAs($other)
            ->get(route('submissions.download', $submission))
            ->assertForbidden();
    }

    public function test_grade_before_publication_is_hidden_from_student(): void
    {
        [$class, $users] = $this->classWith(['dosen', 'mahasiswa']);
        $assignment = $this->assignment($class);
        $assignment->update(['due_at' => now()->subHour()]);
        $submission = $assignment->submissions()->create([
            'student_id' => $users['mahasiswa']->id,
            'submitted_at' => now()->subHour(),
            'score' => 85,
            'graded_at' => now(),
        ]);

        $this->actingAs($users['mahasiswa'])
            ->get(route('submissions.show', $assignment))
            ->assertOk()
            ->assertDontSee('Nilai: 85');
    }

    public function test_grade_after_publication_is_visible_and_updates(): void
    {
        [$class, $users] = $this->classWith(['dosen', 'mahasiswa']);
        $assignment = $this->assignment($class);
        $assignment->update(['due_at' => now()->subHour()]);
        $assignment->submissions()->create([
            'student_id' => $users['mahasiswa']->id,
            'submitted_at' => now()->subHour(),
            'score' => 85,
            'graded_at' => now(),
        ]);
        $assignment->update(['grades_published_at' => now()]);

        $this->actingAs($users['mahasiswa'])
            ->get(route('submissions.show', $assignment))
            ->assertOk()
            ->assertSee('Nilai: 85.00');

        $submission = $assignment->submissions()->first();
        $submission->update(['score' => 90]);

        $this->actingAs($users['mahasiswa'])
            ->get(route('submissions.show', $assignment))
            ->assertOk()
            ->assertSee('Nilai: 90.00');
    }

    public function test_admin_cannot_grade_or_view_grades(): void
    {
        [$class, $users] = $this->classWith(['dosen', 'mahasiswa']);
        $admin = User::factory()->create(['name' => 'Admin']);
        $admin->syncRoles('admin');
        $assignment = $this->assignment($class);
        $assignment->update(['due_at' => now()->subHour()]);
        $submission = $assignment->submissions()->create([
            'student_id' => $users['mahasiswa']->id,
            'submitted_at' => now()->subHour(),
        ]);

        $this->actingAs($admin)
            ->put(route('submissions.grade', $submission), ['score' => 100])
            ->assertForbidden();

        $this->actingAs($admin)
            ->get(route('submissions.results', $assignment))
            ->assertForbidden();

        $this->assertNull($submission->fresh()->score);
    }

    public function test_type_and_questions_lock_after_submission(): void
    {
        [$class, $users] = $this->classWith(['dosen', 'mahasiswa']);
        $assignment = $this->assignment($class);
        $assignment->submissions()->create([
            'student_id' => $users['mahasiswa']->id,
            'submitted_at' => now(),
        ]);

        $this->actingAs($users['dosen'])
            ->put(route('assignments.update', $assignment), [
                'title' => 'Tugas 1',
                'type' => 'file',
                'due_at' => now()->addDays(3)->format('Y-m-d H:i:s'),
            ])
            ->assertSessionHasErrors('type');

        $this->assertSame('essay', $assignment->fresh()->type);
    }

    public function test_deadline_locked_after_publication(): void
    {
        [$class, $users] = $this->classWith(['dosen', 'mahasiswa']);
        $assignment = $this->assignment($class);
        $assignment->update(['grades_published_at' => now()]);

        $this->actingAs($users['dosen'])
            ->put(route('assignments.update', $assignment), [
                'title' => 'Tugas 1',
                'type' => 'essay',
                'due_at' => now()->addDays(5)->format('Y-m-d H:i:s'),
            ])
            ->assertSessionHasErrors('due_at');
    }

    public function test_question_from_other_assignment_is_rejected(): void
    {
        [$class, $users] = $this->classWith(['dosen', 'mahasiswa']);
        $assignment = $this->assignment($class);
        $other = $this->assignment($class);
        $foreignId = $other->questions()->first()->id;

        $this->actingAs($users['mahasiswa'])
            ->post(route('submissions.store', $assignment), [
                'answers' => [$foreignId => 'Jawaban'],
            ])
            ->assertStatus(422);

        $this->assertSame(0, $assignment->submissions()->count());
    }

    public function test_student_can_update_answer_before_deadline(): void
    {
        [$class, $users] = $this->classWith(['dosen', 'mahasiswa']);
        $assignment = $this->assignment($class);
        $questionId = $assignment->questions()->first()->id;

        $this->actingAs($users['mahasiswa'])
            ->post(route('submissions.store', $assignment), ['answers' => [$questionId => 'Jawaban pertama']]);

        $this->actingAs($users['mahasiswa'])
            ->post(route('submissions.store', $assignment), ['answers' => [$questionId => 'Jawaban revisi']]);

        $submission = Submission::where('assignment_id', $assignment->id)->where('student_id', $users['mahasiswa']->id)->first();
        $this->assertSame(1, $assignment->submissions()->count());
        $this->assertSame('Jawaban revisi', $submission->answers()->first()->answer);
    }

    public function test_replacing_submission_file_removes_old_file(): void
    {
        [$class, $users] = $this->classWith(['dosen', 'mahasiswa']);
        $assignment = $this->assignment($class, 'file', 0);
        Storage::fake('local');

        $this->actingAs($users['mahasiswa'])
            ->post(route('submissions.store', $assignment), [
                'file' => UploadedFile::fake()->create('pertama.pdf', 100, 'application/pdf'),
            ])
            ->assertRedirect();

        $submission = $assignment->submissions()->firstOrFail();
        $oldPath = $submission->file_path;

        $this->actingAs($users['mahasiswa'])
            ->post(route('submissions.store', $assignment), [
                'file' => UploadedFile::fake()->create('kedua.pdf', 100, 'application/pdf'),
            ])
            ->assertRedirect();

        $submission->refresh();
        $this->assertNotSame($oldPath, $submission->file_path);
        $this->assertSame('kedua.pdf', $submission->original_name);
        Storage::disk('local')->assertMissing($oldPath);
        Storage::disk('local')->assertExists($submission->file_path);
    }

    public function test_assignment_delete_is_blocked_when_submissions_exist(): void
    {
        [$class, $users] = $this->classWith(['dosen', 'mahasiswa']);
        $emptyAssignment = $this->assignment($class, 'file', 0);
        $submittedAssignment = $this->assignment($class, 'file', 0);
        $submittedAssignment->submissions()->create([
            'student_id' => $users['mahasiswa']->id,
            'submitted_at' => now(),
        ]);

        $this->actingAs($users['dosen'])
            ->get(route('assignments.index', $class))
            ->assertOk()
            ->assertSee('action="'.route('assignments.destroy', $emptyAssignment).'"', false)
            ->assertDontSee('action="'.route('assignments.destroy', $submittedAssignment).'"', false);

        $this->actingAs($users['dosen'])
            ->delete(route('assignments.destroy', $submittedAssignment))
            ->assertRedirect(route('assignments.index', $class))
            ->assertSessionHasErrors('assignment');

        $this->assertDatabaseHas('assignments', ['id' => $submittedAssignment->id]);

        $this->actingAs($users['dosen'])
            ->delete(route('assignments.destroy', $emptyAssignment))
            ->assertRedirect(route('assignments.index', $class));

        $this->assertDatabaseMissing('assignments', ['id' => $emptyAssignment->id]);
    }
}
