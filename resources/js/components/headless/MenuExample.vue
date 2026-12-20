<script setup lang="ts">
import { Menu, MenuButton, MenuItem, MenuItems } from '@headlessui/vue';
import { ref } from 'vue';

const actions = ['Edit', 'Preview', 'Delete'];
const chosen = ref('nothing');
</script>

<template>
    <div class="flex items-center gap-4">
        <Menu as="div" class="relative">
            <MenuButton class="bg-card hover:bg-accent rounded-md border px-4 py-2 text-sm font-medium transition-colors duration-150 focus-visible:ring-ring cursor-pointer focus-visible:ring-2 focus-visible:outline-none">Article actions</MenuButton>
            <MenuItems class="bg-card absolute left-0 z-10 mt-2 w-40 rounded-md border p-1 shadow-lg focus:outline-none">
                <MenuItem v-for="action in actions" :key="action" v-slot="{ active }">
                    <button type="button" class="w-full cursor-pointer rounded-md px-3 py-2 text-left text-sm" :class="{ 'bg-accent text-accent-foreground': active }" @click="chosen = action">{{ action }}</button>
                </MenuItem>
            </MenuItems>
        </Menu>
        <p class="text-muted-foreground text-sm">Chosen: {{ chosen }}</p>
    </div>
</template>
