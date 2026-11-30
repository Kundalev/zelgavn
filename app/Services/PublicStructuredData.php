<?php
namespace App\Services;

use DOMDocument;
use DOMElement;
use DOMNode;
use DOMXPath;

/**
 * Builds a linked graph from the already rendered public page.
 * No ORM, database, remote fetches, currency conversions or cached inventory.
 */
class PublicStructuredData
{
    private DOMXPath $xpath;
    private array $nodes = [];
    private string $origin;
    private string $url;
    private string $path;
    private string $name;
    private ?DOMNode $main = null;

    public function __construct(private array $profile) {}

    public function build(string $html, string $url): array
    {
        if (!$this->eligible($url) || !($this->profile['enabled'] ?? true)) return [];
        $this->origin = rtrim($this->profile['origin'], '/');
        // Ignore embedded data-URI payloads only in the parser copy; keep the response byte-for-byte intact.
        $parseHtml = preg_replace('~(\b(?:src|srcset|data-src|poster)\s*=\s*)(["\'])data:[^"\']*\2~i', '$1$2$2', $html) ?? $html;
        $doc = new DOMDocument();
        $previous = libxml_use_internal_errors(true);
        try {
            if (!$doc->loadHTML('<?xml encoding="UTF-8">'.$parseHtml, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING)) return [];
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }
        $this->xpath = new DOMXPath($doc);
        foreach ($this->all('//meta[@name="robots" or @name="googlebot"]') as $meta) {
            if (preg_match('/\bnoindex\b/i', $meta->getAttribute('content'))) return [];
        }
        $canonical = $this->first('//link[@rel="canonical"]');
        $canonicalUrl = $canonical instanceof DOMElement ? $this->absolute($canonical->getAttribute('href'), $url) : null;
        $this->url = $canonicalUrl && $this->sameSite($canonicalUrl) ? $canonicalUrl : $this->withoutQuery($url);
        $this->path = trim((string) parse_url($this->url, PHP_URL_PATH), '/');
        $this->nodes = [];
        $this->main = $this->first('//*['.$this->cls('l-common-wrap').']') ?: $this->first('//body');
        $h1 = $this->first('.//h1', $this->main);
        $this->name = $this->text($h1, 250) ?: $this->text($this->first('//title'), 250) ?: $this->profile['name'];

        $root = $this->origin.'/';
        $orgId = $root.'#organization';
        $siteId = $root.'#website';
        $projectId = $root.'#residential-complex';
        $officeId = $root.'#sales-office';
        $phone = $this->footerPhone() ?: $this->profile['telephone'];
        $logo = ['@type'=>'ImageObject', '@id'=>$root.'#logo', 'url'=>$this->profile['logo'], 'contentUrl'=>$this->profile['logo'], 'caption'=>$this->profile['name']];
        $this->add($logo);
        $org = [
            '@type'=>'Organization', '@id'=>$orgId, 'name'=>$this->profile['name'],
            'legalName'=>$this->profile['legal_name'], 'taxID'=>$this->profile['tax_id'],
            'url'=>$root, 'logo'=>['@id'=>$logo['@id']], 'telephone'=>$phone,
            'contactPoint'=>['@type'=>'ContactPoint', 'contactType'=>'sales', 'telephone'=>$phone, 'availableLanguage'=>['ru']],
        ];
        $social = $this->socials();
        if ($social) $org['sameAs'] = $social;
        $this->add($org);
        $this->add([
            '@type'=>'WebSite', '@id'=>$siteId, 'url'=>$root, 'name'=>$this->profile['name'],
            'inLanguage'=>$this->profile['language'], 'publisher'=>['@id'=>$orgId], 'about'=>['@id'=>$projectId],
        ]);
        $this->add([
            '@type'=>'ApartmentComplex', '@id'=>$projectId, 'name'=>$this->profile['project_name'],
            'url'=>$root, 'description'=>$this->profile['project_description'],
            'address'=>['@type'=>'PostalAddress', 'addressRegion'=>'Минская область', 'addressCountry'=>'BY'],
            'hasMap'=>$this->origin.'/map',
            'subjectOf'=>[
                ['@type'=>'WebPage', 'url'=>$this->origin.'/infrastructure', 'name'=>'Инфраструктура'],
                ['@type'=>'WebPage', 'url'=>$this->origin.'/360/', 'name'=>'Виртуальный тур 360°'],
            ],
        ]);
        $office = $this->profile['office'];
        $this->add([
            '@type'=>'LocalBusiness', '@id'=>$officeId, 'name'=>$office['name'],
            'url'=>$this->origin.'/contacts', 'telephone'=>$phone,
            'address'=>['@type'=>'PostalAddress', 'streetAddress'=>$office['streetAddress'], 'addressRegion'=>$office['addressRegion'], 'addressCountry'=>$office['addressCountry']],
            'geo'=>['@type'=>'GeoCoordinates', 'latitude'=>$office['latitude'], 'longitude'=>$office['longitude']],
            'parentOrganization'=>['@id'=>$orgId],
        ]);

        $parts = $this->path === '' ? [] : explode('/', $this->path);
        $section = $parts[0] ?? '';
        $page = [
            '@type'=>'WebPage', '@id'=>$this->url.'#webpage', 'url'=>$this->url,
            'name'=>$this->name, 'inLanguage'=>$this->profile['language'],
            'isPartOf'=>['@id'=>$siteId], 'publisher'=>['@id'=>$orgId], 'about'=>['@id'=>$projectId],
        ];
        $description = $this->description();
        if ($description !== '') $page['description'] = $description;
        $images = $this->images();
        if ($images) {
            $primary = ['@type'=>'ImageObject', '@id'=>$this->url.'#primaryimage', 'url'=>$images[0], 'contentUrl'=>$images[0]];
            $this->add($primary);
            $page['primaryImageOfPage'] = ['@id'=>$primary['@id']];
        }

        if ($section === 'contacts') {
            $page['@type'] = 'ContactPage';
            $page['mainEntity'] = ['@id'=>$officeId];
        } elseif (in_array($section, ['about-developer', 'about-complex'], true)) {
            $page['@type'] = 'AboutPage';
            $page['mainEntity'] = ['@id'=>$projectId];
            if ($section === 'about-developer') {
                $developer = $this->profile['developer'];
                $this->add(['@type'=>'Organization', '@id'=>$developer['url'].'#organization', 'name'=>$developer['name'], 'url'=>$developer['url']]);
                $page['mainEntity'] = ['@id'=>$developer['url'].'#organization'];
            }
        } elseif ($section === 'parking-lots' && count($parts) >= 2) {
            $parkingUrl=$this->origin.'/parking-lots/'.$parts[1];
            $parking=['@type'=>'ParkingFacility','@id'=>$parkingUrl.'#parking','url'=>$parkingUrl,'containedInPlace'=>['@id'=>$projectId]];
            if(count($parts)===2){$parking['name']=$this->name;if($images)$parking['image']=$images;}
            $this->add($parking);
            if(count($parts)>2){
                $plan=['@type'=>'FloorPlan','@id'=>$this->url.'#floorplan','url'=>$this->url,'name'=>$this->name];
                if($images)$plan['image']=$images[0];
                $this->add($plan);$page['mainEntity']=['@id'=>$plan['@id']];$page['about']=['@id'=>$parking['@id']];
            }else{$page['mainEntity']=['@id'=>$parking['@id']];}
        } elseif ($section === 'house-type' && count($parts) >= 4) {
            $this->apartment($page, $parts, $images);
        } elseif ($section === 'house-type' && count($parts) === 3) {
            $plan = ['@type'=>'FloorPlan', '@id'=>$this->url.'#floorplan', 'name'=>$this->name, 'url'=>$this->url];
            if ($images) $plan['image'] = $images[0];
            $this->add($plan);
            $page['mainEntity'] = ['@id'=>$plan['@id']];
            $this->collection($page, '~^/house-type/[^/]+/[^/]+/[^/]+$~', false);
        } elseif ($section === 'house-type' && count($parts) === 2) {
            $kind = $this->houseKind($parts[1]);
            $house = ['@type'=>$kind, '@id'=>$this->url.'#property', 'name'=>$this->name, 'url'=>$this->url, 'containedInPlace'=>['@id'=>$projectId]];
            if ($images) $house['image'] = $images;
            if ($description) $house['description'] = $description;
            $fields = $this->fields();
            if (in_array($kind, ['House', 'SingleFamilyResidence'], true) && $area = $this->fieldNumber($fields, '/^площадь(?: дома|, м.кв\\.)?$/u')) {
                $house['floorSize'] = ['@type'=>'QuantitativeValue', 'value'=>$area, 'unitCode'=>'MTK'];
            }
            $this->add($house);
            $page['mainEntity'] = ['@id'=>$house['@id']];
            $this->collection($page, '~^/house-type/[^/]+/[^/]+/[^/]+$~', false);
        } elseif (in_array($section, ['news', 'stories'], true) && count($parts) === 2) {
            $article = [
                '@type'=>$section === 'news' ? 'NewsArticle' : 'Article',
                '@id'=>$this->url.'#article', 'headline'=>$this->name, 'url'=>$this->url,
                'mainEntityOfPage'=>['@id'=>$page['@id']], 'publisher'=>['@id'=>$orgId],
                'inLanguage'=>$this->profile['language'], 'about'=>['@id'=>$projectId],
            ];
            if ($description) $article['description'] = $description;
            if ($images) $article['image'] = $images;
            $date = $this->publishedDate();
            if ($date) $article['datePublished'] = $date;
            $body = $this->text($this->first('.//*['.$this->cls('b-s-text').']', $this->main), 12000);
            if ($body) $article['articleBody'] = $body;
            $this->add($article);
            $page['mainEntity'] = ['@id'=>$article['@id']];
        } elseif (in_array($section, ['gallery', 'construction-progress'], true)) {
            if ($images) $page['@type'] = 'ImageGallery';
            if (isset($parts[1]) && preg_match('/^(0[1-9]|1[0-2])-(\d{4})$/', $parts[1], $m)) {
                $page['temporalCoverage'] = $m[2].'-'.$m[1];
            }
            $media = [];
            foreach (array_slice($images, 0, $this->profile['max_media'] ?? 30) as $i=>$image) {
                $id = $this->url.'#photo-'.($i+1);
                $this->add(['@type'=>'ImageObject', '@id'=>$id, 'url'=>$image, 'contentUrl'=>$image, 'name'=>$this->name.' — фото '.($i+1)]);
                $media[] = ['@id'=>$id];
            }
            if ($media) $page['associatedMedia'] = $media;
        } elseif ($section === 'infrastructure') {
            $page['@type'] = 'CollectionPage';
            $this->infrastructure($page, $html);
        } elseif ($section === 'map') {
            $this->add(['@type'=>'Map', '@id'=>$this->url.'#map', 'name'=>'Генплан '.$this->profile['project_name'], 'url'=>$this->url, 'about'=>['@id'=>$projectId]]);
            $page['mainEntity'] = ['@id'=>$this->url.'#map'];
        } elseif ($section === '360') {
            $tour = ['@type'=>'CreativeWork', '@id'=>$this->url.'#tour', 'name'=>'Виртуальный тур 360° — '.$this->profile['project_name'], 'url'=>$this->url, 'genre'=>'Виртуальный тур', 'about'=>['@id'=>$projectId]];
            $this->add($tour); $page['mainEntity'] = ['@id'=>$tour['@id']];
        } elseif ($section === 'credit-calculator') {
            $app = ['@type'=>'WebApplication', '@id'=>$this->url.'#calculator', 'name'=>'Кредитный калькулятор', 'url'=>$this->url, 'applicationCategory'=>'FinanceApplication', 'operatingSystem'=>'All', 'browserRequirements'=>'JavaScript', 'publisher'=>['@id'=>$orgId]];
            $this->add($app); $page['mainEntity'] = ['@id'=>$app['@id']];
        } elseif ($section === 'harbor-excursion') {
            $service = ['@type'=>'Service', '@id'=>$this->url.'#service', 'name'=>'Экскурсия по ЖК «Зеленая гавань»', 'serviceType'=>'Экскурсия по жилому комплексу', 'url'=>$this->url, 'provider'=>['@id'=>$orgId], 'areaServed'=>'Минский район, Беларусь'];
            if ($description) $service['description'] = $description;
            $this->add($service); $page['mainEntity'] = ['@id'=>$service['@id']];
        } elseif ($section === 'finishings' && count($parts) === 2) {
            $service = ['@type'=>'Service', '@id'=>$this->url.'#service', 'name'=>$this->name, 'serviceType'=>'Отделка жилья', 'url'=>$this->url];
            if ($description) $service['description'] = $description;
            $this->add($service); $page['mainEntity'] = ['@id'=>$service['@id']];
        } elseif (in_array($section, ['news','stories','finishings','advantages','immovables','realty-type','realty-search','parking-lots','promo','apartment-types'], true)) {
            $pattern = match ($section) {
                'news','stories','finishings','advantages' => '~^/'.preg_quote($section, '~').'/[^/]+$~',
                'immovables' => '~^/(realty-type|house-type)/[^/]+$~',
                'realty-type' => '~^/house-type/[^/]+$~',
                'parking-lots' => '~^/parking-lots/[^/]+$~',
                default => '~^/house-type/[^/]+(/[^/]+/[^/]+)?$~',
            };
            // Detail advantages/parking pages remain WebPages, not fictitious news articles.
            if (count($parts) === 1 || in_array($section, ['realty-type','immovables','realty-search','promo','apartment-types'], true)) {
                $page['@type'] = $section === 'realty-search' ? 'SearchResultsPage' : 'CollectionPage';
                $this->collection($page, $pattern);
            }
        }

        $this->breadcrumbs($page);
        $this->add($page);
        return ['@context'=>'https://schema.org', '@graph'=>array_values($this->nodes)];
    }

