import { mount } from '@vue/test-utils';
import { describe, expect, it, vi } from 'vite-plus/test';
import SiteHeader from '@/components/site/SiteHeader.vue';

const page = vi.hoisted(() => ({ props: { auth: { user: null as { is_admin: boolean } | null }, locale: 'en', translations: {} as Record<string, string> } }));
const router = vi.hoisted(() => ({ post: vi.fn() }));

vi.mock('@inertiajs/vue3', () => ({
    usePage: () => page,
    router,
    Link: { props: ['href'], template: '<a :href="href"><slot /></a>' },
}));

const mountHeader = (user: { is_admin: boolean } | null) => {
    page.props.auth.user = user;

    return mount(SiteHeader);
};

describe('SiteHeader', () => {
    it('shows the admin link only to admins', () => {
        expect(mountHeader(null).find('a[href="/admin"]').exists()).toBe(false);
        expect(mountHeader({ is_admin: false }).find('a[href="/admin"]').exists()).toBe(false);
        expect(mountHeader({ is_admin: true }).find('a[href="/admin"]').exists()).toBe(true);
    });

    it('opens and closes the menu on small screens', async () => {
        const toggle = mountHeader(null).find('button[aria-label="Toggle menu"]');

        expect(toggle.attributes('aria-expanded')).toBe('false');
        await toggle.trigger('click');
        expect(toggle.attributes('aria-expanded')).toBe('true');
        await toggle.trigger('click');
        expect(toggle.attributes('aria-expanded')).toBe('false');
    });

    it('switches the language and shows the texts of the chosen one', async () => {
        page.props.translations = { Home: 'Головна' };
        const header = mountHeader(null);

        expect(header.find('nav').text()).toContain('Головна');
        await header.find('button[lang="uk"]').trigger('click');
        expect(router.post).toHaveBeenCalledWith('/locale/uk', {}, expect.objectContaining({ preserveScroll: true }));
        router.post.mock.calls[0][2].onSuccess();
        expect(document.documentElement.lang).toBe('uk');
        page.props.translations = {};
    });
});
