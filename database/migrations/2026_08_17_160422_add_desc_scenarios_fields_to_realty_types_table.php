<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('realty_types', function (Blueprint $table) {
            $table->string('scenario_title');
            $table->string('scenario_description')->nullable;
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('realty_types', function (Blueprint $table) {
            $table->dropColumn(['scenario_title', 'scenario_description']);
        });
    }
};
