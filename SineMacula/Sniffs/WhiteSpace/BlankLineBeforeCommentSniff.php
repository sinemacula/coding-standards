<?php

declare(strict_types = 1);

namespace SineMacula\Sniffs\WhiteSpace;

use PHP_CodeSniffer\Files\File;
use PHP_CodeSniffer\Sniffs\Sniff;
use PHP_CodeSniffer\Util\Tokens;
use SineMacula\CodingStandards\Comments\CommentLineClassifier;

/**
 * Requires a blank line above a comment that follows a statement, a block, a
 * list item or a link of a method chain.
 *
 * A comment that opens its block, continues another comment or holds a tool
 * directive is left alone. So is one between imports or directly inside
 * parentheses, where PSR-12 bans blank lines.
 *
 * @author      Ben Carey <bdmc@sinemacula.co.uk>
 * @copyright   2026 Sine Macula Limited
 */
final class BlankLineBeforeCommentSniff implements Sniff
{
    /**
     * Register the tokens this sniff listens for.
     *
     * @return array<int, int|string>
     */
    #[\Override]
    public function register(): array
    {
        return [T_COMMENT];
    }

    /**
     * Process a comment token.
     *
     * @param  \PHP_CodeSniffer\Files\File  $phpcsFile
     * @param  int  $stackPtr
     * @return void
     */
    #[\Override]
    public function process(File $phpcsFile, $stackPtr): void
    {
        $tokens   = $phpcsFile->getTokens();
        $previous = $phpcsFile->findPrevious(T_WHITESPACE, $stackPtr - 1, null, true);

        if ($previous === false || $tokens[$stackPtr]['line'] - $tokens[$previous]['line'] !== 1) {
            return;
        }

        if (
            isset(Tokens::$commentTokens[$tokens[$previous]['code']])
            || !$this->followsItem($phpcsFile, $previous, $stackPtr)
            || $this->isDirective($tokens[$stackPtr]['content'])
            || $this->isInParentheses($tokens, $stackPtr)
        ) {
            return;
        }

        if (!$phpcsFile->addFixableError('A comment must be preceded by a blank line.', $stackPtr, 'Missing')) {
            return;
        }

        $phpcsFile->fixer->addNewline($previous);
    }

    /**
     * Determine whether the comment follows a finished statement, block or list
     * item, or precedes the next link of a method chain.
     *
     * @param  \PHP_CodeSniffer\Files\File  $phpcsFile
     * @param  int  $previous
     * @param  int  $stackPtr
     * @return bool
     */
    private function followsItem(File $phpcsFile, int $previous, int $stackPtr): bool
    {
        $tokens   = $phpcsFile->getTokens();
        $next     = $phpcsFile->findNext(Tokens::$emptyTokens, $stackPtr + 1, null, true);
        $nextCode = $next === false ? null : $tokens[$next]['code'];

        return match ($tokens[$previous]['code']) {
            T_COMMA     => true,
            T_SEMICOLON => $nextCode !== T_USE                    || !$this->endsImport($phpcsFile, $previous),
            default     => $this->closesBlock($tokens, $previous) || in_array($nextCode, [T_OBJECT_OPERATOR, T_NULLSAFE_OBJECT_OPERATOR], true),
        };
    }

    /**
     * Determine whether the semicolon ends a `use` statement.
     *
     * @param  \PHP_CodeSniffer\Files\File  $phpcsFile
     * @param  int  $semicolon
     * @return bool
     */
    private function endsImport(File $phpcsFile, int $semicolon): bool
    {
        return $phpcsFile->getTokens()[$phpcsFile->findStartOfStatement($semicolon - 1)]['code'] === T_USE;
    }

    /**
     * Determine whether the token closes a block, rather than an expression
     * such as a match or `$object->{$name}`.
     *
     * @param  array<int, array{code: int|string, scope_condition?: int}>  $tokens
     * @param  int  $ptr
     * @return bool
     */
    private function closesBlock(array $tokens, int $ptr): bool
    {
        $owner = $tokens[$ptr]['scope_condition'] ?? null;

        return $tokens[$ptr]['code'] === T_CLOSE_CURLY_BRACKET
            && $owner !== null
            && !in_array($tokens[$owner]['code'], [T_MATCH, T_CLOSURE, T_ANON_CLASS], true);
    }

    /**
     * Determine whether the comment is a tag or directive read by a tool.
     *
     * @param  string  $content
     * @return bool
     */
    private function isDirective(string $content): bool
    {
        $line = (string) preg_replace('~^(?://|#|/\*)\s*~', '', $content);

        return in_array((new CommentLineClassifier)->classify($line, false), [CommentLineClassifier::DIRECTIVE, CommentLineClassifier::TAG], true);
    }

    /**
     * Determine whether the innermost bracket around the comment is a
     * parenthesis.
     *
     * @param  array<int, array{nested_parenthesis?: array<int, int>, bracket_closer?: int}>  $tokens
     * @param  int  $stackPtr
     * @return bool
     */
    private function isInParentheses(array $tokens, int $stackPtr): bool
    {
        $opener = array_key_last($tokens[$stackPtr]['nested_parenthesis'] ?? []);

        if ($opener === null) {
            return false;
        }

        for ($ptr = $opener; $ptr < $stackPtr; $ptr++) {
            if (($tokens[$ptr]['bracket_closer'] ?? $ptr) > $stackPtr) {
                return false;
            }
        }

        return true;
    }
}
