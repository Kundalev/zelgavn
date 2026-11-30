<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('promo_pages', function (Blueprint $table) {
            $table->text('hero_title')->nullable();
            $table->text('hero_subtitle')->nullable();
        });

        foreach (DB::table('promo_pages')->select('id','title')->orderBy('id')->get() as $page) {
            DB::table('promo_pages')->where('id',$page->id)->update([
                'hero_title' => ($page->title ?? 'Готовые квартиры')."\nв Зеленой гавани",
                'hero_subtitle' => 'Подобрали для вас несколько вариантов квартир с разными планировками и сценариями жизни:',
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('promo_pages', function (Blueprint $table) {
            $table->dropColumn(['hero_title','hero_subtitle']);
        });
    }
};
