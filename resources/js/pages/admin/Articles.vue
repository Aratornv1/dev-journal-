<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import ArticleRow from '@/components/admin/ArticleRow.vue';
import StatusFilter from '@/components/admin/StatusFilter.vue';
import { Button } from '@/components/ui/button';
import AdminLayout from '@/layouts/dj/AdminLayout.vue';

const filter = ref('All');
const rows = [
    { title: 'How nginx talks to PHP-FPM', status: 'Published', date: '12 Dec 2026', reading: '6 min' },
    { title: 'Docker Compose for Laravel', status: 'Published', date: '8 Dec 2026', reading: '8 min' },
    { title: 'Vue or React for a blog?', status: 'Draft', date: '—', reading: '7 min' },
    { title: 'Git flow with three branches', status: 'Archived', date: '27 Nov 2026', reading: '5 min' },
    { title: 'Soft delete in Eloquent', status: 'Deleted', date: '20 Nov 2026', reading: '3 min' },
];
const visible = computed(() => rows.filter((row) => filter.value === 'All' || row.status === filter.value));
</script>

<template>
    <Head title="Admin - Articles" />
    <AdminLayout title="Articles">
        <template #actions>
            <Button as-child><Link href="/admin/articles/edit">New article</Link></Button>
        </template>
        <StatusFilter v-model="filter" />
        <ul class="flex flex-col gap-3 md:gap-0 md:overflow-hidden md:rounded-xl md:border">
            <ArticleRow v-for="row in visible" :key="row.title" v-bind="row" />
        </ul>
    </AdminLayout>
</template>
