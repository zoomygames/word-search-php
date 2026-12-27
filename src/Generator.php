<?php

declare(strict_types=1);

namespace ZoomyGames\WordSearch;

use InvalidArgumentException;
use RuntimeException;

/** Hides words in a square of letters and checks the finished square before handing it over. */
final class Generator
{
    /** left to right and top to bottom: for children who are just learning to read */
    public const EASY = [[1, 0], [0, 1]];
    /** plus the two slants that still read left to right */
    public const MEDIUM = [[1, 0], [0, 1], [1, 1], [1, -1]];
    /** all eight directions, backwards too */
    public const HARD = [[1, 0], [0, 1], [1, 1], [1, -1], [-1, 0], [0, -1], [-1, -1], [-1, 1]];

    private const FILL = 'EEEAAARRIIOOTTNNSSLLCDPMHGBFYWKVUUXZJQ';

    /** @var list<string> */
    private array $blocked;

    /** @param list<string>|null $blocked words that may never appear by chance; null uses the built-in list, [] turns the check off */
    public function __construct(?array $blocked = null)
    {
        $this->blocked = $blocked === null
            ? Blocklist::words()
            : array_values(array_filter(array_map(strtoupper(...), $blocked), static fn (string $w): bool => $w !== ''));
    }

    /**
     * @param list<string> $words letters A to Z only, 3 or more; upper or lower case
     * @param int $size columns and rows; grows by itself when the words don't fit
     * @param list<array{int, int}> $directions one of the constants, or your own [dx, dy] steps
     */
    public function make(array $words, int $size = 10, array $directions = self::MEDIUM, int $seed = 1): Puzzle
    {
        $words = $this->prepare($words);
        if ($directions === []) {
            throw new InvalidArgumentException('Give at least one direction.');
        }
        $size = max($size, max(array_map(strlen(...), $words)));
        $random = new Random($seed);
        for ($try = 1; $try <= 600; $try++) {
            $puzzle = $this->attempt($words, $size, $directions, $random, $seed);
            if ($puzzle !== null) {
                return $puzzle;
            }
            if ($try % 60 === 0) {
                $size++;
            }
        }
        throw new RuntimeException('No clean grid found for: ' . implode(' ', $words));
    }

    /**
     * Every place a word can be read, in all eight directions. A palindrome counts once.
     *
     * @param list<string> $cells
     * @return list<list<int>>
     */
    public static function find(array $cells, int $size, string $word): array
    {
        $found = [];
        $length = strlen($word);
        $palindrome = strrev($word) === $word;
        for ($start = 0, $total = $size * $size; $start < $total; $start++) {
            if ($cells[$start] !== $word[0]) {
                continue;
            }
            $x = $start % $size;
            $y = intdiv($start, $size);
            foreach (self::HARD as [$dx, $dy]) {
                $endX = $x + $dx * ($length - 1);
                $endY = $y + $dy * ($length - 1);
                if ($endX < 0 || $endY < 0 || $endX >= $size || $endY >= $size || ($palindrome && ($dy < 0 || ($dy === 0 && $dx < 0)))) {
                    continue;
                }
                $line = [];
                for ($i = 0; $i < $length; $i++) {
                    $cell = ($y + $dy * $i) * $size + $x + $dx * $i;
                    if ($cells[$cell] !== $word[$i]) {
                        continue 2;
                    }
                    $line[] = $cell;
                }
                $found[] = $line;
            }
        }
        return $found;
    }

    /**
     * @param array<string> $words
     * @return list<string>
     */
    private function prepare(array $words): array
    {
        $clean = [];
        foreach ($words as $word) {
            $upper = strtoupper(trim($word));
            if (!preg_match('/^[A-Z]{3,}$/', $upper)) {
                throw new InvalidArgumentException("Words need 3 or more letters from A to Z: \"$word\"");
            }
            $clean[$upper] = $upper;
        }
        if ($clean === []) {
            throw new InvalidArgumentException('Give at least one word.');
        }
        foreach ($clean as $a) {
            foreach ($clean as $b) {
                if ($a !== $b && (str_contains($b, $a) || str_contains($b, strrev($a)))) {
                    throw new InvalidArgumentException("\"$a\" can be read inside \"$b\", so it would appear twice. Leave one of them out.");
                }
            }
        }
        return array_values($clean);
    }

