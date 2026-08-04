<?php

namespace App\Services;

use App\Models\Device;
use App\Models\WasteReport;
use Carbon\Carbon;

class AnalyticsService
{
    public function getFillingSpeedByArea($days = 7, $area = null)
    {
        $startDate = Carbon::now()->subDays($days)->startOfDay();
        $endDate = Carbon::now()->endOfDay();

        $query = WasteReport::dateRange($startDate, $endDate);

        if ($area) {
            $query->byArea($area);
        }

        $reports = $query->orderBy('reported_at')->get();
        
        $groupedByDay = $reports->groupBy(function ($report) {
            return $report->reported_at->format('Y-m-d');
        });

        $labels = [];
        $avgSpeeds = [];
        $maxSpeeds = [];

        foreach ($groupedByDay as $day => $dayReports) {
            $labels[] = $day;
            $avgSpeeds[] = round($dayReports->avg('fill_speed'), 2);
            $maxSpeeds[] = round($dayReports->max('fill_speed'), 2);
        }

        return [
            'labels' => $labels,
            'avgSpeeds' => $avgSpeeds,
            'maxSpeeds' => $maxSpeeds,
        ];
    }

    public function getCapacityByArea($days = 7)
    {
        // 1. Get historical averages from SensorData
        $startDate = Carbon::now()->subDays($days)->startOfDay();
        $averages = \App\Models\SensorData::join('devices', 'sensor_data.device_id', '=', 'devices.id')
            ->where('sensor_data.created_at', '>=', $startDate)
            ->groupBy('devices.location')
            ->selectRaw('devices.location, AVG(sensor_data.capacity_level) as avg_capacity')
            ->pluck('avg_capacity', 'location');

        // 2. Get ALL distinct areas from Devices (to ensure new areas appear instantly)
        $areas = Device::whereNotNull('location')->distinct()->pluck('location');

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
        $startDate = Carbon::now()->subDays($days)->startOfDay();

        return WasteReport::dateRange($startDate, now())
            ->selectRaw('area, AVG(capacity_level) as avg_capacity, MAX(fill_speed) as max_speed, COUNT(*) as report_count')
            ->groupBy('area')
            ->orderByRaw('avg_capacity DESC')
            ->get()
            ->map(fn($item) => [
                'area' => $item->area,
                'avg_capacity' => round($item->avg_capacity, 1),
                'max_speed' => round($item->max_speed, 1),
                'report_count' => $item->report_count,
            ]);
    }

    public function getDeviceAnalytics($days = 7, $area = null)
    {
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
                'avg_capacity' => round($item->avg_capacity, 1),
                'max_fill_speed' => round($item->max_fill_speed, 1),
                'report_count' => $item->report_count,
            ]);
    }

    public function getFillingTrend($days = 7, $area = null)
    {
        $startDate = Carbon::now()->subDays($days)->startOfDay();

        $query = WasteReport::dateRange($startDate, now());

        if ($area) {
            $query->byArea($area);
        }

        $reports = $query->orderBy('reported_at')->get();

        $labels = $reports->map(fn($r) => $r->reported_at->format('M d, H:i'))->unique()->values()->toArray();
        $capacities = $reports->map(fn($r) => round($r->capacity_level, 1))->toArray();

        return [
            'labels' => $labels,
            'capacities' => $capacities,
        ];
    }

    public function getAreas()
    {
        return Device::distinct('location')->pluck('location')->filter()->toArray();
    }
}
