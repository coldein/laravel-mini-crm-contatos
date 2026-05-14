<?php

declare(strict_types=1);

namespace App\Application\Contact\DTO;

final readonly class CreateContactInput
{
    public function __construct(
        public string $name,
        public string $email,
        public string $phone,
    ) {}
}
