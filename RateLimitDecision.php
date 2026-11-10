<?php

declare(strict_types=1);

namespace GalacticShrine\Ender\RateLimiter;

/** Result of an attempt in a fixed window. */
final readonly class RateLimitDecision
{
    public function __construct(
        public bool $Allowed,
        public int $Limit,
        public int $Remaining,
        public int $RetryAfter,
        public int $ResetAt,
    ) {}
}
