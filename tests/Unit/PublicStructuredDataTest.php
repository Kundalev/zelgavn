<?php
namespace Tests\Unit;
use PHPUnit\Framework\TestCase;
class PublicStructuredDataTest extends TestCase
{
 private function schema() {
  $this->assertTrue(class_exists(\App\Services\PublicStructuredData::class),'Public structured-data generator is missing');
  return new \App\Services\PublicStructuredData(require dirname(__DIR__,2).'/config/structured-data.php');
 }
 private function html(string $body,string $head=''):string {
  return '<html><head><meta charset="utf-8"><title>Зеленая гавань</title>'.$head.'</head><body><div class="l-common-wrap">'.$body.'</div><footer><a href="tel:+375293807090">Телефон</a><a href="https://www.instagram.com/zelgavan/">Instagram</a></footer></body></html>';
 }
 private function typed(array $graph,string $type):array {
  foreach($graph['@graph']??[]as$n)if(in_array($type,(array)($n['@type']??[]),true))return $n;
  $this->fail('Missing entity '.$type);
 }
 public function test_core_entities_have_distinct_stable_ids_and_no_invented_parent_or_hours():void {
  $g=$this->schema()->build($this->html('<h1>О комплексе</h1>'),'https://zelgavan.by/about-complex');
  $org=$this->typed($g,'Organization');$site=$this->typed($g,'WebSite');$complex=$this->typed($g,'ApartmentComplex');
  $this->assertNotSame($org['@id'],$complex['@id']);
  $this->assertSame('691797838',$org['taxID']);
  $this->assertSame($org['@id'],$site['publisher']['@id']);
  $this->assertArrayNotHasKey('parentOrganization',$org);
  $office=$this->typed($g,'LocalBusiness');
  $this->assertArrayNotHasKey('openingHoursSpecification',$office);
  $this->assertSame(53.8927333,$office['geo']['latitude']);
  $this->assertArrayNotHasKey('geo',$complex);
 }
 public function test_json_injection_is_safe_idempotent_and_does_not_rewrite_visible_html():void {
  $s=$this->schema();$html=$this->html('<h1>&lt;/script&gt;&lt;script&gt;alert(1)&lt;/script&gt;</h1>');
  $out=$s->inject($html,'https://zelgavan.by/about-complex');
  $this->assertSame($out,$s->inject($out,'https://zelgavan.by/about-complex'));
  $this->assertSame($html,preg_replace('~<script id="zg-structured-data" type="application/ld\\+json">.*?</script>~s','',$out));
  preg_match('~<script id="zg-structured-data" type="application/ld\\+json">(.*?)</script>~s',$out,$m);
  $this->assertIsArray(json_decode($m[1],true,512,JSON_THROW_ON_ERROR));
  $this->assertStringNotContainsString('</script>',$m[1]);
 }
 public function test_private_api_error_and_noindex_pages_are_excluded():void {
  $s=$this->schema();
  foreach(['/admin','/admin/houses','/api/events','/exportcrm/test','/_dev/test','/forms/private','/favorites','/compare','/generate_pdf','/setting-cookie','/up']as$p)
   $this->assertSame([],$s->build($this->html('<h1>Private</h1>'),'https://zelgavan.by'.$p),$p);
  $this->assertSame([],$s->build($this->html('<h1>Hidden</h1>','<meta name="robots" content="noindex,follow">'),'https://zelgavan.by/news/hidden'));
 }
 private function apartment(string $status,string $price='436 279'):string {
  return $this->html('<table><tr><td><h1>Квартира №61</h1></td><td><span class="b-label-title">'.$status.'</span></td></tr><tr><td>Площадь, м.кв.</td><td>70.52</td></tr><tr><td>Комнаты</td><td>3</td></tr><tr><td>Этаж</td><td>1 из 7</td></tr><tr><td>Дом</td><td>Ситихаус 7.14</td></tr></table><div class="b-product-layout"><img src="/plans/61.png"></div><div class="b-product-widget__row"><span>Метр квадратный*</span><p class="b-price_lg"><svg class="b-product-widget__svg-currency"></svg>6 187</p></div><div class="b-product-widget__row"><span>Стоимость квартиры*</span><p class="b-price_lg"><svg class="b-product-widget__svg-currency"></svg>'.$price.'</p></div>');
 }
 public function test_apartment_maps_physical_fields_and_total_byn_price_not_price_per_meter():void {
  $g=$this->schema()->build($this->apartment('В ПРОДАЖЕ'),'https://zelgavan.by/house-type/sitihaus-7-14/3-podezd-1-etazh/kvartira-no61');
  $flat=$this->typed($g,'Apartment');$offer=$this->typed($g,'Offer');$page=$this->typed($g,'RealEstateListing');
  $this->assertSame(70.52,$flat['floorSize']['value']);$this->assertSame('MTK',$flat['floorSize']['unitCode']);
  $this->assertSame(3,$flat['numberOfRooms']);$this->assertSame('1',$flat['floorLevel']);
  $this->assertArrayNotHasKey('numberOfBedrooms',$flat);$this->assertArrayNotHasKey('geo',$flat);
  $this->assertSame(436279.0,$offer['price']);$this->assertSame('BYN',$offer['priceCurrency']);
  $this->assertSame('https://schema.org/InStock',$offer['availability']);
  $this->assertSame($flat['@id'],$offer['itemOffered']['@id']);
  $this->assertSame($flat['@id'],$page['mainEntity']['@id']);$this->assertArrayNotHasKey('seller',$offer);
  $this->assertNotEmpty($this->typed($g,'FloorPlan')['image']);
 }
 public function test_reserved_sold_and_not_for_sale_are_not_active_inventory():void {
  $s=$this->schema();$url='https://zelgavan.by/house-type/sitihaus-7-14/floor/flat';
  $this->assertSame('https://schema.org/Reserved',$this->typed($s->build($this->apartment('Забронировано'),$url),'Offer')['availability']);
  $this->assertSame('https://schema.org/SoldOut',$this->typed($s->build($this->apartment('Продано'),$url),'Offer')['availability']);
  $g=$s->build($this->apartment('Не для продажи'),$url);
  $this->assertNotContains('Offer',array_column($g['@graph'],'@type'));
  $g=$s->build($this->apartment('Скоро в продаже'),$url);
  $this->assertNotContains('Offer',array_column($g['@graph'],'@type'));
 }
 public function test_unknown_or_zero_prices_do_not_create_fake_free_property_offers():void {
  $g=$this->schema()->build($this->apartment('В продаже','0'),'https://zelgavan.by/house-type/house/floor/flat');
  foreach($g['@graph']as$n)if(($n['@type']??'')==='Offer')$this->assertArrayNotHasKey('price',$n);
 }
 public function test_cottages_and_floor_pages_are_not_apartments_or_products():void {
  $s=$this->schema();$g=$s->build($this->html('<h1>Коттедж тип 1.55</h1><p>Индивидуальный проект</p>'),'https://zelgavan.by/house-type/kottedzh-tip-1.55');
  $this->typed($g,'SingleFamilyResidence');$this->assertNotContains('Product',array_column($g['@graph'],'@type'));
  $g=$s->build($this->html('<h1>План этажа</h1><img class="b-floor-plan" src="/plans/floor.svg">'),'https://zelgavan.by/house-type/sitihaus-7-14/3-podezd-1-etazh');
  $this->typed($g,'FloorPlan');$this->assertNotContains('Apartment',array_column($g['@graph'],'@type'));
 }
 public function test_catalog_lists_only_content_links_and_keeps_existing_breadcrumb_schema():void {
  $h=$this->html('<h1>Новости</h1><a href="/news/one">Первая новость</a><a href="/news/two">Вторая новость</a><script type="application/ld+json">{"@context":"https://schema.org","@type":"BreadcrumbList","itemListElement":[]}</script>');
  $h=str_replace('</footer>','<a href="/news/footer">Footer news</a></footer>',$h);
  $g=$this->schema()->build($h,'https://zelgavan.by/news');
  $list=$this->typed($g,'ItemList');$this->assertCount(2,$list['itemListElement']);$this->assertSame(1,$list['itemListElement'][0]['position']);
  $this->assertNotContains('BreadcrumbList',array_column($g['@graph'],'@type'));
 }
 public function test_news_dates_are_visible_dates_not_deployment_time():void {
  $g=$this->schema()->build($this->html('<h1>Новость</h1><span class="b-title-4 text text-l-green">01.09.2026</span><section class="b-s-text"><p>Текст новости.</p></section>'),'https://zelgavan.by/news/example');
  $a=$this->typed($g,'NewsArticle');$this->assertSame('2026-09-01',$a['datePublished']);$this->assertArrayNotHasKey('dateModified',$a);$this->assertArrayNotHasKey('author',$a);
 }
 public function test_infrastructure_uses_published_json_without_turning_image_coordinates_into_geo():void {
  $categories=[['id'=>1,'title'=>'Кафе','infrastructures'=>[['id'=>10,'title'=>'Кафе VARKA','address'=>'Лавандовая, 16','status'=>'Открыто','image_url'=>'https://zelgavan.by/img/cafe.jpg']]]];
  $js='<script>var InfrastructureCategoryData = JSON.parse('.json_encode(json_encode($categories)).');</script>';
  $g=$this->schema()->build($this->html('<h1>Инфраструктура</h1>'.$js),'https://zelgavan.by/infrastructure');
  $place=$this->typed($g,'Place');$this->assertSame('Кафе VARKA',$place['name']);$this->assertArrayNotHasKey('geo',$place);
  $this->assertArrayNotHasKey('telephone',$place);
 }
 public function test_tour_is_not_fictional_video_and_finance_is_not_a_bank_offer():void {
  $s=$this->schema();$g=$s->build($this->html('<div id="pano"></div>'),'https://zelgavan.by/360/');
  $this->assertNotContains('VideoObject',array_column($g['@graph'],'@type'));
  $this->typed($g,'CreativeWork');
  $g=$s->build($this->html('<h1>Кредитный калькулятор</h1>'),'https://zelgavan.by/credit-calculator');
  $this->typed($g,'WebApplication');$this->assertNotContains('MortgageLoan',array_column($g['@graph'],'@type'));
 }
 public function test_contact_office_uses_office_geo_and_social_bots_are_not_same_as():void {
  $g=$this->schema()->build($this->html('<h1>Контакты</h1>'),'https://zelgavan.by/contacts');
  $this->typed($g,'ContactPage');
  $org=$this->typed($g,'Organization');$this->assertContains('https://www.instagram.com/zelgavan/',$org['sameAs']);
  foreach($org['sameAs']as$url)$this->assertStringNotContainsString('bot',$url);
 }
 public function test_structured_prices_refresh_when_visible_page_price_changes():void {
  $s=$this->schema();$u='https://zelgavan.by/house-type/a/floor/flat';
  $a=$this->typed($s->build($this->apartment('В продаже','100 000'),$u),'Offer');
  $b=$this->typed($s->build($this->apartment('В продаже','110 000'),$u),'Offer');
  $this->assertSame(100000.0,$a['price']);$this->assertSame(110000.0,$b['price']);
 }
 public function test_parking_is_a_parking_facility_not_a_residential_complex():void {
  $g=$this->schema()->build($this->html('<h1>Паркинг 6.3</h1><table><tr><td>Площадь</td><td>1200</td></tr></table>'),'https://zelgavan.by/house-type/parking-6-3');
  $p=$this->typed($g,'ParkingFacility');$this->assertArrayNotHasKey('floorSize',$p);
 }
 public function test_relative_media_urls_keep_their_real_query_and_resolve_parent_segments():void {
  $g=$this->schema()->build($this->html('<h1>Новости</h1><img src="../photos/news.jpg?w=900">'),'https://zelgavan.by/news/example');
  $i=$this->typed($g,'ImageObject');
  // The global first ImageObject is the logo; inspect the page's primary image instead.
  $found=false;
  foreach($g['@graph']as$n)if(($n['@id']??'')==='https://zelgavan.by/news/example#primaryimage'){
   $this->assertSame('https://zelgavan.by/photos/news.jpg?w=900',$n['contentUrl']);$found=true;
  }
  $this->assertTrue($found);
 }
 public function test_encoded_private_routes_are_also_excluded():void {
  $this->assertSame([],$this->schema()->build($this->html('<h1>Admin</h1>'),'https://zelgavan.by/%61dmin/houses'));
 }
 public function test_large_published_infrastructure_json_and_empty_overlay_card_links():void {
  $categories=[['padding'=>str_repeat('x',100000),'infrastructures'=>[['id'=>12,'title'=>'Il Forno','status'=>'Открыто']]]];
  $js='<script>var InfrastructureCategoryData = JSON.parse('.json_encode(json_encode($categories)).');</script>';
  $g=$this->schema()->build($this->html('<h1>Инфраструктура</h1>'.$js),'https://zelgavan.by/infrastructure');
  $this->assertSame('Il Forno',$this->typed($g,'Place')['name']);
  $g=$this->schema()->build($this->html('<h1>Отделка</h1><article class="b-card-offer"><a href="/finishings/basic"></a><div><h2>Basic</h2></div></article>'),'https://zelgavan.by/finishings');
  $this->assertSame('Basic',$this->typed($g,'ItemList')['itemListElement'][0]['item']['name']);
 }
 public function test_horizontal_house_stats_do_not_confuse_ceiling_height_with_area():void {
  $g=$this->schema()->build($this->html('<h1>Коттедж</h1><table><tr><td><span>444 м²</span><span>Площадь дома</span></td><td><span>от 3 м</span><span>Высота потолков</span></td></tr></table>'),'https://zelgavan.by/house-type/kottedzh-tip-1.55');
  $h=$this->typed($g,'SingleFamilyResidence');
  $this->assertTrue(!isset($h['floorSize']) || $h['floorSize']['value']===444.0);
 }
 public function test_property_media_are_own_photos_and_horizontal_stats_are_exact():void {
  $body='<h1>Коттедж</h1><table><tr><td><span class="b-title-big-1">444 м²</span><span class="b-title-4">Площадь дома</span></td><td><span class="b-title-big-1">от 3 м</span><span class="b-title-4">Высота потолков</span></td></tr></table><section class="b-s-presintation"><img src="/photos/own.jpg"><img src="/assets/loupe.svg"></section><section class="recommendations"><img src="/photos/other-house.jpg"></section>';
  $g=$this->schema()->build($this->html($body),'https://zelgavan.by/house-type/kottedzh-tip-1.55');
  $h=$this->typed($g,'SingleFamilyResidence');
  $this->assertSame(444.0,$h['floorSize']['value']);
  $this->assertSame(['https://zelgavan.by/photos/own.jpg'],$h['image']);
 }
 public function test_video_only_month_and_public_care_page_do_not_get_misleading_types():void {
  $s=$this->schema();
  $g=$s->build($this->html('<h1>Ход строительства</h1><iframe src="https://youtube.com/embed/x"></iframe>'),'https://zelgavan.by/construction-progress/06-2024');
  $this->typed($g,'WebPage');$this->assertNotContains('ImageGallery',array_column($g['@graph'],'@type'));
  $g=$s->build($this->html('<h1>Забота о клиентах</h1>'),'https://zelgavan.by/forms/care');
  $this->typed($g,'WebPage');
 }
}
