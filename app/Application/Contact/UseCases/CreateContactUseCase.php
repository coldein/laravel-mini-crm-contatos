<?php

declare(strict_types=1);

namespace App\Application\Contact\UseCases;

use App\Application\Contact\ContactOutputFactory;
use App\Application\Contact\DTO\ContactOutput;
use App\Application\Contact\DTO\CreateContactInput;
use App\Application\Ports\ContactRepositoryInterface;
use App\Domain\Contact\Contact;
use App\Domain\Contact\ValueObjects\Email;
use App\Domain\Contact\ValueObjects\Phone;

final readonly class CreateContactUseCase
{
    public function __construct(
        private ContactRepositoryInterface $contacts,
    ) {}

    public function handle(CreateContactInput $input): ContactOutput
    {
        $contact = Contact::register(
            $input->name,
            Email::fromString($input->email),
            Phone::fromString($input->phone),
        );

        $this->contacts->save($contact);

        $persisted = $this->contacts->findById((int) $contact->id());
        if ($persisted === null) {
            throw new \RuntimeException('Failed to load contact after save.');
        }

        return ContactOutputFactory::fromEntity($persisted);
    }
}
