<?php

namespace Tests\Feature;

use App\Models\{Company, Device, MaintenanceLog, Schedule, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\{Notification, Storage};
use Tests\TestCase;

class WorkflowRepairTest extends TestCase
{
    use RefreshDatabase;

    private function team(): array
    {
        Notification::fake();
        $company = Company::create(['name' => 'Workflow Company']);
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'approved', 'company_id' => $company->id]);
        $staff = User::factory()->create(['role' => 'staff', 'status' => 'approved', 'company_id' => $company->id]);
        $device = Device::create(['name' => 'Lobby Bin', 'company_id' => $company->id, 'status' => 'active']);
        return [$admin, $staff, $device];
    }

    private function photo(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent('evidence.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jRZkAAAAASUVORK5CYII='));
    }

    public function test_admin_can_create_edit_disable_and_delete_a_schedule(): void
    {
        [$admin, $staff, $device] = $this->team();
        $this->actingAs($admin);
        $this->get('/admin/schedules')->assertOk();
        $this->get('/admin/schedules/create')->assertOk();
        $data = ['device_id' => $device->id, 'assigned_to' => $staff->id, 'date' => '2026-10-01', 'time' => '09:30', 'priority' => 'Urgent', 'active' => 1];
        $this->post('/admin/schedules', $data)->assertSessionHasNoErrors()->assertRedirect(route('admin.schedules.index'));
        $schedule = Schedule::firstOrFail();
        $this->assertSame('Scheduled', $schedule->status);
        $this->get('/admin/schedules/'.$schedule->id.'/edit')->assertOk();
        unset($data['active']);
        $data['status'] = 'In Progress';
        $this->put('/admin/schedules/'.$schedule->id, $data)->assertSessionHasNoErrors()->assertRedirect();
        $this->assertFalse($schedule->fresh()->active);
        $this->assertSame('In Progress', $schedule->fresh()->status);
        $this->delete('/admin/schedules/'.$schedule->id)->assertRedirect();
        $this->assertDatabaseMissing('schedules', ['id' => $schedule->id]);
    }

    public function test_staff_can_complete_own_active_schedule_but_not_another_staff_schedule(): void
    {
        [$admin, $staff, $device] = $this->team();
        $schedule = Schedule::create(['device_id' => $device->id, 'assigned_to' => $staff->id, 'priority' => 'urgent', 'status' => 'scheduled', 'active' => true]);
        $this->actingAs($staff)->get('/staff/schedules')->assertOk()->assertSee('URGENT')->assertSee('SCHEDULED')->assertDontSee('UNKNOWN');
        $this->post('/staff/schedules/'.$schedule->id.'/status', ['status' => 'Completed'])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertSame('Completed', $schedule->fresh()->status);
        $this->get('/staff/history')->assertOk()->assertViewHas('completedSchedules', fn ($schedules) => $schedules->contains('id', $schedule->id));
        $other = User::factory()->create(['role' => 'staff', 'status' => 'approved', 'company_id' => $staff->company_id]);
        $this->actingAs($other)->post('/staff/schedules/'.$schedule->id.'/status', ['status' => 'Scheduled'])->assertForbidden();
        $this->actingAs($staff);
        $schedule->update(['active' => false]);
        $this->post('/staff/schedules/'.$schedule->id.'/status', ['status' => 'Scheduled'])->assertForbidden();
    }

    public function test_schedule_access_and_assignment_are_limited_to_the_company(): void
    {
        [$admin, $staff, $device] = $this->team();
        [$otherAdmin, $otherStaff, $otherDevice] = $this->team();
        $schedule = Schedule::create(['device_id' => $otherDevice->id, 'assigned_to' => $otherStaff->id]);
        $this->actingAs($admin)->get('/admin/schedules')->assertOk()->assertViewHas('schedules', fn ($items) => $items->total() === 0);
        $this->get('/admin/schedules/'.$schedule->id.'/edit')->assertNotFound();
        $this->put('/admin/schedules/'.$schedule->id, [])->assertNotFound();
        $this->delete('/admin/schedules/'.$schedule->id)->assertNotFound();
        $this->post('/admin/schedules', ['device_id' => $otherDevice->id, 'assigned_to' => $otherStaff->id, 'priority' => 'Normal'])->assertSessionHasErrors(['device_id', 'assigned_to']);
        $this->post('/admin/schedules', ['device_id' => $device->id, 'assigned_to' => $admin->id, 'priority' => 'Normal'])->assertSessionHasErrors('assigned_to');
        $this->actingAs($staff)->post('/staff/schedules/'.$schedule->id.'/status', ['status' => 'Completed'])->assertNotFound();
    }

    public function test_report_upload_saves_photo_and_updates_device_together(): void
    {
        Storage::fake('public');
        [$admin, $staff, $device] = $this->team();
        $this->actingAs($staff)->post('/staff/report', ['device_id' => $device->id, 'problem_category' => 'Sensor', 'staff_review' => 'Reading is stuck', 'evidence_image' => $this->photo()])->assertSessionHasNoErrors()->assertRedirect(route('staff.report'));
        $report = MaintenanceLog::firstOrFail();
        $this->assertEquals($staff->company_id, $report->company_id);
        $this->assertSame('maintenance', $device->fresh()->status);
        Storage::disk('public')->assertExists($report->evidence_image_path);
    }

    public function test_report_cannot_reference_another_company_device_or_save_an_orphan_photo(): void
    {
        Storage::fake('public');
        [$admin, $staff, $device] = $this->team();
        [$otherAdmin, $otherStaff, $otherDevice] = $this->team();
        $this->actingAs($staff)->post('/staff/report', ['device_id' => $otherDevice->id, 'problem_category' => 'Sensor', 'staff_review' => 'Wrong device', 'evidence_image' => $this->photo()])->assertSessionHasErrors('device_id');
        $this->assertDatabaseCount('maintenance_logs', 0);
        $this->assertSame([], Storage::disk('public')->allFiles());
        $this->assertDatabaseHas('devices', ['id' => $otherDevice->id, 'status' => 'active']);
    }

    public function test_report_inbox_keeps_unopened_reports_unread(): void
    {
        [$admin, $staff, $device] = $this->team();
        $reports = collect(range(1, 16))->map(fn ($n) => MaintenanceLog::create(['device_id' => $device->id, 'reporter_id' => $staff->id, 'company_id' => $staff->company_id, 'problem_category' => 'Sensor', 'description' => 'Report '.$n, 'is_viewed' => false]));
        $this->actingAs($admin)->get('/admin/reports')->assertOk()->assertViewHas('activeReportsCount', 16);
        $this->assertSame(16, MaintenanceLog::where('is_viewed', false)->count());
        $this->get('/admin/reports/'.$reports->first()->id)->assertOk()->assertSee('Assign repair task');
        $this->assertSame(15, MaintenanceLog::where('is_viewed', false)->count());
        $this->get('/admin/reports/'.$reports->first()->id)->assertOk();
        $this->assertSame(15, MaintenanceLog::where('is_viewed', false)->count());
    }

    public function test_sensor_history_rejects_invalid_limits_without_server_errors(): void
    {
        [$admin, $staff, $device] = $this->team();
        $this->actingAs($admin)->getJson('/api/sensor/device/'.$device->id.'/history?days=bad&limit=-1')->assertUnprocessable()->assertJsonValidationErrors(['days', 'limit']);
        $this->getJson('/api/sensor/device/'.$device->id.'/history?days=7&limit=10')->assertOk()->assertJsonPath('count', 0);
    }

    public function test_analytics_validates_filters_and_downloads_an_empty_pdf(): void
    {
        [$admin] = $this->team();
        $this->actingAs($admin)->getJson('/admin/analytics/capacity-by-area?days=bad')->assertUnprocessable()->assertJsonValidationErrors('days');
        $this->getJson('/admin/analytics/export?start_date=invalid')->assertUnprocessable()->assertJsonValidationErrors('start_date');
        $this->getJson('/admin/analytics/export?start_date=2026-10-01&end_date=2026-09-01')->assertUnprocessable()->assertJsonValidationErrors('end_date');
        $response = $this->get('/admin/analytics/export?start_date=2026-09-01&end_date=2026-10-01');
        $response->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $response->getContent());
    }

    public function test_saved_staff_phone_is_displayed_and_legacy_input_is_validated(): void
    {
        [$admin, $staff] = $this->team();
        $this->actingAs($staff)->post('/staff/profile/update', ['name' => $staff->name, 'email' => $staff->email, 'phone_number' => '+60123456789'])->assertSessionHasNoErrors()->assertRedirect();
        $this->get('/staff/profile')->assertOk()->assertSee('+60123456789');
        $this->post('/staff/profile/update', ['name' => $staff->name, 'email' => $staff->email, 'phone' => str_repeat('1', 30)])->assertSessionHasErrors('phone_number');
        $this->assertSame('+60123456789', $staff->fresh()->phone_number);
    }
}
