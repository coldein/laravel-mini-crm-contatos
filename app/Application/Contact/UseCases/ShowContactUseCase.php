<?php

declare(strict_types=1);

namespace App\Application\Contact\UseCases;

use App\Application\Contact\ContactOutputFactory;
use App\Application\Contact\DTO\ContactOutput;
use App\Application\Ports\ContactRepositoryInterface;

final readonly class ShowContactUseCase
{
    public function __construct(
        private ContactRepositoryInterface $contacts,
    ) {}

    public function handle(int $id): ContactOutput
    {
        $contact = $this->contacts->findById($id);
        if ($contact === null) {
            throw new \InvalidArgumentException('Contact not found.');
        }

        return ContactOutputFactory::fromEntity($contact);
    }
}