    public function inject(string $html, string $url): string
    {
        if (str_contains($html, 'id="zg-structured-data"')) return $html;
        $graph = $this->build($html, $url);
        if (!$graph) return $html;
        $json = json_encode($graph, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR);
        $tag = '<script id="zg-structured-data" type="application/ld+json">'.$json.'</script>';
        $pos = strripos($html, '</body>');
        return $pos === false ? $html : substr_replace($html, $tag, $pos, 0);
    }

    private function apartment(array &$page, array $parts, array $images): void
    {
        $page['@type'] = 'RealEstateListing';
        $fields = $this->fields();
        $flat = ['@type'=>'Apartment', '@id'=>$this->url.'#property', 'name'=>$this->name, 'url'=>$this->url];
        $houseUrl = $this->origin.'/house-type/'.$parts[1];
        $building = ['@type'=>$this->houseKind($parts[1]), '@id'=>$houseUrl.'#property', 'url'=>$houseUrl, 'containedInPlace'=>['@id'=>$this->origin.'/#residential-complex']];
        foreach ($fields as $label=>$value) {
            if ($label === 'дом') $building['name'] = $value;
        }
        $this->add($building);
        $flat['containedInPlace'] = ['@id'=>$building['@id']];
        if (preg_match('/№\s*(\d+)/u', $this->name, $m)) $flat['identifier'] = $m[1];
        $area = $this->fieldNumber($fields, '/площад/u');
        if ($area) $flat['floorSize'] = ['@type'=>'QuantitativeValue', 'value'=>$area, 'unitCode'=>'MTK'];
        $rooms = $this->fieldNumber($fields, '/^комнат/u');
        if ($rooms) $flat['numberOfRooms'] = (int) $rooms;
        foreach ($fields as $label=>$value) {
            if ($label === 'этаж' && preg_match('/^\s*(\d+)/u', $value, $m)) $flat['floorLevel'] = $m[1];
            if ($label === 'адрес') $flat['address'] = $value;
            if (preg_match('/^(высота потолков|подъезд|отделка|срок сдачи|сдача дома|сдача отделки|окна|кладовая|особенности)/u', $label)) {
                $flat['additionalProperty'][] = ['@type'=>'PropertyValue', 'name'=>$label, 'value'=>$value];
            }
        }
        if ($images) {
            $flat['image'] = $images;
            $plan = ['@type'=>'FloorPlan', '@id'=>$this->url.'#floorplan', 'name'=>'Планировка — '.$this->name, 'image'=>$images[0], 'url'=>$this->url];
            if ($area) $plan['floorSize'] = $flat['floorSize'];
            $this->add($plan); $flat['accommodationFloorPlan'] = ['@id'=>$plan['@id']];
        }
        $this->add($flat);
        $page['mainEntity'] = ['@id'=>$flat['@id']];
        $table = $this->first('//h1/ancestor::table[1]');
        $statusNode = $this->first('.//*['.$this->cls('b-label-title').']', $table);
        $status = mb_strtolower($this->text($statusNode));
        $availability = null;
        if (preg_match('/скоро|не для продажи|не прода[её]тся|снят/u', $status)) $availability = null;
        elseif (str_contains($status, 'брон') || str_contains($status, 'резерв')) $availability = 'Reserved';
        elseif (str_contains($status, 'продан')) $availability = 'SoldOut';
        elseif (preg_match('/в продаже|прода[её]тся/u', $status)) $availability = 'InStock';
        if ($status) $this->nodes[$flat['@id']]['additionalProperty'][] = ['@type'=>'PropertyValue', 'name'=>'Статус', 'value'=>$this->text($statusNode)];
        if (!$availability) return;
        $offer = [
            '@type'=>'Offer', '@id'=>$this->url.'#offer', 'url'=>$this->url,
            'itemOffered'=>['@id'=>$flat['@id']], 'availability'=>'https://schema.org/'.$availability,
            'businessFunction'=>['@id'=>'http://purl.org/goodrelations/v1#Sell'],
        ];
        $price = $this->prices();
        if (isset($price['total'])) { $offer['price'] = $price['total']; $offer['priceCurrency'] = 'BYN'; }
        if (isset($price['meter'])) {
            $offer['priceSpecification'] = ['@type'=>'UnitPriceSpecification', 'price'=>$price['meter'], 'priceCurrency'=>'BYN', 'referenceQuantity'=>['@type'=>'QuantitativeValue', 'value'=>1, 'unitCode'=>'MTK']];
        }
        $this->add($offer); $page['offers'] = ['@id'=>$offer['@id']];
    }

