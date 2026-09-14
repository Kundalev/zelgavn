<?php

namespace App\Jobs;

use App\Http\Controllers\ExportCRM\Controller;
use App\Models\Apartment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Throwable;

class SendApartmentHrefToCrm implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 2;
    public int $timeout = 20;
    public int $backoff = 30;
    public int $uniqueFor = 900;

    public function __construct(public int $apartmentId)
    {
    }

    public function uniqueId(): string
    {
        return (string) $this->apartmentId;
    }

    public function handle(): void
    {
        $apartment = Apartment::find($this->apartmentId);
        if (!$apartment) {
            Log::warning('CRM link queue: apartment not found', ['apartment_id' => $this->apartmentId]);
            return;
        }

        Controller::sendApartmentHrefToCRM2024($apartment);
    }

    public function failed(?Throwable $exception): void
    {
        Log::error('CRM link queue: link sending failed', [
            'apartment_id' => $this->apartmentId,
            'error' => $exception?->getMessage(),
        ]);
    }
}
