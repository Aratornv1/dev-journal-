import { describe, expect, it } from 'vite-plus/test';
import uk from '../../../lang/uk.json';

const sources = import.meta.glob('../{components,pages,layouts,composables,lib}/**/*.{vue,ts}', { query: '?raw', import: 'default', eager: true });

describe('translations', () => {
    it('has a Ukrainian text for every text passed to t()', () => {
        const keys = Object.values(sources).flatMap((source) =>
            [...String(source).matchAll(/\bt\(\s*(?:'((?:[^'\\]|\\.)*)'|"([^"]*)")/g)].map((match) => (match[1] ?? match[2]).replace(/\\'/g, "'")),
        );

        expect(keys.length).toBeGreaterThan(20);
        expect([...new Set(keys)].filter((key) => !(key in uk))).toEqual([]);
    });
});
