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
        Schema::create('bin_clearance_logs', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('device_id')->unsigned();
            $table->integer('cleared_by')->unsigned();
            $table->timestamp('cleared_at')->useCurrent();
            $table->decimal('waste_weight', 8, 2)->default(0);
            $table->string('status')->default('cleared');
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->index(['device_id', 'cleared_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bin_clearance_logs');
    }
};

