<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BinClearanceLog extends Model
{
    use HasFactory;

    protected $fillable = ['device_id', 'cleared_by', 'cleared_at', 'waste_weight', 'status', 'notes'];

    public function device()
    {
        return $this->belongsTo(Device::class);
    }

    public function clearedBy()
    {
        return $this->belongsTo(User::class, 'cleared_by');
    }
}
