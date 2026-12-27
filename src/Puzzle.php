<?php

declare(strict_types=1);

namespace ZoomyGames\WordSearch;

/** A finished puzzle. */
final class Puzzle
{
    /**
     * @param list<list<string>> $rows one letter per cell, top row first
     * @param list<Placement> $placements the answer key, longest word first
     */
    public function __construct(
        public readonly int $size,
        public readonly array $rows,
        public readonly array $placements,
        public readonly int $seed,
    ) {
    }

    /** @return list<string> the hidden words, A to Z */
    public function words(): array
    {
        $words = array_map(static fn (Placement $p): string => $p->word, $this->placements);
        sort($words);
        return $words;
    }

    public function toText(): string
    {
        return implode("\n", array_map(static fn (array $row): string => implode(' ', $row), $this->rows));
    }

    /** The grid as an SVG picture, sharp at any print size. $answers draws a line round every word. */
    public function toSvg(bool $answers = false, int $cell = 32): string
    {
        $side = $this->size * $cell;
        $half = $cell / 2;
        $font = round($cell * 0.62, 1);
        $out = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . $side . ' ' . $side . '" width="' . $side . '" height="' . $side . '" role="img" aria-label="Word search puzzle">'
            . '<rect width="100%" height="100%" fill="#fff"/>';
        if ($answers) {
            foreach ($this->placements as $p) {
                $last = strlen($p->word) - 1;
                $out .= sprintf(
                    '<line x1="%s" y1="%s" x2="%s" y2="%s" stroke="#ffd257" stroke-width="%s" stroke-linecap="round" opacity=".65"/>',
                    $p->x * $cell + $half,
                    $p->y * $cell + $half,
                    ($p->x + $p->dx * $last) * $cell + $half,
                    ($p->y + $p->dy * $last) * $cell + $half,
                    round($cell * 0.72, 1),
                );
            }
        }
        $out .= '<g font-family="Verdana, sans-serif" font-size="' . $font . '" text-anchor="middle" fill="#222">';
        foreach ($this->rows as $y => $row) {
            foreach ($row as $x => $letter) {
                $out .= '<text x="' . ($x * $cell + $half) . '" y="' . round($y * $cell + $half + $font * 0.36, 1) . '">' . $letter . '</text>';
            }
        }
        return $out . '</g></svg>';
    }
}
