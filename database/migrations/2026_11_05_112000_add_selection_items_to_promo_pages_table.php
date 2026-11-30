<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('promo_pages',function(Blueprint $table){$table->json('selection_items')->nullable();});
        foreach(DB::table('promo_pages')->orderBy('id')->get()as$p){
            $slots=[];
            foreach([['apartment_2_room','description_2_room'],['apartment_townhouse',null],['apartment_3_room','description_3_room'],['apartment_4_room','description_4_room']]as[$field,$description]){
                $slots[]=['key'=>$p->$field?'apartment:'.$p->$field:'','description'=>$description?($p->$description?:null):null];
            }
            DB::table('promo_pages')->where('id',$p->id)->update(['selection_items'=>json_encode($slots,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR)]);
        }
    }
    public function down(): void
    {
        Schema::table('promo_pages',function(Blueprint $table){$table->dropColumn('selection_items');});
    }
};
