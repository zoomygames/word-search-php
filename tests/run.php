<?php

declare(strict_types=1);

// Plain PHP tests, no framework: php tests/run.php [how many random grids]
use ZoomyGames\WordSearch\Blocklist;
use ZoomyGames\WordSearch\Generator;

spl_autoload_register(static function (string $class): void {
    require __DIR__ . '/../src/' . substr($class, strlen('ZoomyGames\\WordSearch\\')) . '.php';
});

$checks = 0;
function check(bool $ok, string $what): void
{
    global $checks;
    $checks++;
    if (!$ok) {
        fwrite(STDERR, "FAILED: $what\n");
        exit(1);
    }
}
function refuses(callable $run, string $what): void
{
    try {
        $run();
    } catch (InvalidArgumentException) {
        check(true, $what);
        return;
    }
    check(false, $what);
}

$lists = [
    ['PLANET', 'COMET', 'ROCKET', 'ORBIT', 'MOON', 'STAR', 'SATURN', 'GALAXY'],
    ['grass', 'shell', 'beach', 'sand', 'wave', 'crab', 'bucket'],
    ['APPLE', 'BANANA', 'CHERRY', 'GRAPE', 'LEMON', 'MANGO', 'PEACH', 'PLUM', 'KIWI', 'MELON'],
    ['LEVEL', 'NOON', 'KAYAK', 'RADAR'],
    ['THE', 'AND', 'YOU', 'SHE', 'WAS', 'FOR'],
];
$levels = ['easy' => Generator::EASY, 'medium' => Generator::MEDIUM, 'hard' => Generator::HARD];
$generator = new Generator();
$blocked = Blocklist::words();
$grids = (int) ($argv[1] ?? 600);

for ($n = 0; $n < $grids; $n++) {
    $words = $lists[$n % count($lists)];
    $name = array_keys($levels)[$n % 3];
    $p = $generator->make($words, 8 + $n % 6, $levels[$name], $n);
    $flat = array_merge(...$p->rows);
    check(count($flat) === $p->size ** 2 && preg_match('/^[A-Z]+$/', implode('', $flat)) === 1, "grid $n is full");
    check(count($p->placements) === count($words), "grid $n has every word");
    $lines = [];
    foreach ($p->placements as $place) {
        $read = '';
        foreach ($place->cells() as [$x, $y]) {
            $read .= $p->rows[$y][$x];
        }
        check($read === $place->word, "grid $n: $place->word is where the key says");
        check(in_array([$place->dx, $place->dy], $levels[$name], true), "grid $n: $place->word keeps to $name directions");
        check(count(Generator::find($flat, $p->size, $place->word)) === 1, "grid $n: $place->word appears once");
        $lines[] = array_map(static fn (array $c): int => $c[1] * $p->size + $c[0], $place->cells());
    }
    foreach ($blocked as $word) {
        foreach (Generator::find($flat, $p->size, $word) as $found) {
            check(array_filter($lines, static fn (array $l): bool => array_diff($found, $l) === []) !== [], "grid $n has no blocked word");
        }
    }
}

$a = $generator->make($lists[0], 12, Generator::HARD, 42);
$b = $generator->make($lists[0], 12, Generator::HARD, 42);
check($a->toText() === $b->toText(), 'same seed, same puzzle');
check($a->toText() !== $generator->make($lists[0], 12, Generator::HARD, 43)->toText(), 'other seed, other puzzle');
check(md5($a->toText()) === trim((string) file_get_contents(__DIR__ . '/seed-42.md5')), 'seed 42 is the same on every PHP version');
check($generator->make(['ASTRONAUT'], 4)->size >= 9, 'grows for a long word');
check(substr_count($a->toSvg(), '<text') === 144 && substr_count($a->toSvg(true), '<line') === 8, 'SVG has letters and answers');
check(simplexml_load_string($a->toSvg(true)) !== false, 'SVG is valid XML');
refuses(static fn () => $generator->make(['STAR', 'START']), 'refuses a word inside another');
refuses(static fn () => $generator->make(['TWO WORDS']), 'refuses spaces');
refuses(static fn () => $generator->make([]), 'refuses an empty list');
echo "OK: $checks checks, $grids grids\n";
