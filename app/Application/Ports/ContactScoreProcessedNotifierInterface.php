<?php

declare(strict_types=1);

namespace App\Application\Ports;

interface ContactScoreProcessedNotifierInterface
{
    public function notify(int $contactId, string $email, int $score, string $status, ?string $processedAtIso8601): void;
}
