<?php

declare(strict_types=1);

namespace App\Application\Ports;

use App\Domain\Contact\Contact;

interface ContactRepositoryInterface
{
    public function findById(int $id): ?Contact;

    public function save(Contact $contact): void;

    public function delete(Contact $contact): void;

    /**
     * @return array{items: list<Contact>, total: int}
     */
    public function paginate(int $page, int $perPage): array;
}
