export type ArticleFormData = {
    name: string;
    slug: string;
    description: string;
    body: string;
    locale: string;
    status: string;
    published_at: string;
    cover: File | null;
    remove_cover: boolean;
    cover_width: number;
};

export type Option = { code: string; name: string };

export type ArticleRowData = {
    id: number;
    name: string;
    status: string;
    publishedAt: string | null;
    readingMinutes: number;
    coverUrl: string | null;
};
