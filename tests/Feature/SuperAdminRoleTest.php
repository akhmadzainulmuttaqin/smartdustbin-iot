<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SuperAdminRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_login_and_home_use_the_new_dashboard(): void
    {
        $user = User::factory()->create([
            'role' => 'super_admin', 'status' => 'approved', 'password' => Hash::make('test-password'),
        ]);

        $this->post('/login', ['email' => $user->email, 'password' => 'test-password'])
            ->assertRedirect('/super-admin/dashboard');
        $this->get('/home')->assertRedirect('/super-admin/dashboard');
        $this->get('/super-admin/dashboard')->assertOk()->assertSee('Super Admin');
        $this->assertTrue($user->isSuperAdmin());
    }

    public function test_legacy_role_migrates_without_changing_other_accounts(): void
    {
        $user = User::factory()->create(['role' => 'super_admin', 'status' => 'approved']);
        $staff = User::factory()->create(['role' => 'staff']);
        DB::table('users')->where('id', $user->id)->update(['role' => 'system_admin']);

        $this->assertTrue($user->fresh()->isSuperAdmin());
        $migration = require database_path('migrations/2026_09_24_080000_rename_system_admin_role_to_super_admin.php');
        $migration->up();
        $this->assertDatabaseHas('users', ['id' => $user->id, 'role' => 'super_admin']);
        $this->assertDatabaseHas('users', ['id' => $staff->id, 'role' => 'staff']);
        $migration->down();
        $this->assertDatabaseHas('users', ['id' => $user->id, 'role' => 'system_admin']);
    }

    public function test_legacy_bookmarks_redirect_and_super_admin_keeps_cross_company_access(): void
    {
        $first = Company::create(['name' => 'First company']);
        $second = Company::create(['name' => 'Second company']);
        User::factory()->create(['role' => 'admin', 'company_id' => $first->id]);
        User::factory()->create(['role' => 'admin', 'company_id' => $second->id]);
        $user = User::factory()->create(['role' => 'super_admin', 'status' => 'approved']);
        $this->actingAs($user);

        foreach (['dashboard', 'admins', 'admins/create'] as $page) {
            $this->get('/system-admin/'.$page)->assertRedirect('/super-admin/'.$page);
        }
        $this->assertSame(2, User::where('role', 'admin')->count());
    }

    public function test_regular_admins_and_staff_cannot_access_super_admin_routes(): void
    {
        foreach (['admin', 'staff'] as $role) {
            $user = User::factory()->create(['role' => $role, 'status' => 'approved']);
            $this->actingAs($user)->get('/super-admin/dashboard')->assertForbidden();
            $this->get('/system-admin/dashboard')->assertForbidden();
        }
    }
}
