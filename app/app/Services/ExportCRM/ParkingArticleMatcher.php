<?php

declare(strict_types=1);

namespace App\Services\ExportCRM;

use InvalidArgumentException;

final class ParkingArticleMatcher
{
    /**
     * Match site parking objects to ExportCRM articles by the complete visible name.
     * Only outer whitespace is normalized; spelling, case and punctuation stay exact.
     *
     * @return array<int, array{apartment: object, apartment_id: int, title: string, crm_id: string}>
     */
    public static function match(iterable $apartments, iterable $articles): array
    {
        $siteByTitle = [];
        $siteOrder = [];
        $duplicateSiteTitles = [];

        foreach ($apartments as $apartment) {
            if (!is_object($apartment)) {
                throw new InvalidArgumentException('Некорректный объект парковочного места на сайте');
            }

            $title = self::text($apartment->title ?? null);
            $id = (int) ($apartment->id ?? 0);
            if ($id <= 0 || $title === '') {
                throw new InvalidArgumentException('У парковочного места на сайте не заполнены ID или название');
            }

            if (array_key_exists($title, $siteByTitle)) {
                $duplicateSiteTitles[$title] = true;
                continue;
            }

            $siteByTitle[$title] = $apartment;
            $siteOrder[] = $title;
        }

        if ($duplicateSiteTitles !== []) {
            throw new InvalidArgumentException(
                'Дубли названий на сайте: '.self::preview(array_keys($duplicateSiteTitles))
            );
        }
        if ($siteByTitle === []) {
            throw new InvalidArgumentException('У паркинга нет объектов для синхронизации');
        }

        $crmByTitle = [];
        $duplicateCrmTitles = [];
        $crmIds = [];

        foreach ($articles as $article) {
            if (!is_object($article)) {
                throw new InvalidArgumentException('Некорректный объект в ответе ExportCRM');
            }

            $title = self::text($article->tisa_code ?? null);
            $crmId = self::text($article->{'@id'} ?? null);
            if ($title === '' || $crmId === '') {
                throw new InvalidArgumentException('В ответе ExportCRM есть объект без tisa_code или @id');
            }

            if (array_key_exists($title, $crmByTitle)) {
                $duplicateCrmTitles[$title] = true;
                continue;
            }
            if (array_key_exists($crmId, $crmIds)) {
                throw new InvalidArgumentException(
                    'Один @id ExportCRM назначен нескольким объектам: '.$crmId
                );
            }

            $crmByTitle[$title] = $crmId;
            $crmIds[$crmId] = true;
        }

        if ($duplicateCrmTitles !== []) {
            throw new InvalidArgumentException(
                'Дубли tisa_code в ExportCRM: '.self::preview(array_keys($duplicateCrmTitles))
            );
        }

        $missingInCrm = array_keys(array_diff_key($siteByTitle, $crmByTitle));
        if ($missingInCrm !== []) {
            throw new InvalidArgumentException(
                'Не найдены в ExportCRM ('.count($missingInCrm).'): '.self::preview($missingInCrm)
            );
        }

        $matches = [];
        foreach ($siteOrder as $title) {
            $apartment = $siteByTitle[$title];
            $matches[] = [
                'apartment' => $apartment,
                'apartment_id' => (int) $apartment->id,
                'title' => $title,
                'crm_id' => $crmByTitle[$title],
            ];
        }

        return $matches;
    }

    private static function text(mixed $value): string
    {
        if (is_object($value) && property_exists($value, '#text')) {
            $value = $value->{'#text'};
        } elseif (is_array($value) && array_key_exists('#text', $value)) {
            $value = $value['#text'];
        }

        if (!is_scalar($value) && !($value instanceof \Stringable)) {
            return '';
        }

        return trim((string) $value);
    }

    /** @param array<int, string> $values */
    private static function preview(array $values): string
    {
        $shown = array_slice($values, 0, 5);
        $suffix = count($values) > count($shown) ? ' …' : '';

        return implode(', ', $shown).$suffix;
    }
}
