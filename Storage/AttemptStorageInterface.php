<?php

declare(strict_types=1);

namespace GalacticShrine\Ender\RateLimiter\Storage;

use GalacticShrine\Ender\RateLimiter\RateLimitDecision;

/** A production storage must perform Consume atomically across workers. */
interface AttemptStorageInterface
{
    public function Consume(string $Key, int $Limit, int $WindowSeconds, int $Now): RateLimitDecision;
    public function Reset(string $Key): void;
}
