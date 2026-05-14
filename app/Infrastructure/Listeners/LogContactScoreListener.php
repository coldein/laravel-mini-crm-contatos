<?php

declare(strict_types=1);

namespace App\Infrastructure\Listeners;

use App\Infrastructure\Events\ContactScoreProcessed;
use Illuminate\Support\Facades\Log;

final class LogContactScoreListener
{
    public function handle(ContactScoreProcessed $event): void
    {
        Log::channel('contact')->info('contact.score.processed', [
            'id' => $event->contactId,
            'email' => $event->email,
            'score' => $event->score,
            'status' => $event->status,
            'processed_at' => $event->processedAt,
        ]);
    }
}
