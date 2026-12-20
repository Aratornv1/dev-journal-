import { mount } from '@vue/test-utils';
import { describe, expect, it } from 'vite-plus/test';
import SwitchExample from '@/components/headless/SwitchExample.vue';

describe('SwitchExample', () => {
    it('toggles and says the state in words', async () => {
        const wrapper = mount(SwitchExample);
        const control = wrapper.find('[role="switch"]');

        expect(control.attributes('aria-checked')).toBe('false');
        await control.trigger('click');

        expect(control.attributes('aria-checked')).toBe('true');
        expect(wrapper.text()).toContain('yes');
    });
});
