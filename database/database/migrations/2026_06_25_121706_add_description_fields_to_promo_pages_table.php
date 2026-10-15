<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('promo_pages', function (Blueprint $table) {
            $table->text('description_2_room')->nullable();
            $table->text('description_3_room')->nullable();
            $table->text('description_4_room')->nullable();
            $table->text('description_townhouse')->nullable();
        });
    }

    public function down()
    {
        Schema::table('promo_pages', function (Blueprint $table) {
            $table->dropColumn([
                'description_2_room',
                'description_3_room',
                'description_4_room',
                'description_townhouse',
            ]);
        });
    }
};