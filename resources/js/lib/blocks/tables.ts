import type { Cleanup } from '@/lib/articleBlocks';

const PER_PAGE = 10;

/**
 * Tables with a head can be sorted by a column; longer ones also get a search field and pages.
 */
export const enhanceTables = async (root: HTMLElement): Promise<Cleanup[]> => {
    const tables = [...root.querySelectorAll<HTMLTableElement>('table')].filter((table) => table.tHead && (table.tBodies[0]?.rows.length ?? 0) > 1);

    if (tables.length === 0) {
        return [];
    }

    const { DataTable } = await import('simple-datatables');

    return tables.map((table) => {
        const rows = table.tBodies[0].rows.length;
        const data = new DataTable(table, {
            searchable: rows >= 5,
            paging: rows > PER_PAGE,
            perPage: PER_PAGE,
            perPageSelect: false,
            labels: { placeholder: 'Search the table', searchTitle: 'Search the table', noRows: 'Nothing found', noResults: 'Nothing found', info: '{start}-{end} of {rows} rows' },
        });

        return () => data.destroy();
    });
};
