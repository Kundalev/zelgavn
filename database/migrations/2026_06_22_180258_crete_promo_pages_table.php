<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('promo_pages', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->string('slug')->unique();
            $table->unsignedBigInteger('apartment_2_room')->nullable();
            $table->unsignedBigInteger('apartment_3_room')->nullable();
            $table->unsignedBigInteger('apartment_4_room')->nullable();
            $table->unsignedBigInteger('apartment_townhouse')->nullable();
            $table->boolean('is_active')->default(true);
        });
    }

    public function down()
    {
        Schema::dropIfExists('promo_pages');
    }
};