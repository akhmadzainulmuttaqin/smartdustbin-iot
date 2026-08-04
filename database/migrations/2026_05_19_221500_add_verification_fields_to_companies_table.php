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
        Schema::table('companies', function (Blueprint $table) {
            $table->string('registration_number')->nullable()->after('name');
            $table->string('email')->nullable()->after('phone');
            $table->string('ssm_certificate_path')->nullable()->after('report');
            $table->string('business_license_path')->nullable()->after('ssm_certificate_path');
            $table->string('tax_document_path')->nullable()->after('business_license_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn([
                'registration_number',
                'email',
                'ssm_certificate_path',
                'business_license_path',
                'tax_document_path',
            ]);
        });
    }
};
