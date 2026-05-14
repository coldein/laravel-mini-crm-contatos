<?php

declare(strict_types=1);

namespace App\Domain\Score;

interface ScoreRuleInterface
{
    public function contribute(ScoreContext $context): int;
}
