<?php

declare(strict_types = 1);

namespace SineMacula\Tests\WhiteSpace;

use PHPUnit\Framework\Attributes\CoversClass;
use SineMacula\Sniffs\WhiteSpace\BlankLineBeforeCommentSniff;
use SineMacula\Tests\AbstractSniffTestCase;

/**
 * Tests for the BlankLineBeforeComment sniff.
 *
 * @author      Ben Carey <bdmc@sinemacula.co.uk>
 * @copyright   2026 Sine Macula Limited
 *
 * @internal
 */
#[CoversClass(BlankLineBeforeCommentSniff::class)]
final class BlankLineBeforeCommentSniffTest extends AbstractSniffTestCase
{
    /**
     * A comment below a statement, block, list item or chain link is flagged;
     * one that opens a block, continues a comment, sits in an expression or
     * between arguments, or holds a directive is not.
     *
     * @return void
     */
    public function testFlagsCommentsWithoutABlankLineAbove(): void
    {
        $this->assertErrorCodesOnLines('BlankLineBeforeComment.inc', array_fill_keys(
            [8, 10, 19, 23, 27, 39, 41, 50, 58, 71, 76],
            ['Missing'],
        ));
    }

    /**
     * The fixer adds the blank line and changes nothing else.
     *
     * @return void
     */
    public function testAddsTheBlankLine(): void
    {
        $this->assertFixes('BlankLineBeforeComment.inc');
    }

    /**
     * The fixer keeps a file's Windows line endings.
     *
     * @return void
     */
    public function testKeepsWindowsLineEndings(): void
    {
        $this->assertFixes('BlankLineBeforeCommentCrlf.inc');
    }
}
