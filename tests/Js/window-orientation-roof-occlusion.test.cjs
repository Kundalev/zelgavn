const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');
const path = require('node:path');
const test = require('node:test');
function load(file, name) {
  const context = {window:{},document:{readyState:'loading',addEventListener(){},querySelectorAll(){return[]}},console,Promise,setTimeout};
  vm.runInNewContext(fs.readFileSync(path.resolve(__dirname,file),'utf8'),context);
  return context.window[name];
}
const variants = [
  ['public','../../public/assets/index2024/js/window-orientation-public-view.js','WindowOrientationPublicViewMath'],
  ['admin','../../public/assets/admin/js/window-orientation-lab-house-svg.js','WindowOrientationPerspectiveMath'],
];
// «Верх» → «Низ» = 160 px over the whole wall of an 8-floor entrance: plinth 0.6 m + 8 × 3.1 m + parapet 1.0 m
const wall=0.6+8*3.1+1.0;
const metres=(m)=>160*m/wall;
const near=(actual,expected)=>assert.ok(Math.abs(actual-expected)<1e-9,actual+' != '+expected);
for (const [name,file,api] of variants) {
  test(name+' draws every top floor at its own height above one ground', () => {
    const g=load(file,api);
    for (const top of [6,7,8]) {
      const p=g.floorOffset(top,{x:0,y:0},{x:0,y:160},8,top);
      assert.equal(p.x,0); near(p.y,metres(wall-(0.6+(top-1)*3.1)));
    }
  });
  test(name+' draws the first floors of all entrances on one level', () => {
    const g=load(file,api);
    near(g.floorOffset(1,{x:0,y:0},{x:0,y:160},8,8).y,metres(wall-0.6));
    near(g.floorOffset(1,{x:0,y:0},{x:0,y:160},8,7).y,g.floorOffset(1,{x:0,y:0},{x:0,y:160},8,8).y);
    near(g.floorOffset(1,{x:0,y:0},{x:0,y:160},8,6).y,g.floorOffset(1,{x:0,y:0},{x:0,y:160},8,8).y);
  });
  test(name+' joins adjacent unequal-height entrances on the same physical third floor', () => {
    const g=load(file,api);
    const high=g.floorOffset(3,{x:0,y:0},{x:0,y:160},8,8).y;
    const low=g.floorOffset(3,{x:0,y:0},{x:0,y:160},8,6).y;
    near(high,metres(wall-(0.6+2*3.1))); near(low,high);
  });
}
const square = (x,y,w,h) => [{x,y},{x:x+w,y},{x:x+w,y:y+h},{x,y:y+h}];
test('occlusion detects edge crossings even when neither polygon has a contained vertex', () => {
 const g=load(variants[0][1],variants[0][2]);
 assert.equal(typeof g.polygonsOverlap,'function');
 assert.equal(g.polygonsOverlap([square(0,4,10,2)],[square(4,0,2,10)]),true);
});
test('occlusion distinguishes covered apartments from disjoint apartments', () => {
 const g=load(variants[0][1],variants[0][2]);
 assert.equal(typeof g.polygonsOverlap,'function');
 assert.equal(g.polygonsOverlap([square(2,2,3,3)],[square(0,0,10,10)]),true);
 assert.equal(g.polygonsOverlap([square(20,20,3,3)],[square(0,0,10,10)]),false);
});
test('render reports an apartment covered by a saved neighboring building contour', () => {
 const g=load(variants[0][1],variants[0][2]);
 const p={
  house:{topFloorNumber:8,layers:[{entranceKey:'number:1',topFloorNumber:8,x:0,y:0,rotation:0,scale:1,viewBox:{minX:0,minY:0,width:100,height:100},polygons:[square(0,0,100,100)]}]},
  placement:{zoom:8,corners:square(0,0,340,220),heightTop:{x:0,y:0},heightBottom:{x:0,y:160},occluders:[{label:'Neighbor',points:square(0,0,340,220)}]},
  apartment:{id:123,entranceKey:'number:1',floorNumber:8,topFloorNumber:8,polygons:[square(20,20,20,20)],directions:[{direction:'N',midpoint:{x:30,y:20},normal:{x:0,y:-1}}]}
 };
 assert.equal(g.renderOverlay(p,8).hasOccludedApartment,true);
 p.placement.occluders=[];
 assert.equal(g.renderOverlay(p,8).hasOccludedApartment,false);
});
