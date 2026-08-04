<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StaffPerformanceLog extends Model
{
    use HasFactory;

    protected $fillable = ['staff_id', 'year', 'month', 'tasks_assigned', 'tasks_completed', 'schedules_completed', 'completion_rate'];

    public function staff()
    {
        return $this->belongsTo(User::class, 'staff_id');
    }

    public function getMonthNameAttribute()
    {
        return date('F', mktime(0, 0, 0, $this->month, 1));
    }
}
