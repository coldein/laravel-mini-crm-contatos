<?php

declare(strict_types=1);

namespace App\Domain\Score\Rules;

use App\Domain\Score\ScoreContext;
use App\Domain\Score\ScoreRuleInterface;

final class OtherStatePhoneRule implements ScoreRuleInterface
{
    private const POINTS = 10;

    private const SAO_PAULO_REGION_MIN = 11;

    private const SAO_PAULO_REGION_MAX = 19;

    public function contribute(ScoreContext $context): int
    {
        $ddd = $context->phone->areaCode();
        if ($ddd === null) {
            return 0;
        }

        if ($ddd >= self::SAO_PAULO_REGION_MIN && $ddd <= self::SAO_PAULO_REGION_MAX) {
            return 0;
        }

        return self::POINTS;
    }
}
