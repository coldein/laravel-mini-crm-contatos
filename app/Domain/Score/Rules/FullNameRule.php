<?php

declare(strict_types=1);

namespace App\Domain\Score\Rules;

use App\Domain\Score\ScoreContext;
use App\Domain\Score\ScoreRuleInterface;

final class FullNameRule implements ScoreRuleInterface
{
    private const POINTS = 10;

    public function contribute(ScoreContext $context): int
    {
        $parts = preg_split('/\s+/u', trim($context->fullName), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        return count($parts) >= 2 ? self::POINTS : 0;
    }
}
