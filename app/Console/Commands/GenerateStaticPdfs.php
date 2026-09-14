<?php

namespace App\Console\Commands;

use App\Models\Apartment;
use App\Services\ApartmentPdfService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class GenerateStaticPdfs extends Command
{
    protected $signature = 'pdf:generate-static
                            {--id= : Generate for a specific apartment ID}
                            {--force : Regenerate the current PDF even if it already exists}
                            {--no-cleanup : Keep old static PDFs after a successful full run}';

    protected $description = 'Generate static PDFs for apartments without deleting working files before generation';

    public function handle(ApartmentPdfService $pdfService): int
    {
        $lockHandle = $this->acquireLock();

        if ($lockHandle === null) {
            $this->error('Another pdf:generate-static process is already running.');

            return self::FAILURE;
        }

        try {
            return $this->runGeneration($pdfService);
        } finally {
            flock($lockHandle, LOCK_UN);
            fclose($lockHandle);
        }
    }

    private function runGeneration(ApartmentPdfService $pdfService): int
    {
        $idOption = $this->option('id');
        $singleApartmentRun = $idOption !== null && $idOption !== '';
        $force = (bool) $this->option('force');
        $noCleanup = (bool) $this->option('no-cleanup');

        if ($singleApartmentRun && (!ctype_digit((string) $idOption) || (int) $idOption < 1)) {
            $this->error('The --id option must contain a positive integer.');
            return self::FAILURE;
        }

        if ($singleApartmentRun) {
            $apartmentIds = collect([(int) $idOption]);
            $this->info("Generating PDF for apartment ID {$idOption}...");
        } else {
            $apartmentIds = Apartment::query()
                ->where('is_disabled', 0)
                ->whereNotIn('status', [0, 3, 4])
                ->whereNotNull('status')
                ->whereHas('houseType', function($query) {
                    $query->where('is_disabled', false);
                })
                ->pluck('id');

            $this->info('Generating missing static PDFs for all active apartments...');
        }

        $deletedOldFiles = 0;
        if (!$singleApartmentRun && !$noCleanup) {
            $deletedOldFiles = $this->deleteOldStaticPdfs();
            $this->info("Old static PDFs deleted: {$deletedOldFiles}");
        }

        $total = $apartmentIds->count();

        if ($total === 0) {
            $this->warn('No apartments found for generation.');
            return self::SUCCESS;
        }

        $generated = 0;
        $alreadyExists = 0;
        $failed = 0;
        $failedIds = [];

        foreach ($apartmentIds as $index => $apartmentId) {
            $position = $index + 1;
            $this->line("Processing: (ID: {$apartmentId}) {$position} of {$total}");

            try {
                $apartment = Apartment::with('houseType')->find($apartmentId);

                if (!$apartment) {
                    throw new RuntimeException("Apartment ID {$apartmentId} was not found.");
                }

                if (!$apartment->houseType || $apartment->houseType->is_disabled) {
                    throw new RuntimeException("Apartment ID {$apartmentId} has disabled house type.");
                }

                $relativePath = $this->buildCurrentStaticPath($apartment);
                $existedBefore = Storage::disk('public')->exists($relativePath);

                if ($force && $existedBefore) {
                    if (!Storage::disk('public')->delete($relativePath)) {
                        throw new RuntimeException("Unable to delete the current file before regeneration: {$relativePath}");
                    }
                    $existedBefore = false;
                }

                $pdfService->static_generate($apartmentId);

                if (!Storage::disk('public')->exists($relativePath)) {
                    throw new RuntimeException("Generation finished, but the expected file was not created: {$relativePath}");
                }

                if ($existedBefore) {
                    $alreadyExists++;
                    $this->info('  ✓ Already exists');
                } else {
                    $generated++;
                    $this->info('  ✓ Generated');
                }
            } catch (Throwable $e) {
                $failed++;
                $failedIds[] = (int) $apartmentId;
                $this->error("  ✗ Error: {$e->getMessage()}");
                $this->line("    {$e->getFile()}:{$e->getLine()}");
            }
        }

        $this->newLine();
        $this->info('Generation summary:');
        $this->line("  Generated: {$generated}");
        $this->line("  Already existed: {$alreadyExists}");
        $this->line("  Failed: {$failed}");
        $this->line("  Old static PDFs deleted: {$deletedOldFiles}");

        if ($failed > 0) {
            $this->error('Failed apartment IDs: ' . implode(', ', $failedIds));
            return self::FAILURE;
        }

        $this->info('Done!');
        return self::SUCCESS;
    }

    /**
     * Build the exact path expected by ApartmentPdfService::static_generate().
     */
    private function buildCurrentStaticPath(Apartment $apartment): string
    {
        if (!$apartment->houseType) {
            throw new RuntimeException("Apartment ID {$apartment->id} has no house type.");
        }

        $fileName = $apartment->title
            . ' - '
            . $apartment->houseType->title
            . ' - '
            . Carbon::today('Europe/Minsk')->format('dmy')
            . '_static.pdf';

        return 'booklets/' . $fileName;
    }

    /**
     * Delete only outdated *_static.pdf files and only after a fully successful full run.
     * Regular on-demand PDFs are never touched.
     */
    private function deleteOldStaticPdfs(): int
    {
        $todaySuffix = ' - ' . Carbon::today('Europe/Minsk')->format('dmy') . '_static.pdf';
        $deleted = 0;

        foreach (Storage::disk('public')->files('booklets') as $file) {
            if (!str_ends_with($file, '_static.pdf')) {
                continue;
            }

            if (str_ends_with($file, $todaySuffix)) {
                continue;
            }

            if (Storage::disk('public')->delete($file)) {
                $deleted++;
            }
        }

        return $deleted;
    }

    /**
     * Prevent overlapping manual and scheduled runs without relying on Laravel cache locks.
     *
     * @return resource|null
     */
    private function acquireLock()
    {
        $lockPath = sys_get_temp_dir() . '/zelgavan-pdf-generate-static.lock';
        $lockHandle = @fopen($lockPath, 'c');

        if ($lockHandle === false) {
            $this->error("Unable to open lock file: {$lockPath}");

            return null;
        }

        @chmod($lockPath, 0666);

        if (!flock($lockHandle, LOCK_EX | LOCK_NB)) {
            fclose($lockHandle);

            return null;
        }

        return $lockHandle;
    }
}
