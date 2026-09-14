<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quarters', function (Blueprint $table) {
            $table->string('desc_title')->nullable();
            $table->text('desc_content')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('quarters', function (Blueprint $table) {
            $table->dropColumn(['desc_title', 'desc_content']);
        });
    }
};
