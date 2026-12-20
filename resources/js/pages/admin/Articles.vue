<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import type { ArticleRowData } from '@/components/admin/articleForm';
import ArticleRow from '@/components/admin/ArticleRow.vue';
import StatusFilter from '@/components/admin/StatusFilter.vue';
import { Button } from '@/components/ui/button';
import AdminLayout from '@/layouts/dj/AdminLayout.vue';

defineProps<{
    filter: string;
    articles: {
        data: ArticleRowData[];
        current_page: number;
        last_page: number;
        prev_page_url: string | null;
        next_page_url: string | null;
    };
}>();
</script>

<template>
    <Head title="Admin - Articles" />
    <AdminLayout title="Articles">
        <template #actions>
            <Button as-child><Link href="/admin/articles/create">New article</Link></Button>
        </template>
        <StatusFilter :current="filter" />
        <p v-if="articles.data.length === 0" class="text-muted-foreground">No articles here yet.</p>
        <ul v-else class="flex flex-col gap-3 md:gap-0 md:overflow-hidden md:rounded-xl md:border">
            <ArticleRow v-for="article in articles.data" :key="article.id" :article="article" />
        </ul>
        <nav v-if="articles.last_page > 1" class="mt-6 flex items-center justify-center gap-3" aria-label="Pagination">
            <Button v-if="articles.prev_page_url" as-child variant="outline"><Link :href="articles.prev_page_url">Previous</Link></Button>
            <span class="text-muted-foreground text-sm">Page {{ articles.current_page }} of {{ articles.last_page }}</span>
            <Button v-if="articles.next_page_url" as-child variant="outline"><Link :href="articles.next_page_url">Next</Link></Button>
        </nav>
    </AdminLayout>
</template>
