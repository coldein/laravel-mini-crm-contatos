<?php

declare(strict_types=1);

namespace App\Infrastructure\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

final class ContactScoreProcessed
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(
        public readonly int $contactId,
        public readonly string $email,
        public readonly int $score,
        public readonly string $status,
        public readonly ?string $processedAt,
    ) {}
}
