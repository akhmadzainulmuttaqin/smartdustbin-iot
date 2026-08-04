<?php

namespace App\Console\Commands;

use App\Models\Task;
use Illuminate\Console\Command;

class CheckTasksDb extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:check-tasks-db';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check all tasks in database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('=== ALL TASKS IN DATABASE ===');
        $tasks = Task::all();
        
        foreach ($tasks as $task) {
            $this->line('ID: ' . $task->id . ' | Title: ' . $task->title);
            $this->line('  Source: ' . $task->task_source . ' | Status: ' . $task->status . ' | Assigned To: ' . $task->assigned_to);
            $this->line('  Device ID: ' . $task->device_id);
            $this->line('---');
        }

        $this->info('Total tasks: ' . $tasks->count());
        
        // Show breakdown
        $adminTasks = Task::where('task_source', 'admin')->count();
        $deviceTasks = Task::where('task_source', 'device')->count();
        
        $this->info('Admin tasks: ' . $adminTasks);
        $this->info('Device tasks: ' . $deviceTasks);
    }
}

