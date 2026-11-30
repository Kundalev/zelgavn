<?php
namespace Tests\Unit;

use App\Models\PromoPage;
use App\Http\Controllers\Admin\PromoPageController;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Http\Request;
use Illuminate\Translation\ArrayLoader;
use Illuminate\Translation\Translator;
use Illuminate\Validation\Factory;
use Illuminate\View\Compilers\BladeCompiler;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use ReflectionMethod;

class PromoPageHeroCopyTest extends TestCase
{
    private function renderHero(PromoPage $page): string
    {
        $path=dirname(__DIR__,2).'/resources/views/index2024/promo/hero_copy.blade.php';
        $this->assertFileExists($path);
        $blade=new BladeCompiler(new Filesystem(),sys_get_temp_dir());
        $compiled=$blade->compileString(file_get_contents($path));
        ob_start();
        try { eval('?>'.$compiled); return ob_get_contents(); }
        finally { ob_end_clean(); }
    }

    public function test_admin_values_are_fillable_and_keep_multiline_heading(): void
    {
        $page=new PromoPage(['title'=>'Внутреннее имя','hero_title'=>"Новый заголовок\r\nВторая строка",'hero_subtitle'=>'Новый подзаголовок']);
        $this->assertSame("Новый заголовок\nВторая строка",$page->hero_title);
        $this->assertSame('Новый подзаголовок',$page->hero_subtitle);
        $this->assertSame('Внутреннее имя',$page->title);
    }

    public function test_legacy_and_blank_values_preserve_existing_visible_copy(): void
    {
        foreach([[],['hero_title'=>" \n ",'hero_subtitle'=>'   ']] as $fields){
            $page=new PromoPage(array_merge(['title'=>'Подборка квартир'],$fields));
            $this->assertSame("Подборка квартир\nв Зеленой гавани",$page->hero_title);
            $this->assertSame('Подобрали для вас несколько вариантов квартир с разными планировками и сценариями жизни:',$page->hero_subtitle);
        }
    }

    public function test_rendered_hero_uses_editable_copy_and_escapes_html(): void
    {
        $page=new PromoPage(['hero_title'=>"Квартиры <script>alert(1)</script>\nРядом & удобно",'hero_subtitle'=>"Текст <img src=x onerror=alert(1)>\nВторая строка"]);
        $html=$this->renderHero($page);
        $this->assertStringContainsString('Квартиры &lt;script&gt;alert(1)&lt;/script&gt;',$html);
        $this->assertStringContainsString('text-l-beige',$html);
        $this->assertStringContainsString('Рядом &amp; удобно',$html);
        $this->assertStringContainsString('&lt;img src=x onerror=alert(1)&gt;',$html);
        $this->assertStringNotContainsString('<script>',$html);
        $this->assertStringNotContainsString('<img',$html);
        $this->assertGreaterThanOrEqual(2,substr_count($html,'<br'));
    }

    public function test_one_line_heading_does_not_append_fixed_location(): void
    {
        $html=$this->renderHero(new PromoPage(['hero_title'=>'Одна строка','hero_subtitle'=>'Описание']));
        $this->assertStringContainsString('Одна строка',$html);
        $this->assertStringNotContainsString('в Зеленой гавани',$html);
    }

    public function test_admin_validation_requires_both_copy_fields_and_limits_length(): void
    {
        $controller=(new ReflectionClass(PromoPageController::class))->newInstanceWithoutConstructor();
        $method=new ReflectionMethod($controller,'getStoreValidationRules');
        $rules=$method->invoke($controller,Request::create('/admin/promo-pages','POST'),new PromoPage());
        $this->assertArrayHasKey('hero_title',$rules);
        $this->assertArrayHasKey('hero_subtitle',$rules);
        $heroRules=array_intersect_key($rules,array_flip(['hero_title','hero_subtitle']));
        $factory=new Factory(new Translator(new ArrayLoader(),'ru'));
        $this->assertTrue($factory->make(['hero_title'=>"Новый\nзаголовок",'hero_subtitle'=>'Текст'],$heroRules)->passes());
        $this->assertFalse($factory->make(['hero_title'=>'','hero_subtitle'=>'Текст'],$heroRules)->passes());
        $this->assertFalse($factory->make(['hero_title'=>'Заголовок','hero_subtitle'=>''],$heroRules)->passes());
        $this->assertFalse($factory->make(['hero_title'=>str_repeat('x',1001),'hero_subtitle'=>'Текст'],$heroRules)->passes());
        $this->assertFalse($factory->make(['hero_title'=>'Заголовок','hero_subtitle'=>str_repeat('x',3001)],$heroRules)->passes());
    }
}
