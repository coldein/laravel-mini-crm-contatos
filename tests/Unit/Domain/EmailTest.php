<?php

declare(strict_types=1);

namespace Tests\Unit\Domain;

use App\Domain\Contact\Exceptions\InvalidEmailException;
use App\Domain\Contact\ValueObjects\Email;
use PHPUnit\Framework\TestCase;

final class EmailTest extends TestCase
{
    public function test_it_normalizes_case_and_exposes_domain(): void
    {
        $email = Email::fromString('  User@Example.COM  ');

        $this->assertSame('user@example.com', $email->value());
        $this->assertSame('example.com', $email->domain());
    }

    public function test_it_detects_br_domains(): void
    {
        $email = Email::fromString('contato@empresa.com.br');

        $this->assertTrue($email->domainEndsWith('.br'));
    }

    public function test_it_rejects_invalid_addresses(): void
    {
        $this->expectException(InvalidEmailException::class);

        Email::fromString('not-an-email');
    }
}
