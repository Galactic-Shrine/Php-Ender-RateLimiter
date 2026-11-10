<?php

declare(strict_types=1);

namespace GalacticShrine\Ender\RateLimiter\Storage;

use GalacticShrine\Ender\RateLimiter\RateLimitDecision;

/** Single-process storage for tests and development, NOT multi-worker protection. */
final class InMemoryAttemptStorage implements AttemptStorageInterface
{
    /** @var array<string, array{count:int, reset:int}> */
    private array $Entries = [];

    public function Consume(string $Key, int $Limit, int $WindowSeconds, int $Now): RateLimitDecision
    {
        $Entry = $this->Entries[$Key] ?? null;
        if ($Entry === null || $Now >= $Entry['reset']) {
            $Entry = ['count' => 0, 'reset' => $Now + $WindowSeconds];
        }
        $Allowed = $Entry['count'] < $Limit;
        if ($Allowed) { ++$Entry['count']; }
        $this->Entries[$Key] = $Entry;
        return new RateLimitDecision($Allowed, $Limit, max(0, $Limit - $Entry['count']),
            $Allowed ? 0 : max(1, $Entry['reset'] - $Now), $Entry['reset']);
    }

    public function Reset(string $Key): void { unset($this->Entries[$Key]); }
}
