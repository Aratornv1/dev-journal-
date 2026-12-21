export type ArticleSummary = {
    slug: string;
    name: string;
    description: string | null;
    publishedAt: string | null;
    readingMinutes: number;
    coverUrl: string | null;
};