    private function prices(): array
    {
        $result = [];
        foreach ($this->all('//*['.$this->cls('b-product-widget__row').']') as $row) {
            $text = mb_strtolower($this->text($row));
            $kind = str_contains($text, 'стоимость квартиры') ? 'total' : (str_contains($text, 'метр квадратный') ? 'meter' : null);
            if (!$kind) continue;
            foreach ($this->all('.//p['.$this->cls('b-price_lg').']', $row) as $price) {
                if (!$this->first('.//*['.$this->cls('b-product-widget__svg-currency').']', $price) && !str_contains($this->text($price), 'BYN')) continue;
                $value = $this->number($this->text($price));
                if ($value > 0) $result[$kind] = $value;
            }
        }
        return $result;
    }

    private function infrastructure(array &$page, string $html): void
    {
        if (!preg_match('~\\bInfrastructureCategoryData\\s*=\\s*JSON\\.parse\\(("[^\\r\\n]+")\\)\\s*;~', $html, $m)) return;
        $encoded = json_decode($m[1], true);
        $categories = is_string($encoded) ? json_decode($encoded, true) : null;
        if (!is_array($categories)) return;
        $items = []; $seen = [];
        foreach ($categories as $category) foreach ($category['infrastructures'] ?? [] as $item) {
            if (empty($item['id']) || empty($item['title']) || isset($seen[$item['id']])) continue;
            $seen[$item['id']] = true;
            $id = $this->origin.'/infrastructure#place-'.$item['id'];
            $place = ['@type'=>'Place', '@id'=>$id, 'name'=>$this->plain($item['title'],250), 'containedInPlace'=>['@id'=>$this->origin.'/#residential-complex']];
            if (!empty($item['address'])) $place['address'] = $this->plain($item['address'],500);
            if (!empty($item['status'])) $place['description'] = 'Статус: '.$this->plain($item['status'],100);
            $image = $this->absolute((string) ($item['image_url'] ?? ''), $this->url);
            if ($image) $place['image'] = $image;
            $this->add($place);
            $items[] = ['@type'=>'ListItem', 'position'=>count($items)+1, 'item'=>['@id'=>$id]];
        }
        if ($items) {
            $list = ['@type'=>'ItemList', '@id'=>$this->url.'#items', 'name'=>$this->name, 'numberOfItems'=>count($items), 'itemListElement'=>$items];
            $this->add($list); $page['mainEntity'] = ['@id'=>$list['@id']];
        }
    }

