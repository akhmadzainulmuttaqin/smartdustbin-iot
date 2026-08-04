<?php

namespace App\Console\Commands;

use App\Models\Task;
use Illuminate\Console\Command;

class CheckTaskProofs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:check-task-proofs';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check task proof image paths in database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $tasks = Task::whereNotNull('proof_image')->get();
        
        $this->info('Tasks with proof images:');
        $this->line('---');
        
        foreach ($tasks as $task) {
            $path = $task->proof_image;
            $fullPath = storage_path('app/public/' . $path);
            $fileExists = file_exists($fullPath);
            $assetUrl = asset('storage/' . $path);
            
            $this->line('Task #' . $task->id . ':');
            $this->line('  DB Path: ' . $path);
            $this->line('  Full Path: ' . $fullPath);
            $this->line('  File Exists: ' . ($fileExists ? 'YES ✓' : 'NO ✗'));
            $this->line('  Asset URL: ' . $assetUrl);
            $this->line('---');
        }
    }
}

