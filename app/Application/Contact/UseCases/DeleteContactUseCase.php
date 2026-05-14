<?php

declare(strict_types=1);

namespace App\Application\Contact\UseCases;

use App\Application\Ports\ContactRepositoryInterface;

final readonly class DeleteContactUseCase
{
    public function __construct(
        private ContactRepositoryInterface $contacts,
    ) {}

    public function handle(int $id): void
    {
        $contact = $this->contacts->findById($id);
        if ($contact === null) {
            throw new \InvalidArgumentException('Contact not found.');
        }

        $this->contacts->delete($contact);
    }
}
