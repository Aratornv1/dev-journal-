import { describe, expect, it } from 'vite-plus/test';
import { contrastRatio } from '@/lib/contrast';

describe('contrastRatio', () => {
    it('gives 21 : 1 for black on white, in any order', () => {
        expect(contrastRatio('#000000', '#ffffff')).toBe('21.0 : 1');
        expect(contrastRatio('#ffffff', '#000000')).toBe('21.0 : 1');
    });

    it('understands the short form the CSS minifier writes', () => {
        expect(contrastRatio('#000', '#fff')).toBe('21.0 : 1');
    });

    it('returns nothing until the colours are read', () => {
        expect(contrastRatio('', '#ffffff')).toBe('');
    });
});
