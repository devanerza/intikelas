<?php

namespace Tests\Feature;

use App\Models\AcademicPeriod;
use App\Models\Course;
use App\Models\CourseClass;
use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class PhaseTwoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        RateLimiter::for('login', fn (Request $request) => Limit::perMinute(5)->by('test'));
    }

    private function seedRoles(): void
    {
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);
    }

    public function test_registration_is_disabled(): void
    {
        $this->get('/register')->assertNotFound();
    }

    public function test_inactive_user_cannot_login(): void
    {
        $this->seedRoles();
        $user = User::factory()->create([
            'email' => 'nonaktif@test.test',
            'password' => bcrypt('password'),
            'is_active' => false,
        ]);
        $user->syncRoles('mahasiswa');

        $response = $this->postJson('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors('email');
        $this->assertGuest();
    }

    public function test_lecturer_cannot_view_another_lecturers_class(): void
    {
        $this->seedRoles();

        $dosenA = User::factory()->create(['name' => 'Dosen A']);
        $dosenA->syncRoles('dosen');
        $dosenB = User::factory()->create(['name' => 'Dosen B']);
        $dosenB->syncRoles('dosen');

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
            'lecturer_id' => $dosenB->id,
            'name' => 'B',
        ]);

        $this->actingAs($dosenA)
            ->get("/dosen/kelas/{$class->id}")
            ->assertForbidden();
    }

    public function test_lecturer_can_view_own_class(): void
    {
        $this->seedRoles();

        $dosen = User::factory()->create(['name' => 'Dosen']);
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
            ->get("/dosen/kelas/{$class->id}")
            ->assertOk();
    }
}
