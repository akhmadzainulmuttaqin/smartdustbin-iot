<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Building;
use App\Models\Device;
use App\Models\MaintenanceLog;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class WorkspacePagesTest extends TestCase
{
    use RefreshDatabase;

    public static function pages(): array
    {
        $pages = [];
        foreach ([
            'admin' => ['dashboard', 'users', 'users/create', 'devices', 'devices/create', 'tasks', 'tasks/create', 'buildings', 'buildings/create', 'reports', 'analytics', 'history', 'history/collection-records', 'history/admin-activities', 'profile', 'profile/edit'],
            'staff' => ['dashboard', 'report', 'history', 'profile', 'profile/edit'],
            'super-admin' => ['dashboard', 'admins', 'admins/create'],
        ] as $prefix => $paths) {
            foreach ($paths as $path) {
                $pages[$prefix.'/'.$path] = [str_replace('-', '_', $prefix), '/'.$prefix.'/'.$path];
            }
        }

        return $pages;
    }

    #[DataProvider('pages')]
    public function test_workspace_pages_render_for_their_role(string $role, string $path): void
    {
        $this->withoutExceptionHandling();
        Notification::fake();
        $company = Company::create(['name' => 'Workspace Test']);
        $user = User::factory()->create(['role' => $role, 'status' => 'approved', 'company_id' => $company->id]);
        $staff = $role === 'staff' ? $user : User::factory()->create(['role' => 'staff', 'status' => 'approved', 'company_id' => $company->id]);
        Building::create(['name' => 'Lobby', 'floor' => 'G', 'status' => 'active', 'company_id' => $company->id]);
        $device = Device::create(['name' => 'Lobby bin', 'location' => 'Lobby', 'floor' => 'G', 'capacity' => 25, 'company_id' => $company->id]);
        Task::create(['title' => 'Collection complete', 'status' => 'completed', 'device_id' => $device->id, 'assigned_to' => $staff->id, 'company_id' => $company->id]);
        MaintenanceLog::create(['device_id' => $device->id, 'reporter_id' => $staff->id, 'problem_category' => 'Sensor', 'description' => 'Check reading', 'company_id' => $company->id]);

        $this->actingAs($user)->get($path)->assertOk();
    }

    public function test_registration_page_renders_with_a_fresh_database(): void
    {
        $this->get('/register')->assertOk()->assertSee('Create Account');
    }

    public function test_edit_and_report_detail_pages_render(): void
    {
        $this->withoutExceptionHandling();
        Notification::fake();
        $company = Company::create(['name' => 'Edit Test']);
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'approved', 'company_id' => $company->id]);
        $staff = User::factory()->create(['role' => 'staff', 'status' => 'approved', 'company_id' => $company->id]);
        $building = Building::create(['name' => 'Lobby', 'status' => 'active', 'company_id' => $company->id]);
        $device = Device::create(['name' => 'Lobby bin', 'company_id' => $company->id]);
        $task = Task::create(['title' => 'Collect', 'status' => 'in_progress', 'assigned_to' => $staff->id, 'company_id' => $company->id]);
        $report = MaintenanceLog::create(['device_id' => $device->id, 'reporter_id' => $staff->id, 'problem_category' => 'Sensor', 'description' => 'Check reading', 'company_id' => $company->id]);
        $this->actingAs($admin);
        foreach (['users/'.$staff->id, 'users/'.$staff->id.'/edit', 'buildings/'.$building->id, 'buildings/'.$building->id.'/edit', 'devices/'.$device->id, 'devices/'.$device->id.'/edit', 'tasks/'.$task->id, 'tasks/'.$task->id.'/edit', 'reports/'.$report->id] as $path) {
            $this->get('/admin/'.$path)->assertOk();
        }
    }
}
