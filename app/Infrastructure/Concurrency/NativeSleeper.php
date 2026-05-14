<?php

declare(strict_types=1);

namespace App\Infrastructure\Concurrency;

use App\Application\Ports\SleeperInterface;

final class NativeSleeper implements SleeperInterface
{
    public function sleepSeconds(int $seconds): void
    {
        if ($seconds > 0) {
            sleep($seconds);
        }
    }
}
