<?php

declare(strict_types=1);

namespace App\Application\Contact\UseCases;

use App\Application\Contact\ContactOutputFactory;
use App\Application\Contact\DTO\PaginatedContactsOutput;
use App\Application\Ports\ContactRepositoryInterface;

final readonly class ListContactsUseCase
{
    public function __construct(
        private ContactRepositoryInterface $contacts,
    ) {}

    public function handle(int $page, int $perPage): PaginatedContactsOutput
    {
        $page = max(1, $page);
        $perPage = min(100, max(1, $perPage));

        $result = $this->contacts->paginate($page, $perPage);

        $items = [];
        foreach ($result['items'] as $contact) {
            $items[] = ContactOutputFactory::fromEntity($contact);
        }

        return new PaginatedContactsOutput(
            items: $items,
            total: $result['total'],
            page: $page,
            perPage: $perPage,
        );
    }
}