    /**
     * @param list<string> $words
     * @param list<array{int, int}> $directions
     */
    private function attempt(array $words, int $size, array $directions, Random $random, int $seed): ?Puzzle
    {
        $cells = array_fill(0, $size * $size, '');
        $used = array_fill(0, count($directions), 0);
        $placements = [];
        usort($words, static fn (string $a, string $b): int => strlen($b) <=> strlen($a) ?: strcmp($a, $b));

        foreach ($words as $word) {
            $best = null;
            $bestScore = -INF;
            $last = strlen($word) - 1;
            for ($k = 0; $k < 90; $k++) {
                $d = $random->below(count($directions));
                [$dx, $dy] = $directions[$d];
                $x = ($dx < 0 ? $last : 0) + $random->below($size - ($dx === 0 ? 0 : $last));
                $y = ($dy < 0 ? $last : 0) + $random->below($size - ($dy === 0 ? 0 : $last));
                $shared = 0;
                for ($i = 0; $i <= $last; $i++) {
                    $there = $cells[($y + $dy * $i) * $size + $x + $dx * $i];
                    if ($there !== '' && $there !== $word[$i]) {
                        continue 2;
                    }
                    $shared += $there === '' ? 0 : 1;
                }
                // crossings are nice, and no direction should get all the words
                $score = $shared * 0.7 - $used[$d] * 1.6 + $random->float() * 2.2;
                if ($shared <= $last && $score > $bestScore) {
                    $bestScore = $score;
                    $best = [$d, new Placement($word, $x, $y, $dx, $dy)];
                }
            }
            if ($best === null) {
                return null;
            }
            $used[$best[0]]++;
            $placements[] = $best[1];
            foreach ($best[1]->cells() as $i => [$x, $y]) {
                $cells[$y * $size + $x] = $word[$i];
            }
        }

        $free = array_fill_keys(array_keys($cells, '', true), true);
        $pool = self::FILL . implode('', $words);
        foreach ($free as $cell => $_) {
            $cells[$cell] = $pool[$random->below(strlen($pool))];
        }
        for ($round = 0; $round < 60; $round++) {
            $problems = $this->problems($cells, $size, $placements);
            if ($problems === []) {
                return new Puzzle($size, array_chunk($cells, $size), $placements, $seed);
            }
            foreach ($problems as $line) {
                $change = array_values(array_filter($line, static fn (int $cell): bool => isset($free[$cell])));
                if ($change === []) {
                    return null; // made only of real words: start again
                }
                $cells[$change[$random->below(count($change))]] = $pool[$random->below(strlen($pool))];
            }
        }
        return null;
    }

    /**
     * Second copies of a word, and blocked words that are not simply part of a word on the list (GRASS, SHELL).
     *
     * @param list<string> $cells
     * @param list<Placement> $placements
     * @return list<list<int>>
     */
    private function problems(array $cells, int $size, array $placements): array
    {
        $bad = [];
        $own = [];
        foreach ($placements as $p) {
            $line = array_map(static fn (array $c): int => $c[1] * $size + $c[0], $p->cells());
            $own[] = $line;
            foreach (self::find($cells, $size, $p->word) as $found) {
                if ($found !== $line && array_reverse($found) !== $line) {
                    $bad[] = $found;
                }
            }
        }
        foreach ($this->blocked as $word) {
            foreach (self::find($cells, $size, $word) as $found) {
                foreach ($own as $line) {
                    if (array_diff($found, $line) === []) {
                        continue 2;
                    }
                }
                $bad[] = $found;
            }
        }
        return $bad;
    }
}
