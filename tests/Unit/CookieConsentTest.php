<?php
namespace Tests\Unit;
use PHPUnit\Framework\TestCase;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Foundation\Application;
use Illuminate\View\Compilers\BladeCompiler;
final class CookieConsentTest extends TestCase
{
    private function source(): string { return getenv('CONSENT_SOURCE_ROOT') ?: dirname(__DIR__,2); }
    protected function setUp(): void
    {
        parent::setUp();
        $file=$this->source().'/app/Support/CookieConsent.php';
        if(is_file($file)) require_once $file;
    }
    private function render(string $file): \DOMDocument
    {
        $app = new Application(dirname(__DIR__,2));
        $app->usePublicPath($this->source().'/public');
        $app->instance('url',new \Illuminate\Routing\UrlGenerator(new \Illuminate\Routing\RouteCollection(),\Illuminate\Http\Request::create('https://zelgavan.by/')));
        $blade = new BladeCompiler(new Filesystem(),sys_get_temp_dir());
        $code=$blade->compileString(file_get_contents($this->source().'/'.$file));
        ob_start(); try { eval('?>'.$code); $html=ob_get_contents(); } finally { ob_end_clean(); }
        $dom=new \DOMDocument(); @$dom->loadHTML('<?xml encoding="UTF-8">'.$html); return $dom;
    }
    public function test_tracking_head_scripts_are_inert_before_any_choice(): void
    {
        $dom=$this->render('resources/views/index2024/layouts/heading_scripts.blade.php');
        foreach($dom->getElementsByTagName('script') as $script){
            $src=$script->getAttribute('src'); $body=$script->textContent;
            if(str_contains($src,'call-tracking.by') || str_contains($body,'googletagmanager.com')){
                $this->assertSame('text/plain',$script->getAttribute('type'),'Tracker executable before consent');
                $this->assertSame('analytics',$script->getAttribute('data-cookie-category'));
            }
        }
        foreach($dom->getElementsByTagName('link') as $link){
            $this->assertStringNotContainsString('call-tracking.by',$link->getAttribute('href'),'Preload bypasses consent');
        }
    }
    public function test_optional_controls_are_not_preselected(): void
    {
        $dom=$this->render('resources/views/index2024/layouts/cookies.blade.php'); $optional=0;
        foreach($dom->getElementsByTagName('input') as $input){
            if(in_array($input->getAttribute('name'),['func','adv'],true)){
                $optional++; $this->assertFalse($input->hasAttribute('checked'));
            }
        }
        $this->assertSame(2,$optional);
    }
    public function test_canonical_choice_is_not_mixed_with_conflicting_legacy_flags(): void
    {
        $file=$this->source().'/app/Support/CookieConsent.php'; $this->assertFileExists($file);
        require_once $file;
        $canonical=['ZG_COOKIE_CONSENT'=>'{"v":"2026-11-24-v1","functional":false,"analytics":true}','ACCEPT_COOKIES'=>'1','ACCEPT_COOKIES_FUNC'=>'1','ACCEPT_COOKIES_ANALIT'=>'0'];
        $this->assertTrue(\App\Support\CookieConsent::allows('analytics',$canonical));
        $this->assertFalse(\App\Support\CookieConsent::allows('functional',$canonical));
        $this->assertFalse(\App\Support\CookieConsent::allows('other',$canonical));
        $this->assertTrue(\App\Support\CookieConsent::allows('functional',['ZG_COOKIE_CONSENT'=>'{"v":"2026-11-24-v1","functional":true,"analytics":false}']));
    }
    public function test_missing_legacy_malformed_and_non_boolean_choices_fail_closed(): void
    {
        $file=$this->source().'/app/Support/CookieConsent.php'; $this->assertFileExists($file);
        require_once $file;
        $legacy=['ZG_COOKIE_CONSENT'=>'2026-11-24-v1','ACCEPT_COOKIES'=>'1','ACCEPT_COOKIES_FUNC'=>'1','ACCEPT_COOKIES_ANALIT'=>'1'];
        $bad=[[],$legacy,['ZG_COOKIE_CONSENT'=>['v'=>'2026-11-24-v1']],['ZG_COOKIE_CONSENT'=>'{'],['ZG_COOKIE_CONSENT'=>'{"v":"old","functional":true,"analytics":true}'],['ZG_COOKIE_CONSENT'=>'{"v":"2026-11-24-v1","functional":false,"analytics":"true"}'],['ZG_COOKIE_CONSENT'=>'{"v":"2026-11-24-v1","functional":false}']];
        foreach($bad as $cookies){
            $this->assertFalse(\App\Support\CookieConsent::allows('analytics',$cookies));
            $this->assertFalse(\App\Support\CookieConsent::allows('functional',$cookies));
        }
    }
    public function test_first_choice_controls_are_keyboard_reachable(): void
    {
        $dom=$this->render('resources/views/index2024/layouts/cookies.blade.php');
        $xpath=new \DOMXPath($dom);
        $reject=$xpath->query('//*[@data-cookie-reject]')->item(0);
        $accept=$xpath->query('//div[contains(@class,"cookies-start")]//*[contains(@class,"js-close-cookies")]')->item(0);
        $settings=$xpath->query('//*[@data-open-cookies-popup]')->item(0);
        $this->assertSame('button',$reject?->tagName);
        $this->assertSame('button',$accept?->tagName);
        $this->assertTrue($settings?->hasAttribute('href'));
    }

}
