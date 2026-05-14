<?php

declare(strict_types=1);

namespace App\Domain\Score\Rules;

use App\Domain\Score\ScoreContext;
use App\Domain\Score\ScoreRuleInterface;

final class BrazilEmailRule implements ScoreRuleInterface
{
    private const POINTS = 10;

    public function contribute(ScoreContext $context): int
    {
        return $context->email->domainEndsWith('.br') ? self::POINTS : 0;
    }
}
