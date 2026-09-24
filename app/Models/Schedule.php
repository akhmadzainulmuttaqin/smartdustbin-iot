<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        // Schedules belong to the company that owns their device.
        static::addGlobalScope('company', function (\Illuminate\Database\Eloquent\Builder $query) {
            if (auth()->check() && !auth()->user()->isSuperAdmin()) {
                $query->whereHas('device', fn ($device) => $device->where('company_id', auth()->user()->company_id ?? 0));
            }
        });
    }

    protected function status(): \Illuminate\Database\Eloquent\Casts\Attribute
    {
        $normalize = fn ($value) => match (strtolower(str_replace(['_', '-'], ' ', $value ?? 'Scheduled'))) {
            'in progress' => 'In Progress',
            'completed' => 'Completed',
            default => 'Scheduled',
        };
        return \Illuminate\Database\Eloquent\Casts\Attribute::make(get: $normalize, set: $normalize);
    }

    protected function priority(): \Illuminate\Database\Eloquent\Casts\Attribute
    {
        $normalize = fn ($value) => strtolower($value ?? 'Normal') === 'urgent' ? 'Urgent' : 'Normal';
        return \Illuminate\Database\Eloquent\Casts\Attribute::make(get: $normalize, set: $normalize);
    }

    protected $fillable = [
        'device_id',
        'day_of_week',
        'date',
        'time',
        'assigned_to',
        'priority',
        'status',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
        'date' => 'date',
    ];

    public function device()
    {
        return $this->belongsTo(Device::class);
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
