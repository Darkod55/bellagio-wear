<?php

/**
 * Homepage mix helper checks. Run with: php tests/home-mix.php
 */
$root = dirname(__DIR__);
require $root.'/app/home.php';

$failures = 0;

function expect_same($actual, $expected, string $label): void
{
    global $failures;

    if ($actual !== $expected) {
        $failures++;
        fwrite(STDERR, "FAIL {$label}\n  expected: ".var_export($expected, true)."\n  actual:   ".var_export($actual, true)."\n");

        return;
    }

    echo "PASS {$label}\n";
}

$items = [
    ['id' => 1, 'brand' => 'diesel'],
    ['id' => 2, 'brand' => 'diesel'],
    ['id' => 3, 'brand' => 'diesel'],
    ['id' => 4, 'brand' => 'adidas'],
    ['id' => 5, 'brand' => 'givenchy'],
    ['id' => 6, 'brand' => 'adidas'],
];

expect_same(
    App\bellagio_pick_mixed_ids($items, 4),
    [1, 4, 5, 2],
    'mixed picks rotate brands before repeating one brand'
);

expect_same(
    App\bellagio_pick_mixed_ids($items, 3, [1, 4]),
    [2, 5, 6],
    'mixed picks skip excluded product IDs'
);

if ($failures > 0) {
    fwrite(STDERR, "{$failures} failure(s)\n");
    exit(1);
}

echo "All checks passed\n";
