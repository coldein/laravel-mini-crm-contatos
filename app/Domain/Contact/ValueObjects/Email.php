<?php

declare(strict_types=1);

namespace App\Domain\Contact\ValueObjects;

use App\Domain\Contact\Exceptions\InvalidEmailException;

final readonly class Email
{
    private function __construct(
        private string $value,
        private string $domain,
    ) {}

    public static function fromString(string $raw): self
    {
        $value = mb_strtolower(trim($raw));

        if ($value === '' || ! filter_var($value, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidEmailException('Invalid email address.');
        }

        $parts = explode('@', $value, 2);
        if (count($parts) !== 2 || $parts[1] === '') {
            throw new InvalidEmailException('Invalid email address.');
        }

        return new self($value, $parts[1]);
    }

    public function value(): string
    {
        return $this->value;
    }

    public function domain(): string
    {
        return $this->domain;
    }

    public function domainEndsWith(string $suffix): bool
    {
        return str_ends_with($this->domain, $suffix);
    }
}