    private function collection(array &$page, string $pattern, bool $main = true): void
    {
        $items = []; $seen = [];
        foreach ($this->all('.//a[@href]', $this->main) as $link) {
            $url = $this->absolute($link->getAttribute('href'), $this->url);
            if (!$url || !$this->sameSite($url) || $url === $this->url || !preg_match($pattern, (string) parse_url($url, PHP_URL_PATH))) continue;
            $url = $this->withoutQuery($url);
            if (isset($seen[$url])) continue;
            $name = $this->text($link, 250);
            if ($name === '') {
                $card = $this->first('ancestor::article[1]', $link);
                if ($card) $name = $this->text($this->first('.//h2 | .//h3 | .//*['.$this->cls('b-card-offer__title').']', $card),250);
            }
            if ($name === '') continue;
            $seen[$url] = true;
            $item = ['@type'=>'WebPage', '@id'=>$url.'#webpage', 'url'=>$url];
            if (!preg_match('/^(подробнее|смотреть|перейти)$/ui',$name)) $item['name']=$name;
            $items[] = ['@type'=>'ListItem', 'position'=>count($items)+1, 'item'=>$item];
            if (count($items) >= ($this->profile['max_items'] ?? 60)) break;
        }
        if (!$items) return;
        $list = ['@type'=>'ItemList', '@id'=>$this->url.'#items', 'numberOfItems'=>count($items), 'itemListElement'=>$items];
        $this->add($list); $page[$main ? 'mainEntity' : 'mentions'] = ['@id'=>$list['@id']];
    }

