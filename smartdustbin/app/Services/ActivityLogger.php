<?php

namespace App\Services;

use App\Models\AdminActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class ActivityLogger
{
    /**
     * Log a device creation activity
     */
    public static function logDeviceCreated(array $deviceData, $deviceId = null)
    {
        $serial = $deviceData['serial_number'] ?? 'N/A';
        $location = $deviceData['location'] ?? 'N/A';
        
        return self::logActivity(
            activity_type: 'device_created',
            entity_type: 'device',
            entity_id: $deviceId,
            description: "Device '{$deviceData['name']}' (Serial: {$serial}) has been created at location '{$location}'",
            newValues: $deviceData
        );
    }

    /**
     * Log a device update activity
     */
    public static function logDeviceUpdated($device, array $oldData, array $newData)
    {
        $changes = [];
        foreach ($newData as $key => $value) {
            if (isset($oldData[$key]) && $oldData[$key] != $value) {
                $changes[$key] = [
                    'old' => $oldData[$key],
                    'new' => $value,
                ];
            }
        }

        $changesDescription = collect($changes)
            ->map(fn($change, $key) => "{$key}: '{$change['old']}' → '{$change['new']}'")
            ->join(', ');

        return self::logActivity(
            activity_type: 'device_updated',
            entity_type: 'device',
            entity_id: $device->id,
            description: "Device '{$device->name}' has been updated. Changes: {$changesDescription}",
            oldValues: $oldData,
            newValues: $newData
        );
    }

    /**
     * Log a device deletion activity
     */
    public static function logDeviceDeleted($device)
    {
        $serial = $device->serial_number ?? 'N/A';
        $location = $device->location ?? 'N/A';
        
        return self::logActivity(
            activity_type: 'device_deleted',
            entity_type: 'device',
            entity_id: $device->id,
            description: "Device '{$device->name}' (Serial: {$serial}) at location '{$location}' has been deleted",
            oldValues: $device->attributesToArray()
        );
    }

    /**
     * Log a user creation activity
     */
    public static function logUserCreated(array $userData, $userId = null)
    {
        return self::logActivity(
            activity_type: 'user_created',
            entity_type: 'user',
            entity_id: $userId,
            description: "User '{$userData['name']}' (Email: {$userData['email']}) with role '{$userData['role']}' has been created",
            newValues: $userData
        );
    }

    /**
     * Log a user update activity
     */
    public static function logUserUpdated($user, array $oldData, array $newData)
    {
        $changes = [];
        foreach ($newData as $key => $value) {
            if (isset($oldData[$key]) && $oldData[$key] != $value) {
                $changes[$key] = [
                    'old' => $oldData[$key],
                    'new' => $value,
                ];
            }
        }

        $changesDescription = collect($changes)
            ->map(fn($change, $key) => "{$key}: '{$change['old']}' → '{$change['new']}'")
            ->join(', ');

        return self::logActivity(
            activity_type: 'user_updated',
            entity_type: 'user',
            entity_id: $user->id,
            description: "User '{$user->name}' has been updated. Changes: {$changesDescription}",
            oldValues: $oldData,
            newValues: $newData
        );
    }

    /**
     * Log a user deletion activity
     */
    public static function logUserDeleted($user)
    {
        return self::logActivity(
            activity_type: 'user_deleted',
            entity_type: 'user',
            entity_id: $user->id,
            description: "User '{$user->name}' (Email: {$user->email}) with role '{$user->role}' has been deleted",
            oldValues: $user->attributesToArray()
        );
    }

    /**
     * Log system configuration changes
     */
    public static function logConfigChanged(string $configKey, $oldValue, $newValue, string $description = '')
    {
        return self::logActivity(
            activity_type: 'config_changed',
            entity_type: 'system',
            entity_id: null,
            description: $description ?: "System configuration '{$configKey}' has been changed from '{$oldValue}' to '{$newValue}'",
            oldValues: [$configKey => $oldValue],
            newValues: [$configKey => $newValue]
        );
    }

    /**
     * Core method to log activity
     */
    private static function logActivity(
        string $activity_type,
        string $entity_type,
        ?int $entity_id,
        string $description,
        ?array $oldValues = null,
        ?array $newValues = null
    ) {
        $user = Auth::user();

        if (!$user || !in_array($user->role, ['admin'])) {
            return null;
        }

        return AdminActivityLog::create([
            'user_id' => $user->id,
            'activity_type' => $activity_type,
            'entity_type' => $entity_type,
            'entity_id' => $entity_id,
            'description' => $description,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }
}
