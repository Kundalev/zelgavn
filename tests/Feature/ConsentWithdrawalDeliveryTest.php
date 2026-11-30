<?php
namespace Tests\Feature;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Mail\MailManager;
use Illuminate\Mail\Transport\ArrayTransport;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Mockery;
use Symfony\Component\Mailer\Envelope;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mime\RawMessage;
use Tests\TestCase;

class WithdrawalEnforcedCsrf extends ValidateCsrfToken {
    protected function runningUnitTests() { return false; }
}
final class ConsentWithdrawalDeliveryTest extends TestCase {
    private string $credentialFile;
    private ArrayTransport $outbox;
    private MailManager $manager;
    public function createApplication() {
        $app=require (getenv("PD_PROJECT_ROOT")?:getcwd())."/bootstrap/app.php";
        \Illuminate\Foundation\Bootstrap\RegisterProviders::merge([],null);
        $app->beforeBootstrapping(\Illuminate\Foundation\Bootstrap\RegisterProviders::class,static function($app):void{
            $providers=require $app->basePath("bootstrap/providers.php");
            $providers=array_values(array_filter($providers,static fn($provider)=>$provider!==\App\Providers\ComposerServiceProvider::class));
            $app["config"]->set("app.providers",array_merge($app["config"]->get("app.providers",[]),$providers));
        });
        $app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();
        return $app;
    }
    protected function setUp(): void {
        parent::setUp();
        $source=getenv("PD_SOURCE_ROOT")?:base_path();
        spl_autoload_register(static function(string $class)use($source):void{
            if(str_starts_with($class,"App\\")){
                $path=$source."/app/".str_replace("\\","/",substr($class,4)).".php";
                if(is_file($path))require_once $path;
            }
        },true,true);
        $this->credentialFile=tempnam(sys_get_temp_dir(),"pd-mail-fixture-");
        chmod($this->credentialFile,0600);$this->writeCredentials();
        config()->set([
            "consent_withdrawal.credentials_path"=>$this->credentialFile,
            "cache.default"=>"array","session.driver"=>"array","app.debug"=>false,
            "mail.default"=>"log","mail.from.address"=>"wrong-global@example.invalid",
            "mail.to.address"=>"wrong-global-recipient@example.invalid",
            "consent_withdrawal.enabled"=>true,
            "consent_withdrawal.username"=>"sender@zelgavan.by",
            "consent_withdrawal.password"=>"fixture-not-real",
            "consent_withdrawal.smtp"=>[
                "transport"=>"smtp","scheme"=>"smtps","host"=>"smtp.hoster.by","port"=>465,
                "username"=>"sender@zelgavan.by","password"=>"fixture-not-real","timeout"=>15,
            ],
        ]);
        $this->withoutMiddleware([
            \App\Http\Middleware\Dev::class,
            \App\Http\Middleware\UrlRedirects::class,
            \App\Http\Middleware\RoistatMiddleware::class,
            \App\Http\Middleware\PublicStructuredDataMiddleware::class,
        ]);
        if(!Route::has("personal-data.withdraw")&&is_file($source."/routes/consent-withdrawal.php")){
            Route::middleware("web")->group($source."/routes/consent-withdrawal.php");
        }
        Route::getRoutes()->refreshNameLookups();
        $this->outbox=new ArrayTransport();
        $this->manager=Mockery::mock(MailManager::class,[$this->app])->makePartial();
        $this->manager->shouldReceive("createSymfonyTransport")->andReturn($this->outbox)->byDefault();
        $this->app->instance(MailManager::class,$this->manager);
        DB::shouldReceive("connection")->never();
        DB::shouldReceive("table")->never();
    }
    private function payload(array $extra=[]):array {
        return array_replace([
            "pd_purpose"=>"marketing_sms","pd_name"=>"Технический тест",
            "pd_phone"=>"+375 (29) 111-11-11","pd_requirements"=>"Только проверка, не реальное обращение.",
        ],$extra);
    }
    public function test_missing_required_fields_are_rejected_without_email():void{
        $this->postJson("/personal-data/withdraw-consent",[])->assertStatus(422)
            ->assertJsonValidationErrors(["pd_purpose","pd_name","pd_phone"]);
        $this->assertCount(0,$this->outbox->messages());
    }
    public function test_all_seven_purposes_send_only_plain_email_to_dpo():void{
        foreach(["loyalty","marketing_sms","marketing_email","feedback","recruitment","research_sms","research_calls"] as $i=>$purpose){
            $this->withServerVariables(["REMOTE_ADDR"=>"127.0.0.".($i+10)])
                ->postJson("/personal-data/withdraw-consent",$this->payload(["pd_purpose"=>$purpose]))
                ->assertOk()->assertJson(["result"=>true])->assertJsonStructure(["reference"]);
        }
        $this->assertCount(7,$this->outbox->messages());
        foreach($this->outbox->messages() as $sent){
            $email=$sent->getOriginalMessage();
            $this->assertSame("dpo@a-100.by",$email->getTo()[0]->getAddress());
            $this->assertSame("sender@zelgavan.by",$email->getFrom()[0]->getAddress());
            $this->assertSame([], $email->getCc());$this->assertSame([], $email->getBcc());
            $this->assertNull($email->getHtmlBody());
            $this->assertStringContainsString("Технический тест",$email->getTextBody());
            $this->assertStringContainsString("+375291111111",$email->getTextBody());
            $this->assertStringNotContainsString("fixture-not-real",$email->getTextBody());
        }
        $this->assertSame("log",config("mail.default"));
    }
    public function test_unknown_purpose_is_rejected():void{
        $this->postJson("/personal-data/withdraw-consent",$this->payload(["pd_purpose"=>"unknown"]))
            ->assertStatus(422)->assertJsonValidationErrors("pd_purpose");
        $this->assertCount(0,$this->outbox->messages());
    }
    public function test_invalid_phone_is_rejected():void{
        $this->postJson("/personal-data/withdraw-consent",$this->payload(["pd_phone"=>"hello@example.invalid"]))
            ->assertStatus(422)->assertJsonValidationErrors("pd_phone");
        $this->assertCount(0,$this->outbox->messages());
    }
    public function test_long_requirements_are_rejected():void{
        $this->postJson("/personal-data/withdraw-consent",$this->payload(["pd_requirements"=>str_repeat("я",3001)]))
            ->assertStatus(422)->assertJsonValidationErrors("pd_requirements");
        $this->assertCount(0,$this->outbox->messages());
    }
    public function test_large_request_body_is_rejected_before_sending():void{
        $this->postJson("/personal-data/withdraw-consent",$this->payload(["ignored"=>str_repeat("x",40000)]))
            ->assertStatus(413);
        $this->assertCount(0,$this->outbox->messages());
    }
    public function test_disabled_delivery_never_claims_success():void{
        $this->writeCredentials(["enabled"=>false]);
        $this->postJson("/personal-data/withdraw-consent",$this->payload())
            ->assertStatus(503)->assertJson(["result"=>false]);
        $this->assertCount(0,$this->outbox->messages());
    }
    public function test_missing_credentials_never_claims_success():void{
        $this->writeCredentials(["password"=>""]);
        $this->postJson("/personal-data/withdraw-consent",$this->payload())->assertStatus(503)->assertJson(["result"=>false]);
        $this->assertCount(0,$this->outbox->messages());
    }
    public function test_posted_recipient_and_html_cannot_change_headers_or_create_html():void{
        $text="<script>alert(1)</script>\nTo: attacker@example.invalid";
        $this->postJson("/personal-data/withdraw-consent",$this->payload(["to"=>"attacker@example.invalid","pd_requirements"=>$text]))
            ->assertOk();
        $email=$this->outbox->messages()->first()->getOriginalMessage();
        $this->assertCount(1,$email->getTo());
        $this->assertSame("dpo@a-100.by",$email->getTo()[0]->getAddress());
        $this->assertNull($email->getHtmlBody());$this->assertStringContainsString($text,$email->getTextBody());
    }
    public function test_transport_failure_is_safe_and_not_logged_with_private_values():void{
        Log::spy();
        $broken=new class extends ArrayTransport {
            public function send(RawMessage $message,?Envelope $envelope=null):?SentMessage {
                throw new \RuntimeException("fixture-not-real private-phone-111");
            }
        };
        $this->manager->shouldReceive("createSymfonyTransport")->andReturn($broken);
        $response=$this->postJson("/personal-data/withdraw-consent",$this->payload());
        $response->assertStatus(503)->assertJson(["result"=>false]);
        $this->assertStringNotContainsString("fixture-not-real",$response->getContent());
        Log::shouldHaveReceived("warning")->with("Consent withdrawal delivery failed",Mockery::on(
            fn(array $context)=>array_keys($context)===["reference","exception_class"]));
    }
    public function test_missing_transport_ack_is_not_success():void{
        $empty=new class extends ArrayTransport {
            public function send(RawMessage $message,?Envelope $envelope=null):?SentMessage {return null;}
        };
        $this->manager->shouldReceive("createSymfonyTransport")->andReturn($empty);
        $this->postJson("/personal-data/withdraw-consent",$this->payload())->assertStatus(503)->assertJson(["result"=>false]);
    }
    public function test_honeypot_is_rejected_without_email():void{
        $this->postJson("/personal-data/withdraw-consent",$this->payload(["website"=>"spam"]))
            ->assertStatus(422)->assertJsonValidationErrors("website");
        $this->assertCount(0,$this->outbox->messages());
    }
    public function test_rate_limit_is_enforced_before_mail():void{
        for($i=0;$i<5;$i++)$this->withServerVariables(["REMOTE_ADDR"=>"127.0.0.88"])
            ->postJson("/personal-data/withdraw-consent",[])->assertStatus(422);
        $this->postJson("/personal-data/withdraw-consent",[])->assertStatus(429);
        $this->assertCount(0,$this->outbox->messages());
    }
    public function test_csrf_cannot_be_bypassed():void{
        $route=app("router")->getRoutes()->getByName("personal-data.withdraw");
        $this->assertNotNull($route,"Withdrawal endpoint must be registered");
        $route->middleware(WithdrawalEnforcedCsrf::class);
        $this->postJson("/personal-data/withdraw-consent",$this->payload())->assertStatus(419);
        $this->assertCount(0,$this->outbox->messages());
    }
    public function test_native_invalid_post_returns_json_without_flashing_personal_data():void{
        $response=$this->post("/personal-data/withdraw-consent",["pd_name"=>"Private fixture","pd_requirements"=>"Private fixture text"]);
        $response->assertStatus(422)->assertJsonValidationErrors(["pd_purpose","pd_phone"]);
        $this->assertNull(session()->get("_old_input"));
        $this->assertCount(0,$this->outbox->messages());
    }
    public function test_query_parameters_are_not_accepted_as_withdrawal_body():void{
        $this->postJson("/personal-data/withdraw-consent?".http_build_query($this->payload()),[])
            ->assertStatus(422)->assertJsonValidationErrors(["pd_name","pd_phone","pd_purpose"]);
        $this->assertCount(0,$this->outbox->messages());
    }
    public function test_multipart_requests_are_rejected():void{
        $this->withHeader("Content-Type","multipart/form-data; boundary=fixture")
            ->post("/personal-data/withdraw-consent",$this->payload())->assertStatus(415);
        $this->assertCount(0,$this->outbox->messages());
    }
    public function test_large_urlencoded_body_without_content_length_is_rejected():void{
        $this->call("POST","/personal-data/withdraw-consent",[],[],[],["CONTENT_TYPE"=>"application/x-www-form-urlencoded"],"extra=".str_repeat("x",40000))
            ->assertStatus(413);
        $this->assertCount(0,$this->outbox->messages());
    }
    public function test_cacheable_module_config_contains_no_credentials():void{
        $source=getenv("PD_SOURCE_ROOT")?:base_path();
        $original=$this->app->storagePath();
        $fake=sys_get_temp_dir()."/pd-config-check-".bin2hex(random_bytes(8));
        mkdir($fake."/app/private",0700,true);
        file_put_contents($fake."/app/private/consent-withdrawal-smtp.json",json_encode(["username"=>"sender@zelgavan.by","password"=>"fake-secret","enabled"=>true]));
        try{
            $this->app->useStoragePath($fake);
            $config=require $source."/config/consent_withdrawal.php";
            $this->assertFalse(array_key_exists("password",$config),"Credential value must not enter Laravel config cache");
            $this->assertFalse(array_key_exists("username",$config),"Username is loaded at runtime too");
            $this->assertFalse(array_key_exists("password",$config["smtp"]??[]));
        }finally{
            $this->app->useStoragePath($original);
            unlink($fake."/app/private/consent-withdrawal-smtp.json");rmdir($fake."/app/private");rmdir($fake."/app");rmdir($fake);
        }
    }
    protected function tearDown():void{
        if(isset($this->credentialFile)&&is_file($this->credentialFile))unlink($this->credentialFile);
        parent::tearDown();
    }
    private function writeCredentials(array $changes=[]):void{
        file_put_contents($this->credentialFile,json_encode(array_replace([
            "username"=>"sender@zelgavan.by","password"=>"fixture-not-real","enabled"=>true,
        ],$changes),JSON_THROW_ON_ERROR));
    }
    public function test_runtime_switch_does_not_require_config_reload():void{
        $delivery=app(\App\Services\ConsentWithdrawalMailer::class);
        $this->assertTrue($delivery->ready());
        $this->writeCredentials(["enabled"=>false]);$this->assertFalse($delivery->ready());
        $this->writeCredentials(["enabled"=>true]);$this->assertTrue($delivery->ready());
    }
}
