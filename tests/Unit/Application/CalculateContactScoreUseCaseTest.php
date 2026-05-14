<?php

declare(strict_types=1);

namespace Tests\Unit\Application;

use App\Application\Contact\UseCases\CalculateContactScoreUseCase;
use App\Domain\Contact\Contact;
use App\Domain\Contact\Enums\ContactStatus;
use App\Domain\Contact\ValueObjects\Email;
use App\Domain\Contact\ValueObjects\Phone;
use App\Domain\Score\Rules\BrazilEmailRule;
use App\Domain\Score\Rules\CorporateEmailRule;
use App\Domain\Score\Rules\FullNameRule;
use App\Domain\Score\Rules\OtherStatePhoneRule;
use App\Domain\Score\Rules\SaoPauloPhoneRule;
use App\Domain\Score\ScoreCalculatorService;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;

final class CalculateContactScoreUseCaseTest extends TestCase
{
    public function test_it_delegates_to_domain_calculator(): void
    {
        $calculator = new ScoreCalculatorService([
            new CorporateEmailRule,
            new BrazilEmailRule,
            new FullNameRule,
            new SaoPauloPhoneRule,
            new OtherStatePhoneRule,
        ]);

        $useCase = new CalculateContactScoreUseCase($calculator);

        $contact = Contact::restore(
            id: 1,
            name: 'Ana Paula Costa',
            email: Email::fromString('ana@acme.com.br'),
            phone: Phone::fromString('(11) 98888-7777'),
            score: 0,
            status: ContactStatus::Pending,
            processedAt: null,
            createdAt: new DateTimeImmutable,
            updatedAt: new DateTimeImmutable,
        );

        $this->assertSame(60, $useCase->handle($contact));
    }
}
