<?php

namespace App\Console\Commands;

use App\Models\Apartment;
use App\Services\PdfGenerationAuditReportBuilder;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class GenerateStaticPdfsWithAudit extends Command
{
    protected $signature = 'pdf:generate-static-audited
                            {--id= : Generate for a specific apartment ID}
                            {--force : Regenerate the current PDF even if it already exists}
                            {--no-cleanup : Keep old static PDFs after a successful full run}';

    protected $description = 'Run the existing static PDF generator and save a separate audit report';

    public function handle(PdfGenerationAuditReportBuilder $reportBuilder): int
    {
        $startedAt = Carbon::now('Europe/Minsk');
        $snapshotError = null;

        try {
            $apartments = $this->snapshotApartments();
        } catch (Throwable $e) {
            $apartments = [];
            $snapshotError = $e->getMessage();
            $this->warn('Audit snapshot failed: ' . $snapshotError);
        }

        $parameters = [];
        if ($this->option('id') !== null && $this->option('id') !== '') {
            $parameters['--id'] = $this->option('id');
            $apartments = array_values(array_filter(
                $apartments,
                fn (array $apartment) => $apartment['id'] === (int) $this->option('id')
            ));
        }
        if ($this->option('force')) {
            $parameters['--force'] = true;
        }
        if ($this->option('no-cleanup')) {
            $parameters['--no-cleanup'] = true;
        }

        $commandOutput = '';
        $exitCode = self::FAILURE;

        try {
            $exitCode = Artisan::call('pdf:generate-static', $parameters);
            $commandOutput = Artisan::output();
        } catch (Throwable $e) {
            $commandOutput = 'Generator exception: ' . $e->getMessage() . PHP_EOL;
        }

        $this->output->write($commandOutput);
        $finishedAt = Carbon::now('Europe/Minsk');

        try {
            $report = $reportBuilder->build(
                $apartments,
                $commandOutput,
                $exitCode,
                $startedAt->toIso8601String(),
                $finishedAt->toIso8601String()
            );
            $report['snapshot_error'] = $snapshotError;
            $report['duration_seconds'] = $startedAt->diffInSeconds($finishedAt);
            $report['options'] = $parameters;
            $this->storeReport($report, $startedAt);
        } catch (Throwable $e) {
            $this->error('Unable to save PDF generation audit: ' . $e->getMessage());
        }

        return $exitCode;
    }

    private function snapshotApartments(): array
    {
        $statusLabels = (new Apartment())->statuses();

        return Apartment::with('houseType')
            ->orderBy('id')
            ->get()
            ->map(function (Apartment $apartment) use ($statusLabels) {
                $house = $apartment->houseType;
                $status = $apartment->status === null ? null : (int) $apartment->status;

                return [
                    'id' => (int) $apartment->id,
                    'title' => (string) $apartment->title,
                    'house_title' => $house ? (string) $house->title : null,
                    'status' => $status,
                    'status_name' => $status === null ? null : ($statusLabels[$status] ?? 'Неизвестный статус'),
                    'is_disabled' => (bool) $apartment->is_disabled,
                    'house_is_disabled' => $house ? (bool) $house->is_disabled : null,
                    'has_house' => $house !== null,
                ];
            })
            ->all();
    }

    private function storeReport(array $report, Carbon $startedAt): void
    {
        $directory = 'pdf-generation-audits';
        $fileName = $startedAt->format('Ymd_His') . '_' . Str::uuid() . '.json';
        $json = json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);

        Storage::disk('local')->put($directory . '/' . $fileName, $json);
        $this->info('Audit report saved: ' . $fileName);
    }
}
