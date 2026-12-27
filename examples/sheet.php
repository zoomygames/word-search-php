<?php

declare(strict_types=1);

// A page to print: php examples/sheet.php > sheet.html
use ZoomyGames\WordSearch\Generator;

require __DIR__ . '/../vendor/autoload.php';

$puzzle = (new Generator())->make(['BEACH', 'SHELL', 'CRAB', 'WAVE', 'BUCKET', 'SAND', 'TOWEL'], 10, Generator::MEDIUM, 7);
?>
<!doctype html>
<html lang="en">
<meta charset="utf-8">
<title>At the beach: word search</title>
<style>
    body { font: 18px Verdana, sans-serif; text-align: center; }
    svg { width: 16cm; height: auto; }
    @media print { .key { break-before: page; } }
</style>
<h1>At the beach</h1>
<?= $puzzle->toSvg(), "\n" ?>
<p><?= implode(' &middot; ', $puzzle->words()) ?></p>
<h2 class="key">Answers</h2>
<?= $puzzle->toSvg(answers: true), "\n" ?>
</html>
