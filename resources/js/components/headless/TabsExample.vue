<script setup lang="ts">
import { Tab, TabGroup, TabList, TabPanel, TabPanels } from '@headlessui/vue';

const tabs = [
    { name: 'Write', text: 'The editor for the article body.' },
    { name: 'Preview', text: 'How readers will see the article.' },
    { name: 'Settings', text: 'Status, date and language.' },
];
</script>

<template>
    <TabGroup>
        <TabList class="flex gap-2 border-b">
            <Tab v-for="tab in tabs" :key="tab.name" v-slot="{ selected }" as="template">
                <button type="button" class="border-b-2 px-4 py-2 text-sm font-medium transition-colors duration-150 focus-visible:ring-ring cursor-pointer focus-visible:ring-2 focus-visible:outline-none" :class="selected ? 'border-primary text-primary font-semibold' : 'text-muted-foreground border-transparent'">{{ tab.name }}</button>
            </Tab>
        </TabList>
        <TabPanels class="pt-4 text-sm">
            <TabPanel v-for="tab in tabs" :key="tab.name">{{ tab.text }}</TabPanel>
        </TabPanels>
    </TabGroup>
</template>
