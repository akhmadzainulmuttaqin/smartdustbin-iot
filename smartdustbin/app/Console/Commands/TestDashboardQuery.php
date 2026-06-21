<?php

namespace App\Console\Commands;

use App\Models\Task;
use App\Models\User;
use Illuminate\Console\Command;

class TestDashboardQuery extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:test-dashboard-query';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test the exact dashboard query logic';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $user = User::find(2); // ahmad (staff)
        
        if (!$user) {
            $this->error('User not found!');
            return;
        }

        $this->info('Testing for user: ' . $user->name . ' (ID: ' . $user->id . ')');
        $this->line('---');

        // Test admin tasks query
        $adminTasks = Task::where('assigned_to', $user->id)
            ->where('task_source', 'admin')
            ->whereIn('status', ['pending', 'in_progress'])
            ->orderBy('created_at', 'desc')
            ->get();

        $this->info('Admin Tasks Count: ' . $adminTasks->count());
        foreach ($adminTasks as $task) {
            $this->line('  - ID: ' . $task->id . ', Title: ' . $task->title . ', Source: ' . $task->task_source);
        }

        // Test device tasks query
        $deviceTasks = Task::where('assigned_to', $user->id)
            ->where('task_source', 'device')
            ->whereIn('status', ['pending', 'in_progress'])
            ->orderBy('created_at', 'desc')
            ->get();

        $this->info('Device Tasks Count: ' . $deviceTasks->count());
        foreach ($deviceTasks as $task) {
            $this->line('  - ID: ' . $task->id . ', Title: ' . $task->title . ', Source: ' . $task->task_source);
        }
    }
}

