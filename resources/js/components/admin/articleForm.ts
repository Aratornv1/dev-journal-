export type ArticleFormData = {
    name: string;
    slug: string;
    description: string;
    body: string;
    locale: string;
    status: string;
    published_at: string;
};

export type Option = { code: string; name: string };

export type ArticleRowData = {
    id: number;
    name: string;
    status: string;
    publishedAt: string | null;
    readingMinutes: number;
};
