<?php
declare(strict_types=1);
require dirname(__DIR__).'/vendor/autoload.php';
$app = require dirname(__DIR__).'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$house = App\Models\HousType::findOrFail(98);
$service = $app->make(App\Services\WindowOrientation\WindowOrientationPublicViewService::class);
$payloads = [];
foreach ([3575,3577,3605,3608,3617,3632,3635,3667,3673] as $id) {
    $apartment = App\Models\Apartment::find($id);
    if (!$apartment) continue;
    $floor = App\Models\Floor::find($apartment->floor_id);
    $payload = $service->forApartment($house,$floor,$apartment);
    if ($payload) $payloads[] = $payload;
}
header('Cache-Control: no-store');
?><!doctype html><html lang="ru"><meta charset="utf-8"><title>Диагностика этажей — Зеленая гавань</title>
<link rel="stylesheet" href="/assets/index2024/css/window-orientation-public-view.css">
<style>body{font:16px Arial;margin:20px;background:#efefeb;color:#253426}select,label,button{font:inherit;margin:5px;padding:8px}#canvas{position:relative;width:320px;height:290px;background:#ccc;overflow:hidden;transform:scale(2);transform-origin:0 0}#frame{width:640px;height:580px;overflow:hidden;margin-top:12px}#canvas img{position:absolute;width:256px;height:256px}#overlay{position:absolute;pointer-events:none}.wopv-overlay__apartment{position:absolute;overflow:visible}.wopv-overlay__cones{position:absolute;overflow:visible}#points{position:absolute;inset:0;pointer-events:none}#details{white-space:pre-wrap;max-width:800px}svg#points circle{stroke:white;stroke-width:1;fill:#b71c1c}svg#points text{fill:#b71c1c;font:7px Arial;font-weight:700;paint-order:stroke;stroke:white;stroke-width:1}</style>
<select id="apartment"></select>
<select id="model"><option value="global">Сейчас: общая плоскость 8</option><option value="reference">Общая плоскость по точке Верх: 7</option><option value="entrance">Крыша каждого подъезда; высота измерена на 7</option><option value="ceiling">Граница этажа относительно крыши подъезда</option><option value="roof">Положение квартиры на крыше своего дома</option></select>
<label><input type="checkbox" id="guides">Показывать контуры крыш и точки высоты</label>
<div id="frame"><div id="canvas"><div id="tiles"></div><div id="overlay"></div><svg id="points" width="320" height="290"></svg></div></div><pre id="details"></pre>
<script id="data" type="application/json"><?=json_encode($payloads,JSON_UNESCAPED_UNICODE|JSON_HEX_TAG)?></script>
<script src="/assets/index2024/js/window-orientation-public-view.js?v=<?=filemtime(__DIR__.'/assets/index2024/js/window-orientation-public-view.js')?>"></script>
<script>
const data=JSON.parse(document.getElementById('data').textContent), select=document.getElementById('apartment'), mode=document.getElementById('model'), guides=document.getElementById('guides'), g=window.WindowOrientationPublicViewMath;
data.forEach((p,i)=>select.add(new Option(p.apartment.title+' / '+p.apartment.entranceKey+' / '+p.apartment.floorNumber+' этаж',i)));
const p0=data[0], nativeZoom=7, worldScale=256*2**nativeZoom, cx=(p0.placement.lng+180)/360*worldScale, sin=Math.sin(p0.placement.lat*Math.PI/180), cy=(.5-Math.log((1+sin)/(1-sin))/(4*Math.PI))*worldScale;
const anchor={x:160,y:95};
for(let y=Math.floor((cy-95)/256);y<=Math.floor((cy+195)/256);y++)for(let x=Math.floor((cx-160)/256);x<=Math.floor((cx+160)/256);x++){
const img=new Image();img.src='/assets/map/7/'+x+'x'+y+'.jpg';img.style.left=(x*256-cx+anchor.x)+'px';img.style.top=(y*256-cy+anchor.y)+'px';document.getElementById('tiles').append(img);
}
function render(){
 const p=structuredClone(data[Number(select.value)]), scale=2**(7-p.placement.zoom), v={x:(p.placement.heightBottom.x-p.placement.heightTop.x)*scale,y:(p.placement.heightBottom.y-p.placement.heightTop.y)*scale}, n=p.apartment.floorNumber;
 const old=(8-n+.5)/8;
 const selected=p.house.layers.find(l=>l.entranceKey===p.apartment.entranceKey);
 const next=mode.value==='reference'?(7-n+.5)/7:mode.value==='entrance'?(selected.topFloorNumber-n+.5)/7:mode.value==='ceiling'?(selected.topFloorNumber-n)/7:mode.value==='roof'?0:old;
 const delta={x:v.x*(next-old),y:v.y*(next-old)};
 p.placement.corners=p.placement.corners.map(q=>({x:q.x+delta.x/scale,y:q.y+delta.y/scale}));
 const overlay=g.renderOverlay(p,7), el=document.getElementById('overlay'); el.innerHTML=overlay.html;el.style.left=(anchor.x-overlay.anchorX)+'px';el.style.top=(anchor.y-overlay.anchorY)+'px';
 const ref=structuredClone(data[Number(select.value)]), layers=ref.house.layers.map(l=>({...l,activeAtLevel:true,levelPolygons:l.polygons})), plane=g.composePlane(layers,ref.apartment), matrix=g.matrixFromCorners(340,220,ref.placement.corners.map(q=>({x:q.x*scale+anchor.x,y:q.y*scale+anchor.y})));
 let html='';
 if(guides.checked) { const colors=['#e53935','#0288d1','#ffb300'];plane.houseLayers.forEach((l,i)=>{html+=l.polygons.map(poly=>'<polygon fill="none" stroke="'+colors[i]+'" stroke-width="1" points="'+poly.map(q=>{const a=g.projectPoint(matrix,q);return a.x+','+a.y}).join(' ')+'"/>').join('');}); ['heightTop','heightBottom'].forEach(k=>{const q=ref.placement[k],x=anchor.x+q.x*scale,y=anchor.y+q.y*scale;html+='<circle cx="'+x+'" cy="'+y+'" r="3"/><text x="'+(x+5)+'" y="'+y+'">'+k+'</text>';});}
 document.getElementById('points').innerHTML=html;
 document.getElementById('details').textContent=p.apartment.title+' — этаж '+n+' из '+selected.topFloorNumber+'\nМодель: '+mode.selectedOptions[0].text+'\nСдвиг относительно текущего: '+JSON.stringify(delta)+'\nНикакие данные и боевой код эта страница не меняет.';
}
select.onchange=render;mode.onchange=render;guides.onchange=render;render();
</script></html>
