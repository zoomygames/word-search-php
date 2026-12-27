<?php

declare(strict_types=1);

namespace ZoomyGames\WordSearch;

/** Small seeded generator (mulberry32), so a seed gives the same puzzle on every PHP version and machine. */
final class Random
{
    private int $state;

    public function __construct(int $seed)
    {
        $this->state = $seed & 0xFFFFFFFF;
    }

    /** a whole number from 0 up to, not including, $below */
    public function below(int $below): int
    {
        return intdiv($this->next() * $below, 0x100000000);
    }

    /** a number from 0 up to, not including, 1 */
    public function float(): float
    {
        return $this->next() / 0x100000000;
    }

    private function next(): int
    {
        $this->state = ($this->state + 0x6D2B79F5) & 0xFFFFFFFF;
        $t = self::multiply($this->state ^ ($this->state >> 15), 1 | $this->state);
        $t = (($t + self::multiply($t ^ ($t >> 7), 61 | $t)) & 0xFFFFFFFF) ^ $t;
        return ($t ^ ($t >> 14)) & 0xFFFFFFFF;
    }

    /** 32-bit multiply without running into floats */
    private static function multiply(int $a, int $b): int
    {
        return ((($a >> 16) * $b & 0xFFFF) << 16) + ($a & 0xFFFF) * $b & 0xFFFFFFFF;
    }
}
