<?php

namespace App\Console\Commands;

use App\Models\Task;
use Illuminate\Console\Command;

class TestTaskDevice extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:test-task-device';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test task device relationship';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $task = Task::find(2);
        
        if (!$task) {
            $this->error('Task not found!');
            return;
        }

        $this->info('Task: ' . $task->title);
        $this->info('Task ID: ' . $task->id);
        $this->info('Task Source: ' . $task->task_source);
        $this->info('Task Status: ' . $task->status);
        $this->info('Task assigned_to: ' . $task->assigned_to);
        $this->info('Task device_id: ' . $task->device_id);
        
        if ($task->device) {
            $this->info('Device Name: ' . $task->device->name);
            $this->info('Device Location: ' . $task->device->location);
        } else {
            $this->warn('Device relationship is NULL!');
        }
    }
}

