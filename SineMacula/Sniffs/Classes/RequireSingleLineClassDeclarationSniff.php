<?php

declare(strict_types = 1);

namespace SineMacula\Sniffs\Classes;

use PHP_CodeSniffer\Files\File;
use PHP_CodeSniffer\Sniffs\Sniff;

/**
 * Requires a class, interface or enum declaration to sit on one line while it
 * fits within the line limit.
 *
 * A declaration that would overflow wraps one parent or interface per line.
 * One that spans lines around a comment is left alone, since collapsing it
 * would swallow the code after the comment.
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

        $opener = $tokens[$stackPtr]['scope_opener'];
        $start  = $this->declarationStart($phpcsFile, $stackPtr);
        $end    = (int) $phpcsFile->findPrevious(T_WHITESPACE, $opener - 1, null, true);

        if ($tokens[$start]['line'] === $tokens[$end]['line'] || $phpcsFile->findNext(self::COMMENTS, $start, $end + 1) !== false) {
            return;
        }

        $length = $tokens[$start]['column'] - 1 + mb_strlen($this->collapse($phpcsFile, $start, $end));

        if ($phpcsFile->findNext(T_WHITESPACE, $opener + 1, null, true) === $tokens[$stackPtr]['scope_closer']) {
            $length += strlen(self::EMPTY_BODY);
        }

        if ($length > $this->maxLineLength) {
            return;
        }

        $fix = $phpcsFile->addFixableError(
            'The %s declaration fits within %d characters, so it must be on one line.',
            $stackPtr,
            'RequiredSingleLine',
            [strtolower($tokens[$stackPtr]['content']), $this->maxLineLength],
        );

        if ($fix) {
            $this->fix($phpcsFile, $start, $end);
        }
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
     * The declaration as it reads on one line.
     *
     * @param  \PHP_CodeSniffer\Files\File  $phpcsFile
     * @param  int  $start
     * @param  int  $end
     * @return string
     */
    private function collapse(File $phpcsFile, int $start, int $end): string
    {
        $tokens = $phpcsFile->getTokens();
        $line   = '';

        for ($i = $start; $i <= $end; $i++) {
            $line .= $tokens[$i]['code'] === T_WHITESPACE ? $this->spacing($phpcsFile, $i) : $tokens[$i]['content'];
        }

        return $line;
    }

    /**
     * Collapse the declaration's whitespace onto one line.
     *
     * @param  \PHP_CodeSniffer\Files\File  $phpcsFile
     * @param  int  $start
     * @param  int  $end
     * @return void
     */
    private function fix(File $phpcsFile, int $start, int $end): void
    {
        $tokens = $phpcsFile->getTokens();

        $phpcsFile->fixer->beginChangeset();

        for ($i = $start; $i <= $end; $i++) {
            if ($tokens[$i]['code'] === T_WHITESPACE) {
                $phpcsFile->fixer->replaceToken($i, $this->spacing($phpcsFile, $i));
            }
        }

        $phpcsFile->fixer->endChangeset();
    }

    /**
     * What a whitespace token becomes on one line: a single space opening its
     * run, unless a comma follows, and nothing after that.
     *
     * @param  \PHP_CodeSniffer\Files\File  $phpcsFile
     * @param  int  $ptr
     * @return string
     */
    private function spacing(File $phpcsFile, int $ptr): string
    {
        $tokens = $phpcsFile->getTokens();

        if ($tokens[$ptr - 1]['code'] === T_WHITESPACE) {
            return '';
        }

        $next = $phpcsFile->findNext(T_WHITESPACE, $ptr + 1, null, true);

        return $next !== false && $tokens[$next]['code'] === T_COMMA ? '' : ' ';
    }
}
