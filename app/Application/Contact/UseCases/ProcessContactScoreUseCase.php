<?php

declare(strict_types=1);

namespace App\Application\Contact\UseCases;

use App\Application\Ports\ClockInterface;
use App\Application\Ports\ContactRepositoryInterface;
use App\Application\Ports\ContactScoreProcessedNotifierInterface;
use App\Application\Ports\ProcessContactScoreJobDispatcherInterface;
use App\Application\Ports\ScoreProcessingDelayInterface;
use App\Application\Ports\SleeperInterface;
use App\Domain\Contact\Enums\ContactStatus;
use DateTimeInterface;

final readonly class ProcessContactScoreUseCase
{
    public function __construct(
        private ContactRepositoryInterface $contacts,
        private ProcessContactScoreJobDispatcherInterface $jobDispatcher,
        private CalculateContactScoreUseCase $calculateScore,
        private SleeperInterface $sleeper,
        private ClockInterface $clock,
        private ContactScoreProcessedNotifierInterface $notifier,
        private ScoreProcessingDelayInterface $scoreDelay,
    ) {}

    public function enqueue(int $contactId): void
    {
        $contact = $this->contacts->findById($contactId);
        if ($contact === null) {
            throw new \InvalidArgumentException('Contact not found.');
        }

        $contact->startScoreProcessing();
        $this->contacts->save($contact);

        $this->jobDispatcher->dispatch($contactId);
    }

    public function executeQueued(int $contactId): void
    {
        $contact = $this->contacts->findById($contactId);
        if ($contact === null) {
            throw new \InvalidArgumentException('Contact not found.');
        }

        if ($contact->status() !== ContactStatus::Processing) {
            return;
        }

        $score = $this->calculateScore->handle($contact);

        $this->sleeper->sleepSeconds($this->scoreDelay->delaySeconds());

        $processedAt = $this->clock->now();
        $contact->completeScoreProcessing($score, $processedAt);
        $this->contacts->save($contact);

        $this->notifier->notify(
            $contactId,
            $contact->email()->value(),
            $contact->score(),
            $contact->status()->value,
            $processedAt->format(DateTimeInterface::ATOM),
        );
    }

    public function failProcessing(int $contactId): void
    {
        $contact = $this->contacts->findById($contactId);
        if ($contact === null) {
            return;
        }

        if ($contact->status() !== ContactStatus::Processing) {
            return;
        }

        $contact->markScoreProcessingFailed();
        $this->contacts->save($contact);
    }
}
