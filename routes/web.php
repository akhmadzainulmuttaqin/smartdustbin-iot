<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\Admin\UsersController;
use App\Http\Controllers\Admin\DeviceController;
use App\Http\Controllers\Admin\TaskController;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\HistoryController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\BuildingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/waiting-approval', function () {
    return view('auth.waiting-approval');
})->name('waiting-approval');

Auth::routes();

use App\Http\Controllers\Auth\CompanySetupController;

Route::get('/company-setup', [CompanySetupController::class, 'show'])->name('company-setup');
Route::post('/company-setup', [CompanySetupController::class, 'store'])->name('company-setup.store');

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// routes/web.php

use App\Http\Controllers\SystemAdminController;

// Admin routes
Route::middleware(['auth', 'role:system_admin'])->prefix('system-admin')->group(function () {
    Route::get('/dashboard', [SystemAdminController::class, 'dashboard'])->name('system-admin.dashboard');
    Route::get('/admins', [SystemAdminController::class, 'manageAdmins'])->name('system-admin.admins.index');
    Route::get('/admins/create', [SystemAdminController::class, 'createAdmin'])->name('system-admin.admins.create');
    Route::post('/admins', [SystemAdminController::class, 'storeAdmin'])->name('system-admin.admins.store');
    Route::post('/admins/{user}/approve', [SystemAdminController::class, 'approveAdmin'])->name('system-admin.admins.approve');
    Route::post('/admins/{user}/reject', [SystemAdminController::class, 'rejectAdmin'])->name('system-admin.admins.reject');
    Route::delete('/admins/{user}', [SystemAdminController::class, 'deleteAdmin'])->name('system-admin.admins.delete');
});

// Admin routes
Route::middleware(['auth', 'role:admin', 'approved'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // User management
    Route::resource('users', UsersController::class, ['as' => 'admin']);

    // Devices
    Route::resource('devices', DeviceController::class, ['as' => 'admin']);

    // Tasks
    Route::resource('tasks', TaskController::class, ['as' => 'admin']);

    // Analytics
    Route::get('analytics/export', [AnalyticsController::class, 'exportAnalytics'])->name('admin.analytics.export');
    Route::get('analytics', [AnalyticsController::class, 'index'])->name('admin.analytics.index');
    Route::get('analytics/capacity-by-area', [AnalyticsController::class, 'getCapacityByArea'])->name('admin.analytics.capacity-by-area');
    Route::get('analytics/filling-speed', [AnalyticsController::class, 'getFillingSpeedByArea'])->name('admin.analytics.filling-speed');
    Route::get('analytics/waste-report-summary', [AnalyticsController::class, 'getWasteReportSummary'])->name('admin.analytics.waste-report-summary');
    Route::get('analytics/device-analytics', [AnalyticsController::class, 'getDeviceAnalytics'])->name('admin.analytics.device-analytics');
    Route::get('analytics/filling-trend', [AnalyticsController::class, 'getFillingTrend'])->name('admin.analytics.filling-trend');

    // History
    Route::prefix('history')->group(function () {
        Route::get('/', [HistoryController::class, 'index'])->name('admin.history.index');
        Route::get('/collection-records', [HistoryController::class, 'collectionRecords'])->name('admin.history.collection-records');
        Route::get('/admin-activities', [HistoryController::class, 'adminActivities'])->name('admin.history.admin-activities');
    });

    // Reports
    Route::resource('reports', ReportController::class, ['as' => 'admin']);

    // Buildings
    Route::resource('buildings', BuildingController::class, ['as' => 'admin']);

    // Profile management
    Route::get('/profile', [AdminController::class, 'profile'])->name('admin.profile');
    Route::get('/profile/edit', [AdminController::class, 'editProfile'])->name('admin.profile.edit');
    Route::post('/profile/update', [AdminController::class, 'updateProfile'])->name('admin.profile.update');
    Route::post('/profile/password', [AdminController::class, 'changePassword'])->name('admin.profile.password');
});

// Staff routes
Route::middleware(['auth', 'role:staff', 'approved'])->prefix('staff')->group(function () {
    Route::get('/dashboard', [StaffController::class, 'dashboard'])->name('staff.dashboard');
    
    // Profile management (read/edit own profile)
    Route::get('/profile', [StaffController::class, 'profile'])->name('staff.profile');
    Route::get('/profile/edit', [StaffController::class, 'editProfile'])->name('staff.profile.edit');
    Route::post('/profile/update', [StaffController::class, 'updateProfile'])->name('staff.profile.update');
    
    // Update task status
    Route::post('/tasks/{task}/status', [StaffController::class, 'updateTaskStatus'])->name('staff.tasks.updateStatus');
    
    // Change password
    Route::post('/profile/password', [StaffController::class, 'changePassword'])->name('staff.profile.password');
    
    // Report Device Problem
    Route::get('/report', [StaffController::class, 'report'])->name('staff.report');
    Route::post('/report', [StaffController::class, 'storeReport'])->name('staff.report.store');

    // History page
    Route::get('/history', [StaffController::class, 'history'])->name('staff.history');
});
