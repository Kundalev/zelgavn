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
        Schema::table('hous_types', function (Blueprint $table) {
            $table->boolean('hide_for_users')->default(false)->after('is_disabled');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('hous_types', function (Blueprint $table) {
            $table->dropColumn('hide_for_users');
        });
    }
};
