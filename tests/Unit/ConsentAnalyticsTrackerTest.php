<?php
namespace Tests\Unit;
use App\Http\Middleware\AnalyticsTracker;
use Illuminate\Container\Container;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Session\ArraySessionHandler;
use Illuminate\Session\Store;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Response;

final class ConsentAnalyticsTrackerTest extends TestCase
{
    private $previousContainer;
    private array $previousCookies;
    private Store $session;
    public static function setUpBeforeClass(): void
    {
        if($file=getenv('CONSENT_TRACKER_SOURCE')) require_once $file;
    }
    protected function setUp(): void
    {
        parent::setUp();
        $this->previousContainer=Container::getInstance();$this->previousCookies=$_COOKIE;
        $app=new Application(dirname(__DIR__,2));
        $this->session=new Store('consent-test',new ArraySessionHandler(120));
        $this->session->start();
        $app->instance('session',$this->session);
        $app->instance('request',Request::create('https://zelgavan.by/?utm_source=consent-test','GET'));
    }
    protected function tearDown(): void
    {
        $_COOKIE=$this->previousCookies;Container::setInstance($this->previousContainer);
        parent::tearDown();
    }
    public function test_utm_attribution_is_not_saved_before_analytics_consent(): void
    {
        $_COOKIE=['ACCEPT_COOKIES'=>'1','ACCEPT_COOKIES_ANALIT'=>'1'];
        $response=new Response('form remains available');
        $result=(new AnalyticsTracker())->handle(request(),fn()=>$response);
        $this->assertSame($response,$result);
        $this->assertNull($this->session->get('utm_source'));
    }
    public function test_utm_attribution_still_works_after_analytics_consent(): void
    {
        $_COOKIE=['ZG_COOKIE_CONSENT'=>'{"v":"2026-11-24-v1","functional":false,"analytics":true}'];
        $response=new Response('ok');
        $this->assertSame($response,(new AnalyticsTracker())->handle(request(),fn()=>$response));
        $this->assertSame('consent-test',$this->session->get('utm_source'));
    }
}
