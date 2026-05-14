<?php

declare(strict_types=1);

namespace App\Infrastructure\Config;

use App\Application\Ports\ScoreProcessingDelayInterface;

final readonly class ConfigScoreProcessingDelay implements ScoreProcessingDelayInterface
{
    public function __construct(
        private int $seconds,
    ) {}

    public function delaySeconds(): int
    {
        return max(0, $this->seconds);
    }
}
