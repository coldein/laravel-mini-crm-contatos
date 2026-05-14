<?php

declare(strict_types=1);

namespace Tests\Unit\Domain;

use App\Domain\Contact\Exceptions\InvalidPhoneException;
use App\Domain\Contact\ValueObjects\Phone;
use PHPUnit\Framework\TestCase;

final class PhoneTest extends TestCase
{
    public function test_it_strips_country_code_and_formats_digits(): void
    {
        $phone = Phone::fromString('+55 (21) 98888-7766');

        $this->assertSame(21, $phone->areaCode());
        $this->assertSame('21988887766', $phone->digits());
    }

    public function test_it_recognizes_sao_paulo_region_ddd(): void
    {
        $phone = Phone::fromString('(11) 91234-5678');

        $this->assertSame(11, $phone->areaCode());
    }

    public function test_it_rejects_invalid_length(): void
    {
        $this->expectException(InvalidPhoneException::class);

        Phone::fromString('123');
    }
}
