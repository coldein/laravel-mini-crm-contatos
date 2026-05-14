<?php

declare(strict_types=1);

namespace App\Application\Contact;

use App\Application\Contact\DTO\ContactOutput;
use App\Domain\Contact\Contact;
use DateTimeInterface;

final class ContactOutputFactory
{
    public static function fromEntity(Contact $contact): ContactOutput
    {
        $id = $contact->id();
        if ($id === null) {
            throw new \RuntimeException('Contact must be persisted before building output.');
        }

        $created = $contact->createdAt();
        $updated = $contact->updatedAt();
        if ($created === null || $updated === null) {
            throw new \RuntimeException('Contact is missing audit timestamps.');
        }

        return new ContactOutput(
            id: $id,
            name: $contact->name(),
            email: $contact->email()->value(),
            phone: $contact->phone()->raw(),
            score: $contact->score(),
            status: $contact->status()->value,
            processedAt: $contact->processedAt()?->format(DateTimeInterface::ATOM),
            createdAt: $created->format(DateTimeInterface::ATOM),
            updatedAt: $updated->format(DateTimeInterface::ATOM),
        );
    }
}
