<?php

namespace Tests\Feature;

use App\Models\AcademicPeriod;
use App\Models\AttendanceSession;
use App\Models\Course;
use App\Models\CourseClass;
use App\Models\Material;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PhaseThreeTest extends TestCase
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

    public function test_double_checkin_creates_one_record(): void
    {
        [$class, $users] = $this->classWith(['dosen', 'mahasiswa']);
        $session = AttendanceSession::create([
            'course_class_id' => $class->id,
            'title' => 'Pertemuan 1',
            'opened_at' => now(),
        ]);

        $this->actingAs($users['mahasiswa'])->post(route('attendance.checkin', $session));
        $this->actingAs($users['mahasiswa'])->post(route('attendance.checkin', $session));

        $this->assertSame(1, $session->records()->count());
    }

    public function test_checkin_on_closed_session_is_rejected(): void
    {
        [$class, $users] = $this->classWith(['dosen', 'mahasiswa']);
        $session = AttendanceSession::create([
            'course_class_id' => $class->id,
            'title' => 'Pertemuan 1',
            'opened_at' => now()->subHour(),
            'closed_at' => now(),
        ]);

        $this->actingAs($users['mahasiswa'])
            ->post(route('attendance.checkin', $session))
            ->assertStatus(409);

        $this->assertSame(0, $session->records()->count());
    }

    public function test_second_open_session_is_rejected(): void
    {
        [$class, $users] = $this->classWith(['dosen', 'mahasiswa']);
        AttendanceSession::create([
            'course_class_id' => $class->id,
            'title' => 'Pertemuan 1',
            'opened_at' => now(),
        ]);

        $this->actingAs($users['dosen'])
            ->post(route('attendance.store', $class), ['title' => 'Pertemuan 2'])
            ->assertStatus(409);

        $this->assertSame(1, $class->attendanceSessions()->count());
    }

    public function test_non_member_cannot_download_material(): void
    {
        [$class, $users] = $this->classWith(['dosen', 'mahasiswa']);
        $outsider = User::factory()->create(['name' => 'Outsider']);
        $outsider->syncRoles('mahasiswa');

        Storage::fake('local');
        $file = UploadedFile::fake()->create('a.pdf', 100, 'application/pdf');
        $path = $file->store('materials', 'local');
        $material = $class->materials()->create([
            'title' => 'Materi 1',
            'file_path' => $path,
            'original_name' => 'a.pdf',
            'mime_type' => 'application/pdf',
            'file_size' => $file->getSize(),
        ]);

        $this->actingAs($outsider)
            ->get(route('materials.download', $material))
            ->assertForbidden();
    }

    public function test_upload_over_five_megabytes_is_rejected(): void
    {
        [$class, $users] = $this->classWith(['dosen', 'mahasiswa']);
        Storage::fake('local');

        $this->actingAs($users['dosen'])
            ->post(route('materials.store', $class), [
                'title' => 'Materi besar',
                'file' => UploadedFile::fake()->create('besar.pdf', 5121, 'application/pdf'),
            ])
            ->assertSessionHasErrors('file');

        $this->assertSame(0, $class->materials()->count());
    }

    public function test_student_enrolled_after_close_is_not_counted(): void
    {
        [$class, $users] = $this->classWith(['dosen', 'mahasiswa']);
        $session = AttendanceSession::create([
            'course_class_id' => $class->id,
            'title' => 'Pertemuan 1',
            'opened_at' => now()->subDay(),
            'closed_at' => now()->subHour(),
        ]);

        $late = User::factory()->create(['name' => 'Terlambat']);
        $late->syncRoles('mahasiswa');
        $class->students()->attach($late->id, ['enrolled_at' => now()]);

        $this->assertSame(0, $session->records()->count());
        $this->assertFalse($session->courseClass->students()->whereKey($late->id)->exists() && $session->records()->where('student_id', $late->id)->exists());
    }

    public function test_admin_can_download_material(): void
    {
        [$class, $users] = $this->classWith(['dosen', 'mahasiswa']);
        $admin = User::factory()->create(['name' => 'Admin']);
        $admin->syncRoles('admin');

        Storage::fake('local');
        $file = UploadedFile::fake()->create('a.pdf', 100, 'application/pdf');
        $path = $file->store('materials', 'local');
        $material = $class->materials()->create([
            'title' => 'Materi 1',
            'file_path' => $path,
            'original_name' => 'a.pdf',
            'mime_type' => 'application/pdf',
            'file_size' => $file->getSize(),
        ]);

        $this->actingAs($admin)
            ->get(route('materials.download', $material))
            ->assertOk();
    }
}
