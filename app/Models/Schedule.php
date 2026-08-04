<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;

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
