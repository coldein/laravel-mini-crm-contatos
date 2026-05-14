<?php

declare(strict_types=1);

namespace App\Domain\Score;

final class ScoreCalculatorService
{
    /**
     * @param  iterable<ScoreRuleInterface>  $rules
     */
    public function __construct(
        private iterable $rules,
    ) {}

    public function calculate(ScoreContext $context): int
    {
        $total = 0;

        foreach ($this->rules as $rule) {
            $total += $rule->contribute($context);
        }

        return $total;
    }
}
