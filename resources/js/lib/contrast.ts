// WCAG 2 contrast ratio of two #rrggbb colours, for example "7.5 : 1"
const luminance = (hex: string): number => {
    const [r, g, b] = [1, 3, 5].map((start) => {
        const channel = parseInt(hex.slice(start, start + 2), 16) / 255;

        return channel <= 0.03928 ? channel / 12.92 : ((channel + 0.055) / 1.055) ** 2.4;
    });

    return 0.2126 * r + 0.7152 * g + 0.0722 * b;
};

// The CSS minifier may shorten #ffffff to #fff
const expand = (hex: string): string => (hex.length === 4 ? `#${[...hex.slice(1)].map((digit) => digit + digit).join('')}` : hex);

export const contrastRatio = (first: string, second: string): string => {
    const [a, b] = [expand(first), expand(second)];

    if (a.length !== 7 || b.length !== 7) {
        return '';
    }

    const [light, dark] = [luminance(a), luminance(b)].sort((x, y) => y - x);

    return `${((light + 0.05) / (dark + 0.05)).toFixed(1)} : 1`;
};
