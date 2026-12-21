<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { useT } from '@/composables/useT';

const { t } = useT();

const page = usePage();
const links = computed(() => [
    { label: 'Articles', href: '/admin', active: /^\/admin(\?|$|\/articles)/ },
    { label: 'Projects', href: '/admin/projects', active: /^\/admin\/projects/ },
    { label: 'Comments', href: '/admin/comments', active: /^\/admin\/comments/ },
    { label: 'Media', href: '/admin/media', active: /^\/admin\/media/ },
    { label: 'Users', href: '/admin/users', active: /^\/admin\/users/ },
]);
</script>

<template>
    <aside class="bg-card flex gap-2 overflow-x-auto border-b p-4 md:w-62 md:flex-col md:border-r md:border-b-0 md:p-6">
        <p class="mr-2 text-lg font-bold whitespace-nowrap md:mb-2">{{ t('Dev Journal Admin') }}</p>
        <Link
            v-for="link in links"
            :key="link.href"
            :href="link.href"
            class="rounded-lg px-3 py-2"
            :class="link.active.test(page.url) ? 'bg-accent text-accent-foreground font-semibold' : 'text-muted-foreground hover:bg-muted font-medium'"
            :aria-current="link.active.test(page.url) ? 'page' : undefined"
        >
            {{ t(link.label) }}
        </Link>
        <!-- A plain link in a new tab, so the admin page and unsaved text stay where they are -->
        <a href="/" target="_blank" rel="noopener" class="text-muted-foreground hover:bg-muted rounded-lg px-3 py-2 font-medium whitespace-nowrap">{{ t('View site') }}</a>
    </aside>
</template>
