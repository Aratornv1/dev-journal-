import { mount } from '@vue/test-utils';
import { describe, expect, it, vi } from 'vite-plus/test';
import SiteHeader from '@/components/site/SiteHeader.vue';

const page = vi.hoisted(() => ({ props: { auth: { user: null as { is_admin: boolean } | null } } }));

vi.mock('@inertiajs/vue3', () => ({
    usePage: () => page,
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
});
