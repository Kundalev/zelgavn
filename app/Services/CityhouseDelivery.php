<?php

namespace App\Services;

use App\Models\Apartment;
use App\Models\HousType;
use App\Models\RealtyType;

/**
 * Date of finishing work on cityhouse apartment pages.
 * Uses the very same house delivery text as Apartment::completion_term_label,
 * avoiding confusion with the separate HousType::finish_date_str field.
 * No date is invented if the house quarter/year or finishing type is unknown.
 */
final class CityhouseDelivery
{
    public static function isCityhouse(?HousType $houseType): bool
    {
        return $houseType !== null
            && $houseType->realityTypes->contains('slug', RealtyType::SLUG_CITYHOUSE);
    }

    /**
     * 1 quarter for White Box; 2 for Basic / Canvas; null for other finishing types.
     * Both leaf and parent decoration titles are examined because decorations are hierarchical.
     * When multiple finishings are assigned, use the longest delay.
     */
    public static function finishingDelay(iterable $decorations): ?int
    {
        $delay = null;

        foreach ($decorations as $decoration) {
            $names = [ $decoration->title ?? '' ];
            if ($decoration->parent) {
                $names[] = $decoration->parent->title ?? '';
            }

            foreach ($names as $name) {
                $name = trim((string) $name);
                if (preg_match('/(?<![\p{L}\p{N}])(?:basic|canvas|бейсик|канвас)(?![\p{L}\p{N}])/iu', $name)) {
                    $delay = 2;
                } elseif (preg_match('/(?<![\p{L}\p{N}])(?:white[\s_-]*box|вайт[\s_-]*бокс|вайтбокс)(?![\p{L}\p{N}])/iu', $name)) {
                    $delay = max($delay ?? 0, 1);
                }
            }
        }

        return $delay;
    }

    /** Return a quarter/year label after shifting an exact quarter, including year rollover. */
    public static function shiftedQuarter(int $quarter, int $year, int $delay): ?string
    {
        if ($quarter < 1 || $quarter > 4 || $year < 2000 || $year > 2100 || $delay < 0) {
            return null;
        }

        $index = ($year * 4) + $quarter - 1 + $delay;
        return HouseDeliveryDate::format(($index % 4) + 1, intdiv($index, 4));
    }

    public static function finishingDeliveryLabel(Apartment $apartment): ?string
    {
        if (optional($apartment->custom_attributes)->is_finished || !self::isCityhouse($apartment->houseType)) {
            return null;
        }

        $delay = self::finishingDelay($apartment->apartmentDecorations);
        if ($delay === null) {
            return null;
        }

        // Base on the existing customer-visible «Срок сдачи», not on a different house date.
        $date = HouseDeliveryDate::parse($apartment->completion_term_label);
        if ($date['status'] !== 'ok' || !$date['quarter'] || !$date['year']) {
            return null;
        }

        return self::shiftedQuarter($date['quarter'], $date['year'], $delay);
    }
}
