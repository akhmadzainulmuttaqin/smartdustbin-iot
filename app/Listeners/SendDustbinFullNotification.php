<?php

namespace App\Listeners;

use App\Events\DustbinFull;
use App\Models\User;
use App\Notifications\DustbinFullNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendDustbinFullNotification implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(DustbinFull $event): void
    {
        $device = $event->device;

        // Get all staff members
        $staffMembers = User::where('role', 'staff')->get();

        // Send notification to each staff member
        foreach ($staffMembers as $staff) {
            $staff->notify(new DustbinFullNotification($device));
        }
    }
}
