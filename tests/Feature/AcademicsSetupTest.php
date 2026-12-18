<?php

namespace Tests\Feature;

use App\Models\AcademicPeriod;
use App\Models\Course;
use App\Models\CourseClass;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AcademicsSetupTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);
    }

    private function admin(): User
    {
        $admin = User::factory()->create();
        $admin->syncRoles('admin');

        return $admin;
    }

    public function test_admin_can_add_mahasiswa_with_semester(): void
    {
        $this->actingAs($this->admin())
            ->get(route('users.create'))
            ->assertOk()
            ->assertSee('Semester')
            ->assertSee('disabled', false);

        $response = $this->actingAs($this->admin())
            ->post(route('users.store'), [
                'name' => 'Budi',
                'email' => 'budi@test.test',
                'identity_number' => 'NIM123',
                'role' => 'mahasiswa',
                'semester' => 3,
            ])
            ->assertRedirect(route('users.index'))
            ->assertSessionHas('new_account');

        $mahasiswa = User::where('email', 'budi@test.test')->firstOrFail();
        $this->assertTrue($mahasiswa->hasRole('mahasiswa'));
        $this->assertSame(3, $mahasiswa->semester);
        $this->assertTrue(Hash::check($response->getSession()->get('new_account')['password'], $mahasiswa->password));
    }

    public function test_mahasiswa_requires_semester(): void
    {
        $this->actingAs($this->admin())
            ->post(route('users.store'), [
                'name' => 'Budi',
                'email' => 'budi@test.test',
                'role' => 'mahasiswa',
            ])
            ->assertSessionHasErrors('semester');
    }

    public function test_dosen_does_not_store_semester(): void
    {
        $this->actingAs($this->admin())
            ->post(route('users.store'), [
                'name' => 'Dosen',
                'email' => 'dosen@test.test',
                'role' => 'dosen',
                'semester' => 3,
            ])
            ->assertRedirect(route('users.index'));

        $this->assertDatabaseHas('users', ['email' => 'dosen@test.test', 'semester' => null]);
    }

    public function test_admin_can_add_mata_kuliah(): void
    {
        $this->actingAs($this->admin())
            ->get(route('courses.index'))
            ->assertOk()
            ->assertSee('Mata Kuliah');
        $this->actingAs($this->admin())
            ->get(route('courses.create'))
            ->assertOk()
            ->assertSee('Kode');

        $this->actingAs($this->admin())
            ->post(route('courses.store'), ['code' => 'IF101', 'name' => 'Dasar Pemrograman'])
            ->assertRedirect(route('courses.index'));

        $this->assertDatabaseHas('courses', ['code' => 'IF101', 'name' => 'Dasar Pemrograman']);
    }

    public function test_admin_can_assign_course_and_mahasiswa_into_class(): void
    {
        $dosen = User::factory()->create();
        $dosen->syncRoles('dosen');
        $mahasiswa = User::factory()->create(['name' => 'Mahasiswa Satu', 'semester' => 2]);
        $mahasiswa->syncRoles('mahasiswa');
        $period = AcademicPeriod::create([
            'academic_year' => '2026/2027',
            'term' => 'ganjil',
            'starts_on' => '2026-09-01',
            'ends_on' => '2026-12-31',
        ]);
        $course = Course::create(['code' => 'IF101', 'name' => 'Dasar Pemrograman']);

        $this->actingAs($this->admin())
            ->get(route('classes.create'))
            ->assertOk()
            ->assertSee('Mahasiswa peserta');

        $this->actingAs($this->admin())
            ->post(route('classes.store'), [
                'course_id' => $course->id,
                'academic_period_id' => $period->id,
                'lecturer_id' => $dosen->id,
                'name' => 'A',
                'students' => [$mahasiswa->id],
            ])
            ->assertRedirect(route('classes.index'));

        $class = $course->classes()->firstOrFail();
        $this->assertDatabaseHas('class_student', [
            'course_class_id' => $class->id,
            'student_id' => $mahasiswa->id,
        ]);
        $this->assertTrue($class->students()->whereKey($mahasiswa->id)->exists());
        $this->actingAs($this->admin())
            ->get(route('dosen.classes.show', $class))
            ->assertOk()
            ->assertSee('Mahasiswa Satu')
            ->assertSee('Semester');
    }

    public function test_non_mahasiswa_cannot_be_assigned_into_class(): void
    {
        $dosen = User::factory()->create();
        $dosen->syncRoles('dosen');
        $period = AcademicPeriod::create([
            'academic_year' => '2026/2027',
            'term' => 'ganjil',
            'starts_on' => '2026-09-01',
            'ends_on' => '2026-12-31',
        ]);
        $course = Course::create(['code' => 'IF101', 'name' => 'Dasar Pemrograman']);

        $this->actingAs($this->admin())
            ->post(route('classes.store'), [
                'course_id' => $course->id,
                'academic_period_id' => $period->id,
                'lecturer_id' => $dosen->id,
                'name' => 'A',
                'students' => [$dosen->id],
            ])
            ->assertSessionHasErrors('students');

        $this->assertDatabaseCount('course_classes', 0);
    }

    public function test_admin_can_edit_class_and_participants(): void
    {
        $dosenA = User::factory()->create(['name' => 'Dosen A']);
        $dosenA->syncRoles('dosen');
        $dosenB = User::factory()->create(['name' => 'Dosen B']);
        $dosenB->syncRoles('dosen');
        $mahasiswaA = User::factory()->create(['name' => 'Mahasiswa A']);
        $mahasiswaA->syncRoles('mahasiswa');
        $mahasiswaB = User::factory()->create(['name' => 'Mahasiswa B']);
        $mahasiswaB->syncRoles('mahasiswa');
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
            'lecturer_id' => $dosenA->id,
            'name' => 'A',
        ]);
        $class->students()->attach($mahasiswaA->id, ['enrolled_at' => now()]);

        $admin = $this->admin();
        $this->actingAs($admin)
            ->get(route('classes.index'))
            ->assertOk()
            ->assertSee('Ubah');
        $this->actingAs($admin)
            ->get(route('classes.edit', $class))
            ->assertOk()
            ->assertSee('Mahasiswa A');

        $this->actingAs($admin)
            ->put(route('classes.update', $class), [
                'course_id' => $course->id,
                'academic_period_id' => $period->id,
                'lecturer_id' => $dosenB->id,
                'name' => 'B',
                'students' => [$mahasiswaB->id],
            ])
            ->assertRedirect(route('classes.index'));

        $class->refresh();
        $this->assertSame('B', $class->name);
        $this->assertSame($dosenB->id, $class->lecturer_id);
        $this->assertTrue($class->students()->whereKey($mahasiswaB->id)->exists());
        $this->assertFalse($class->students()->whereKey($mahasiswaA->id)->exists());
        $this->assertNotNull(DB::table('class_student')
            ->where('course_class_id', $class->id)
            ->where('student_id', $mahasiswaA->id)
            ->value('removed_at'));
    }

    public function test_non_admin_cannot_edit_class(): void
    {
        $dosen = User::factory()->create();
        $dosen->syncRoles('dosen');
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
            'lecturer_id' => $dosen->id,
            'name' => 'A',
        ]);

        $this->actingAs($dosen)
            ->get(route('classes.edit', $class))
            ->assertForbidden();
        $this->actingAs($dosen)
            ->put(route('classes.update', $class), [
                'course_id' => $course->id,
                'academic_period_id' => $period->id,
                'lecturer_id' => $dosen->id,
                'name' => 'B',
            ])
            ->assertForbidden();
    }

    public function test_admin_can_manage_academic_periods_with_single_active(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->get(route('periods.index'))
            ->assertOk()
            ->assertSee('Periode Akademik');

        $this->actingAs($admin)
            ->get(route('periods.create'))
            ->assertOk();

        $this->actingAs($admin)
            ->post(route('periods.store'), [
                'academic_year' => '2026/2027',
                'term' => 'ganjil',
                'starts_on' => '2026-09-01',
                'ends_on' => '2026-12-31',
                'is_active' => '1',
            ])
            ->assertRedirect(route('periods.index'));

        $first = AcademicPeriod::where('academic_year', '2026/2027')->where('term', 'ganjil')->firstOrFail();
        $this->assertTrue($first->is_active);

        $this->actingAs($admin)
            ->post(route('periods.store'), [
                'academic_year' => '2026/2027',
                'term' => 'genap',
                'starts_on' => '2027-02-01',
                'ends_on' => '2027-06-30',
                'is_active' => '1',
            ])
            ->assertRedirect(route('periods.index'));

        $second = AcademicPeriod::where('academic_year', '2026/2027')->where('term', 'genap')->firstOrFail();
        $this->assertFalse($first->fresh()->is_active);
        $this->assertTrue($second->is_active);

        $this->actingAs($admin)
            ->put(route('periods.update', $second), [
                'academic_year' => '2026/2027',
                'term' => 'genap',
                'starts_on' => '2027-02-01',
                'ends_on' => '2027-07-15',
                'is_active' => '1',
            ])
            ->assertRedirect(route('periods.index'));

        $this->assertSame('2027-07-15', $second->fresh()->ends_on->format('Y-m-d'));

        $this->actingAs($admin)
            ->delete(route('periods.destroy', $second))
            ->assertRedirect(route('periods.index'))
            ->assertSessionHasErrors('period');
        $this->assertDatabaseHas('academic_periods', ['id' => $second->id]);

        $this->actingAs($admin)
            ->post(route('periods.activate', $first))
            ->assertRedirect(route('periods.index'));

        $this->assertTrue($first->fresh()->is_active);
        $this->assertFalse($second->fresh()->is_active);

        $this->actingAs($admin)
            ->delete(route('periods.destroy', $second))
            ->assertRedirect(route('periods.index'));
        $this->assertDatabaseMissing('academic_periods', ['id' => $second->id]);
    }

    public function test_admin_can_update_and_delete_unused_course(): void
    {
        $admin = $this->admin();
        $dosen = User::factory()->create();
        $dosen->syncRoles('dosen');
        $period = AcademicPeriod::create([
            'academic_year' => '2026/2027',
            'term' => 'ganjil',
            'starts_on' => '2026-09-01',
            'ends_on' => '2026-12-31',
        ]);
        $used = Course::create(['code' => 'IF101', 'name' => 'Lama']);

        $this->actingAs($admin)
            ->put(route('courses.update', $used), ['code' => 'IF101', 'name' => 'Baru'])
            ->assertRedirect(route('courses.index'));
        $this->assertSame('Baru', $used->fresh()->name);

        CourseClass::create([
            'course_id' => $used->id,
            'academic_period_id' => $period->id,
            'lecturer_id' => $dosen->id,
            'name' => 'A',
        ]);

        $this->actingAs($admin)
            ->delete(route('courses.destroy', $used))
            ->assertRedirect(route('courses.index'))
            ->assertSessionHasErrors('course');
        $this->assertDatabaseHas('courses', ['id' => $used->id]);

        $unused = Course::create(['code' => 'IF202', 'name' => 'Kosong']);
        $this->actingAs($admin)
            ->delete(route('courses.destroy', $unused))
            ->assertRedirect(route('courses.index'));
        $this->assertDatabaseMissing('courses', ['id' => $unused->id]);
    }

    public function test_class_with_activity_cannot_be_deleted_and_empty_class_can(): void
    {
        $admin = $this->admin();
        $dosen = User::factory()->create();
        $dosen->syncRoles('dosen');
        $student = User::factory()->create();
        $student->syncRoles('mahasiswa');
        $period = AcademicPeriod::create([
            'academic_year' => '2026/2027',
            'term' => 'ganjil',
            'starts_on' => '2026-09-01',
            'ends_on' => '2026-12-31',
        ]);
        $course = Course::create(['code' => 'IF101', 'name' => 'Dasar Pemrograman']);

        $empty = CourseClass::create([
            'course_id' => $course->id,
            'academic_period_id' => $period->id,
            'lecturer_id' => $dosen->id,
            'name' => 'Kosong',
        ]);

        $this->actingAs($admin)
            ->delete(route('classes.destroy', $empty))
            ->assertRedirect(route('classes.index'));
        $this->assertDatabaseMissing('course_classes', ['id' => $empty->id]);

        $withStudent = CourseClass::create([
            'course_id' => $course->id,
            'academic_period_id' => $period->id,
            'lecturer_id' => $dosen->id,
            'name' => 'Peserta',
        ]);
        $withStudent->students()->attach($student->id, ['enrolled_at' => now()]);

        $withSession = CourseClass::create([
            'course_id' => $course->id,
            'academic_period_id' => $period->id,
            'lecturer_id' => $dosen->id,
            'name' => 'Presensi',
        ]);
        $withSession->attendanceSessions()->create([
            'title' => 'Pertemuan 1',
            'opened_at' => now(),
        ]);

        $withMaterial = CourseClass::create([
            'course_id' => $course->id,
            'academic_period_id' => $period->id,
            'lecturer_id' => $dosen->id,
            'name' => 'Materi',
        ]);
        $withMaterial->materials()->create([
            'title' => 'Materi 1',
            'file_path' => 'materials/a.pdf',
            'original_name' => 'a.pdf',
            'mime_type' => 'application/pdf',
            'file_size' => 100,
        ]);

        $withAssignment = CourseClass::create([
            'course_id' => $course->id,
            'academic_period_id' => $period->id,
            'lecturer_id' => $dosen->id,
            'name' => 'Tugas',
        ]);
        $withAssignment->assignments()->create([
            'title' => 'Tugas 1',
            'type' => 'file',
            'due_at' => now()->addDay(),
        ]);

        $withEvent = CourseClass::create([
            'course_id' => $course->id,
            'academic_period_id' => $period->id,
            'lecturer_id' => $dosen->id,
            'name' => 'Event',
        ]);
        \App\Models\CalendarEvent::create([
            'course_class_id' => $withEvent->id,
            'created_by' => $admin->id,
            'type' => 'akademik',
            'title' => 'Event kelas',
            'starts_at' => now()->addDay(),
        ]);

        foreach ([$withStudent, $withSession, $withMaterial, $withAssignment, $withEvent] as $blocked) {
            $this->actingAs($admin)
                ->delete(route('classes.destroy', $blocked))
                ->assertForbidden();
            $this->assertDatabaseHas('course_classes', ['id' => $blocked->id]);
        }
    }
}
