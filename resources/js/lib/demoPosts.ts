// Placeholder content for the static preview; real articles will come from the database
export type Post = { title: string; excerpt: string; meta: string };

export const posts: Post[] = [
    { title: 'How nginx talks to PHP-FPM', excerpt: 'What happens between the browser and Laravel, step by step.', meta: '12 Dec 2026 · 6 min read' },
    { title: 'Docker Compose for Laravel', excerpt: 'Four services, one command, and the mistakes I made.', meta: '8 Dec 2026 · 8 min read' },
    { title: 'PHPStan level 10', excerpt: 'Why strict types pay off even in a small project.', meta: '2 Dec 2026 · 4 min read' },
    { title: 'Git flow with three branches', excerpt: 'dev, stage and main, protected by GitHub rules.', meta: '27 Nov 2026 · 5 min read' },
    { title: 'Soft delete in Eloquent', excerpt: 'Removing an article without losing it.', meta: '20 Nov 2026 · 3 min read' },
    { title: 'Vue or React for a blog?', excerpt: 'Comparing templates, JSX and the learning curve.', meta: '14 Nov 2026 · 7 min read' },
];
