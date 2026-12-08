<?php

declare(strict_types = 1);

namespace SineMacula\Sniffs\Classes;

use PHP_CodeSniffer\Files\File;
use PHP_CodeSniffer\Sniffs\Sniff;

/**
 * Requires a class, interface or enum declaration to sit on one line while it
 * fits within the line limit.
 *
 * A declaration that would overflow wraps one parent or interface per line. One
 * that spans lines around a comment is left alone, since collapsing it would
 * swallow the code after the comment.
 *
 * @author      Ben Carey <bdmc@sinemacula.co.uk>
 * @copyright   2026 Sine Macula Limited
 */
final class RequireSingleLineClassDeclarationSniff implements Sniff
{
    /** @var array<int, int|string> The modifiers that open a declaration. */
    private const array MODIFIERS = [T_ABSTRACT, T_FINAL, T_READONLY];

    /** @var array<int, int|string> The comments a declaration can hold. */
    private const array COMMENTS = [T_COMMENT, T_DOC_COMMENT_OPEN_TAG, T_PHPCS_DISABLE, T_PHPCS_ENABLE, T_PHPCS_IGNORE, T_PHPCS_SET];

    /** @var string What an empty body adds to the declaration's line. */
    private const string EMPTY_BODY = ' {}';

    /** @var int The longest line a collapsed declaration may fill. */
    public int $maxLineLength = 180;

    /**
     * Register the tokens this sniff listens for.
     *
     * @return array<int, int|string>
     */
    #[\Override]
    public function register(): array
    {
        return [T_CLASS, T_INTERFACE, T_ENUM];
    }

    /**
     * Process a structure declaration token.
     *
     * @param  \PHP_CodeSniffer\Files\File  $phpcsFile
     * @param  int  $stackPtr
     * @return void
     */
    #[\Override]
    public function process(File $phpcsFile, $stackPtr): void
    {
        $tokens = $phpcsFile->getTokens();

        if (!isset($tokens[$stackPtr]['scope_opener'], $tokens[$stackPtr]['scope_closer'])) {
            return;
        }

        $start = $this->declarationStart($phpcsFile, $stackPtr);
        $line  = $this->collapsedDeclaration($phpcsFile, $stackPtr, $start);

        if ($line === null) {
            return;
        }

        $fix = $phpcsFile->addFixableError(
            'The %s declaration fits within %d characters, so it must be on one line.',
            $stackPtr,
            'RequiredSingleLine',
            [$tokens[$stackPtr]['content'], $this->maxLineLength],
        );

        if (!$fix) {
            return;
        }

        $this->collapse($phpcsFile, $start, $tokens[$stackPtr]['scope_opener'], $line);
    }

    /**
     * The wrapped declaration collapsed onto one line, keeping the whitespace
     * before its opening brace, or null when it is not wrapped, holds a
     * comment, or would overflow the limit.
     *
     * @param  \PHP_CodeSniffer\Files\File  $phpcsFile
     * @param  int  $stackPtr
     * @param  int  $start
     * @return string|null
     */
    private function collapsedDeclaration(File $phpcsFile, int $stackPtr, int $start): ?string
    {
        $tokens      = $phpcsFile->getTokens();
        $opener      = $tokens[$stackPtr]['scope_opener'];
        $source      = $phpcsFile->getTokensAsString($start, $opener - $start);
        $declaration = rtrim($source);

        if (!str_contains($declaration, "\n") || $phpcsFile->findNext(self::COMMENTS, $start, $opener) !== false) {
            return null;
        }

        $line   = (string) preg_replace('/\s+/', ' ', $declaration);
        $length = $tokens[$start]['column'] - 1 + mb_strlen($line);

        if ($phpcsFile->findNext(T_WHITESPACE, $opener + 1, null, true) === $tokens[$stackPtr]['scope_closer']) {
            $length += strlen(self::EMPTY_BODY) + $this->trailingLength($phpcsFile, $stackPtr);
        }

        return $length <= $this->maxLineLength ? $line . substr($source, strlen($declaration)) : null;
    }

    /**
     * The length of what follows the closing brace on its line, such as a
     * trailing comment, which joins the declaration's line with an empty body.
     *
     * @param  \PHP_CodeSniffer\Files\File  $phpcsFile
     * @param  int  $stackPtr
     * @return int
     */
    private function trailingLength(File $phpcsFile, int $stackPtr): int
    {
        $tokens = $phpcsFile->getTokens();
        $closer = $tokens[$stackPtr]['scope_closer'];
        $last   = $closer;

        while (isset($tokens[$last + 1]) && $tokens[$last + 1]['line'] === $tokens[$closer]['line']) {
            $last++;
        }

        return mb_strlen(rtrim($phpcsFile->getTokensAsString($closer + 1, $last - $closer)));
    }

    /**
     * Find the first token of the declaration, including its modifiers.
     *
     * @param  \PHP_CodeSniffer\Files\File  $phpcsFile
     * @param  int  $stackPtr
     * @return int
     */
    private function declarationStart(File $phpcsFile, int $stackPtr): int
    {
        $before = (int) $phpcsFile->findPrevious([T_WHITESPACE, ...self::MODIFIERS], $stackPtr - 1, null, true);

        return (int) $phpcsFile->findNext(T_WHITESPACE, $before + 1, null, true);
    }

    /**
     * Replace the tokens before the opening brace with the collapsed line.
     *
     * @param  \PHP_CodeSniffer\Files\File  $phpcsFile
     * @param  int  $start
     * @param  int  $opener
     * @param  string  $line
     * @return void
     */
    private function collapse(File $phpcsFile, int $start, int $opener, string $line): void
    {
        $phpcsFile->fixer->beginChangeset();
        $phpcsFile->fixer->replaceToken($start, $line);

        for ($i = $start + 1; $i < $opener; $i++) {
            $phpcsFile->fixer->replaceToken($i, '');
        }

        $phpcsFile->fixer->endChangeset();
    }
}
