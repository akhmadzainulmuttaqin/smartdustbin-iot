<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schedules', function (Blueprint $table) {
            if (!Schema::hasColumn('schedules', 'date')) {
                $table->date('date')->nullable()->after('device_id');
            }
            if (!Schema::hasColumn('schedules', 'priority')) {
                $table->string('priority')->default('Normal')->after('assigned_to');
            }
            if (!Schema::hasColumn('schedules', 'status')) {
                $table->string('status')->default('Scheduled')->after('priority');
            }
        });
    }

    public function down(): void
    {
        Schema::table('schedules', function (Blueprint $table) {
            if (Schema::hasColumn('schedules', 'status')) {
                $table->dropColumn('status');
            }
            if (Schema::hasColumn('schedules', 'priority')) {
                $table->dropColumn('priority');
            }
            if (Schema::hasColumn('schedules', 'date')) {
                $table->dropColumn('date');
            }
        });
    }
};
