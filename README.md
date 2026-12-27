# Word search generator for PHP

Makes word search puzzles you can hand to a class without checking them first. No dependencies, PHP 8.1 or newer.

A simple generator hides the words and fills the gaps with random letters. That goes wrong in two ways: a short word such as
CAT turns up a second time by accident, so the answer key is wrong, or the random letters spell something you don't want on a
worksheet. This one reads the finished grid in all eight directions and repairs it before you get it.

- **Every word appears exactly once.** Palindromes such as LEVEL are handled too.
- **No rude words by accident**, in English and common Spanish. Words that are only part of your own list (GRASS, SHELL) are fine.
- **Same seed, same puzzle**, on every machine and PHP version. Print the sheet today and the answer key next week.
- **SVG output**, sharp at any print size, with or without the answers.
- **Three levels:** `EASY` reads right and down, `MEDIUM` adds two slants, `HARD` uses all eight directions.

## Install

```sh
composer require zoomygames/word-search
```

## Use

```php
use ZoomyGames\WordSearch\Generator;

$puzzle = (new Generator())->make(
    words: ['PLANET', 'COMET', 'ROCKET', 'ORBIT', 'MOON', 'STAR'],
    size: 10,
    directions: Generator::MEDIUM,
    seed: 42,
);

echo $puzzle->toText();                                     // letters with spaces between them
print_r($puzzle->words());                                  // the word list, A to Z
file_put_contents('puzzle.svg', $puzzle->toSvg());
file_put_contents('answers.svg', $puzzle->toSvg(answers: true));

foreach ($puzzle->placements as $p) {
    echo "$p->word starts at column $p->x, row $p->y\n";    // counted from 0
}
```

`examples/sheet.php` prints a full page with a title, the grid and the word list.

## Good to know

- Words need 3 or more letters from A to Z. Take out spaces and accents first.
- STAR and START can't share a puzzle, because STAR could then be found twice. You get a clear error, not a broken sheet.
- The grid grows by a row when the words don't fit in the size you asked for. Read `$puzzle->size`.
- Your own list of blocked words: `new Generator(['FOO', 'BAR'])`. An empty array turns the check off. No list is complete, so
  look over a sheet before you print it for thirty children.

## Tests

`php tests/run.php` makes 600 grids and checks every word, every direction and every blocked word. Give it a number for more:
`php tests/run.php 5000`.

## Where it comes from

This is the PHP version of the generator behind our free [word search game](https://zoomygames.com/games/word-search-game),
where children can also type in their own words and print the sheet. We make free browser games at
[ZoomyGames](https://zoomygames.com). The library was written with the help of AI and is covered by the tests above.

MIT license.
