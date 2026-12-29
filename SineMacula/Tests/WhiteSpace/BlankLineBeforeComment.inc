<?php

use First\Example;
// Sits between imports.
use Second\{One, Two};
// Sits between imports.
use Third\Example;
// Follows a statement.
$first = 1;
// Follows a statement.
$second = 2;

// Already spaced.
$third = 3;

if ($first) {
    // Opens its block.
    $first = 2;
    /* A block comment
       over two lines. */
    $first = 3;
}
# Follows a block.
$list = [
    // Opens the array.
    'a' => 1,
    // Follows an item,
    // over two lines.
    'b' => [2],

    // Already spaced.
    'c' => 3, // Trails its item.
    // Continues the comment above.
    'd' => 4,
];

$chain = $query
    ->one()
    // Precedes a link.
    ->two()
    // Precedes a nullsafe link.
    ?->three();

$sum = $first
    // Sits inside an expression.
    + $second;

$match = match ($first) {
    1 => 'one',
    // Follows an arm.
    default => 'other',
};

switch ($first) {
    case 1:
        // Opens its case.
        break;
    // Follows a case.
    default:
}

call(
    $first,
    // Sits between arguments.
    $second,
    $query->one()
        // Sits in an argument's chain.
        ->two(),
    [
        1,
        // Follows an item inside a call.
        2,
    ],
    function () {
        run();
        // Follows a statement inside a call.
        run();
    },
);

run();
// @codeCoverageIgnoreStart
run();
// qlty-ignore: example
run();
// phpcs:ignore Example.Sniff
run();
/** @var int $first */
// Follows a docblock.
$first = 1;
run(); // Trails a statement.
$first = $object->{$name}
    // Sits inside an expression.
    + 1;
$first = match (true) {
    default => 1,
}
    // Sits inside an expression.
    + 1;
$query
    /** @var int $first */
    // Continues the docblock.
    ->one();
$query
    // phpcs:ignore Example.Sniff
    // Continues the directive.
    ->one();
function example(): void {}
