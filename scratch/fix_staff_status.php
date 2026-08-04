<?php

use App\Models\User;
use Illuminate\Support\Facades\Log;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$affected = User::where('role', 'staff')
    ->where('status', 'pending')
    ->update(['status' => 'approved']);

echo "Successfully approved $affected staff members who were pending.\n";
Log::info("Bulk approved $affected staff members via fix script.");
