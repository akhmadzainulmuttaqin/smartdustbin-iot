<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WasteTrend extends Model
{
    use HasFactory;

    protected $fillable = ['device_id', 'year', 'month', 'total_waste_weight', 'avg_bin_capacity', 'clearance_count', 'full_events'];

    public function device()
    {
        return $this->belongsTo(Device::class);
    }

    public function getMonthNameAttribute()
    {
        return date('F', mktime(0, 0, 0, $this->month, 1));
    }
}
