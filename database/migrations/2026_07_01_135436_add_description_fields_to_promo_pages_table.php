<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('promo_pages', function (Blueprint $table) {
            $table->text('short_description_2_room')->nullable();
            $table->text('short_description_3_room')->nullable();
            $table->text('short_description_4_room')->nullable();
            $table->text('short_description_townhouse')->nullable();
        });
    }

    public function down()
    {
        Schema::table('promo_pages', function (Blueprint $table) {
            $table->dropColumn([
                'short_description_2_room',
                'short_description_3_room',
                'short_description_4_room',
                'short_description_townhouse',
            ]);
        });
    }
};
