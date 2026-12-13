<?php

declare(strict_types=1);

namespace GalacticShrine\Ender\RateLimiter;

use GalacticShrine\Translation\Contracts\ExceptionMessages;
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
            $Exception = new InvalidArgumentException('Invalid rate limiting parameters.');
            if (class_exists(ExceptionMessages::class)) {
                ExceptionMessages::Attach(
                    $Exception,
                    'ender.rate_limit.settings_invalid',
                );
            }
            throw $Exception;
        }
        return $this->Storage->Consume($Key, $Limit, $WindowSeconds, $this->Now());
    }

    public function Reset(string $Key): void
    {
        if ($Key === '' || strlen($Key) > 256) {
            $Exception = new InvalidArgumentException('Invalid rate limiting key.');
            if (class_exists(ExceptionMessages::class)) {
                ExceptionMessages::Attach(
                    $Exception,
                    'ender.rate_limit.key_invalid',
                );
            }
            throw $Exception;
        }
        $this->Storage->Reset($Key);
    }

    private function Now(): int { return $this->Clock === null ? time() : ($this->Clock)(); }
}
