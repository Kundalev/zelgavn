<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('finishings', function (Blueprint $table) {
            $table->foreignId('apartment_decoration_id')
                ->nullable()
                ->constrained('apartment_decorations')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('finishings', function (Blueprint $table) {
            $table->dropForeign(['apartment_decoration_id']);
            $table->dropColumn('apartment_decoration_id');
        });
    }
};