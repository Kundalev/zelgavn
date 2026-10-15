<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('finishings', function (Blueprint $table) {
            $table->json('links_3d')->nullable()->after('points');
        });
    }

    public function down()
    {
        Schema::table('finishings', function (Blueprint $table) {
            $table->dropColumn('links_3d');
        });
    }
};