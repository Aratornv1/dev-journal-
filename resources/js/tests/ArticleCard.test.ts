import { mount } from '@vue/test-utils';
import { describe, expect, it, vi } from 'vite-plus/test';
import ArticleCard from '@/components/ArticleCard.vue';

vi.mock('@inertiajs/vue3', () => ({
    Link: { props: ['href'], template: '<a :href="href"><slot /></a>' },
    usePage: () => ({ props: {} }),
}));

describe('ArticleCard', () => {
    it('links to the article by its slug and shows the reading time', () => {
        const article = { slug: 'my-article', name: 'My article', description: null, publishedAt: '1 Dec 2026', readingMinutes: 4, coverUrl: null };
        const wrapper = mount(ArticleCard, { props: { article } });

        expect(wrapper.find('a').attributes('href')).toBe('/articles/my-article');
        expect(wrapper.text()).toContain('1 Dec 2026 · 4 min read');
        expect(wrapper.find('img').exists()).toBe(false);
    });

    it('shows the cover when the article has one', () => {
        const article = { slug: 'a', name: 'A', description: null, publishedAt: '1 Dec 2026', readingMinutes: 1, coverUrl: '/uploads/1/thumb.jpg' };

        expect(mount(ArticleCard, { props: { article } }).find('img').attributes('src')).toBe('/uploads/1/thumb.jpg');
    });
});
