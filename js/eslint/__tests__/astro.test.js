/**
 * Tests for the Astro layer's filenames, component scripts and template
 * accessibility.
 *
 * @author      Ben Carey <bdmc@sinemacula.co.uk>
 * @copyright   2026 Sine Macula Limited
 */

import { ESLint, Linter } from 'eslint';
import { describe, expect, it } from 'vitest';
import config from '../astro.js';
import base from '../index.js';
import typeChecked from '../type-checked.js';

const linter = new Linter({ configType: 'flat' });

const COMPONENT = [
    '---',
    'const { label } = Astro.props;',
    '---',
    '',
    '<button type="button">{label}</button>',
    '',
].join('\n');

/** The distinct rules that reported on the source linted as the given filename. */
function report(filename, source = COMPONENT) {
    return [...new Set(linter.verify(source, config, filename).map(message => message.ruleId))];
}

describe('component filenames', () => {
    it('accepts PascalCase, including consecutive capitals', () => {
        for (const filename of [
            'src/components/UserCard.astro',
            'src/components/UIButton.astro',
            'src/layouts/BaseLayout.astro',
        ]) {
            expect(report(filename)).toEqual([]);
        }
    });

    it('rejects every other casing', () => {
        for (const filename of ['src/components/user-card.astro', 'src/layouts/baseLayout.astro']) {
            expect(report(filename)).toContain('check-file/filename-naming-convention');
        }
    });
});

describe('page filenames', () => {
    it('accepts kebab-case and dynamic route segments', () => {
        for (const filename of [
            'src/pages/index.astro',
            'src/pages/404.astro',
            'src/pages/about-us.astro',
            'src/pages/[code].astro',
            'src/pages/[productId].astro',
            'src/pages/blog/[...slug].astro',
            'src/pages/docs/[lang]-[version].astro',
        ]) {
            expect(report(filename)).toEqual([]);
        }
    });

    it('rejects PascalCase and malformed segments', () => {
        for (const filename of [
            'src/pages/AboutUs.astro',
            'src/pages/about_us.astro',
            'src/pages/[code.astro',
            'src/pages/about.us.astro',
        ]) {
            expect(report(filename)).toContain('check-file/filename-naming-convention');
        }
    });

    it('treats underscore-prefixed files and directories as components', () => {
        for (const filename of ['src/pages/_ProductGrid.astro', 'src/pages/shop/_components/ProductGrid.astro']) {
            expect(report(filename)).toEqual([]);
        }

        for (const filename of ['src/pages/_product-grid.astro', 'src/pages/_components/product-grid.astro']) {
            expect(report(filename)).toContain('check-file/filename-naming-convention');
        }
    });
});

describe('component scripts', () => {
    const SCRIPTED = '<p>Ready</p>\n<script>\n    const ready = true;\n    if (ready) console.log(ready);\n</script>\n';

    it('apply the house rules, except the file header, under either layer', async () => {
        for (const layer of [base, typeChecked]) {
            const eslint = new ESLint({ overrideConfigFile: true, overrideConfig: [...layer, ...config] });
            const [result] = await eslint.lintText(SCRIPTED, { filePath: 'src/components/Status.astro' });

            expect(result.messages.map(message => message.ruleId)).toEqual(['curly']);
        }
    });

    it('lint beside pages without reaching the filename rules', async () => {
        const eslint = new ESLint({ overrideConfigFile: true, overrideConfig: [...base, ...config] });
        const [result] = await eslint.lintText(SCRIPTED, { filePath: 'src/pages/_components/ProductGrid.astro' });

        expect(result.messages.map(message => message.ruleId)).toEqual(['curly']);
    });
});

describe('template accessibility', () => {
    it('reports an image without a text alternative', () => {
        expect(report('src/components/Logo.astro', '<img src="/logo.svg" />\n')).toContain('astro/jsx-a11y/alt-text');
    });
});
