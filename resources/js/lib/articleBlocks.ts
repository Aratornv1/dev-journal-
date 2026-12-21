import { enhanceDiagrams } from '@/lib/blocks/diagrams';
import { enhanceCharts } from '@/lib/blocks/charts';
import { enhanceTables } from '@/lib/blocks/tables';

export type Cleanup = () => void;

/**
 * Makes the blocks of an article interactive: charts, diagrams and tables. Each library is loaded
 * only when an article has such a block. Returns a function that frees everything.
 */
export const enhanceArticle = async (root: HTMLElement): Promise<Cleanup> => {
    const cleanups = [...(await enhanceTables(root)), ...(await enhanceCharts(root)), ...(await enhanceDiagrams(root))];

    return () => cleanups.forEach((cleanup) => cleanup());
};
