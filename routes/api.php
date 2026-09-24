<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\API\SensorDataController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// ESP32 Sensor Data Routes
Route::post('/sensor/data', [SensorDataController::class, 'store']);
// Dashboard reads need the logged-in company context (session or API token).
Route::middleware(['web', 'auth:sanctum', 'approved'])->group(function () {
    Route::get('/sensor/device/{device}/latest', [SensorDataController::class, 'getLatest']);
    Route::get('/sensor/device/{device}/history', [SensorDataController::class, 'getHistory']);
    Route::get('/sensor/devices/live', [SensorDataController::class, 'getLiveDevices']);
});

// Telegram Webhook
Route::post('/telegram/webhook', [\App\Http\Controllers\TelegramWebhookController::class, 'handle']);

Route::middleware(['auth:sanctum', 'role:admin'])->prefix('admin/analytics')->name('api.admin.analytics.')->group(function () {
    Route::get('/filling-speed', [AnalyticsController::class, 'getFillingSpeedByArea'])->name('filling-speed');
    Route::get('/capacity-by-area', [AnalyticsController::class, 'getCapacityByArea'])->name('capacity-by-area');
    Route::get('/waste-report-summary', [AnalyticsController::class, 'getWasteReportSummary'])->name('waste-report-summary');
    Route::get('/device-analytics', [AnalyticsController::class, 'getDeviceAnalytics'])->name('device-analytics');
    Route::get('/filling-trend', [AnalyticsController::class, 'getFillingTrend'])->name('filling-trend');
    Route::get('/export', [AnalyticsController::class, 'exportAnalytics'])->name('export');
});
