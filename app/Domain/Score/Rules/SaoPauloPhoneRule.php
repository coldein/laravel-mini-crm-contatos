<?php

declare(strict_types=1);

namespace App\Domain\Score\Rules;

use App\Domain\Score\ScoreContext;
use App\Domain\Score\ScoreRuleInterface;

/**
 * DDDs 11–19 (macro-region used in the business specification).
 */
final class SaoPauloPhoneRule implements ScoreRuleInterface
{
    private const POINTS = 20;

    private const MIN_DDD = 11;

    private const MAX_DDD = 19;

    public function contribute(ScoreContext $context): int
    {
        $ddd = $context->phone->areaCode();
        if ($ddd === null) {
            return 0;
        }

        if ($ddd >= self::MIN_DDD && $ddd <= self::MAX_DDD) {
            return self::POINTS;
        }

        return 0;
    }
}
