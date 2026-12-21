import { enhanceTables } from '@/lib/blocks/tables';

export type Cleanup = () => void;

/**
 * Makes the blocks of an article interactive. Each library is loaded only when an article
 * has such a block. Returns a function that frees everything.
 */
export const enhanceArticle = async (root: HTMLElement): Promise<Cleanup> => {
    const cleanups = [...(await enhanceTables(root))];

    return () => cleanups.forEach((cleanup) => cleanup());
};
