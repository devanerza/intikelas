<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'users.manage',
            'academics.manage',
            'classes.manage',
            'attendance.manage',
            'attendance.view',
            'attendance.checkin',
            'materials.manage',
            'materials.view',
            'assignments.manage',
            'submissions.create',
            'grades.manage',
            'grades.view',
            'events.manage',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin->syncPermissions([
            'users.manage',
            'academics.manage',
            'classes.manage',
            'attendance.view',
            'materials.view',
            'events.manage',
        ]);

        $dosen = Role::firstOrCreate(['name' => 'dosen', 'guard_name' => 'web']);
        $dosen->syncPermissions([
            'attendance.manage',
            'attendance.view',
            'materials.manage',
            'materials.view',
            'assignments.manage',
            'grades.manage',
            'events.manage',
        ]);

        $mahasiswa = Role::firstOrCreate(['name' => 'mahasiswa', 'guard_name' => 'web']);
        $mahasiswa->syncPermissions([
            'attendance.checkin',
            'attendance.view',
            'materials.view',
            'submissions.create',
            'grades.view',
        ]);
    }
}
