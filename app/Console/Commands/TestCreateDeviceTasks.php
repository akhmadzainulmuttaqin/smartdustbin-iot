<?php

namespace App\Console\Commands;

use App\Models\Device;
use App\Models\Task;
use App\Models\User;
use Illuminate\Console\Command;

class TestCreateDeviceTasks extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:test-create-device-tasks';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test creating device tasks when bin is full';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Testing device task creation...');

        // Get all staff
        $staff = User::where('role', 'staff')->get();
        $this->info('Found ' . $staff->count() . ' staff members');

        foreach ($staff as $s) {
            $this->line('  - ID: ' . $s->id . ', Name: ' . $s->name);
        }

        // Get device
        $device = Device::first();
        if (!$device) {
            $this->error('No device found!');
            return;
        }

        $this->info('Testing with device: ' . $device->name . ' (ID: ' . $device->id . ')');

        // Simulate creating tasks
        foreach ($staff as $s) {
            $existingTask = Task::where('assigned_to', $s->id)
                ->where('device_id', $device->id)
                ->where('task_source', 'device')
                ->whereIn('status', ['pending', 'in_progress'])
                ->first();

            if ($existingTask) {
                $this->warn('Task already exists for staff ' . $s->name . ' (Task ID: ' . $existingTask->id . ')');
            } else {
                $task = Task::create([
                    'title' => "Empty {$device->name} - Capacity at {$device->capacity}%",
                    'description' => "The dustbin '{$device->name}' at {$device->location} has reached {$device->capacity}% capacity. Please empty it as soon as possible.",
                    'device_id' => $device->id,
                    'assigned_to' => $s->id,
                    'status' => 'pending',
                    'task_source' => 'device',
                ]);
                $this->line('✓ Created task ID ' . $task->id . ' for staff ' . $s->name);
            }
        }

        // Show all device tasks
        $deviceTasks = Task::where('task_source', 'device')->get();
        $this->info('Total device tasks in database: ' . $deviceTasks->count());
    }
}
