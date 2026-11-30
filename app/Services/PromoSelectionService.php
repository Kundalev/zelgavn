<?php
namespace App\Services;

use App\Models\Apartment;
use App\Models\HousType;
use App\Models\PromoPage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class PromoSelectionService
{
    public function parseKey(string $key): ?array
    {
        if (!preg_match('/^(apartment|house):([1-9][0-9]{0,17})$/D',$key,$m)) return null;
        return ['type'=>$m[1],'id'=>(int)$m[2]];
    }

    public function pack(array $keys,array $descriptions): array
    {
        $slots=[];
        for($i=0;$i<4;$i++) $slots[]=[
            'key'=>is_string($keys[$i]??null)?$keys[$i]:'',
            'description'=>is_string($descriptions[$i]??null)&&trim($descriptions[$i])!==''?$descriptions[$i]:null,
        ];
        return $slots;
    }

    private function publicHouse(Builder $q): void
    {
        $q->where('hous_types.is_disabled',0)->where('hous_types.hide_for_users',0)
            ->where('hous_types.slug','not like','parking%')
            ->whereHas('realityTypes',fn($r)=>$r->where('is_disabled',0))
            ->whereDoesntHave('realityTypes',fn($r)=>$r->where('slug','parkings-lots'));
    }

    private function houseQuery(): Builder
    {
        $q=HousType::query();$this->publicHouse($q);return $q;
    }

    private function apartmentQuery(): Builder
    {
        return Apartment::query()->where('is_disabled',0)
            ->whereHas('houseType',fn($q)=>$this->publicHouse($q));
    }

    public function isSelectable(string $key): bool
    {
        $p=$this->parseKey($key);
        return $p ? ($p['type']==='house'?$this->houseQuery():$this->apartmentQuery())->whereKey($p['id'])->exists() : false;
    }

    public function options(): array
    {
        $options=[];
        foreach($this->apartmentQuery()->with(['floor','houseType'])->orderBy('apartments.id')->get()as$apartment){
            $key='apartment:'.$apartment->id;
            $options[$key]=$this->label($key,$apartment);
        }
        foreach($this->houseQuery()->orderBy('hous_types.id')->get()as$house){
            $key='house:'.$house->id;
            $options[$key]=$this->label($key,$house);
        }
        return $options;
    }

    public function search(string $text): array
    {
        $text=trim(mb_substr($text,0,160));if($text==='')return [];
        $tokens=array_slice(preg_split('/\s+/u',$text,-1,PREG_SPLIT_NO_EMPTY),0,8);
        $flats=$this->apartmentQuery();$houses=$this->houseQuery();
        foreach($tokens as$token){
            $pattern='%'.addcslashes($token,'\\%_').'%';
            $flats->where(function($q)use($pattern,$token){
                $q->where('apartments.title','like',$pattern)
                    ->orWhereHas('houseType',fn($h)=>$h->where('hous_types.title','like',$pattern))
                    ->orWhereHas('floor',fn($f)=>$f->where('title','like',$pattern));
                if(ctype_digit($token))$q->orWhere('apartments.id',$token);
            });
            $houses->where(function($q)use($pattern,$token){
                $q->where('title','like',$pattern)->orWhereHas('realityTypes',fn($r)=>$r->where('title','like',$pattern));
                if(ctype_digit($token))$q->orWhere('hous_types.id',$token);
            });
        }
        $results=[];
        foreach($flats->with(['floor','houseType'])->orderBy('apartments.id')->limit(10)->get()as$a){
            $key='apartment:'.$a->id;$results[]=['key'=>$key,'value'=>$this->label($key,$a)];
        }
        foreach($houses->with('realityTypes')->orderBy('hous_types.id')->limit(10)->get()as$h){
            $key='house:'.$h->id;$results[]=['key'=>$key,'value'=>$this->label($key,$h)];
        }
        return $results;
    }

    public function label(string $key,Model $entity): string
    {
        $p=$this->parseKey($key);
        if(($p['type']??null)==='apartment'){
            return implode(' · ',array_filter([
                $entity->title,$entity->houseType?->title,$entity->floor?->title,'ID '.$entity->id,
            ]));
        }
        return 'Дом · '.$entity->title.' · ID '.$entity->id;
    }

    public function describe(string $key,Model $entity,?string $description): array
    {
        $type=$this->parseKey($key)['type'];
        if($type==='apartment'){
            if($entity->studio){$group='studios';$label='Студии';$sort='0-000';}
            elseif((int)$entity->rooms>0){$rooms=(int)$entity->rooms;$group='rooms-'.$rooms;$label=$rooms.'-комнатная';$sort='0-'.str_pad((string)$rooms,4,'0',STR_PAD_LEFT);}
            else{$group='apartments';$label='Квартиры';$sort='1';}
        }else{
            $format=$entity->realityTypes->first();
            $group=$format?'houses-'.$format->id:'houses';
            $label=$format?->title?:'Дома';$sort='2-'.$label;
        }
        return ['key'=>$key,'type'=>$type,'entity'=>$entity,'description'=>$description,
            'group_key'=>$group,'group_label'=>$label,'group_sort'=>$sort];
    }

    public function groups(array $items): array
    {
        $groups=[];
        foreach($items as$item){
            $key=$item['group_key'];
            if(!isset($groups[$key]))$groups[$key]=['key'=>$key,'label'=>$item['group_label'],'sort'=>$item['group_sort'],'items'=>[]];
            $groups[$key]['items'][]=$item;
        }
        uasort($groups,fn($a,$b)=>strnatcasecmp($a['sort'],$b['sort']));
        return array_values($groups);
    }

    public function resolve(PromoPage $page): array
    {
        $ids=['apartment'=>[],'house'=>[]];
        foreach($page->selection_slots as$s)if($p=$this->parseKey($s['key']))$ids[$p['type']][]=$p['id'];
        $flats=$ids['apartment']?$this->apartmentQuery()->whereKey($ids['apartment'])
            ->with(['floor','houseType','houseType.image','houseType.svgImage','houseType.floors','apartmentDecorations','apartmentTypes','image','compareImage','cellarImage','compassImage'])->get()->keyBy('id'):collect();
        $houses=$ids['house']?$this->houseQuery()->whereKey($ids['house'])->with(['images','realityTypes','quarters'])->get()->keyBy('id'):collect();
        $items=[];$seen=[];
        foreach($page->selection_slots as$slot){
            $p=$this->parseKey($slot['key']);if(!$p||isset($seen[$slot['key']]))continue;
            $entity=($p['type']==='house'?$houses:$flats)->get($p['id']);if(!$entity)continue;
            $seen[$slot['key']]=true;$items[]=$this->describe($slot['key'],$entity,$slot['description']);
        }
        return $items;
    }

    public function selectedLabels(PromoPage $page): array
    {
        $labels=[];
        foreach($this->resolve($page)as$item)$labels[$item['key']]=$this->label($item['key'],$item['entity']);
        foreach($page->selection_slots as$slot)if($slot['key']!==''&&!isset($labels[$slot['key']]))
            $labels[$slot['key']]='Недоступный объект · '.$slot['key'].' — выберите замену';
        return $labels;
    }
}
