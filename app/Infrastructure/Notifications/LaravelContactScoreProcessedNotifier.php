<?php

declare(strict_types=1);

namespace App\Infrastructure\Notifications;

use App\Application\Ports\ContactScoreProcessedNotifierInterface;
use App\Infrastructure\Events\ContactScoreProcessed;
use Illuminate\Support\Facades\Event;

final class LaravelContactScoreProcessedNotifier implements ContactScoreProcessedNotifierInterface
{
    public function notify(int $contactId, string $email, int $score, string $status, ?string $processedAtIso8601): void
    {
        Event::dispatch(new ContactScoreProcessed(
            contactId: $contactId,
            email: $email,
            score: $score,
            status: $status,
            processedAt: $processedAtIso8601,
        ));
    }
}
