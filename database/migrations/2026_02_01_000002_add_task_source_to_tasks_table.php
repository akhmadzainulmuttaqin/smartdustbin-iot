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
        if (!Schema::hasColumn('tasks', 'task_source')) {
            Schema::table('tasks', function (Blueprint $table) {
                $table->enum('task_source', ['admin', 'device'])->default('admin')->after('status')->comment('Source of task: admin-assigned or device-triggered');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('tasks', 'task_source')) {
            Schema::table('tasks', function (Blueprint $table) {
                $table->dropColumn('task_source');
            });
        }
    }
};
