<?php

namespace Tests\Feature;

use App\Models\AcademicPeriod;
use App\Models\Assignment;
use App\Models\AttendanceSession;
use App\Models\CalendarEvent;
use App\Models\Course;
use App\Models\CourseClass;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PhaseFiveTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);
    }

    private function classWith(array $roles, bool $createClass = true): array
    {
        $users = [];
        foreach ($roles as $role) {
            $user = User::factory()->create(['name' => ucfirst($role)]);
            $user->syncRoles($role);
            $users[$role] = $user;
        }

        if (! $createClass) {
            return [null, $users];
        }

        if (! isset($users['dosen'])) {
            $dosen = User::factory()->create(['name' => 'Dosen']);
            $dosen->syncRoles('dosen');
        } else {
            $dosen = $users['dosen'];
        }

        $period = AcademicPeriod::create([
            'academic_year' => '2026/2027',
            'term' => 'ganjil',
            'starts_on' => '2026-09-01',
            'ends_on' => '2026-12-31',
            'is_active' => true,
        ]);
        $course = Course::create(['code' => 'IF101', 'name' => 'Dasar Pemrograman']);
        $class = CourseClass::create([
            'course_id' => $course->id,
            'academic_period_id' => $period->id,
            'lecturer_id' => $dosen->id,
            'name' => 'A',
        ]);

        if (isset($users['mahasiswa'])) {
            $class->students()->attach($users['mahasiswa']->id, ['enrolled_at' => now()]);
        }

        return [$class, $users];
    }

    public function test_assignment_deadline_appears_in_student_calendar(): void
    {
        [$class, $users] = $this->classWith(['dosen', 'mahasiswa']);

        $this->actingAs($users['dosen'])->post(route('assignments.store', $class), [
            'title' => 'Tugas Kalender',
            'type' => 'file',
            'due_at' => now()->addDays(2)->format('Y-m-d H:i:s'),
        ])->assertRedirect();

        $this->actingAs($users['mahasiswa'])
            ->get(route('calendar.index'))
            ->assertOk()
            ->assertSee('Deadline: Tugas Kalender');
    }

    public function test_attendance_session_appears_in_calendar(): void
    {
        [$class, $users] = $this->classWith(['dosen', 'mahasiswa']);
        AttendanceSession::create([
            'course_class_id' => $class->id,
            'title' => 'Pertemuan 1',
            'opened_at' => now(),
        ]);

        $this->actingAs($users['mahasiswa'])
            ->get(route('calendar.index'))
            ->assertOk()
            ->assertSee('Presensi: Pertemuan 1');
    }

    public function test_lecturer_cannot_edit_admin_event(): void
    {
        [$class, $users] = $this->classWith(['admin', 'dosen']);
        $event = CalendarEvent::create([
            'course_class_id' => $class->id,
            'created_by' => $users['admin']->id,
            'type' => 'akademik',
            'title' => 'Libur',
            'starts_at' => now()->addDay(),
        ]);

        $this->actingAs($users['dosen'])
            ->get(route('calendar.edit', $event))
            ->assertForbidden();

        $this->actingAs($users['dosen'])
            ->put(route('calendar.update', $event), [
                'type' => 'akademik',
                'title' => 'Diubah',
                'starts_at' => now()->addDay()->format('Y-m-d H:i:s'),
            ])
            ->assertForbidden();
    }

    public function test_admin_can_manage_all_event_types(): void
    {
        [, $users] = $this->classWith(['admin'], false);

        $this->actingAs($users['admin'])->post(route('calendar.store'), [
            'course_class_id' => '',
            'type' => 'uts',
            'title' => 'UTS Ganjil',
            'starts_at' => now()->addDays(3)->format('Y-m-d H:i:s'),
        ])->assertRedirect();

        $this->assertDatabaseHas('calendar_events', ['title' => 'UTS Ganjil', 'type' => 'uts']);
    }

    public function test_lecturer_can_only_create_perkuliahan_for_own_class(): void
    {
        [$class, $users] = $this->classWith(['dosen', 'mahasiswa']);
        $other = CourseClass::create([
            'course_id' => $class->course_id,
            'academic_period_id' => $class->academic_period_id,
            'lecturer_id' => $users['mahasiswa']->id,
            'name' => 'B',
        ]);

        $this->actingAs($users['dosen'])->post(route('calendar.store'), [
            'course_class_id' => $other->id,
            'type' => 'perkuliahan',
            'title' => 'Kelas orang lain',
            'starts_at' => now()->addDay()->format('Y-m-d H:i:s'),
        ])->assertForbidden();

        $this->actingAs($users['dosen'])->post(route('calendar.store'), [
            'course_class_id' => $class->id,
            'type' => 'uts',
            'title' => 'Ujian',
            'starts_at' => now()->addDay()->format('Y-m-d H:i:s'),
        ])->assertRedirect();

        $this->assertDatabaseHas('calendar_events', [
            'title' => 'Ujian',
            'type' => 'perkuliahan',
            'created_by' => $users['dosen']->id,
        ]);
    }

    public function test_class_event_hidden_from_non_member(): void
    {
        [$class, $users] = $this->classWith(['dosen']);
        $outsider = User::factory()->create();
        $outsider->syncRoles('mahasiswa');

        CalendarEvent::create([
            'course_class_id' => $class->id,
            'created_by' => $users['dosen']->id,
            'type' => 'perkuliahan',
            'title' => 'Rahasia kelas',
            'starts_at' => now()->addDay(),
        ]);
        CalendarEvent::create([
            'created_by' => $users['dosen']->id,
            'type' => 'pengumuman',
            'title' => 'Pengumuman umum',
            'starts_at' => now()->addDay(),
        ]);

        $this->actingAs($outsider)
            ->get(route('calendar.index'))
            ->assertOk()
            ->assertDontSee('Rahasia kelas')
            ->assertSee('Pengumuman umum');
    }

    public function test_dashboard_shows_real_counts_per_role(): void
    {
        [$class, $users] = $this->classWith(['admin', 'dosen', 'mahasiswa']);
        Assignment::create([
            'course_class_id' => $class->id,
            'title' => 'Tugas dekat',
            'type' => 'file',
            'due_at' => now()->addDays(2),
        ]);

        $this->actingAs($users['admin'])->get(route('dashboard'))
            ->assertOk()->assertSee('1 dosen, 1 mahasiswa, 1 kelas');

        $this->actingAs($users['dosen'])->get(route('dashboard'))
            ->assertOk()->assertSee('1 kelas diampu');

        $this->actingAs($users['mahasiswa'])->get(route('dashboard'))
            ->assertOk()->assertSee('1 kelas diikuti')->assertSee('1 tugas dalam tujuh hari ke depan');
    }

    public function test_admin_can_create_account_and_class(): void
    {
        [$class, $users] = $this->classWith(['admin']);

        $this->actingAs($users['admin'])->post(route('users.store'), [
            'name' => 'Dosen Baru',
            'email' => 'dosen.baru@intikelas.test',
            'identity_number' => 'D002',
            'role' => 'dosen',
        ])->assertRedirect();

        $this->assertDatabaseHas('users', ['email' => 'dosen.baru@intikelas.test']);

        $this->actingAs($users['admin'])->post(route('classes.store'), [
            'course_id' => $class->course_id,
            'academic_period_id' => $class->academic_period_id,
            'lecturer_id' => User::where('email', 'dosen.baru@intikelas.test')->firstOrFail()->id,
            'name' => 'B',
        ])->assertRedirect();

        $this->assertDatabaseHas('course_classes', ['name' => 'B']);
    }

    public function test_password_change_clears_must_change_flag(): void
    {
        $user = User::factory()->create(['must_change_password' => true]);
        $user->syncRoles('mahasiswa');

        $this->actingAs($user)
            ->put(route('user-password.update'), [
                'current_password' => 'password',
                'password' => 'password-baru-123',
                'password_confirmation' => 'password-baru-123',
            ])
            ->assertRedirect();

        $this->assertFalse($user->fresh()->must_change_password);
    }

    public function test_non_admin_cannot_manage_users(): void
    {
        [, $users] = $this->classWith(['dosen']);

        $this->actingAs($users['dosen'])->get(route('users.index'))->assertForbidden();
    }

    public function test_calendar_create_button_visibility_and_essay_form_has_question_slots(): void
    {
        [$class, $users] = $this->classWith(['admin', 'dosen', 'mahasiswa']);

        $this->actingAs($users['mahasiswa'])
            ->get(route('calendar.index'))
            ->assertOk()
            ->assertDontSee('Tambah Event');

        $this->actingAs($users['mahasiswa'])
            ->get(route('calendar.create'))
            ->assertForbidden();

        foreach (['admin', 'dosen'] as $role) {
            $this->actingAs($users[$role])
                ->get(route('calendar.index'))
                ->assertOk()
                ->assertSee('Tambah Event');
        }

        $this->actingAs($users['dosen'])
            ->get(route('calendar.create'))
            ->assertOk()
            ->assertSee('Dosen hanya dapat membuat kegiatan perkuliahan.');

        $this->actingAs($users['dosen'])
            ->get(route('assignments.create', $class))
            ->assertOk()
            ->assertSee('Tambah Pertanyaan')
            ->assertSee('maksimal 10 pertanyaan');
    }

    public function test_invalid_calendar_month_falls_back_to_current_month(): void
    {
        [, $users] = $this->classWith(['mahasiswa']);

        $response = $this->actingAs($users['mahasiswa'])
            ->get(route('calendar.index', ['month' => '2026-13']))
            ->assertOk();

        $this->assertSame(now()->format('Y-m'), $response->viewData('month')->format('Y-m'));
    }

    public function test_admin_cannot_deactivate_own_account(): void
    {
        [, $users] = $this->classWith(['admin']);

        $this->actingAs($users['admin'])
            ->post(route('users.deactivate', $users['admin']))
            ->assertRedirect(route('users.index'))
            ->assertSessionHasErrors('user');

        $this->assertTrue($users['admin']->fresh()->is_active);
    }

    public function test_role_is_locked_when_account_has_removed_enrollment_history(): void
    {
        [$class, $users] = $this->classWith(['admin', 'dosen', 'mahasiswa']);
        $class->students()->detach($users['mahasiswa']->id);
        $class->students()->attach($users['mahasiswa']->id, ['enrolled_at' => now(), 'removed_at' => now()]);

        $this->actingAs($users['admin'])
            ->put(route('users.update', $users['mahasiswa']), [
                'name' => $users['mahasiswa']->name,
                'email' => $users['mahasiswa']->email,
                'role' => 'dosen',
            ])
            ->assertSessionHasErrors('role');

        $this->assertTrue($users['mahasiswa']->fresh()->hasRole('mahasiswa'));
    }

    public function test_inactive_users_are_excluded_from_selectors_and_dashboard_counts(): void
    {
        $admin = User::factory()->create(['name' => 'Admin']);
        $admin->syncRoles('admin');
        $activeDosen = User::factory()->create(['name' => 'Dosen Aktif']);
        $activeDosen->syncRoles('dosen');
        $inactiveDosen = User::factory()->create(['name' => 'Dosen Nonaktif', 'is_active' => false]);
        $inactiveDosen->syncRoles('dosen');
        $activeStudent = User::factory()->create(['name' => 'Mahasiswa Aktif']);
        $activeStudent->syncRoles('mahasiswa');
        $inactiveStudent = User::factory()->create(['name' => 'Mahasiswa Nonaktif', 'is_active' => false]);
        $inactiveStudent->syncRoles('mahasiswa');

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('1 dosen, 1 mahasiswa, 0 kelas');

        $this->actingAs($admin)
            ->get(route('classes.create'))
            ->assertOk()
            ->assertSee('Dosen Aktif')
            ->assertDontSee('Dosen Nonaktif')
            ->assertSee('Mahasiswa Aktif')
            ->assertDontSee('Mahasiswa Nonaktif');
    }
}
