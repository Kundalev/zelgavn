<?php

namespace App\Services;

use App\Models\HousType;
use Illuminate\Support\Facades\DB;

/**
 * House delivery date as a quarter (1-4) + year, kept next to the old text fields of the house type
 * (custom_attributes): finish_date_str «Дата сдачи дома» -> finish_quarter / finish_year,
 * complete_term_str «Срок сдачи» -> complete_quarter / complete_year.
 * The text fields stay what the site shows; the numbers are what the admin edits and the search filters by.
 * Quarters: 1 = January-March, 2 = April-June, 3 = July-September, 4 = October-December.
 */
class HouseDeliveryDate
{
    /** prefix => old text key */
    public const FIELDS = [
        'finish' => 'finish_date_str',
        'complete' => 'complete_term_str',
    ];

    public const QUARTERS = [
        1 => '1 квартал (январь - март)',
        2 => '2 квартал (апрель - июнь)',
        3 => '3 квартал (июль - сентябрь)',
        4 => '4 квартал (октябрь - декабрь)',
    ];

    public const YEAR_MIN = 2000;
    public const YEAR_MAX = 2100;

    public static function quarterOptions(): array
    {
        return ['' => 'Не указан'] + self::QUARTERS;
    }

    public static function format(int $quarter, int $year): string
    {
        return $quarter . ' квартал ' . $year;
    }

    public static function quarter($value): ?int
    {
        if (is_string($value)) $value = trim($value);
        if ($value === null || $value === '' || !is_numeric($value)) return null;
        if ((float) $value != (int) $value) return null;
        $q = (int) $value;
        return ($q >= 1 && $q <= 4) ? $q : null;
    }

    public static function year($value): ?int
    {
        if (is_string($value)) $value = trim($value);
        if ($value === null || $value === '' || !is_numeric($value)) return null;
        if ((float) $value != (int) $value) return null;
        $y = (int) $value;
        return ($y >= self::YEAR_MIN && $y <= self::YEAR_MAX) ? $y : null;
    }

    /**
     * Reads the old free text. Returns ['quarter' => ?int, 'year' => ?int, 'status' => string]:
     * ok (quarter + year), range («1-3 квартал 2026»: the last quarter of the range is taken),
     * year_only («2027»), ready («сдан», no date), empty, unparsed.
     */
    public static function parse($text): array
    {
        $none = ['quarter' => null, 'year' => null];
        if ($text === null || !is_scalar($text)) return $none + ['status' => 'empty'];
        $t = mb_strtolower(trim((string) $text));
        $t = str_replace(["\u{00A0}", '–', '—', '‒'], [' ', '-', '-', '-'], $t);
        if ($t === '') return $none + ['status' => 'empty'];

        $year = null;
        if (preg_match('/(?<!\d)(20\d{2})(?!\d)/u', $t, $m)) {
            $year = self::year($m[1]);
        }

        $quarter = null;
        $status = 'ok';
        $roman = ['i' => 1, 'ii' => 2, 'iii' => 3, 'iv' => 4, 'і' => 1, 'іі' => 2, 'ііі' => 3, 'іv' => 4];
        if (preg_match('/(?<![\d])([1-4])\s*-\s*([1-4])\s*(?:-?\s*(?:й|ый|ой))?\s*кв/u', $t, $m)) {
            $quarter = max((int) $m[1], (int) $m[2]);
            $status = 'range';
        } elseif (preg_match('/(?<![\d])([1-4])\s*(?:-?\s*(?:й|ый|ой))?\s*кв/u', $t, $m)) {
            $quarter = (int) $m[1];
        } elseif (preg_match('/(?<![a-zа-яі])(iv|iii|ii|i|іv|ііі|іі|і)\s*кв/u', $t, $m)) {
            $quarter = $roman[$m[1]];
        }

        if ($quarter && $year) return ['quarter' => $quarter, 'year' => $year, 'status' => $status];
        if ($year && !$quarter && !preg_match('/кв/u', $t)) return ['quarter' => null, 'year' => $year, 'status' => 'year_only'];
        if (!$year && preg_match('/(сдан|готов|введ[её]н|заверш)/u', $t)) return $none + ['status' => 'ready'];
        return $none + ['status' => 'unparsed'];
    }

