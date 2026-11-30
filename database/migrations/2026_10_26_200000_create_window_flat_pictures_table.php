<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * W-13: how each apartment's own picture («Без мебели») lies against its outline on the floor plan (FlatPictureFit):
 * turned by rot (clockwise), mirrored or not, scaled and moved. With it the compass beside the picture and the sun
 * slider take the house's one north, and the arrows can be drawn on the picture. Stale when the picture changes.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('window_flat_pictures', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('apartment_id')->unique();
            $table->unsignedBigInteger('image_id')->nullable();
            $table->string('image_path')->nullable();
            $table->smallInteger('rot')->default(0);
            $table->boolean('mirror')->default(false);
            $table->float('scale')->nullable();
            $table->float('cx')->nullable();
            $table->float('cy')->nullable();
            $table->float('tx')->nullable();
            $table->float('ty')->nullable();
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            $table->float('score')->nullable();
            $table->float('second')->nullable();
            // the share of the outline that lies on the picture's walls
            $table->float('walls')->nullable();
            $table->boolean('reliable')->default(false);
            $table->timestamp('computed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('window_flat_pictures');
    }
};
