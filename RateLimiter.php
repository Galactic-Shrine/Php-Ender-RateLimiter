<?php

declare(strict_types=1);

namespace GalacticShrine\Ender\RateLimiter;

use Closure;
use GalacticShrine\Ender\RateLimiter\Storage\AttemptStorageInterface;
use InvalidArgumentException;

/** Fixed-window rate limiter. Keys must already be privacy-safe and trusted. */
final class RateLimiter
{
    /** @param ?Closure():int $Clock */
    public function __construct(private readonly AttemptStorageInterface $Storage, private readonly ?Closure $Clock = null) {}

    public function Attempt(string $Key, int $Limit, int $WindowSeconds): RateLimitDecision
    {
        if ($Key === '' || strlen($Key) > 256 || $Limit < 1 || $WindowSeconds < 1 || $WindowSeconds > 31536000) {
            throw new InvalidArgumentException('Invalid rate limiting parameters.');
        }
        return $this->Storage->Consume($Key, $Limit, $WindowSeconds, $this->Now());
    }

    public function Reset(string $Key): void
    {
        if ($Key === '' || strlen($Key) > 256) { throw new InvalidArgumentException('Invalid rate limiting key.'); }
        $this->Storage->Reset($Key);
    }

    private function Now(): int { return $this->Clock === null ? time() : ($this->Clock)(); }
}
