<?php

declare(strict_types=1);

namespace Tests\Unit\Domain;

use App\Domain\Contact\ValueObjects\Email;
use App\Domain\Contact\ValueObjects\Phone;
use App\Domain\Score\Rules\BrazilEmailRule;
use App\Domain\Score\Rules\CorporateEmailRule;
use App\Domain\Score\Rules\FullNameRule;
use App\Domain\Score\Rules\OtherStatePhoneRule;
use App\Domain\Score\Rules\SaoPauloPhoneRule;
use App\Domain\Score\ScoreCalculatorService;
use App\Domain\Score\ScoreContext;
use PHPUnit\Framework\TestCase;

final class ScoreCalculatorServiceTest extends TestCase
{
    public function test_it_sums_all_strategies(): void
    {
        $calculator = new ScoreCalculatorService([
            new CorporateEmailRule,
            new BrazilEmailRule,
            new FullNameRule,
            new SaoPauloPhoneRule,
            new OtherStatePhoneRule,
        ]);

        $context = new ScoreContext(
            fullName: 'Marcos Victor',
            email: Email::fromString('marcos@acme.com.br'),
            phone: Phone::fromString('(11) 98888-7777'),
        );

        $this->assertSame(60, $calculator->calculate($context));
    }

    public function test_other_state_phone_adds_points_when_outside_sp_macro_region(): void
    {
        $calculator = new ScoreCalculatorService([
            new CorporateEmailRule,
            new BrazilEmailRule,
            new FullNameRule,
            new SaoPauloPhoneRule,
            new OtherStatePhoneRule,
        ]);

        $context = new ScoreContext(
            fullName: 'Ana Paula',
            email: Email::fromString('ana@gmail.com'),
            phone: Phone::fromString('(21) 98888-7777'),
        );

        $this->assertSame(20, $calculator->calculate($context));
    }
}