    /** What the admin form shows for one field: the stored numbers, else what the old text says. */
    public static function forForm($model, string $prefix): array
    {
        $ca = $model && $model->exists ? $model->custom_attributes : null;
        $text = $ca ? $ca->{self::FIELDS[$prefix]} : null;
        $q = $ca ? self::quarter($ca->{$prefix . '_quarter'}) : null;
        $y = $ca ? self::year($ca->{$prefix . '_year'}) : null;
        if (!$q && !$y) {
            $p = self::parse($text);
            $q = $p['quarter'];
            $y = $p['year'];
        }
        $generated = ($q && $y) ? self::format($q, $y) : null;
        $text = is_scalar($text) ? trim((string) $text) : '';
        return [
            'quarter' => $q,
            'year' => $y,
            'text' => $text,
            // the text the site shows, when it is not exactly «N квартал YYYY»
            'note' => ($text !== '' && $text !== $generated) ? $text : null,
        ];
    }

    /**
     * Keeps the text and the numbers of both fields in step, for every saveCustomAttributes() call on a house type.
     * $data = what is being saved (may hold only some keys), $current = what is stored now.
     * - numbers given and changed -> the text becomes «N квартал YYYY» (the old text is kept when it already says
     *   the same quarter and year, so «4 квартал 2026 года» is not rewritten by a save that changes nothing);
     * - numbers cleared -> the text is cleared too, unless the old text was not a date at all (then it is kept);
     * - only the text given (another writer) -> the numbers are read from it (empty when it is not a date).
     */
    public static function sync(array $data, array $current): array
    {
        foreach (self::FIELDS as $prefix => $textKey) {
            $qKey = $prefix . '_quarter';
            $yKey = $prefix . '_year';
            $curText = $current[$textKey] ?? null;
            $curQ = self::quarter($current[$qKey] ?? null);
            $curY = self::year($current[$yKey] ?? null);
            if ((array_key_exists($qKey, $data) || array_key_exists($yKey, $data))
                && (array_key_exists($qKey, $data) ? self::quarter($data[$qKey]) : $curQ) === $curQ
                && (array_key_exists($yKey, $data) ? self::year($data[$yKey]) : $curY) === $curY
                && (!array_key_exists($textKey, $data) || $data[$textKey] === $curText)) {
                // the same as stored (e.g. custom_attributes->toArray() saved back): leave all three as they are
                $data[$qKey] = $curQ;
                $data[$yKey] = $curY;
                $data[$textKey] = $curText;
                continue;
            }
            if (!$curQ && !$curY) {
                // not converted yet: the form showed what the text says, so compare with that
                $p = self::parse($curText);
                $curQ = $p['quarter'];
                $curY = $p['year'];
            }
            $hasNumbers = array_key_exists($qKey, $data) || array_key_exists($yKey, $data);
            $hasText = array_key_exists($textKey, $data);

            if ($hasNumbers) {
                $q = array_key_exists($qKey, $data) ? self::quarter($data[$qKey]) : $curQ;
                $y = array_key_exists($yKey, $data) ? self::year($data[$yKey]) : $curY;
                $newText = $hasText ? $data[$textKey] : $curText;
                $numbersChanged = $q !== $curQ || $y !== $curY;
                if (!$numbersChanged && $hasText && $newText !== $curText) {
                    // the text was changed and the numbers were not: the text wins
                    $p = self::parse($newText);
                    $data[$qKey] = $p['quarter'];
                    $data[$yKey] = $p['year'];
                    continue;
                }
                $data[$qKey] = $q;
                $data[$yKey] = $y;
                if (!$numbersChanged) {
                    $data[$textKey] = $curText;
                    continue;
                }
                $old = self::parse($curText);
                if ($q && $y) {
                    $data[$textKey] = ($old['quarter'] === $q && $old['year'] === $y) ? $curText : self::format($q, $y);
                } elseif (!$q && !$y) {
                    $data[$textKey] = in_array($old['status'], ['ok', 'range', 'year_only'], true) ? null : $curText;
                } else {
                    $data[$textKey] = $curText;
                }
            } elseif ($hasText) {
                $p = self::parse($data[$textKey]);
                $data[$qKey] = $p['quarter'];
                $data[$yKey] = $p['year'];
            }
        }
        return $data;
    }

