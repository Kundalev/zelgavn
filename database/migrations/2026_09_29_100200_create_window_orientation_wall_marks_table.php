<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('window_orientation_wall_marks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('floor_config_id')->constrained('window_orientation_floor_configs')->cascadeOnDelete();
            $table->foreignId('apartment_id')->constrained('apartments')->cascadeOnDelete();
            $table->char('apartment_svg_hash', 64);
            $table->char('segment_key', 64);
            $table->double('x1');
            $table->double('y1');
            $table->double('x2');
            $table->double('y2');
            $table->timestamps();

            $table->unique(
                ['floor_config_id', 'apartment_id', 'segment_key'],
                'wol_wall_floor_apartment_segment_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('window_orientation_wall_marks');
    }
};
