<?php
namespace Tests\Unit;
use Illuminate\Filesystem\Filesystem;
use Illuminate\View\Compilers\BladeCompiler;
use PHPUnit\Framework\TestCase;

class PromoFilterButtonsTest extends TestCase
{
    public function test_room_suffix_keeps_original_mobile_visibility_without_shortening_house_formats(): void
    {
        $path=dirname(__DIR__,2).'/resources/views/index2024/promo/filter_buttons.blade.php';
        $this->assertFileExists($path);
        $selectionGroups=[
            ['key'=>'rooms-1','label'=>'1-комнатная'],
            ['key'=>'rooms-5','label'=>'5-комнатная'],
            ['key'=>'houses-2','label'=>'Коттеджи'],
        ];
        $blade=new BladeCompiler(new Filesystem(),sys_get_temp_dir());
        $compiled=$blade->compileString(file_get_contents($path));
        $__env=new \Illuminate\View\Factory(
            new \Illuminate\View\Engines\EngineResolver(),
            new \Illuminate\View\FileViewFinder(new Filesystem(),[dirname($path)]),
            new \Illuminate\Events\Dispatcher()
        );
        ob_start();try{eval('?>'.$compiled);$html=ob_get_contents();}finally{ob_end_clean();}
        $d=new \DOMDocument();@$d->loadHTML('<?xml encoding="UTF-8">'.$html);$x=new \DOMXPath($d);
        $this->assertSame(4,$x->query('//*[@data-promo-tab-btn]')->length);
        foreach(['rooms-1','rooms-5']as$key){
            $button=$x->query('//*[@data-promo-tab-btn="'.$key.'"]')->item(0);
            $suffix=$x->query('.//span[@class="b-complete-rooms__desktop-visible"]',$button);
            $this->assertSame(1,$suffix->length);
            $this->assertSame('-комнатная',trim($suffix->item(0)->textContent));
        }
        $house=$x->query('//*[@data-promo-tab-btn="houses-2"]')->item(0);
        $this->assertSame('Коттеджи',trim($house->textContent));
        $this->assertSame(0,$x->query('.//span',$house)->length);
    }
}
