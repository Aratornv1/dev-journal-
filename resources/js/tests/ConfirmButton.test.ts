import { mount } from '@vue/test-utils';
import { describe, expect, it } from 'vite-plus/test';
import ConfirmButton from '@/components/admin/ConfirmButton.vue';

describe('ConfirmButton', () => {
    it('confirms only on the second click', async () => {
        const wrapper = mount(ConfirmButton);

        await wrapper.trigger('click');
        expect(wrapper.text()).toBe('Delete for good');
        expect(wrapper.emitted('confirm')).toBeUndefined();

        await wrapper.trigger('click');
        expect(wrapper.emitted('confirm')).toHaveLength(1);
        expect(wrapper.text()).toBe('Delete');
    });
});
