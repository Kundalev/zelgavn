<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * W-13: windows found on the floor plan images, the north of every house, what lies beyond each side of an entrance.
 *
 * Windows belong to a plan image (by the hash of its file) and an apartment outline on it (by the hash of its
 * points): floors drawn with the same image get the same windows, a fix made once holds for all of them.
 * The side of the world is not stored: it is worked out from the window's outward normal and the house's north
 * when shown, so changing the north never leaves stale results.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('window_house_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hous_type_id')->unique()->constrained('hous_types')->cascadeOnDelete();
            // degrees clockwise from the top of the floor plans to north
            $table->decimal('north', 5, 1)->nullable();
            // {"<entrance number>": {"N": "во двор", "E": "", "S": "на парк", "W": ""}}
            $table->json('labels')->nullable();
            $table->timestamps();
        });

        Schema::create('window_plans', function (Blueprint $table) {
            $table->id();
            $table->char('hash', 40)->unique();
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            // metres per plan px (plan space 1115 x 900), from the apartments' areas
            $table->decimal('scale', 8, 5)->nullable();
            // auto: as found; edited: someone fixed it; reviewed: someone checked it
            $table->string('status', 16)->default('auto');
            // the outlines already read (a recount without --force reads only new ones on an edited plan)
            $table->json('contours')->nullable();
            $table->string('finder', 16)->nullable();
            $table->timestamp('computed_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->unsignedBigInteger('reviewed_by')->nullable();
            $table->timestamps();
        });

        Schema::create('window_plan_windows', function (Blueprint $table) {
            $table->id();
            $table->char('plan_hash', 40);
            $table->char('contour_hash', 40);
            // the window's ends and its outward normal in plan px
            $table->float('x1');
            $table->float('y1');
            $table->float('x2');
            $table->float('y2');
            $table->float('nx');
            $table->float('ny');
            // window, or door to a balcony
            $table->string('kind', 8)->default('window');
            // auto or manual
            $table->string('source', 8)->default('auto');
            $table->timestamps();

            $table->index(['plan_hash', 'contour_hash'], 'wpw_plan_contour_index');
        });

        Schema::create('window_floor_plans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('floor_id')->unique();
            $table->char('plan_hash', 40)->nullable();
            $table->unsignedBigInteger('image_id')->nullable();
            $table->string('image_path')->nullable();
            $table->decimal('scale', 8, 5)->nullable();
            $table->string('error')->nullable();
            $table->timestamp('computed_at')->nullable();
            $table->timestamps();

            $table->index('plan_hash');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('window_floor_plans');
        Schema::dropIfExists('window_plan_windows');
        Schema::dropIfExists('window_plans');
        Schema::dropIfExists('window_house_settings');
    }
};
