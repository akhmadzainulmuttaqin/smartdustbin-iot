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
        Schema::create('waste_trends', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('device_id')->unsigned();
            $table->integer('year');
            $table->integer('month');
            $table->decimal('total_waste_weight', 10, 2)->default(0);
            $table->decimal('avg_bin_capacity', 5, 2)->default(0);
            $table->integer('clearance_count')->default(0);
            $table->integer('full_events')->default(0);
            $table->timestamps();
            
            $table->unique(['device_id', 'year', 'month']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('waste_trends');
    }
};
