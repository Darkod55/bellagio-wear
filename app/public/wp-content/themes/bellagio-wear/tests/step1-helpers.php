<?php

/**
 * Step 1 helper checks. Run with: php tests/step1-helpers.php
 */

$root = dirname(__DIR__);
$helpers = $root . '/app/bellagio.php';

if (! is_readable($helpers)) {
    fwrite(STDERR, "FAIL missing app/bellagio.php\n");
    exit(1);
}

require $helpers;

$failures = 0;

function expect_same($actual, $expected, string $label): void
{
    global $failures;

    if ($actual !== $expected) {
        $failures++;
        fwrite(STDERR, "FAIL {$label}\n  expected: " . var_export($expected, true) . "\n  actual:   " . var_export($actual, true) . "\n");
        return;
    }

    echo "PASS {$label}\n";
}

expect_same(
    App\bellagio_colour_names_from_attributes([
        'Brand' => ['Vince'],
        'Colour' => ['Black', 'Ivory'],
    ]),
    ['Black', 'Ivory'],
    'colour names come from a Colour attribute'
);

expect_same(
    App\bellagio_colour_names_from_attributes([
        'pa_color' => ['Navy'],
        'Size' => ['38'],
    ]),
    ['Navy'],
    'colour names come from a color attribute slug'
);

expect_same(
    App\bellagio_colour_names_from_attributes([
        'Brand' => ['Vince'],
    ]),
    [],
    'colour names are omitted when no colour attribute exists'
);

expect_same(
    App\bellagio_card_meta_text(true, ['Black']),
    'Sold out',
    'sold-out cards show Sold out instead of colours'
);

expect_same(
    App\bellagio_card_meta_text(false, ['Black', 'Ivory']),
    'Black, Ivory',
    'in-stock cards join colour names'
);

expect_same(
    App\bellagio_card_meta_text(false, []),
    '',
    'in-stock cards omit meta when there are no colours'
);

expect_same(
    array_keys(App\bellagio_image_sizes()),
    ['bellagio_card', 'bellagio_square', 'bellagio_wide', 'bellagio_hero'],
    'registers card, square, wide and hero sizes'
);

expect_same(
    App\bellagio_image_sizes()['bellagio_card'],
    ['width' => 800, 'height' => 1000, 'crop' => true],
    'card size is 4:5 and cropped'
);

if ($failures > 0) {
    fwrite(STDERR, "{$failures} failure(s)\n");
    exit(1);
}

echo "All helper checks passed\n";
