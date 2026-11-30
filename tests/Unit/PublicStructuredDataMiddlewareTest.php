<?php
namespace Tests\Unit;
use Illuminate\Config\Repository;
use Illuminate\Container\Container;
use Illuminate\Http\Request;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;
class PublicStructuredDataMiddlewareTest extends TestCase
{
 private $original;
 protected function setUp():void {
  $this->original=Container::getInstance();
  $container=new Container();
  $container->instance('config',new Repository(['structured-data'=>require '/var/www/zelgavan/config/structured-data.php']));
  Container::setInstance($container);
 }
 protected function tearDown():void {Container::setInstance($this->original);parent::tearDown();}
 private function middleware(){
  $this->assertTrue(class_exists(\App\Http\Middleware\PublicStructuredDataMiddleware::class),'Structured-data middleware is missing');
  return new \App\Http\Middleware\PublicStructuredDataMiddleware();
 }
 public function test_only_json_ld_is_appended_to_successful_html():void {
  $html='<html><head><title>О комплексе</title></head><body><h1>О комплексе</h1></body></html>';
  $response=new Response($html,200,['Content-Type'=>'text/html; charset=UTF-8','ETag'=>'old','Content-Length'=>(string)strlen($html)]);
  $out=$this->middleware()->handle(Request::create('https://zelgavan.by/about-complex'),fn()=>$response);
  $this->assertStringContainsString('id="zg-structured-data"',$out->getContent());
  $this->assertSame($html,preg_replace('~<script id="zg-structured-data".*?</script>~s','',$out->getContent()));
  $this->assertFalse($out->headers->has('Content-Length'));$this->assertFalse($out->headers->has('ETag'));
 }
 public function test_json_errors_post_ajax_and_streams_are_never_modified():void {
  $cases=[
   [Request::create('https://zelgavan.by/api/events'),new Response('{"test":true}',200,['Content-Type'=>'application/json'])],
   [Request::create('https://zelgavan.by/missing'),new Response('<body>404</body>',404,['Content-Type'=>'text/html'])],
   [Request::create('https://zelgavan.by/news','POST'),new Response('<body>POST</body>',200,['Content-Type'=>'text/html'])],
   [Request::create('https://zelgavan.by/news','GET',[],[],[],['HTTP_X_REQUESTED_WITH'=>'XMLHttpRequest']),new Response('<body>AJAX</body>',200,['Content-Type'=>'text/html'])],
   [Request::create('https://zelgavan.by/contacts'),new StreamedResponse(fn()=>null,200,['Content-Type'=>'text/html'])],
   [Request::create('https://zelgavan.by/hidden'),new Response('<body>Hidden</body>',200,['Content-Type'=>'text/html','X-Robots-Tag'=>'noindex'])],
  ];
  foreach($cases as[$request,$response]){
   $before=$response->getContent();$out=$this->middleware()->handle($request,fn()=>$response);
   $this->assertSame($response,$out);$this->assertSame($before,$out->getContent());
  }
 }
 public function test_disabled_or_broken_metadata_cannot_break_the_page():void {
  $html='<html><body><h1>Page</h1></body></html>';
  foreach([['enabled'=>false],['enabled'=>true,'origin'=>[]]]as$config){
   Container::getInstance()->make('config')->set('structured-data',$config);
   $response=new Response($html,200,['Content-Type'=>'text/html']);
   $out=$this->middleware()->handle(Request::create('https://zelgavan.by/about-complex'),fn()=>$response);
   $this->assertSame($html,$out->getContent());
  }
 }
 public function test_large_inline_cms_images_do_not_exclude_real_news_pages():void {
  $html='<html><head><title>Новость</title></head><body><h1>Новость</h1><img src="data:image/jpeg;base64,'.str_repeat('A',6*1024*1024).'"></body></html>';
  $response=new Response($html,200,['Content-Type'=>'text/html']);
  $out=$this->middleware()->handle(Request::create('https://zelgavan.by/news/large'),fn()=>$response);
  $this->assertStringContainsString('id="zg-structured-data"',$out->getContent());
  $this->assertSame($html,preg_replace('~<script id="zg-structured-data".*?</script>~s','',$out->getContent()));
 }
}
