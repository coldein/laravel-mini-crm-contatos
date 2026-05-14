<?php

declare(strict_types=1);

namespace App\Infrastructure\Jobs;

use App\Application\Contact\UseCases\ProcessContactScoreUseCase;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Throwable;

final class ProcessContactScoreJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $tries = 1;

    public function __construct(
        public readonly int $contactId,
    ) {}

    public function handle(ProcessContactScoreUseCase $useCase): void
    {
        try {
            $useCase->executeQueued($this->contactId);
        } catch (Throwable $e) {
            $useCase->failProcessing($this->contactId);

            throw $e;
        }
    }
}
