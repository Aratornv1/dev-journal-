import { mount } from '@vue/test-utils';
import { describe, expect, it, vi } from 'vite-plus/test';
import ArticleCard from '@/components/ArticleCard.vue';

vi.mock('@inertiajs/vue3', () => ({
    Link: { props: ['href'], template: '<a :href="href"><slot /></a>' },
}));

describe('ArticleCard', () => {
    it('links to the article by its slug and shows the reading time', () => {
        const article = { slug: 'my-article', name: 'My article', description: null, publishedAt: '1 Dec 2026', readingMinutes: 4 };
        const wrapper = mount(ArticleCard, { props: { article } });

        expect(wrapper.find('a').attributes('href')).toBe('/articles/my-article');
        expect(wrapper.text()).toContain('1 Dec 2026 · 4 min read');
    });
});
