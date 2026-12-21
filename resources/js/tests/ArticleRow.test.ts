import { mount } from '@vue/test-utils';
import { beforeEach, describe, expect, it, vi } from 'vite-plus/test';
import ArticleRow from '@/components/admin/ArticleRow.vue';

const router = vi.hoisted(() => ({ delete: vi.fn(), patch: vi.fn() }));

vi.mock('@inertiajs/vue3', () => ({
    router,
    usePage: () => ({ props: {} }),
    Link: { props: ['href'], template: '<a :href="href"><slot /></a>' },
}));

const article = { id: 7, name: 'My article', status: 'draft', publishedAt: null, readingMinutes: 3, coverUrl: null };
const mountRow = (status: string) => mount(ArticleRow, { props: { article: { ...article, status } } });
const button = (wrapper: ReturnType<typeof mountRow>, text: string) => wrapper.findAll('button').find((item) => item.text() === text);

describe('ArticleRow', () => {
    beforeEach(() => vi.clearAllMocks());

    it('shows the article with a dash when it is not published', () => {
        const wrapper = mountRow('draft');

        expect(wrapper.text()).toContain('My article');
        expect(wrapper.text()).toContain('—');
        expect(wrapper.text()).toContain('3 min');
        expect(wrapper.find('a').attributes('href')).toBe('/admin/articles/7/edit');
    });

    it('deletes the article', async () => {
        await button(mountRow('draft'), 'Delete')?.trigger('click');

        expect(router.delete).toHaveBeenCalledWith('/admin/articles/7', { preserveScroll: true });
    });

    it('offers only restore for a deleted article', async () => {
        const wrapper = mountRow('deleted');

        expect(button(wrapper, 'Delete')).toBeUndefined();
        await button(wrapper, 'Restore')?.trigger('click');

        expect(router.patch).toHaveBeenCalledWith('/admin/articles/7/restore', {}, { preserveScroll: true });
    });
});
