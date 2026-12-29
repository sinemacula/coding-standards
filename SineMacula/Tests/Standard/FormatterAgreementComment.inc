<?php

declare(strict_types = 1);

use First\Example;
// Sits between imports.
use Second\Another;

$items = [
    // Opens the array.
    'a' => 1,

    // Follows an item.
    'b' => 2,
];

// Follows a statement.
$total = collect($items)
    ->filter()

    // Precedes a link.
    ->sum();

// Follows a chain.
report($total, Example::class, Another::class, [
    1,

    // Follows an item inside a call.
    2,
]);
