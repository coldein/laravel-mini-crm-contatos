<?php

declare(strict_types=1);

namespace App\Infrastructure\Listeners;

use App\Infrastructure\Broadcasting\ContactScoreBroadcast;
use App\Infrastructure\Events\ContactScoreProcessed;

final class BroadcastContactScoreListener
{
    public function handle(ContactScoreProcessed $event): void
    {
        broadcast(new ContactScoreBroadcast(
            contactId: $event->contactId,
            email: $event->email,
            score: $event->score,
            status: $event->status,
            processedAt: $event->processedAt,
        ));
    }
}
