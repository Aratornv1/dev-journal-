<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import ArticleGrid from '@/components/site/ArticleGrid.vue';
import ArticlePagination from '@/components/site/ArticlePagination.vue';
import SiteLayout from '@/layouts/dj/SiteLayout.vue';
import type { ArticleSummary } from '@/types/article';

defineProps<{
    articles: {
        data: ArticleSummary[];
        current_page: number;
        last_page: number;
        prev_page_url: string | null;
        next_page_url: string | null;
    };
}>();
</script>

<template>
    <Head title="Articles" />
    <SiteLayout>
        <h1 class="mb-8 text-3xl font-bold md:text-4xl">Articles</h1>
        <ArticleGrid :articles="articles.data" />
        <ArticlePagination
            :current-page="articles.current_page"
            :last-page="articles.last_page"
            :previous-url="articles.prev_page_url"
            :next-url="articles.next_page_url"
        />
    </SiteLayout>
</template>
