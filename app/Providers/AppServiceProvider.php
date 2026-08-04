<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \Illuminate\Support\Facades\View::composer('layouts.admin', function ($view) {
            $count = 0;
            if (\Illuminate\Support\Facades\Schema::hasTable('maintenance_logs') && 
                \Illuminate\Support\Facades\Schema::hasColumn('maintenance_logs', 'is_viewed')) {
                $count = \App\Models\MaintenanceLog::where('is_viewed', false)->count();
            }
            $view->with('activeReportsCount', $count);
        });
    }
}
