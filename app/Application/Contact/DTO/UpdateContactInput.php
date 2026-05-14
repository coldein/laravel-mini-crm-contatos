<?php

declare(strict_types=1);

namespace App\Application\Contact\DTO;

final readonly class UpdateContactInput
{
    public function __construct(
        public int $id,
        public string $name,
        public string $email,
        public string $phone,
    ) {}
}
