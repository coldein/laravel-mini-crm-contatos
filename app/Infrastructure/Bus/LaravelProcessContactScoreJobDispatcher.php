<?php

declare(strict_types=1);

namespace App\Infrastructure\Bus;

use App\Application\Ports\ProcessContactScoreJobDispatcherInterface;
use App\Infrastructure\Jobs\ProcessContactScoreJob;
use Illuminate\Contracts\Bus\Dispatcher;

final readonly class LaravelProcessContactScoreJobDispatcher implements ProcessContactScoreJobDispatcherInterface
{
    public function __construct(
        private Dispatcher $bus,
    ) {}

    public function dispatch(int $contactId): void
    {
        $this->bus->dispatch(new ProcessContactScoreJob($contactId));
    }
}
