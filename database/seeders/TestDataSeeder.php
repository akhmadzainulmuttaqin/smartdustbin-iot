<?php

namespace Database\Seeders;

use App\Models\Device;
use App\Models\Schedule;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TestDataSeeder extends Seeder
{
    public function run(): void
    {
        // Create an admin user if doesn't exist
        $admin = User::firstOrCreate(
            ['email' => 'admin@smartdustbin.test'],
            [
                'name' => 'Admin User',
                'role' => 'admin',
                'password' => Hash::make('password'),
            ]
        );

        // Create a staff user if doesn't exist
        $staff = User::firstOrCreate(
            ['email' => 'staff@smartdustbin.test'],
            [
                'name' => 'John Smith',
                'role' => 'staff',
                'phone' => '555-0123',
                'password' => Hash::make('password'),
            ]
        );

        // Create sample devices if they don't exist
        $devices = [];
        $deviceData = [
            [
                'serial_number' => 'BIN-001',
                'name' => 'Bin 001',
                'location' => 'Food Court',
                'status' => 'active',
                'capacity' => rand(20, 90),
                'floor' => (string) rand(0, 5),
            ],
            [
                'serial_number' => 'BIN-002',
                'name' => 'Bin 002',
                'location' => 'Parking Lot',
                'status' => 'active',
                'capacity' => rand(20, 90),
                'floor' => (string) rand(0, 5),
            ],
            [
                'serial_number' => 'BIN-003',
                'name' => 'Bin 003',
                'location' => 'Garden Area',
                'status' => 'active',
                'capacity' => rand(20, 90),
                'floor' => (string) rand(0, 5),
            ],
        ];

        foreach ($deviceData as $data) {
            $devices[] = Device::firstOrCreate(
                ['serial_number' => $data['serial_number']],
                $data
            );
        }

        // Create sample tasks assigned to staff
        foreach ([
            ['title' => 'Empty Food Court Bin', 'description' => 'Empty bin at food court'],
            ['title' => 'Check Parking Lot Sensor', 'description' => 'Check sensor at parking lot'],
            ['title' => 'Clean Garden Bin', 'description' => 'Clean bin in garden area'],
        ] as $idx => $taskData) {
            Task::firstOrCreate(
                [
                    'description' => $taskData['description'],
                    'assigned_to' => $staff->id,
                ],
                [
                    'title' => $taskData['title'],
                    'device_id' => $devices[$idx % 3]->id ?? 1,
                    'status' => $idx === 0 ? 'pending' : ($idx === 1 ? 'in_progress' : 'completed'),
                ]
            );
        }

        // Create sample schedules assigned to staff
        Schedule::firstOrCreate(
            [
                'device_id' => $devices[0]->id ?? 1,
                'assigned_to' => $staff->id,
                'date' => now()->addDays(1)->toDateString(),
            ],
            [
                'time' => '09:00:00',
                'priority' => 'Normal',
                'status' => 'Scheduled',
            ]
        );

        Schedule::firstOrCreate(
            [
                'device_id' => $devices[1]->id ?? 1,
                'assigned_to' => $staff->id,
                'date' => now()->addDays(2)->toDateString(),
            ],
            [
                'time' => '14:00:00',
                'priority' => 'Urgent',
                'status' => 'Scheduled',
            ]
        );

        $this->command->info('Test data created successfully!');
        $this->command->line("Admin: admin@smartdustbin.test / password");
        $this->command->line("Staff: staff@smartdustbin.test / password");
    }
}
