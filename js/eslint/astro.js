import pluginAstro from 'eslint-plugin-astro';
import checkFile from 'eslint-plugin-check-file';
import tseslint from 'typescript-eslint';
import plugin from './plugin.js';

const PAGES = '**/src/pages/**/*.astro';
const UNROUTED = ['**/src/pages/**/_*.astro', '**/src/pages/**/_*/**/*.astro'];

// Each hyphen-separated part of a route is a lowercase word or a [param] or
// [...rest] segment, so `[lang]-[version]` is a valid route.
const ROUTE_PART = '@(+([a-z0-9])|\\[?(...)+([a-zA-Z0-9])\\])';
const ROUTE = `${ROUTE_PART}*(-${ROUTE_PART})`;
const PASCAL_CASE = '*([A-Z]*([a-z0-9]))';

/** A filename rule requiring every .astro file in scope to match the pattern. */
function filenames(pattern) {
    return {
        'check-file/filename-naming-convention': ['error', { '**/*.astro': pattern }],
    };
}

/**
 * Opt-in Astro layer for components and pages, including the accessibility
 * rules adapted to Astro templates.
 *
 * It carries no base rules, so spread it after the base or type-aware layer.
 *
 * @author      Ben Carey <bdmc@sinemacula.co.uk>
 * @copyright   2026 Sine Macula Limited
 */
export default [
    ...pluginAstro.configs['flat/recommended'],
    ...pluginAstro.configs['flat/jsx-a11y-recommended'],
    {
        files: ['**/*.astro'],
        plugins: {
            'check-file': checkFile,
        },
        languageOptions: {
            parserOptions: {
                parser: tseslint.parser,
            },
        },
    },
    {
        files: ['**/*.astro'],
        ignores: [PAGES],
        rules: filenames('PASCAL_CASE'),
    },
    {
        // A page's filename is its URL.
        files: [PAGES],
        ignores: UNROUTED,
        rules: filenames(ROUTE),
    },
    {
        // Astro leaves underscore-prefixed files out of routing; these are
        // components kept beside the page that uses them.
        files: UNROUTED,
        rules: filenames(`?(_)${PASCAL_CASE}`),
    },
    {
        // A <script> is part of its component, not a module with a header.
        files: ['**/*.astro/*'],
        plugins: {
            '@sinemacula': plugin,
        },
        rules: {
            '@sinemacula/require-copyright': 'off',
            '@sinemacula/require-file-description': 'off',
        },
    },
];