    private function breadcrumbs(array &$page): void
    {
        // Preserve the site's existing, valid BreadcrumbList instead of duplicating it.
        foreach ($this->all('//script[@type="application/ld+json"]') as $script) {
            $data = json_decode($script->textContent, true);
            if (is_array($data) && (($data['@type'] ?? null) === 'BreadcrumbList')) return;
        }
        $nav = $this->first('//*['.$this->cls('b-breadcrumbs').']');
        if (!$nav) return;
        $items = []; $seen = [];
        foreach ($this->all('.//a[@href] | .//*['.$this->cls('b-breadcrumbs__item_current').']', $nav) as $node) {
            $name = $this->text($node,250);
            $url = $node instanceof DOMElement && $node->hasAttribute('href') ? $this->absolute($node->getAttribute('href'),$this->url) : $this->url;
            if (!$name || !$url || isset($seen[$url])) continue;
            $seen[$url] = true;
            $items[] = ['@type'=>'ListItem', 'position'=>count($items)+1, 'name'=>$name, 'item'=>$url];
        }
        if (count($items) < 2) return;
        $id = $this->url.'#breadcrumb';
        $this->add(['@type'=>'BreadcrumbList', '@id'=>$id, 'itemListElement'=>$items]);
        $page['breadcrumb'] = ['@id'=>$id];
    }

