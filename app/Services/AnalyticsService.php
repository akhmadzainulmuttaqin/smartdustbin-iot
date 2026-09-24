<?php

namespace App\Services;

use App\Models\Device;
use App\Models\WasteReport;
use App\Models\SensorData;
use Carbon\Carbon;

class AnalyticsService
{
    public function getFillingSpeedByArea($days = 7, $area = null)
    {
        try {
            $startDate = Carbon::now()->subDays($days)->startOfDay();
            $endDate = Carbon::now()->endOfDay();

            $query = WasteReport::dateRange($startDate, $endDate);

            if ($area) {
                $query->byArea($area);
            }

            $reports = $query->orderBy('reported_at')->get();
        } catch (\Exception $e) {
            $reports = collect();
        }

        $groupedByDay = $reports->groupBy(function ($report) {
            return $report->reported_at ? $report->reported_at->format('Y-m-d') : '';
        });

        $labels = [];
        $avgSpeeds = [];
        $maxSpeeds = [];

        foreach ($groupedByDay as $day => $dayReports) {
            if (!$day) continue;
            $labels[] = $day;
            $avgSpeeds[] = round($dayReports->avg('fill_speed') ?? 0, 2);
            $maxSpeeds[] = round($dayReports->max('fill_speed') ?? 0, 2);
        }

        return [
            'labels' => $labels,
            'avgSpeeds' => $avgSpeeds,
            'maxSpeeds' => $maxSpeeds,
        ];
    }

    public function getCapacityByArea($days = 7)
    {
        $averages = collect();
        try {
            // 1. Get historical averages from SensorData
            $startDate = Carbon::now()->subDays($days)->startOfDay();
            $averages = SensorData::join('devices', 'sensor_data.device_id', '=', 'devices.id')
                ->whereHas('device')
                ->where('sensor_data.created_at', '>=', $startDate)
                ->groupBy('devices.location')
                ->selectRaw('devices.location, AVG(sensor_data.capacity_level) as avg_capacity')
                ->pluck('avg_capacity', 'location');
        } catch (\Exception $e) {
            $averages = collect();
        }

        // 2. Get ALL distinct areas from Devices (to ensure new areas appear instantly)
        try {
            $areas = Device::whereNotNull('location')->distinct()->pluck('location');
        } catch (\Exception $e) {
            $areas = collect();
        }

        // 3. Merge data
        $data = $areas->map(function($area) use ($averages) {
            return [
                'area' => $area,
                'avg_capacity' => round($averages[$area] ?? 0, 1) // default to 0 if no history
            ];
        });

        return [
            'areas' => $data->pluck('area')->toArray(),
            'capacities' => $data->pluck('avg_capacity')->toArray(),
        ];
    }

    public function getWasteReportSummary($days = 7)
    {
        try {
            $startDate = Carbon::now()->subDays($days)->startOfDay();

            return WasteReport::dateRange($startDate, now())
                ->selectRaw('area, AVG(capacity_level) as avg_capacity, MAX(fill_speed) as max_speed, COUNT(*) as report_count')
                ->groupBy('area')
                ->orderByRaw('avg_capacity DESC')
                ->get()
                ->map(fn($item) => [
                    'area' => $item->area,
                    'avg_capacity' => round($item->avg_capacity ?? 0, 1),
                    'max_speed' => round($item->max_speed ?? 0, 1),
                    'report_count' => $item->report_count,
                ]);
        } catch (\Exception $e) {
            return collect();
        }
    }

    public function getDeviceAnalytics($days = 7, $area = null)
    {
        try {
            $startDate = Carbon::now()->subDays($days)->startOfDay();

            $query = WasteReport::dateRange($startDate, now());

            if ($area) {
                $query->byArea($area);
            }

            return $query->with('device')
                ->selectRaw('device_id, AVG(capacity_level) as avg_capacity, MAX(fill_speed) as max_fill_speed, COUNT(*) as report_count')
                ->groupBy('device_id')
                ->get()
                ->map(fn($item) => [
                    'id' => $item->device_id,
                    'name' => $item->device->name ?? 'Unknown',
                    'location' => $item->device->location ?? 'N/A',
                    'avg_capacity' => round($item->avg_capacity ?? 0, 1),
                    'max_fill_speed' => round($item->max_fill_speed ?? 0, 1),
                    'report_count' => $item->report_count,
                ]);
        } catch (\Exception $e) {
            return collect();
        }
    }

    public function getFillingTrend($days = 7, $area = null)
    {
        try {
            $startDate = Carbon::now()->subDays($days)->startOfDay();

            $query = WasteReport::dateRange($startDate, now());

            if ($area) {
                $query->byArea($area);
            }

            $reports = $query->orderBy('reported_at')->get();
        } catch (\Exception $e) {
            $reports = collect();
        }

        $labels = $reports->map(fn($r) => $r->reported_at ? $r->reported_at->format('M d, H:i') : '')->filter()->unique()->values()->toArray();
        $capacities = $reports->map(fn($r) => round($r->capacity_level ?? 0, 1))->toArray();

        return [
            'labels' => $labels,
            'capacities' => $capacities,
        ];
    }

    public function getAreas()
    {
        try {
            return Device::distinct('location')->pluck('location')->filter()->toArray();
        } catch (\Exception $e) {
            return [];
        }
    }
}
