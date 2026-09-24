<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::transaction(function () {
            // Only recover an unambiguous legacy installation with one admin.
            // Never combine orphan records when multiple companies/admins exist.
            if (DB::table('companies')->exists()
                || DB::table('users')->where('role', 'admin')->count() !== 1) {
                return;
            }
            $admin = DB::table('users')->where('role', 'admin')->first();
            if ($admin->company_id !== null || $admin->status !== 'approved') {
                return;
            }
            $companyId = DB::table('companies')->insertGetId([
                'name' => 'Main Workspace', 'created_at' => now(), 'updated_at' => now(),
            ]);
            DB::table('users')->whereNull('company_id')->whereIn('role', ['admin', 'staff'])
                ->update(['company_id' => $companyId]);
            foreach (['buildings', 'devices', 'tasks', 'maintenance_logs'] as $table) {
                DB::table($table)->whereNull('company_id')->update(['company_id' => $companyId]);
            }
        });
    }

    public function down(): void
    {
        // Preserve recovered ownership and any records added after the repair.
    }
};
