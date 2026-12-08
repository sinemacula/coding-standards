<?php

declare(strict_types = 1);

namespace SineMacula\Tests\Classes;

use PHPUnit\Framework\Attributes\CoversClass;
use SineMacula\Sniffs\Classes\RequireSingleLineClassDeclarationSniff;
use SineMacula\Tests\AbstractSniffTestCase;

/**
 * Tests for the single-line class declaration sniff.
 *
 * @author      Ben Carey <bdmc@sinemacula.co.uk>
 * @copyright   2026 Sine Macula Limited
 *
 * @internal
 */
#[CoversClass(RequireSingleLineClassDeclarationSniff::class)]
final class RequireSingleLineClassDeclarationSniffTest extends AbstractSniffTestCase
{
    /**
     * Flags wrapped declarations that fit on one line, counting an empty body's
     * braces and what trails them, and leaves overflowing, commented and
     * anonymous ones.
     *
     * @return void
     */
    public function testFlagsWrappedDeclarationsThatFit(): void
    {
        $this->assertErrorsOnLines('RequireSingleLineClassDeclaration.inc', [5, 17, 63, 76, 80, 88, 110, 116, 137]);
    }

    /**
     * The message names the kind of structure and the limit.
     *
     * @return void
     */
    public function testNamesTheStructureAndTheLimit(): void
    {
        $message = static fn (string $kind): array => [
            sprintf('The %s declaration fits within 180 characters, so it must be on one line.', $kind),
        ];

        $this->assertErrorMessagesOnLines('RequireSingleLineClassDeclaration.inc', [
            5   => $message('class'),
            17  => $message('class'),
            63  => $message('class'),
            76  => $message('interface'),
            80  => $message('enum'),
            88  => $message('class'),
            110 => $message('class'),
            116 => $message('class'),
            137 => $message('class'),
        ]);
    }

    /**
     * The line counts the indentation and the modifiers, and characters rather
     * than bytes.
     *
     * @return void
     */
    public function testMeasuresTheLineAsWritten(): void
    {
        $this->assertErrorsOnLines('RequireSingleLineClassDeclarationBoundary.inc', [4, 51]);
    }

    /**
     * The fixer collapses each flagged declaration onto one line.
     *
     * @return void
     */
    public function testCollapsesFlaggedDeclarations(): void
    {
        $this->assertFixes('RequireSingleLineClassDeclaration.inc');
        $this->assertFixes('RequireSingleLineClassDeclarationBoundary.inc');
    }
}
