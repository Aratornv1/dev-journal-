import { describe, expect, it } from 'vite-plus/test';
import { describeChart, parseChart } from '@/lib/chartSpec';

const valid = '{"type": "bar", "title": "T", "labels": ["a", "b"], "datasets": [{"label": "s", "data": [1, 2]}], "options": {"x": 1}}';

describe('parseChart', () => {
    it('keeps only the known fields', () => {
        expect(parseChart(valid)).toEqual({ type: 'bar', title: 'T', labels: ['a', 'b'], datasets: [{ label: 's', data: [1, 2] }] });
    });

    it.each(['not json', '{}', '{"type": "radar", "labels": [], "datasets": []}', '{"type": "bar", "labels": ["a"], "datasets": []}', '{"type": "bar", "labels": ["a"], "datasets": [{"data": ["1"]}]}'])(
        'refuses %s',
        (source) => expect(parseChart(source)).toBeNull(),
    );

    it('describes the data for screen readers', () => {
        expect(describeChart(parseChart(valid)!)).toBe('T. s: a 1, b 2');
    });
});
