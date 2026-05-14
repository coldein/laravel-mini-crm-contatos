<?php

declare(strict_types=1);

namespace App\Domain\Contact\ValueObjects;

use App\Domain\Contact\Exceptions\InvalidPhoneException;

final readonly class Phone
{
    private function __construct(
        private string $raw,
        private string $digits,
        private ?int $areaCode,
    ) {}

    public static function fromString(string $raw): self
    {
        $trimmed = trim($raw);
        $digits = preg_replace('/\D+/', '', $trimmed) ?? '';

        if ($digits === '') {
            throw new InvalidPhoneException('Phone cannot be empty.');
        }

        if (str_starts_with($digits, '55') && strlen($digits) > 11) {
            $digits = substr($digits, 2);
        }

        $len = strlen($digits);
        if ($len < 10 || $len > 11) {
            throw new InvalidPhoneException('Phone must have 10 or 11 digits (Brazil).');
        }

        $areaCode = (int) substr($digits, 0, 2);
        if ($areaCode < 11 || $areaCode > 99) {
            throw new InvalidPhoneException('Invalid Brazilian area code.');
        }

        return new self($trimmed, $digits, $areaCode);
    }

    public function raw(): string
    {
        return $this->raw;
    }

    public function digits(): string
    {
        return $this->digits;
    }

    public function areaCode(): ?int
    {
        return $this->areaCode;
    }
}
