<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddGroupedInfrastructuresToInfrastructureTable extends Migration
{
    public function up()
    {
        Schema::table('infrastructures', function (Blueprint $table) {
            $table->json('grouped_infrastructures')->nullable()->after('year');
        });
    }

    public function down()
    {
        Schema::table('infrastructures', function (Blueprint $table) {
            $table->dropColumn('grouped_infrastructures');
        });
    }
}