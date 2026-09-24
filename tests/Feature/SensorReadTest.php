<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Device;
use App\Models\SensorData;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SensorReadTest extends TestCase
{
    use RefreshDatabase;

    public function test_sensor_reads_require_authentication_and_only_return_own_company(): void
    {
        $first = Company::create(['name' => 'First']);
        $second = Company::create(['name' => 'Second']);
        $user = User::factory()->create(['role' => 'admin', 'status' => 'approved', 'company_id' => $first->id]);
        $device = Device::create(['name' => 'Own bin', 'location' => 'Lobby', 'company_id' => $first->id]);
        $other = Device::create(['name' => 'Other bin', 'location' => 'Lobby', 'company_id' => $second->id]);
        SensorData::create(['device_id' => $device->id, 'capacity_level' => 20]);
        SensorData::create(['device_id' => $other->id, 'capacity_level' => 90]);

        $this->getJson('/api/sensor/devices/live')->assertUnauthorized();
        $this->getJson('/api/sensor/device/'.$device->id.'/latest')->assertUnauthorized();
        $this->getJson('/api/sensor/device/'.$device->id.'/history')->assertUnauthorized();

        $this->actingAs($user)->getJson('/api/sensor/devices/live')
            ->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.id', $device->id);
        $this->getJson('/api/sensor/device/'.$other->id.'/latest')->assertNotFound();
        $this->getJson('/api/sensor/device/'.$other->id.'/history')->assertNotFound();
        $this->getJson('/api/sensor/device/'.$device->id.'/latest')->assertOk()->assertJsonPath('data.device_id', $device->id);
        $this->getJson('/admin/analytics/capacity-by-area')->assertOk()->assertJsonPath('capacities.0', 20);
        $this->assertSame('/admin/analytics/capacity-by-area', route('admin.analytics.capacity-by-area', [], false));
    }
}
