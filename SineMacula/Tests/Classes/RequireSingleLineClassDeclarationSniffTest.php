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
     * Flags wrapped declarations that fit on one line, counting an empty
     * body's braces, and leaves overflowing, commented and anonymous ones.
     *
     * @return void
     */
    public function testFlagsWrappedDeclarationsThatFit(): void
    {
        $this->assertErrorsOnLines('RequireSingleLineClassDeclaration.inc', [5, 17, 63, 76, 80, 88, 102]);
    }

    /**
     * The message names the kind of structure and the limit.
     *
     * @return void
     */
    public function testNamesTheStructureAndTheLimit(): void
    {
        $this->assertErrorMessagesOnLines('RequireSingleLineClassDeclaration.inc', [
            5   => ['The class declaration fits within 180 characters, so it must be on one line.'],
            17  => ['The class declaration fits within 180 characters, so it must be on one line.'],
            63  => ['The class declaration fits within 180 characters, so it must be on one line.'],
            76  => ['The interface declaration fits within 180 characters, so it must be on one line.'],
            80  => ['The enum declaration fits within 180 characters, so it must be on one line.'],
            88  => ['The class declaration fits within 180 characters, so it must be on one line.'],
            102 => ['The class declaration fits within 180 characters, so it must be on one line.'],
        ]);
    }

    /**
     * The indentation counts toward the line.
     *
     * @return void
     */
    public function testCountsTheIndentation(): void
    {
        $this->assertErrorsOnLines('RequireSingleLineClassDeclarationIndent.inc', [4]);
    }

    /**
     * The fixer collapses each flagged declaration onto one line.
     *
     * @return void
     */
    public function testCollapsesFlaggedDeclarations(): void
    {
        $this->assertFixes('RequireSingleLineClassDeclaration.inc');
        $this->assertFixes('RequireSingleLineClassDeclarationIndent.inc');
    }
}
