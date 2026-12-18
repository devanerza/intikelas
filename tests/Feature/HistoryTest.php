<?php

namespace Tests\Feature;

use App\Models\AcademicPeriod;
use App\Models\Course;
use App\Models\CourseClass;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HistoryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);
    }

    private function user(string $name, string $role, ?int $semester = null): User
    {
        $user = User::factory()->create(['name' => $name, 'semester' => $semester]);
        $user->syncRoles($role);

        return $user;
    }

    private function admin(): User
    {
        return $this->user('Admin Riwayat', 'admin');
    }

    private function period(string $year, string $term): AcademicPeriod
    {
        return AcademicPeriod::create([
            'academic_year' => $year,
            'term' => $term,
            'starts_on' => '2026-09-01',
            'ends_on' => '2026-12-31',
        ]);
    }

    public function test_enrollment_snapshot_survives_class_edit(): void
    {
        $admin = $this->admin();
        $dosenLama = $this->user('Dosen Lama', 'dosen');
        $dosenBaru = $this->user('Dosen Baru', 'dosen');
        $mahasiswaA = $this->user('Ani Rahma', 'mahasiswa', 3);
        $mahasiswaB = $this->user('Budi Santoso', 'mahasiswa', 1);
        $period1 = $this->period('2026/2027', 'ganjil');
        $period2 = $this->period('2027/2028', 'genap');
        $courseA = Course::create(['code' => 'IF101', 'name' => 'Algoritma Dasar']);
        $courseB = Course::create(['code' => 'IF202', 'name' => 'Basis Data Lanjut']);

        $this->actingAs($admin)
            ->post(route('classes.store'), [
                'course_id' => $courseA->id,
                'academic_period_id' => $period1->id,
                'lecturer_id' => $dosenLama->id,
                'name' => 'A',
                'students' => [$mahasiswaA->id],
            ])
            ->assertRedirect(route('classes.index'));

        $class = CourseClass::firstOrFail();
        $this->assertDatabaseHas('class_student', [
            'course_class_id' => $class->id,
            'student_id' => $mahasiswaA->id,
            'semester' => 3,
            'course_id' => $courseA->id,
            'academic_period_id' => $period1->id,
            'lecturer_id' => $dosenLama->id,
        ]);

        $this->actingAs($admin)
            ->put(route('classes.update', $class), [
                'course_id' => $courseB->id,
                'academic_period_id' => $period2->id,
                'lecturer_id' => $dosenBaru->id,
                'name' => 'B',
                'students' => [$mahasiswaA->id, $mahasiswaB->id],
            ])
            ->assertRedirect(route('classes.index'));

        $this->assertDatabaseHas('class_student', [
            'course_class_id' => $class->id,
            'student_id' => $mahasiswaA->id,
            'semester' => 3,
            'course_id' => $courseA->id,
            'academic_period_id' => $period1->id,
            'lecturer_id' => $dosenLama->id,
        ]);
        $this->assertDatabaseHas('class_student', [
            'course_class_id' => $class->id,
            'student_id' => $mahasiswaB->id,
            'semester' => 1,
            'course_id' => $courseB->id,
            'academic_period_id' => $period2->id,
            'lecturer_id' => $dosenBaru->id,
        ]);
    }

    public function test_admin_sees_all_history_and_can_filter(): void
    {
        [$admin, $mahasiswaA, $mahasiswaB, , $courseA] = $this->seedTwoEnrollments();

        $response = $this->actingAs($admin)
            ->get(route('history.index'))
            ->assertOk()
            ->assertSee('Ani Rahma')
            ->assertSee('Budi Santoso')
            ->assertSee('Dosen Lama')
            ->assertSee('2026/2027')
            ->assertSee('Algoritma Dasar');

        $this->assertCount(2, $response->viewData('history')->items());

        $filtered = $this->actingAs($admin)
            ->get(route('history.index', ['tahun' => '2026/2027']))
            ->assertOk();
        $rows = collect($filtered->viewData('history')->items());
        $this->assertCount(1, $rows);
        $this->assertSame($mahasiswaA->id, (int) $rows->first()->student_id);

        $byStudent = $this->actingAs($admin)
            ->get(route('history.index', ['mahasiswa' => $mahasiswaB->id]))
            ->assertOk();
        $this->assertSame($mahasiswaB->id, (int) collect($byStudent->viewData('history')->items())->first()->student_id);

        $byCourse = $this->actingAs($admin)
            ->get(route('history.index', ['mata_kuliah' => $courseA->id]))
            ->assertOk();
        $this->assertSame($mahasiswaA->id, (int) collect($byCourse->viewData('history')->items())->first()->student_id);
    }

    public function test_history_is_scoped_by_role(): void
    {
        [, $mahasiswaA, $mahasiswaB, , , $dosenLama] = $this->seedTwoEnrollments();

        $dosenResponse = $this->actingAs($dosenLama)
            ->get(route('history.index'))
            ->assertOk();
        $dosenRows = collect($dosenResponse->viewData('history')->items());
        $this->assertCount(1, $dosenRows);
        $this->assertSame($mahasiswaA->id, (int) $dosenRows->first()->student_id);

        $mahasiswaResponse = $this->actingAs($mahasiswaB)
            ->get(route('history.index'))
            ->assertOk();
        $mahasiswaRows = collect($mahasiswaResponse->viewData('history')->items());
        $this->assertCount(1, $mahasiswaRows);
        $this->assertSame($mahasiswaB->id, (int) $mahasiswaRows->first()->student_id);
    }

    /**
     * @return array{0: User, 1: User, 2: User, 3: AcademicPeriod, 4: Course, 5: User}
     */
    private function seedTwoEnrollments(): array
    {
        $admin = $this->admin();
        $dosenLama = $this->user('Dosen Lama', 'dosen');
        $dosenBaru = $this->user('Dosen Baru', 'dosen');
        $mahasiswaA = $this->user('Ani Rahma', 'mahasiswa', 3);
        $mahasiswaB = $this->user('Budi Santoso', 'mahasiswa', 1);
        $period1 = $this->period('2026/2027', 'ganjil');
        $period2 = $this->period('2025/2026', 'genap');
        $courseA = Course::create(['code' => 'IF101', 'name' => 'Algoritma Dasar']);
        $courseB = Course::create(['code' => 'IF202', 'name' => 'Basis Data Lanjut']);

        $this->actingAs($admin)
            ->post(route('classes.store'), [
                'course_id' => $courseA->id,
                'academic_period_id' => $period1->id,
                'lecturer_id' => $dosenLama->id,
                'name' => 'A',
                'students' => [$mahasiswaA->id],
            ])
            ->assertRedirect(route('classes.index'));

        $this->actingAs($admin)
            ->post(route('classes.store'), [
                'course_id' => $courseB->id,
                'academic_period_id' => $period2->id,
                'lecturer_id' => $dosenBaru->id,
                'name' => 'B',
                'students' => [$mahasiswaB->id],
            ])
            ->assertRedirect(route('classes.index'));

        return [$admin, $mahasiswaA, $mahasiswaB, $period1, $courseA, $dosenLama];
    }
}
