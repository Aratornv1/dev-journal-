import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

// The English text is the key, so a missing translation still reads well
export const useT = () => {
    const page = usePage();

    const t = (key: string, values: Record<string, string | number> = {}) => {
        const text = page.props?.translations?.[key] ?? key;

        return text.replace(/:(\w+)/g, (mark: string, name: string) => (name in values ? String(values[name]) : mark));
    };

    return { t, locale: computed(() => page.props?.locale ?? 'en') };
};
