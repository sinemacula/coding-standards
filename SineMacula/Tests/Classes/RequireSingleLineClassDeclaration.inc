<?php

namespace App;

final class Short implements
    Countable,
    Stringable
{
    public const int LIMIT = 1;
}

final class Inline implements Countable, Stringable
{
    public const int LIMIT = 1;
}

final class Fits implements
    Contract01,
    Contract02,
    Contract03,
    Contract04,
    Contract05,
    Contract06,
    Contract07,
    Contract08,
    Contract09,
    Contract10,
    Contract11,
    Cxxxxxxxxxxxxxxxxxxx
{
    public const int LIMIT = 1;
}

final class Overflows implements
    Contract01,
    Contract02,
    Contract03,
    Contract04,
    Contract05,
    Contract06,
    Contract07,
    Contract08,
    Contract09,
    Contract10,
    Cxxxxxxxxxxxxxxxxxxxxxxxxxxx
{
    public const int LIMIT = 1;
}

final class EmptyOverflows implements
    Contract01,
    Contract02,
    Contract03,
    Contract04,
    Contract05,
    Contract06,
    Contract07,
    Contract08,
    Contract09,
    Contract10,
    Cxxxxxxxxxxxxxxxxxxx {}

final class EmptyFits implements
    Contract01,
    Contract02,
    Contract03,
    Contract04,
    Contract05,
    Contract06,
    Contract07,
    Contract08,
    Contract09,
    Contract10,
    Cxxxxxxxxxxxxxxxxxxxxxxx {}

interface Identity extends
    Countable,
    Stringable {}

enum Status: string implements
    HasLabel,
    JsonSerializable
{
    case Active = 'active';
}

#[\Attribute]
abstract readonly class Base extends
    Model implements
    Countable
{
    public const int LIMIT = 1;
}

final class Commented implements
    Countable, // Sized by its items.
    Stringable
{
    public const int LIMIT = 1;
}

final class Trailing implements
    Countable,
    Stringable // Printed in logs.
{
    public const int LIMIT = 1;
}

final readonly
class Split implements
    Countable
{
    public const int LIMIT = 1;
}

final class Single implements
    Countable
{
    public const int LIMIT = 1;
}

$sized = new class implements
    Countable,
    Stringable
{
    public function count(): int
    {
        return 0;
    }

    public function __toString(): string
    {
        return '';
    }
};

final class CommentFits implements
    Contract01,
    Contract02,
    Contract03,
    Contract04,
    Contract05,
    Contract06,
    Cxxxxxxxxxxxxxxxxxxxxxxxxxx {} // Kept for the café importer it predates.

final class CommentOverflows implements
    Contract01,
    Contract02,
    Contract03,
    Contract04,
    Contract05,
    Contract06,
    Cxxxxxxxxxxxxxxxxxxxxxx {} // Kept for the café importer it predates.
