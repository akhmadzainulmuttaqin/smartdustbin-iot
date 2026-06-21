<?php

namespace App\Console\Commands;

use App\Models\Device;
use App\Models\WasteReport;
use Carbon\Carbon;
use Illuminate\Console\Command;

class GenerateWasteReports extends Command
{
    protected $signature = 'analytics:generate-reports {--days=30 : Number of days of historical data to generate}';
    protected $description = 'Generate sample waste report data for testing analytics';

    public function handle()
    {
        $days = (int) $this->option('days');
        $devices = Device::where('status', 'active')->orWhereNull('status')->get();

        if ($devices->isEmpty()) {
            $this->error('No devices found. Please create devices first.');
            return;
        }

        $this->info("Generating waste reports for {$days} days across " . $devices->count() . ' devices...');

        $areas = ['Area A', 'Area B', 'Area C', 'Area D', 'Area E', 'Main Hall', 'Storage'];

        $startDate = Carbon::now()->subDays($days)->startOfDay();

        $count = 0;

        for ($d = 0; $d < $days; $d++) {
            $date = $startDate->clone()->addDays($d);

            foreach ($devices as $device) {
                $readingsPerDay = rand(4, 6);
                $currentCapacity = rand(10, 30);

                for ($i = 0; $i < $readingsPerDay; $i++) {
                    $hour = rand(0, 23);
                    $minute = rand(0, 59);

                    $currentCapacity = min(100, $currentCapacity + rand(3, 15));
                    $fillSpeed = rand(2, 12);

                    $area = $areas[array_rand($areas)];

                    WasteReport::create([
                        'device_id' => $device->id,
                        'area' => $area,
                        'capacity_level' => $currentCapacity,
                        'fill_speed' => $fillSpeed,
                        'reported_at' => $date->clone()->setHour($hour)->setMinute($minute),
                    ]);

                    $count++;
                }
            }

            if (($d + 1) % 5 === 0) {
                $this->line("  Generated reports for day " . ($d + 1) . "/{$days}");
            }
        }

        $this->info("\n✓ Successfully generated {$count} waste reports!");
    }
}
