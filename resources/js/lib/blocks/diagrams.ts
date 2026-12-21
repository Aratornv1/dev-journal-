import { useT } from '@/composables/useT';
import type { Cleanup } from '@/lib/articleBlocks';
import { replaceWithFigure, showProblem } from '@/lib/blocks/figure';

let drawn = 0;

const button = (label: string, text: string, run: () => void): HTMLButtonElement => {
    const element = document.createElement('button');
    element.type = 'button';
    element.textContent = text;
    element.setAttribute('aria-label', label);
    element.title = label;
    element.addEventListener('click', run);

    return element;
};

export const enhanceDiagrams = async (root: HTMLElement): Promise<Cleanup[]> => {
    const { t } = useT();
    const blocks = [...root.querySelectorAll<HTMLElement>('pre > code.language-mermaid')];

    if (blocks.length === 0) {
        return [];
    }

    const [{ default: mermaid }, { default: Panzoom }] = await Promise.all([import('mermaid'), import('@panzoom/panzoom')]);

    mermaid.initialize({
        startOnLoad: false,
        // "strict" removes scripts and click handlers from diagrams
        securityLevel: 'strict',
        theme: 'base',
        themeVariables: {
            fontFamily: "'Instrument Sans', sans-serif",
            primaryColor: '#e3eee9',
            primaryBorderColor: '#2f5d50',
            primaryTextColor: '#1c1b19',
            secondaryColor: '#f6ecd4',
            tertiaryColor: '#faf9f6',
            lineColor: '#6b675f',
        },
    });

    const cleanups: Cleanup[] = [];

    for (const code of blocks) {
        const source = code.textContent ?? '';
        const figure = replaceWithFigure(code);

        if (!(await mermaid.parse(source, { suppressErrors: true }))) {
            showProblem(figure, 'This diagram block is not valid.');
            continue;
        }

        drawn += 1;
        const { svg } = await mermaid.render(`diagram-${drawn}`, source);
        const view = document.createElement('div');
        view.className = 'diagram-view';
        view.innerHTML = svg;

        const drawing = view.querySelector('svg');

        if (!drawing) {
            showProblem(figure, 'This diagram block is not valid.');
            continue;
        }

        // Panzoom works only on elements that are already on the page
        const tools = document.createElement('div');
        tools.className = 'diagram-tools';
        figure.append(tools, view);

        // The page still scrolls over the diagram: it moves only after zooming, and zooms with Ctrl + wheel
        const zoom = Panzoom(drawing, { maxScale: 6, minScale: 0.5, panOnlyWhenZoomed: true, touchAction: 'pan-y' });
        const wheel = (event: WheelEvent) => {
            if (event.ctrlKey) {
                event.preventDefault();
                zoom.zoomWithWheel(event);
            }
        };
        view.addEventListener('wheel', wheel, { passive: false });

        tools.append(
            button(t('Zoom in'), '+', () => zoom.zoomIn()),
            button(t('Zoom out'), '−', () => zoom.zoomOut()),
            button(t('Reset the view'), t('Reset'), () => zoom.reset()),
            button(t('Full screen'), t('Full screen'), () => {
                void (document.fullscreenElement ? document.exitFullscreen() : figure.requestFullscreen());
            }),
        );

        cleanups.push(() => {
            view.removeEventListener('wheel', wheel);
            zoom.destroy();
        });
    }

    return cleanups;
};
