<?php

declare(strict_types=1);

namespace App\Application\Contact\DTO;

final readonly class ContactOutput
{
    public function __construct(
        public int $id,
        public string $name,
        public string $email,
        public string $phone,
        public int $score,
        public string $status,
        public ?string $processedAt,
        public string $createdAt,
        public string $updatedAt,
    ) {}
}
