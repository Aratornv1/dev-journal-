<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import BookSection from '@/components/design-book/BookSection.vue';
import ButtonSection from '@/components/design-book/ButtonSection.vue';
import ColorSection from '@/components/design-book/ColorSection.vue';
import FieldSection from '@/components/design-book/FieldSection.vue';
import TypographySection from '@/components/design-book/TypographySection.vue';
import DialogExample from '@/components/headless/DialogExample.vue';
import ListboxExample from '@/components/headless/ListboxExample.vue';
import MenuExample from '@/components/headless/MenuExample.vue';
import SwitchExample from '@/components/headless/SwitchExample.vue';
import TabsExample from '@/components/headless/TabsExample.vue';
import SiteLayout from '@/layouts/dj/SiteLayout.vue';

const sections = [
    { id: 'colours', label: 'Colours' },
    { id: 'typography', label: 'Typography' },
    { id: 'buttons', label: 'Buttons' },
    { id: 'fields', label: 'Fields' },
    { id: 'components', label: 'Components' },
];

const components = [
    { name: 'Dialog', keys: 'Enter opens, Escape closes', demo: DialogExample },
    { name: 'Menu', keys: 'Enter opens, arrows move, Enter chooses', demo: MenuExample },
    { name: 'Listbox', keys: 'Enter opens, arrows move, Enter selects', demo: ListboxExample },
    { name: 'Switch', keys: 'Space toggles', demo: SwitchExample },
    { name: 'Tabs', keys: 'Left and right arrows change the tab', demo: TabsExample },
];
</script>

<template>
    <Head title="Design book" />
    <SiteLayout>
        <header class="mb-10 max-w-prose">
            <h1 class="text-3xl font-bold md:text-5xl">Design book</h1>
            <p class="text-muted-foreground mt-3 text-lg">Every colour, type style and control of Dev Journal in one place. Light theme only; the content in the examples is sample content.</p>
        </header>
        <div class="gap-12 lg:grid lg:grid-cols-[11rem_minmax(0,1fr)]">
            <nav aria-label="Sections" class="mb-8 lg:mb-0">
                <ul class="flex flex-wrap gap-x-4 gap-y-1 lg:sticky lg:top-6 lg:flex-col">
                    <li v-for="section in sections" :key="section.id">
                        <a :href="`#${section.id}`" class="text-muted-foreground hover:text-foreground focus-visible:ring-ring rounded-sm py-1 font-medium transition-colors duration-150 focus-visible:ring-2 focus-visible:outline-none">{{ section.label }}</a>
                    </li>
                </ul>
            </nav>
            <div data-sample="true">
                <ColorSection />
                <TypographySection />
                <ButtonSection />
                <FieldSection />
                <BookSection id="components" title="Components (Headless UI)">
                    <ul>
                        <li v-for="item in components" :key="item.name" class="grid gap-3 border-t py-6 first:border-t-0 first:pt-0 md:grid-cols-[14rem_minmax(0,1fr)] md:gap-8">
                            <div>
                                <h3 class="font-semibold">{{ item.name }}</h3>
                                <p class="text-muted-foreground text-sm">{{ item.keys }}</p>
                            </div>
                            <div><component :is="item.demo" /></div>
                        </li>
                    </ul>
                </BookSection>
            </div>
        </div>
    </SiteLayout>
</template>