    private function fields(): array
    {
        $table = $this->first('//h1/ancestor::table[1]') ?: $this->first('.//table', $this->main);
        $result = [];
        if (!$table) return $result;
        // Cottage horizontal statistics have a value and label inside each cell.
        foreach ($this->all('.//td', $table) as $cell) {
            $label = $this->first('./span['.$this->cls('b-title-4').']', $cell);
            $value = $this->first('./span['.$this->cls('b-title-big-1').']', $cell);
            if ($label && $value) $result[mb_strtolower($this->text($label,150))]=$this->text($value,800);
        }
        if ($result) return $result;
        foreach ($this->all('.//tr', $table) as $row) {
            $cells = $this->all('./td | ./th', $row);
            if (count($cells) < 2) continue;
            $key = mb_strtolower($this->text($cells[0], 150));
            $value = $this->text($cells[count($cells)-1], 800);
            if ($key && $value && !preg_match('/^\\d/u', $key)) $result[$key] = $value;
        }
        return $result;
    }

    private function images(): array
    {
        $images = [];
        $preferred = $this->all('.//*['.$this->cls('b-product-layout').']//img[@src]', $this->main);
        if (!$preferred && str_starts_with($this->path,'house-type/')) {
            $preferred = $this->all('.//*['.$this->cls('b-s-presintation').']//img[@src]', $this->main);
        }
        $candidates = $preferred ?: $this->all('.//img[@src and not(ancestor::*['.$this->cls('b-s-developer').' or '.$this->cls('b-s-feedback').'])]', $this->main);
        foreach ($candidates as $img) {
            $src = $img->getAttribute('src');
            $class = $img->getAttribute('class');
            if (preg_match('/logo|icon|sprite|arrow|arr-|compass|pointer|leaflet-tile|flower|loading|snow-|loupe/i', $src.' '.$class)) continue;
            $url = $this->absolute($src, $this->url);
            if (!$url || isset($images[$url])) continue;
            $images[$url] = $url;
            if (count($images) >= ($this->profile['max_media'] ?? 30)) break;
        }
        return array_values($images);
    }

