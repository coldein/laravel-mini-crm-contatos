<?php

declare(strict_types=1);

namespace App\Application\Contact\UseCases;

use App\Application\Contact\ContactOutputFactory;
use App\Application\Contact\DTO\ContactOutput;
use App\Application\Contact\DTO\UpdateContactInput;
use App\Application\Ports\ContactRepositoryInterface;
use App\Domain\Contact\ValueObjects\Email;
use App\Domain\Contact\ValueObjects\Phone;

final readonly class UpdateContactUseCase
{
    public function __construct(
        private ContactRepositoryInterface $contacts,
    ) {}

    public function handle(UpdateContactInput $input): ContactOutput
    {
        $contact = $this->contacts->findById($input->id);
        if ($contact === null) {
            throw new \InvalidArgumentException('Contact not found.');
        }

        $contact->rename($input->name);
        $contact->changeEmail(Email::fromString($input->email));
        $contact->changePhone(Phone::fromString($input->phone));

        $this->contacts->save($contact);

        $persisted = $this->contacts->findById($input->id);
        if ($persisted === null) {
            throw new \RuntimeException('Failed to load contact after update.');
        }

        return ContactOutputFactory::fromEntity($persisted);
    }
}
