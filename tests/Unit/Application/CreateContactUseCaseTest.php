<?php

declare(strict_types=1);

namespace Tests\Unit\Application;

use App\Application\Contact\DTO\CreateContactInput;
use App\Application\Contact\UseCases\CreateContactUseCase;
use App\Application\Ports\ContactRepositoryInterface;
use App\Domain\Contact\Contact;
use App\Domain\Contact\Enums\ContactStatus;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;

final class CreateContactUseCaseTest extends TestCase
{
    public function test_it_persists_and_returns_hydrated_contact(): void
    {
        $repository = new class implements ContactRepositoryInterface
        {
            private ?Contact $lastSaved = null;

            public function findById(int $id): ?Contact
            {
                if ($this->lastSaved === null || $this->lastSaved->id() !== $id) {
                    return null;
                }

                return Contact::restore(
                    id: $id,
                    name: $this->lastSaved->name(),
                    email: $this->lastSaved->email(),
                    phone: $this->lastSaved->phone(),
                    score: $this->lastSaved->score(),
                    status: $this->lastSaved->status(),
                    processedAt: $this->lastSaved->processedAt(),
                    createdAt: new DateTimeImmutable('2026-01-01T00:00:00+00:00'),
                    updatedAt: new DateTimeImmutable('2026-01-01T00:00:00+00:00'),
                );
            }

            public function save(Contact $contact): void
            {
                if ($contact->id() === null) {
                    $contact->assignId(99);
                }

                $this->lastSaved = $contact;
            }

            public function delete(Contact $contact): void {}

            public function paginate(int $page, int $perPage): array
            {
                return ['items' => [], 'total' => 0];
            }
        };

        $useCase = new CreateContactUseCase($repository);

        $output = $useCase->handle(new CreateContactInput(
            name: 'Marcos Victor',
            email: 'marcos@acme.com.br',
            phone: '(11) 98888-7777',
        ));

        $this->assertSame(99, $output->id);
        $this->assertSame('marcos@acme.com.br', $output->email);
        $this->assertSame(ContactStatus::Pending->value, $output->status);
    }
}
