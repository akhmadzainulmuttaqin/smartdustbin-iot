<?php

namespace App\Models;

use App\Models\Scopes\TenantScope;
use App\Traits\BelongsToTenant;
use App\Notifications\TaskAssignedNotification;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory, BelongsToTenant;

    protected $fillable = [
        'title',
        'description',
        'location',
        'assigned_to',
        'device_id',
        'scheduled_at',
        'status',
        'task_source',
        'proof_image',
        'company_id',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
    ];

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();

        static::addGlobalScope(new TenantScope);

        // Send notification when task is created or assigned
        static::created(function ($task) {
            if ($task->assigned_to) {
                $task->assignee?->notify(new TaskAssignedNotification($task));
            }
        });

        // Send notification when task is reassigned
        static::updated(function ($task) {
            // Check if assigned_to field was changed and is now set
            if ($task->isDirty('assigned_to') && $task->assigned_to) {
                $task->assignee?->notify(new TaskAssignedNotification($task));
            }
        });
    }

    public function device()
    {
        return $this->belongsTo(Device::class);
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
