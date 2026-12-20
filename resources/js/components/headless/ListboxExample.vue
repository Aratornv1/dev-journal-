<script setup lang="ts">
import { Listbox, ListboxButton, ListboxLabel, ListboxOption, ListboxOptions } from '@headlessui/vue';
import { ref } from 'vue';

const statuses = ['Draft', 'Published', 'Archived'];
const status = ref('Draft');
</script>

<template>
    <Listbox v-model="status" as="div" class="relative w-52">
        <ListboxLabel class="mb-2 block text-sm font-medium">Status</ListboxLabel>
        <ListboxButton class="bg-card hover:bg-accent w-full rounded-md border px-4 py-2 text-left text-sm transition-colors duration-150 focus-visible:ring-ring cursor-pointer focus-visible:ring-2 focus-visible:outline-none">{{ status }}</ListboxButton>
        <ListboxOptions class="bg-card absolute z-10 mt-2 w-full rounded-md border p-1 shadow-lg focus:outline-none">
            <ListboxOption v-for="option in statuses" :key="option" v-slot="{ active, selected }" :value="option" as="template">
                <li class="flex cursor-pointer justify-between rounded-md px-3 py-2 text-sm" :class="{ 'bg-accent text-accent-foreground': active }">
                    <span :class="{ 'font-semibold': selected }">{{ option }}</span>
                    <span v-if="selected" aria-hidden="true">✓</span>
                </li>
            </ListboxOption>
        </ListboxOptions>
    </Listbox>
</template>
