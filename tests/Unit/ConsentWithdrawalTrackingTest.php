<?php
namespace Tests\Unit;
use Illuminate\Container\Container;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Response;
final class ConsentWithdrawalTrackingTest extends TestCase {
    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function test_withdrawal_endpoint_never_initializes_server_tracking_even_with_analytics_consent():void {
        $app=new Application(getcwd());
        $app->useAppPath(__DIR__."/Fixtures/WithdrawalTracking");
        $source=getenv("PD_SOURCE_ROOT")?:getcwd();
        require_once $source."/app/Http/Middleware/RoistatMiddleware.php";
        $_COOKIE=["ZG_COOKIE_CONSENT"=>json_encode([
            "v"=>\App\Support\CookieConsent::VERSION,"functional"=>true,"analytics"=>true,
        ])];
        $this->assertTrue(\App\Support\CookieConsent::allows("analytics"),"The test must cover analytics-enabled state");
        $response=new Response("safe JSON");
        try{$actual=(new \App\Http\Middleware\RoistatMiddleware())->handle(
            Request::create("/personal-data/withdraw-consent","POST"),fn()=>$response);
        }catch(\RuntimeException $error){$this->fail("Sensitive withdrawal endpoint initialized server analytics");}
        $this->assertSame($response,$actual);
        Container::setInstance(null);
    }
}
