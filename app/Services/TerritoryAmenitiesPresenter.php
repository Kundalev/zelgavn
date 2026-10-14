<?php

namespace App\Services;

use DOMDocument;
use DOMXPath;

final class TerritoryAmenitiesPresenter
{
    private const ICONS = [
        'LIZRhFJK9YQZwiRr.png' => ['Видеонаблюдение', 265, 32, 31, 199, 180],
        'HbBy4QeI5Q2IJ5JM.png' => ['Закрытая территория', 250, 9, 38, 232, 173],
        'DilT2ywlYK76ALVy.png' => ['Гольф-поля', 250, 8, 23, 235, 187],
        '0gCLEtif3eDXVTPS.png' => ['Парки с лесными деревьями', 250, 20, 26, 210, 184],
        '46W2cZvx7zHzszj3.png' => ['Детские сады и школы', 250, 48, 17, 144, 194],
        'T0xoGKNURCKvsm76.png' => ['Медицинские центры', 250, 22, 29, 206, 182],
        'ob54vc64YupXGfIJ.png' => ['Велодорожки', 250, 29, 19, 192, 192],
        '6TwZJMxJujwKiXAd.png' => ['Зелёные коридоры для прогулок', 307, 56, 17, 198, 194],
    ];

    public static function itemsFor(?string $slug, ?string $content): ?array
    {
        if ($slug !== 'kottedzh-tip-1.55' || !$content || trim(strip_tags($content)) !== '') {
            return null;
        }

        $document = new DOMDocument();
        $previous = libxml_use_internal_errors(true);
        try {
            $loaded = $document->loadHTML('<?xml encoding="UTF-8">'.$content, LIBXML_NONET);
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }
        if (!$loaded) {
            return null;
        }

        $xpath = new DOMXPath($document);
        $images = $xpath->query('//img');
        if ($images->length !== count(self::ICONS) || $xpath->query('//table')->length !== 1) {
            return null;
        }

        $items = [];
        $seen = [];
        foreach ($images as $image) {
            $source = $image->getAttribute('src');
            $file = basename($source);
            if ($source !== '/uploads/wysiwyg/images/'.$file || !isset(self::ICONS[$file]) || isset($seen[$file])) {
                return null;
            }
            $seen[$file] = true;
            [$label, $sourceWidth, $x, $y, $width, $height] = self::ICONS[$file];
            $side = max($width, $height);
            $items[] = [
                'src' => $source,
                'label' => $label,
                'crop_width' => self::percentage($width / $side),
                'crop_height' => self::percentage($height / $side),
                'image_width' => self::percentage($sourceWidth / $width),
                'image_left' => self::percentage(-$x / $width),
                'image_top' => self::percentage(-$y / $height),
            ];
        }

        return $items;
    }

    private static function percentage(float $ratio): string
    {
        return sprintf('%.6F', $ratio * 100);
    }
}
