<?php
namespace Tests\Unit;
use Illuminate\Filesystem\Filesystem;
use Illuminate\View\Compilers\BladeCompiler;
use Illuminate\View\Factory;
use Illuminate\View\Engines\EngineResolver;
use Illuminate\View\FileViewFinder;
use Illuminate\Events\Dispatcher;
use PHPUnit\Framework\TestCase;

class PromoObjectSelectTest extends TestCase
{
    private function render(string $selectedKey): \DOMXPath
    {
        $path=dirname(__DIR__,2).'/resources/views/admin/promo-pages/object_select.blade.php';
        $this->assertFileExists($path);
        $index=0;
        $selectionOptions=[
            'apartment:1'=>'Квартира №1 · Ситихаус 7.16',
            'apartment:2'=>'Квартира <script>x</script>',
            'house:3'=>'Дом · Коттедж тип 5',
        ];
        $selectedLabels=['apartment:99'=>'Недоступный объект'];
        $blade=new BladeCompiler(new Filesystem(),sys_get_temp_dir());
        $__env=new Factory(new EngineResolver(),new FileViewFinder(new Filesystem(),[dirname($path)]),new Dispatcher());
        $code=$blade->compileString(file_get_contents($path));
        ob_start();try{eval('?>'.$code);$html=ob_get_contents();}finally{ob_end_clean();}
        $doc=new \DOMDocument();@$doc->loadHTML('<?xml encoding="UTF-8">'.$html);
        return new \DOMXPath($doc);
    }
    public function test_select_contains_full_initial_list_and_keeps_current_choice_without_ajax(): void
    {
        $x=$this->render('house:3');
        $s=$x->query('//select')->item(0);
        $this->assertSame(4,$x->query('.//option',$s)->length);
        $this->assertFalse($s->hasAttribute('data-ajax-link'));
        $this->assertStringContainsString('js-input-selectize',$s->getAttribute('class'));
        $this->assertSame('house:3',$x->query('.//option[@selected]',$s)->item(0)->getAttribute('value'));
        $this->assertSame(0,$x->query('//script')->length);
        $this->assertSame('Квартира <script>x</script>',$x->query('.//option[@value="apartment:2"]',$s)->item(0)->textContent);
    }
    public function test_unavailable_current_choice_is_not_lost_and_catalog_is_still_available(): void
    {
        $x=$this->render('apartment:99');
        $this->assertSame(5,$x->query('//select/option')->length);
        $this->assertSame('apartment:99',$x->query('//option[@selected]')->item(0)->getAttribute('value'));
        $this->assertSame(1,$x->query('//option[@value="house:3"]')->length);
    }
}
