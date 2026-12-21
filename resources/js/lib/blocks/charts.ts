import type { Cleanup } from '@/lib/articleBlocks';
import { replaceWithFigure, showProblem } from '@/lib/blocks/figure';
import { describeChart, parseChart } from '@/lib/chartSpec';

// Colours of the design, readable next to each other on the light background
const COLORS = ['#2f5d50', '#c2703d', '#4a6fa5', '#8a6212', '#7a4e7e', '#6b675f'];

export const enhanceCharts = async (root: HTMLElement): Promise<Cleanup[]> => {
    const blocks = [...root.querySelectorAll<HTMLElement>('pre > code.language-chart')];

    if (blocks.length === 0) {
        return [];
    }

    const { default: Chart } = await import('chart.js/auto');
    const still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const cleanups: Cleanup[] = [];

    for (const code of blocks) {
        const spec = parseChart(code.textContent ?? '');
        const figure = replaceWithFigure(code);

        if (!spec) {
            showProblem(figure, 'This chart block is not valid.');
            continue;
        }

        const canvas = document.createElement('canvas');
        canvas.setAttribute('role', 'img');
        canvas.setAttribute('aria-label', describeChart(spec));
        figure.append(canvas);

        const round = spec.type === 'pie' || spec.type === 'doughnut';
        const chart = new Chart(canvas, {
            type: spec.type,
            data: {
                labels: spec.labels,
                datasets: spec.datasets.map((set, i) => ({
                    ...set,
                    backgroundColor: round ? COLORS : COLORS[i % COLORS.length],
                    borderColor: round ? '#ffffff' : COLORS[i % COLORS.length],
                })),
            },
            options: {
                animation: still ? false : undefined,
                aspectRatio: round ? 2 : 1.8,
                plugins: {
                    title: { display: spec.title !== '', text: spec.title },
                    legend: { display: round || spec.datasets.length > 1 },
                },
            },
        });
        cleanups.push(() => chart.destroy());
    }

    return cleanups;
};
