<script setup lang="ts">
import { onMounted, ref, useTemplateRef } from 'vue';
import BookSection from '@/components/design-book/BookSection.vue';
import { contrastRatio } from '@/lib/contrast';

// The values come from the .site-theme block in app.css and are read in the browser
const colors = ['background', 'foreground', 'card', 'primary', 'primary-foreground', 'muted-foreground', 'accent', 'destructive', 'border'];
const pairs = [
    { use: 'Body text on the page', text: 'foreground', surface: 'background' },
    { use: 'Secondary text on the page', text: 'muted-foreground', surface: 'background' },
    { use: 'Primary button', text: 'primary-foreground', surface: 'primary' },
    { use: 'Accent block', text: 'accent-foreground', surface: 'accent' },
    { use: 'Danger button', text: 'destructive', surface: 'card' },
];

const root = useTemplateRef('root');
const values = ref<Record<string, string>>({});

const value = (name: string) => values.value[name] ?? '';

onMounted(() => {
    if (!root.value) {
        return;
    }

    const style = getComputedStyle(root.value);
    const names = [...colors, 'accent-foreground'];
    values.value = Object.fromEntries(names.map((name) => [name, style.getPropertyValue(`--${name}`).trim()]));
});
</script>

<template>
    <BookSection id="colours" title="Colours">
        <div ref="root">
            <ul class="grid grid-cols-2 gap-x-4 gap-y-6 sm:grid-cols-3">
                <li v-for="color in colors" :key="color">
                    <div class="mb-2 h-14 rounded-md border" :style="{ background: `var(--${color})` }"></div>
                    <code class="block text-sm">--{{ color }}</code>
                    <span class="text-muted-foreground text-xs uppercase">{{ value(color) }}</span>
                </li>
            </ul>
            <div class="mt-8 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <caption class="text-muted-foreground mb-2 text-left">Text contrast, WCAG needs at least 4.5 : 1</caption>
                    <tbody>
                        <tr v-for="pair in pairs" :key="pair.use" class="border-t">
                            <th scope="row" class="py-2 pr-4 font-medium">{{ pair.use }}</th>
                            <td class="py-2 pr-4"><span class="inline-block rounded-sm border px-2 py-1" :style="{ color: `var(--${pair.text})`, background: `var(--${pair.surface})` }">Aa</span></td>
                            <td class="py-2 whitespace-nowrap">{{ contrastRatio(value(pair.text), value(pair.surface)) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </BookSection>
</template>
