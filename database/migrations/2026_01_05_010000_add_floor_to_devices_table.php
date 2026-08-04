<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('devices')) {
            return;
        }

        if (!Schema::hasColumn('devices', 'floor')) {
            Schema::table('devices', function (Blueprint $table) {
                $table->string('floor')->nullable()->after('location');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('devices') && Schema::hasColumn('devices', 'floor')) {
            Schema::table('devices', function (Blueprint $table) {
                $table->dropColumn('floor');
            });
        }
    }
};
