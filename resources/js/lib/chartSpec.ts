// The data of a ```chart block. Only these fields are passed to the chart library.
export type ChartSpec = {
    type: 'bar' | 'line' | 'pie' | 'doughnut';
    title: string;
    labels: string[];
    datasets: { label: string; data: number[] }[];
};

const TYPES = ['bar', 'line', 'pie', 'doughnut'];

const isRecord = (value: unknown): value is Record<string, unknown> => typeof value === 'object' && value !== null;

export const parseChart = (source: string): ChartSpec | null => {
    let raw: unknown;

    try {
        raw = JSON.parse(source);
    } catch {
        return null;
    }

    if (!isRecord(raw) || !TYPES.includes(String(raw.type)) || !Array.isArray(raw.labels) || !Array.isArray(raw.datasets)) {
        return null;
    }

    const datasets: ChartSpec['datasets'] = [];

    for (const set of raw.datasets) {
        if (!isRecord(set) || !Array.isArray(set.data) || !set.data.every((item) => typeof item === 'number')) {
            return null;
        }

        datasets.push({ label: String(set.label ?? ''), data: set.data as number[] });
    }

    if (datasets.length === 0) {
        return null;
    }

    return { type: raw.type as ChartSpec['type'], title: String(raw.title ?? ''), labels: raw.labels.map(String), datasets };
};

// Text for screen readers, which cannot see the drawing
export const describeChart = (spec: ChartSpec): string =>
    [spec.title || `${spec.type} chart`, ...spec.datasets.map((set) => `${set.label}: ${spec.labels.map((label, i) => `${label} ${set.data[i] ?? '-'}`).join(', ')}`)].join('. ');
