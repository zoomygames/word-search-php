<?php

declare(strict_types=1);

namespace ZoomyGames\WordSearch;

/** Where one word sits: start column and row (from 0) and the step per letter. */
final class Placement
{
    public function __construct(
        public readonly string $word,
        public readonly int $x,
        public readonly int $y,
        public readonly int $dx,
        public readonly int $dy,
    ) {
    }

    /** @return list<array{int, int}> the [column, row] of every letter, in reading order */
    public function cells(): array
    {
        $cells = [];
        for ($i = 0, $length = strlen($this->word); $i < $length; $i++) {
            $cells[] = [$this->x + $this->dx * $i, $this->y + $this->dy * $i];
        }
        return $cells;
    }
}
