<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('window_orientation_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('floor_config_id')->constrained('window_orientation_floor_configs')->cascadeOnDelete();
            $table->foreignId('apartment_id')->constrained('apartments')->cascadeOnDelete();
            $table->json('results_json');
            $table->char('geometry_hash', 64);
            $table->string('calculation_version', 32)->default('v1');
            $table->timestamps();

            $table->unique(['floor_config_id', 'apartment_id'], 'wol_result_floor_apartment_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('window_orientation_results');
    }
};
