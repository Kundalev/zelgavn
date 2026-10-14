<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('window_orientation_entrance_configs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('house_id')->constrained('hous_types')->cascadeOnDelete();
            $table->integer('entrance_number')->nullable();
            $table->string('entrance_key', 64);
            $table->decimal('north_angle_deg', 7, 3);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();

            $table->unique(['house_id', 'entrance_key'], 'wol_entrance_house_key_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('window_orientation_entrance_configs');
    }
};
