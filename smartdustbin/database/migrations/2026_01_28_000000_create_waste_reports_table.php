<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('waste_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('device_id')->constrained('devices')->onDelete('cascade');
            $table->string('area')->nullable();
            $table->decimal('capacity_level', 5, 2)->nullable();
            $table->decimal('fill_speed', 5, 2)->nullable();
            $table->timestamp('reported_at');
            $table->timestamps();

            $table->index(['area', 'reported_at']);
            $table->index(['device_id', 'reported_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('waste_reports');
    }
};
