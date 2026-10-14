<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('window_orientation_house_layouts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('house_id')->constrained('hous_types')->cascadeOnDelete();
            $table->json('horizontal_layout_json')->nullable();
            $table->json('map_placement_json')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();

            $table->unique('house_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('window_orientation_house_layouts');
    }
};
