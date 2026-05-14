<?php

declare(strict_types=1);

namespace App\Application\Contact\UseCases;

use App\Domain\Contact\Contact;
use App\Domain\Score\ScoreCalculatorService;
use App\Domain\Score\ScoreContext;

/**
 * Caso de uso dedicado ao cálculo de score a partir do agregado Contact (regras no Domain via Strategy).
 */
final readonly class CalculateContactScoreUseCase
{
    public function __construct(
        private ScoreCalculatorService $calculator,
    ) {}

    public function handle(Contact $contact): int
    {
        $context = new ScoreContext(
            fullName: $contact->name(),
            email: $contact->email(),
            phone: $contact->phone(),
        );

        return $this->calculator->calculate($context);
    }
}
