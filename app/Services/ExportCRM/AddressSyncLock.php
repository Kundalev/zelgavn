<?php

declare(strict_types=1);

namespace App\Services\ExportCRM;

use Illuminate\Support\Facades\Cache;

final class AddressSyncLock
{
    private const TTL_SECONDS = 600;

    public static function key(int $housTypeId): string
    {
        return 'exportcrm:hous-type:'.$housTypeId.':data-sync';
    }

    public static function run(int $housTypeId, callable $callback): bool
    {
        $lock = Cache::lock(self::key($housTypeId), self::TTL_SECONDS);
        if (!$lock->get()) {
            return false;
        }

        try {
            $callback();

            return true;
        } finally {
            $lock->release();
        }
    }

    public static function runFirstAvailable(
        iterable $candidates,
        callable $callback,
        ?callable $onFailure = null,
    ): ?int
    {
        foreach ($candidates as $candidate) {
            $housTypeId = (int) $candidate->id;
            $executed = self::run($housTypeId, function () use ($candidate, $callback, $onFailure): void {
                try {
                    $callback($candidate);
                } catch (\Throwable $exception) {
                    if ($onFailure === null) {
                        throw $exception;
                    }

                    $onFailure($candidate, $exception);
                }
            });
            if ($executed) {
                return $housTypeId;
            }
        }

        return null;
    }
}
