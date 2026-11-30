<?php

namespace App\Console\Commands;

use App\Services\HouseDeliveryDate;
use Illuminate\Console\Command;

/**
 * Reads «Дата сдачи дома» / «Срок сдачи» of every house type and stores them as quarter (1-4) + year next to the texts.
 * Dry run by default (prints the table, writes nothing); --apply writes only the quarter and year, and only where
 * they are empty yet. The texts the site shows are never changed here.
 */
class HouseDeliveryDatesConvert extends Command
{
    protected $signature = 'zelgavan:delivery-dates
        {--apply : write the quarter and year (without it nothing is written)}
        {--json= : also write the table as JSON to this file}';

    protected $description = 'Дата сдачи дома / Срок сдачи: текст -> квартал + год (без --apply только показывает)';

    public function handle()
    {
        $apply = (bool) $this->option('apply');
        $rows = HouseDeliveryDate::convert($apply);

        $this->table(['id', 'title', 'off', 'field', 'old text', 'quarter', 'year', 'stored', 'status'], array_map(function ($r) {
            return [$r['id'], $r['title'], $r['disabled'] ? 'off' : '', $r['field'], (string) $r['text'],
                (string) $r['quarter'], (string) $r['year'], $r['stored'], $r['status'] . ($r['parsed'] === 'range' ? ' (range: last quarter)' : '')];
        }, $rows));

        $count = [];
        foreach ($rows as $r) {
            $count[$r['status']] = ($count[$r['status']] ?? 0) + 1;
        }
        ksort($count);
        $summary = [];
        foreach ($count as $k => $n) {
            $summary[] = "$k=$n";
        }
        $this->line(($apply ? 'APPLIED' : 'DRY RUN (nothing written)') . ': ' . implode(' ', $summary));
        $left = array_filter($rows, function ($r) {
            return in_array($r['status'], ['unparsed', 'ready', 'kept'], true);
        });
        foreach ($left as $r) {
            $this->line("  left as is: #{$r['id']} {$r['field']} = " . json_encode($r['text'], JSON_UNESCAPED_UNICODE) . " ({$r['status']})");
        }

        if ($file = $this->option('json')) {
            file_put_contents($file, json_encode(['applied' => $apply, 'summary' => $count, 'rows' => $rows], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
        }
        return 0;
    }
}
