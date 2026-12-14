<?php

namespace Database\Seeders;

use App\Models\AcademicPeriod;
use App\Models\Course;
use App\Models\CourseClass;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TestDataSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@intikelas.test'],
            ['name' => 'Admin', 'password' => Hash::make('password'), 'is_active' => true, 'must_change_password' => false]
        );
        $admin->syncRoles('admin');

        $dosenA = User::firstOrCreate(
            ['email' => 'dosen.a@intikelas.test'],
            ['name' => 'Dosen A', 'password' => Hash::make('password'), 'identity_number' => 'NIDN001', 'is_active' => true, 'must_change_password' => false]
        );
        $dosenA->syncRoles('dosen');

        $dosenB = User::firstOrCreate(
            ['email' => 'dosen.b@intikelas.test'],
            ['name' => 'Dosen B', 'password' => Hash::make('password'), 'identity_number' => 'NIDN002', 'is_active' => true, 'must_change_password' => false]
        );
        $dosenB->syncRoles('dosen');

        $mahasiswa = User::firstOrCreate(
            ['email' => 'mahasiswa@intikelas.test'],
            ['name' => 'Mahasiswa', 'password' => Hash::make('password'), 'identity_number' => 'NIM001', 'semester' => 3, 'is_active' => true, 'must_change_password' => false]
        );
        $mahasiswa->syncRoles('mahasiswa');

        $nonaktif = User::firstOrCreate(
            ['email' => 'nonaktif@intikelas.test'],
            ['name' => 'Akun Nonaktif', 'password' => Hash::make('password'), 'is_active' => false, 'must_change_password' => false]
        );
        $nonaktif->syncRoles('mahasiswa');

        $period = AcademicPeriod::firstOrCreate(
            ['academic_year' => '2026/2027', 'term' => 'ganjil'],
            ['starts_on' => '2026-09-01', 'ends_on' => '2026-12-31', 'is_active' => true]
        );

        $course = Course::firstOrCreate(
            ['code' => 'IF101'],
            ['name' => 'Dasar Pemrograman']
        );

        $classA = CourseClass::firstOrCreate(
            ['course_id' => $course->id, 'academic_period_id' => $period->id, 'name' => 'A'],
            ['lecturer_id' => $dosenA->id]
        );

        $classB = CourseClass::firstOrCreate(
            ['course_id' => $course->id, 'academic_period_id' => $period->id, 'name' => 'B'],
            ['lecturer_id' => $dosenB->id]
        );

        $classA->students()->syncWithoutDetaching([$mahasiswa->id => ['enrolled_at' => now()]]);
    }
}
