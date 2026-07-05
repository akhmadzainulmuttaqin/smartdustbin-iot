<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 
        'address', 
        'phone', 
        'report', 
        'registration_number', 
        'email', 
        'ssm_certificate_path', 
        'business_license_path', 
        'tax_document_path'
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function devices()
    {
        return $this->hasMany(Device::class);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }
}
