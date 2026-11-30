<?php

namespace App\Console\Commands;

use App\Models\Floor;
use App\Models\HousType;
use App\Models\Windows\WindowHouseSetting;
use App\Services\Windows\WindowService;
use Illuminate\Console\Command;

/** W-13: reads the windows of one house, several or all from their floor plan images. */
class WindowsCompute extends Command
{
    protected $signature = 'windows:compute
        {houses?* : slugs or ids of the houses; every house with floors when none}
        {--force : start again from the picture on plans someone edited or reviewed}
        {--seed-north : set the north of the houses measured for the 3D genplan where it is not set yet}
        {--seed-labels= : a JSON file {house slug: {entrance: {N|E|S|W: label}}}; fills only the sides with no label yet}
        {--no-compute : only the north and the labels, no reading of the plans}
        {--no-pictures : do not fit the pictures of the apartments to the plans}
        {--with-north : only the houses whose north is set}';

    protected $description = 'W-13: найти окна на планах этажей (один дом, несколько или все)';

    /**
     * The north measured for the 3D genplan (zelgavan-genplan-3d data/orientation.json, the developer's compass
     * beside the plans, with data/north-fixes.json for 13.16 and 7.13 where it is wrong): degrees clockwise from
     * the top of the plans to north. A starting point; the house's form changes it.
     */
    private const NORTH = [
        'sitihaus-6-7' => 9, 'sitihaus-6-9' => 255, 'sitihaus-6-11' => 285, 'sitihaus-6-12' => 358,
        'sitihaus-6-14' => 255, 'sitihaus-6-15' => 7, 'sitihaus-6-17' => 98, 'sitihaus-6-18' => 265,
        'sitihaus-7-10' => 72, 'sitihaus-7-11' => 255, 'sitihaus-7-13' => 275, 'sitihaus-7-14' => 67,
        'urban-villa-13-13' => 25, 'urban-villa-13-15' => 252, 'urban-villa-13-16' => 30,
    ];

    public function handle(WindowService $service): int
    {
        $args = $this->argument('houses');
        $query = HousType::query()->whereIn('id', Floor::query()->select('hous_type_id'))->orderBy('id');
        if ($args) {
            $query->where(function ($q) use ($args) {
                $q->whereIn('slug', $args)->orWhereIn('id', array_filter($args, 'is_numeric'));
            });
        }
        if ($this->option('with-north')) {
            $query->whereIn('id', WindowHouseSetting::whereNotNull('north')->select('hous_type_id'));
        }
        $houses = $query->get();
        if ($houses->isEmpty()) {
            $this->error('Дома не найдены.');
            return self::FAILURE;
        }
        $service->pictures = !$this->option('no-pictures');
        $seedLabels = [];
        if ($this->option('seed-labels')) {
            $seedLabels = json_decode((string) @file_get_contents($this->option('seed-labels')), true);
            if (!is_array($seedLabels)) {
                $this->error('Не прочитать файл подписей: ' . $this->option('seed-labels'));
                return self::FAILURE;
            }
        }
        $total = ['floors' => 0, 'plans' => 0, 'windows' => 0, 'errors' => 0];
        foreach ($houses as $house) {
            if ($this->option('seed-north') && isset(self::NORTH[$house->slug])) {
                $s = WindowHouseSetting::firstOrNew(['hous_type_id' => $house->id]);
                if ($s->north === null) {
                    $s->north = self::NORTH[$house->slug];
                    $s->save();
                    $this->line("  {$house->slug}: север {$s->north}°");
                }
            }
            if ($this->option('seed-labels') && isset($seedLabels[$house->slug])) {
                $s = WindowHouseSetting::firstOrNew(['hous_type_id' => $house->id]);
                $labels = $s->labels ?? [];
                $added = 0;
                foreach ($seedLabels[$house->slug] as $entrance => $sides) {
                    foreach ($sides as $side => $label) {
                        if (trim((string) ($labels[(string) $entrance][$side] ?? '')) === '' && in_array($side, WindowService::QUARTERS, true)) {
                            $labels[(string) $entrance][$side] = $label;
                            $added++;
                        }
                    }
                }
                if ($added) {
                    $s->labels = $labels;
                    $s->save();
                    $this->line("  {$house->slug}: подписей сторон {$added}");
                }
            }
            if ($this->option('no-compute')) {
                continue;
            }
            $t = microtime(true);
            $r = $service->computeHouse($house, (bool) $this->option('force'), $this->getOutput()->isVerbose() ? fn ($m) => $this->line('    ' . $m) : null);
            $this->info(sprintf('%s (%d): этажей %d, планов %d, прочитано контуров %d, окон %d, картинок квартир %d, ошибок %d, %.1f с',
                $house->title, $house->id, $r['floors'], $r['plans'], $r['read'], $r['windows'], $r['pictures'] ?? 0, count($r['errors']), microtime(true) - $t));
            foreach ($r['errors'] as $e) {
                $this->warn('    ' . $e);
            }
            $total['floors'] += $r['floors'];
            $total['plans'] += $r['plans'];
            $total['windows'] += $r['windows'];
            $total['errors'] += count($r['errors']);
        }
        $this->info(sprintf('Всего: домов %d, этажей %d, планов %d, новых окон %d, ошибок %d', $houses->count(), $total['floors'], $total['plans'], $total['windows'], $total['errors']));
        return self::SUCCESS;
    }
}
