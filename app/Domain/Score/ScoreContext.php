<?php

declare(strict_types=1);

namespace App\Domain\Score;

use App\Domain\Contact\ValueObjects\Email;
use App\Domain\Contact\ValueObjects\Phone;

final readonly class ScoreContext
{
    public function __construct(
        public string $fullName,
        public Email $email,
        public Phone $phone,
    ) {}
}
