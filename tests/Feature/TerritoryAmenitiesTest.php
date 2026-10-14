<?php

namespace Tests\Feature;

use DOMDocument;
use DOMXPath;
use Tests\TestCase;

class TerritoryAmenitiesTest extends TestCase
{
    private const FILES = [
        'LIZRhFJK9YQZwiRr.png', 'HbBy4QeI5Q2IJ5JM.png',
        'DilT2ywlYK76ALVy.png', '0gCLEtif3eDXVTPS.png',
        '46W2cZvx7zHzszj3.png', 'T0xoGKNURCKvsm76.png',
        'ob54vc64YupXGfIJ.png', '6TwZJMxJujwKiXAd.png',
    ];

    public function test_cottage_icons_have_separate_readable_labels_and_keep_original_sources(): void
    {
        $xpath = $this->renderTerritory('kottedzh-tip-1.55', $this->table(self::FILES));
        $items = $xpath->query('//ul[@data-territory-amenities]/li');
        $this->assertCount(8, $items);
        $labels = [];
        foreach ($xpath->query('//ul[@data-territory-amenities]/li/span[@class="b-territory-amenities__label"]') as $label) {
            $labels[] = $label->textContent;
        }
        $this->assertSame([
            'Видеонаблюдение', 'Закрытая территория', 'Гольф-поля',
            'Парки с лесными деревьями', 'Детские сады и школы',
            'Медицинские центры', 'Велодорожки', 'Зелёные коридоры для прогулок',
        ], $labels);
        $sources = [];
        foreach ($xpath->query('//ul[@data-territory-amenities]//img') as $image) {
            $sources[] = $image->getAttribute('src');
        }
        $this->assertSame(array_map(fn ($file) => '/uploads/wysiwyg/images/'.$file, self::FILES), $sources);
    }

    public function test_other_house_pages_keep_their_editor_content_unchanged(): void
    {
        $xpath = $this->renderTerritory('another-house', $this->table(self::FILES));
        $this->assertCount(0, $xpath->query('//ul[@data-territory-amenities]'));
        $this->assertCount(8, $xpath->query('//table//img'));
    }

    public function test_editor_changes_are_not_silently_replaced_by_the_trial(): void
    {
        $html = $this->table(self::FILES).'<p>Новая информация из админки</p>';
        $xpath = $this->renderTerritory('kottedzh-tip-1.55', $html);
        $this->assertCount(0, $xpath->query('//ul[@data-territory-amenities]'));
        $this->assertSame('Новая информация из админки', $xpath->query('//div[@class="b-s-comfortable-territory__text"]/p')->item(0)->textContent);
    }

    public function test_new_unknown_images_remain_visible_in_the_original_content(): void
    {
        $files = self::FILES;
        $files[0] = 'new-amenity.png';
        $xpath = $this->renderTerritory('kottedzh-tip-1.55', $this->table($files));
        $this->assertCount(0, $xpath->query('//ul[@data-territory-amenities]'));
        $this->assertCount(1, $xpath->query('//table//img[@src="/uploads/wysiwyg/images/new-amenity.png"]'));
    }

    public function test_the_editor_can_reorder_the_existing_amenities(): void
    {
        $xpath = $this->renderTerritory('kottedzh-tip-1.55', $this->table(array_reverse(self::FILES)));
        $label = $xpath->query('//ul[@data-territory-amenities]/li/span[@class="b-territory-amenities__label"]')->item(0);
        $this->assertNotNull($label);
        $this->assertSame('Зелёные коридоры для прогулок', $label->textContent);
    }

    public function test_prepared_cityhouse_html_loads_its_styles_without_a_house_specific_rule(): void
    {
        $content = '<ul class="b-territory-amenities" data-territory-amenities="true">'
            .'<li class="b-territory-amenities__item"><span class="b-territory-amenities__icon" aria-hidden="true">'
            .'<span class="b-territory-amenities__crop" style="width:74.226804%;height:100%;">'
            .'<img class="b-territory-amenities__image" src="/uploads/wysiwyg/images/38uBuesGHCFUlWFP.png" alt="" role="presentation"'
            .' style="width:173.611111%;left:-33.333333%;top:-11.805556%;"></span></span>'
            .'<span class="b-territory-amenities__label">Детские сады и школы</span></li></ul>';

        foreach (['sitihaus-7-14', 'another-cityhouse'] as $slug) {
            $xpath = $this->renderTerritory($slug, $content);
            $this->assertCount(1, $xpath->query('//link[starts-with(@href, "/assets/index2024/css/territory-amenities.css?")]'), $slug);
            $this->assertSame('Детские сады и школы', $xpath->query('//ul[@data-territory-amenities]//span[@class="b-territory-amenities__label"]')->item(0)->textContent);
            $this->assertCount(1, $xpath->query('//ul[@data-territory-amenities]//img[@src="/uploads/wysiwyg/images/38uBuesGHCFUlWFP.png"]'));
            $this->assertCount(0, $xpath->query('//table'));
        }
    }

    public function test_unprepared_cityhouse_tables_keep_their_own_images_and_original_markup(): void
    {
        $files = [
            '38uBuesGHCFUlWFP.png', 'fNb25dRjS3OHZK6o.png',
            'LVYIIzdYEJXIPmbA.png', 'MyzYbgq9cyZJTS0F.png',
            'pOXC9e0pZ6L8MhBA.png', 'Trt7jCqgnhdbBjkF.png',
            '5MfZaPm6Ini6LOm1.png', 'GoZm9K4zaKpdiuws.png',
        ];
        $xpath = $this->renderTerritory('another-cityhouse', $this->table($files));
        $this->assertCount(0, $xpath->query('//ul[@data-territory-amenities]'));
        $this->assertCount(8, $xpath->query('//table//img'));
        $sources = [];
        foreach ($xpath->query('//table//img') as $image) {
            $sources[] = basename($image->getAttribute('src'));
        }
        $this->assertSame($files, $sources);
        $this->assertCount(0, $xpath->query('//link[contains(@href, "territory-amenities.css")]'));
    }

    private function table(array $files): string
    {
        $cells = array_map(fn ($file) => '<td style="width:25%"><img src="/uploads/wysiwyg/images/'.$file.'" style="width:300px"></td>', $files);
        return '<table><tbody><tr>'.implode('', array_slice($cells, 0, 4)).'</tr><tr>'.implode('', array_slice($cells, 4)).'</tr></tbody></table>';
    }

    private function renderTerritory(string $slug, string $content): DOMXPath
    {
        $entity = (object) [
            'slug' => $slug,
            'custom_attributes' => (object) ['life_content' => $content],
            'lifeImages' => null,
        ];
        $html = \Illuminate\Support\Facades\Blade::render(
            '@include("index2024.partials.territory", ["entity" => $entity]) @stack("styles")',
            compact('entity')
        );
        $document = new DOMDocument();
        $previous = libxml_use_internal_errors(true);
        $document->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);
        return new DOMXPath($document);
    }
}
