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
        Schema::table('infrastructures', function (Blueprint $table) {
            $table->bigInteger('infrastructure_category_id')->constrained();
            $table->string('address')->nullable();
            $table->json('work_time')->nullable();
            $table->boolean('is_closed')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('infrastructures', function (Blueprint $table) {
            $table->dropColumn('infrastructure_category_id');
            $table->dropColumn('is_closed');
            $table->dropColumn('address');
            $table->dropColumn('work_time');
        });
    }
};