    /**
     * Delivery year of every active house type: finish_year, else complete_year, else read from the old texts
     * (so the search works before the conversion too). Houses with no date are left out.
     * Order of the sources: config('easy_finder.move_date_fields').
     */
    public static function yearsByHouseType(): array
    {
        $prefixes = (array) config('easy_finder.move_date_fields', ['finish', 'complete']);
        $ids = HousType::query()->where('is_disabled', 0)->pluck('id')->all();
        if (!$ids) return [];
        $rows = DB::table('custom_attributes')
            ->where('attributable_type', HousType::class)
            ->whereIn('attributable_id', $ids)
            ->get(['attributable_id', 'data']);
        $years = [];
        foreach ($rows as $row) {
            $data = json_decode((string) $row->data, true);
            if (!is_array($data)) continue;
            $year = null;
            foreach ($prefixes as $prefix) {
                if (!isset(self::FIELDS[$prefix])) continue;
                $year = self::year($data[$prefix . '_year'] ?? null) ?? self::parse($data[self::FIELDS[$prefix]] ?? null)['year'];
                if ($year) break;
            }
            if ($year) $years[(int) $row->attributable_id] = $year;
        }
        return $years;
    }

    /**
     * Conversion of the old texts into quarter + year («переимпортировать», 10.11.2026), for all house types.
     * Returns one row per house type and field that has a text or numbers. With $apply it writes only the numbers
     * (the 4 new keys) and only where both are empty yet; the texts and every other key stay as they are.
     * status: write (to be written / written), same (already stored), kept (other numbers already stored - the
     * admin's, left as they are), unparsed / ready / empty-text (nothing to write, listed).
     */
    public static function convert(bool $apply = false): array
    {
        $rows = [];
        $houses = HousType::query()->with('customAttributeRelation')->orderBy('id')->get();
        foreach ($houses as $house) {
            $relation = $house->customAttributeRelation;
            $data = $relation && is_array($relation->data) ? $relation->data : [];
            $changes = [];
            foreach (self::FIELDS as $prefix => $textKey) {
                $text = $data[$textKey] ?? null;
                $storedQ = self::quarter($data[$prefix . '_quarter'] ?? null);
                $storedY = self::year($data[$prefix . '_year'] ?? null);
                $p = self::parse($text);
                if ($p['status'] === 'empty' && !$storedQ && !$storedY) continue;
                $status = $p['status'] === 'empty' ? 'empty-text' : $p['status'];
                if ($p['quarter'] || $p['year']) {
                    if ($storedQ === $p['quarter'] && $storedY === $p['year']) {
                        $status = 'same';
                    } elseif ($storedQ || $storedY) {
                        $status = 'kept';
                    } else {
                        $status = 'write';
                        $changes[$prefix . '_quarter'] = $p['quarter'];
                        $changes[$prefix . '_year'] = $p['year'];
                    }
                }
                $rows[] = [
                    'id' => $house->id,
                    'title' => $house->title,
                    'disabled' => (int) $house->is_disabled,
                    'field' => $textKey,
                    'text' => $text,
                    'parsed' => $p['status'],
                    'quarter' => $p['quarter'],
                    'year' => $p['year'],
                    'stored' => ($storedQ || $storedY) ? ($storedQ . '/' . $storedY) : '',
                    'status' => $status,
                ];
            }
            if ($apply && $changes && $relation) {
                $before = $data;
                $relation->data = array_merge($data, $changes);
                $relation->save();
                $after = $relation->fresh()->data;
                foreach ($before as $k => $v) {
                    if (!array_key_exists($k, $changes) && ($after[$k] ?? null) !== $v) {
                        throw new \RuntimeException("house type {$house->id}: key $k changed while converting");
                    }
                }
            }
        }
        return $rows;
    }

    /** Active house type ids whose delivery year is within [from, to]; null = no bound. */
    public static function houseTypeIdsByYear(?int $from, ?int $to): array
    {
        $ids = [];
        foreach (self::yearsByHouseType() as $id => $year) {
            if (($from === null || $year >= $from) && ($to === null || $year <= $to)) $ids[] = $id;
        }
        return $ids;
    }
}
