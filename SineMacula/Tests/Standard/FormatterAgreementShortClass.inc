<?php

declare(strict_types = 1);

namespace App\Search;

/**
 * The terms a query matched.
 *
 * @author      Ben Carey <bdmc@sinemacula.co.uk>
 * @copyright   2026 Sine Macula Limited
 */
final class Matches implements \Countable, \Stringable
{
    /** The terms that matched, in index order. */
    private const array TERMS = [];
}
