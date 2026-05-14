<?php

declare(strict_types=1);

namespace App\Domain\Score\Rules;

use App\Domain\Score\ScoreContext;
use App\Domain\Score\ScoreRuleInterface;

/**
 * Corporate email: domain is not a common consumer/free-mail provider.
 */
final class CorporateEmailRule implements ScoreRuleInterface
{
    private const POINTS = 20;

    /** @var list<string> */
    private const CONSUMER_DOMAINS = [
        'gmail.com',
        'googlemail.com',
        'hotmail.com',
        'outlook.com',
        'live.com',
        'msn.com',
        'yahoo.com',
        'yahoo.com.br',
        'icloud.com',
        'me.com',
        'mac.com',
        'protonmail.com',
        'proton.me',
        'aol.com',
        'uol.com.br',
        'bol.com.br',
        'terra.com.br',
        'ig.com.br',
    ];

    public function contribute(ScoreContext $context): int
    {
        $domain = $context->email->domain();

        foreach (self::CONSUMER_DOMAINS as $consumer) {
            if ($domain === $consumer) {
                return 0;
            }
        }

        return self::POINTS;
    }
}
