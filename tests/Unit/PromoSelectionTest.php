<?php
namespace Tests\Unit;
use App\Models\Apartment;
use App\Models\Floor;
use App\Models\HousType;
use App\Models\PromoPage;
use App\Models\RealtyType;
use App\Services\PromoSelectionService;
use Illuminate\Database\Eloquent\Collection;
use PHPUnit\Framework\TestCase;

class PromoSelectionTest extends TestCase
{
    private function service(): PromoSelectionService {
        $this->assertTrue(class_exists(PromoSelectionService::class),'Universal selection service is missing');
        return new PromoSelectionService();
    }
    private function flat(int $id,int $rooms): Apartment {
        $a=new Apartment(['id'=>$id,'title'=>'Квартира №'.$id,'rooms'=>$rooms]);
        $a->setRelation('floor',new Floor(['title'=>'3 этаж']));
        $a->setRelation('houseType',new HousType(['title'=>'Ситихаус 7.16']));
        return $a;
    }
    public function test_legacy_slots_keep_order_and_do_not_publish_old_hidden_townhouse_description(): void {
        $p=new PromoPage(['apartment_2_room'=>10,'apartment_townhouse'=>11,'apartment_3_room'=>12,'apartment_4_room'=>13,'description_2_room'=>'Первое','description_townhouse'=>'Старый таунхаус']);
        $this->assertSame([
            ['key'=>'apartment:10','description'=>'Первое'],
            ['key'=>'apartment:11','description'=>null],
            ['key'=>'apartment:12','description'=>null],
            ['key'=>'apartment:13','description'=>null],
        ],$p->selection_slots);
    }
    public function test_new_slots_allow_houses_and_empty_positions_without_legacy_fallback(): void {
        $p=new PromoPage(['apartment_2_room'=>10,'selection_items'=>[['key'=>'house:7','description'=>'Дом'],['key'=>'','description'=>null],['key'=>'apartment:9','description'=>null],['key'=>'','description'=>null]]]);
        $this->assertSame('house:7',$p->selection_slots[0]['key']);
        $this->assertSame('',$p->selection_slots[1]['key']);
        $this->assertCount(4,$p->selection_slots);
        $p->selection_items=[];
        $this->assertSame('',$p->selection_slots[0]['key']);
    }
    public function test_object_keys_are_strict_and_namespace_different_entity_types(): void {
        $s=$this->service();
        $this->assertSame(['type'=>'apartment','id'=>7],$s->parseKey('apartment:7'));
        $this->assertSame(['type'=>'house','id'=>7],$s->parseKey('house:7'));
        foreach(['App\\Models\\User:1','user:1','house:0','house:-2','house:1x','house:1:2','house:9999999999999999999999999999']as$key)$this->assertNull($s->parseKey($key),$key);
    }
    public function test_dynamic_groups_follow_rooms_and_house_format_not_slot_position(): void {
        $s=$this->service();
        $house=new HousType(['id'=>7,'title'=>'Коттедж тип 5']);
        $house->setRelation('realityTypes',new Collection([new RealtyType(['id'=>4,'title'=>'Коттеджи','slug'=>'cottages'])]));
        $items=[
            $s->describe('apartment:8',$this->flat(8,5),null),
            $s->describe('house:7',$house,null),
            $s->describe('apartment:7',$this->flat(7,1),null),
            $s->describe('apartment:9',$this->flat(9,5),null),
        ];
        $groups=$s->groups($items);
        $this->assertSame(['rooms-1','rooms-5','houses-4'],array_column($groups,'key'));
        $this->assertSame(['1-комнатная','5-комнатная','Коттеджи'],array_column($groups,'label'));
        $this->assertCount(2,$groups[1]['items']);
        $this->assertCount(1,$groups[2]['items']);
    }
    public function test_studio_uses_its_actual_studio_flag(): void {
        $a=$this->flat(1,1);$a->studio=1;
        $item=$this->service()->describe('apartment:1',$a,null);
        $this->assertSame('studios',$item['group_key']);
        $this->assertSame('Студии',$item['group_label']);
    }
    public function test_packing_slots_preserves_position_and_custom_descriptions(): void {
        $r=$this->service()->pack(['house:7',null,'apartment:1',null],['Дом',null,'Квартира',null]);
        $this->assertSame(['key'=>'house:7','description'=>'Дом'],$r[0]);
        $this->assertSame(['key'=>'','description'=>null],$r[1]);
        $this->assertSame(['key'=>'apartment:1','description'=>'Квартира'],$r[2]);
        $this->assertCount(4,$r);
    }
    public function test_search_labels_distinguish_identical_apartment_numbers_by_house_and_floor(): void {
        $a=$this->flat(67,2);
        $label=$this->service()->label('apartment:67',$a);
        $this->assertStringContainsString('Квартира №67',$label);
        $this->assertStringContainsString('Ситихаус 7.16',$label);
        $this->assertStringContainsString('3 этаж',$label);
        $this->assertStringContainsString('ID 67',$label);
    }
}
