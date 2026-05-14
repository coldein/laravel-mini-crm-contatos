<?php

declare(strict_types=1);

namespace App\Application\Ports;

interface ProcessContactScoreJobDispatcherInterface
{
    public function dispatch(int $contactId): void;
}
