<?php

namespace App\Models;

use App\Models\Scopes\TenantScope;
use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    use HasFactory, BelongsToTenant;

    protected static function booted()
    {
        static::addGlobalScope(new TenantScope);
    }

    protected $fillable = [
        'name',
        'serial_number',
        'location',
        'status',
        'capacity',
        'floor',
        'last_seen',
        'capacity_alert_sent',
        'company_id',
    ];

    protected $casts = [
        'last_seen' => 'datetime',
    ];

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

    public function sensorData()
    {
        return $this->hasMany(SensorData::class);
    }
}
