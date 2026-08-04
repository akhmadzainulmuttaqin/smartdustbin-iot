<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('maintenance_logs', 'is_viewed')) {
            Schema::table('maintenance_logs', function (Blueprint $table) {
                $table->boolean('is_viewed')->default(false);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('maintenance_logs', 'is_viewed')) {
            Schema::table('maintenance_logs', function (Blueprint $table) {
                $table->dropColumn('is_viewed');
            });
        }
    }
};
