<?php

declare(strict_types=1);

namespace App\Domain\Contact;

use App\Domain\Contact\Enums\ContactStatus;
use App\Domain\Contact\Exceptions\InvalidContactStateException;
use App\Domain\Contact\ValueObjects\Email;
use App\Domain\Contact\ValueObjects\Phone;
use DateTimeImmutable;

final class Contact
{
    private function __construct(
        private ?int $id,
        private string $name,
        private Email $email,
        private Phone $phone,
        private int $score,
        private ContactStatus $status,
        private ?DateTimeImmutable $processedAt,
        private ?DateTimeImmutable $createdAt,
        private ?DateTimeImmutable $updatedAt,
    ) {}

    public static function register(string $name, Email $email, Phone $phone): self
    {
        return new self(
            null,
            self::normalizeName($name),
            $email,
            $phone,
            0,
            ContactStatus::Pending,
            null,
            null,
            null,
        );
    }

    public static function restore(
        int $id,
        string $name,
        Email $email,
        Phone $phone,
        int $score,
        ContactStatus $status,
        ?DateTimeImmutable $processedAt,
        DateTimeImmutable $createdAt,
        DateTimeImmutable $updatedAt,
    ): self {
        return new self(
            $id,
            self::normalizeName($name),
            $email,
            $phone,
            $score,
            $status,
            $processedAt,
            $createdAt,
            $updatedAt,
        );
    }

    public function id(): ?int
    {
        return $this->id;
    }

    public function assignId(int $id): void
    {
        if ($this->id !== null) {
            throw new InvalidContactStateException('Contact already has an identifier.');
        }

        $this->id = $id;
    }

    public function name(): string
    {
        return $this->name;
    }

    public function email(): Email
    {
        return $this->email;
    }

    public function phone(): Phone
    {
        return $this->phone;
    }

    public function score(): int
    {
        return $this->score;
    }

    public function status(): ContactStatus
    {
        return $this->status;
    }

    public function processedAt(): ?DateTimeImmutable
    {
        return $this->processedAt;
    }

    public function createdAt(): ?DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function updatedAt(): ?DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function rename(string $name): void
    {
        $this->name = self::normalizeName($name);
    }

    public function changeEmail(Email $email): void
    {
        $this->email = $email;
    }

    public function changePhone(Phone $phone): void
    {
        $this->phone = $phone;
    }

    public function startScoreProcessing(): void
    {
        if (! in_array($this->status, [ContactStatus::Pending, ContactStatus::Active], true)) {
            throw new InvalidContactStateException(
                'Score processing can only start from pending or active states.',
            );
        }

        $this->status = ContactStatus::Processing;
    }

    public function completeScoreProcessing(int $score, DateTimeImmutable $processedAt): void
    {
        if ($this->status !== ContactStatus::Processing) {
            throw new InvalidContactStateException('Contact is not processing score.');
        }

        $this->score = max(0, $score);
        $this->processedAt = $processedAt;
        $this->status = ContactStatus::Active;
    }

    public function markScoreProcessingFailed(): void
    {
        if ($this->status !== ContactStatus::Processing) {
            throw new InvalidContactStateException('Contact is not processing score.');
        }

        $this->status = ContactStatus::Failed;
    }

    private static function normalizeName(string $name): string
    {
        $normalized = preg_replace('/\s+/', ' ', trim($name)) ?? '';

        return $normalized;
    }
}
