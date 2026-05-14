<?php

declare(strict_types=1);

namespace App\Application\Contact\DTO;

final readonly class PaginatedContactsOutput
{
    /**
     * @param  list<ContactOutput>  $items
     */
    public function __construct(
        public array $items,
        public int $total,
        public int $page,
        public int $perPage,
    ) {}
}
