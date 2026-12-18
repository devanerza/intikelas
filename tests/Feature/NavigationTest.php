<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NavigationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);
    }

    public function test_dashboard_shows_menu_for_every_authenticated_role(): void
    {
        foreach (['admin', 'dosen', 'mahasiswa'] as $role) {
            $user = User::factory()->create();
            $user->syncRoles($role);

            $this->actingAs($user)
                ->get(route('dashboard'))
                ->assertOk()
                ->assertSee('Menu utama')
                ->assertSee('IntiKelas')
                ->assertSee('Kelas Saya')
                ->assertSee(route('classes.index'))
                ->assertSee(route('attendance.recap'));
        }
    }

    public function test_class_list_is_reachable_for_every_role(): void
    {
        foreach (['admin', 'dosen', 'mahasiswa'] as $role) {
            $user = User::factory()->create();
            $user->syncRoles($role);

            $this->actingAs($user)
                ->get(route('classes.index'))
                ->assertOk()
                ->assertSee('Kelas Saya');
        }
    }
}
