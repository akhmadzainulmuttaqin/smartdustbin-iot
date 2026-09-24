<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class TaskWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_task_can_be_created_and_updated_without_a_schedule(): void
    {
        Notification::fake();
        $company = Company::create(['name' => 'Task Test']);
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'approved', 'company_id' => $company->id]);
        $staff = User::factory()->create(['role' => 'staff', 'status' => 'approved', 'company_id' => $company->id]);
        $this->actingAs($admin)->post('/admin/tasks', [
            'title' => 'Collect waste', 'status' => 'in_progress', 'assigned_to' => $staff->id,
        ])->assertSessionHasNoErrors()->assertRedirect(route('admin.tasks.index'));

        $task = Task::firstOrFail();
        $this->assertSame('in_progress', $task->status);
        $this->assertNull($task->scheduled_at);
        $this->put('/admin/tasks/'.$task->id, [
            'title' => 'Collect waste today', 'status' => 'in_progress',
        ])->assertSessionHasNoErrors()->assertRedirect(route('admin.tasks.index'));

        $this->actingAs($staff)->get('/staff/dashboard')->assertOk()->assertSee('Collect waste today');
        $this->post('/staff/tasks/'.$task->id.'/status', ['status' => 'completed'])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertSame('completed', $task->fresh()->status);
    }

    public function test_legacy_in_progress_tasks_remain_visible_to_staff(): void
    {
        Notification::fake();
        $company = Company::create(['name' => 'Legacy Task Test']);
        $staff = User::factory()->create(['role' => 'staff', 'status' => 'approved', 'company_id' => $company->id]);
        $task = Task::create(['title' => 'Legacy active task', 'status' => 'pending', 'assigned_to' => $staff->id, 'company_id' => $company->id]);
        DB::table('tasks')->where('id', $task->id)->update(['status' => 'in-progress']);

        $this->actingAs($staff)->get('/staff/dashboard')->assertOk()->assertSee('Legacy active task');
        $this->assertSame('in_progress', $task->fresh()->status);
    }

    public function test_admin_cannot_assign_tasks_to_another_company(): void
    {
        Notification::fake();
        $company = Company::create(['name' => 'Company A']);
        $other = Company::create(['name' => 'Company B']);
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'approved', 'company_id' => $company->id]);
        $staff = User::factory()->create(['role' => 'staff', 'status' => 'approved', 'company_id' => $other->id]);

        $this->actingAs($admin)->post('/admin/tasks', [
            'title' => 'Wrong company', 'status' => 'pending', 'assigned_to' => $staff->id, 'scheduled_at' => null,
        ])->assertSessionHasErrors('assigned_to');
        $this->assertDatabaseCount('tasks', 0);
    }
}