    private function description(): string
    {
        $meta = $this->first('//meta[@name="description"]');
        if ($meta instanceof DOMElement) {
            $text = $this->plain($meta->getAttribute('content'), 1500);
            if ($text) return $text;
        }
        return $this->text($this->first('.//*['.$this->cls('b-s-text').']//p', $this->main), 1000);
    }

    private function publishedDate(): ?string
    {
        $time = $this->first('.//time[@datetime]', $this->main);
        $text = $time instanceof DOMElement ? $time->getAttribute('datetime') : $this->text($this->first('.//*['.$this->cls('text-l-green').' and '.$this->cls('b-title-4').']', $this->main));
        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})/', $text, $m) && checkdate((int)$m[2],(int)$m[3],(int)$m[1])) return $m[1].'-'.$m[2].'-'.$m[3];
        if (preg_match('/^(\d{2})\.(\d{2})\.(\d{4})$/', $text, $m) && checkdate((int)$m[2],(int)$m[1],(int)$m[3])) return $m[3].'-'.$m[2].'-'.$m[1];
        return null;
    }

    private function footerPhone(): ?string
    {
        foreach ($this->all('//footer//a[starts-with(@href,"tel:")] | //*['.$this->cls('l-footer').']//a[starts-with(@href,"tel:")]') as $a) {
            $number = preg_replace('/[^\d+]/', '', substr($a->getAttribute('href'),4));
            if (preg_match('/^\+375\d{9}$/', $number)) return $number;
        }
        return null;
    }

    private function socials(): array
    {
        $result = [];
        foreach ($this->all('//footer//a[@href] | //*['.$this->cls('l-footer').']//a[@href]') as $a) {
            $url = $a->getAttribute('href');
            if (preg_match('~^https://(?:www\.)?(instagram\.com/zelgavan/?|youtube\.com/@zelgavan/?)(?:[?#].*)?$~i', $url)) $result[$this->withoutQuery($url)] = $this->withoutQuery($url);
        }
        return array_values($result);
    }

    private function eligible(string $url): bool
    {
        if (!preg_match('~^https?://(?:www\.)?zelgavan\.by(?:/|$)~i', $url)) return false;
        $path = trim(rawurldecode((string) parse_url($url, PHP_URL_PATH)), '/');
        if (preg_match('~^(admin|api|exportcrm|_dev|popups|favorites|compare|generate_pdf|test_pdf|setting-cookie|consultation|pre-sale|up)(/|$)~i',$path)) return false;
        if (preg_match('~^forms(/|$)~i',$path) && $path!=='forms/care') return false;
        if (parse_url($url,PHP_URL_QUERY) && preg_match('~^(map|realty-search|credit-calculator)$~',$path)) return false;
        return true;
    }

    private function houseKind(string $slug): string
    {
        if (str_starts_with($slug, 'parking')) return 'ParkingFacility';
        if (str_starts_with($slug, 'kottedzh')) return 'SingleFamilyResidence';
        if (preg_match('/^(dupleks|taunhaus|townhouse|lainhaus|linehouse)/', $slug)) return 'House';
        if (preg_match('/^(sitihaus|cityhouse|urban-villa)/', $slug)) return 'ApartmentComplex';
        return 'Residence';
    }
    private function fieldNumber(array $fields,string $pattern): ?float {
        foreach ($fields as $key=>$value) if (preg_match($pattern,$key)) { $n=$this->number($value); if($n>0)return $n; }
        return null;
    }
    private function number(string $text): float { return (float)str_replace(',','.',preg_replace('/[^\d,.\-]/u','',$text)); }
    private function add(array $node): void { $this->nodes[$node['@id']]=$node; }
    private function cls(string $class): string { return "contains(concat(' ',normalize-space(@class),' '),' ".$class." ')"; }
    private function all(string $query,?DOMNode $node=null): array { $list=$this->xpath->query($query,$node); return $list ? iterator_to_array($list) : []; }
    private function first(string $query,?DOMNode $node=null): ?DOMNode { return $this->all($query,$node)[0]??null; }
    private function text(?DOMNode $node,int $limit=1000): string { return $node ? mb_substr(trim(preg_replace('/\s+/u',' ',$node->textContent)),0,$limit) : ''; }
    private function plain(string $text,int $limit): string { return mb_substr(trim(preg_replace('/\s+/u',' ',html_entity_decode(strip_tags($text),ENT_QUOTES|ENT_HTML5,'UTF-8'))),0,$limit); }
    private function withoutQuery(string $url): string { return preg_replace('/[?#].*$/','',$url); }
    private function sameSite(string $url): bool { return in_array(strtolower((string)parse_url($url,PHP_URL_HOST)),['zelgavan.by','www.zelgavan.by'],true); }
    private function absolute(string $url,string $base): ?string {
        $url=trim(html_entity_decode($url,ENT_QUOTES|ENT_HTML5,'UTF-8'));
        if($url==='' || str_starts_with($url,'#'))return null;
        $baseParts=parse_url($base);
        if(str_starts_with($url,'//'))$url='https:'.$url;
        elseif(str_starts_with($url,'/'))$url=$this->origin.$url;
        elseif(!preg_match('~^[a-z][a-z0-9+.-]*:~i',$url)){
            $path=$baseParts['path']??'/';
            $dir=str_ends_with($path,'/')?$path:rtrim(dirname($path),'/').'/';
            $url=($baseParts['scheme']??'https').'://'.$baseParts['host'].$dir.$url;
        }
        if(!preg_match('~^https?://[^\s<>"\x00-\x20]+$~u',$url))return null;
        $parts=parse_url($url);
        if(!$parts || empty($parts['host']) || isset($parts['user']) || isset($parts['pass']))return null;
        $segments=[];
        foreach(explode('/',$parts['path']??'/')as$segment){
            if($segment==='' || $segment==='.')continue;
            if($segment==='..'){array_pop($segments);continue;}
            $segments[]=$segment;
        }
        $path='/'.implode('/',$segments);
        if(str_ends_with($parts['path']??'','/') && $path!=='/')$path.='/';
        return $parts['scheme'].'://'.$parts['host'].(isset($parts['port'])?':'.$parts['port']:'').$path.(isset($parts['query'])?'?'.$parts['query']:'');
    }
}
