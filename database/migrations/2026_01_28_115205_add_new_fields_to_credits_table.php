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
        Schema::table('credits', function (Blueprint $table) {
            $table->string('delay')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_annuity')->default(0);
            $table->boolean('is_differentiated')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('credits', function (Blueprint $table) {
            $table->dropColumn(['delay', 'is_annuity', 'is_differentiated', 'description']);
        });
    }
};
