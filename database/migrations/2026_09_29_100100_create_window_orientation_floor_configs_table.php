<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('window_orientation_floor_configs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('house_id')->constrained('hous_types')->cascadeOnDelete();
            $table->foreignId('floor_id')->constrained('floors')->cascadeOnDelete();
            $table->foreignId('entrance_config_id')->constrained('window_orientation_entrance_configs')->cascadeOnDelete();
            $table->char('geometry_hash', 64)->nullable();
            $table->string('calculation_version', 32)->default('v1');
            $table->string('status', 32)->default('draft');
            $table->timestamp('calculated_at')->nullable();
            $table->timestamps();

            $table->unique('floor_id');
            $table->index(['house_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('window_orientation_floor_configs');
    }
};
