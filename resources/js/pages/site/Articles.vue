<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import Pagination from '@/components/Pagination.vue';
import ArticleGrid from '@/components/site/ArticleGrid.vue';
import SiteLayout from '@/layouts/dj/SiteLayout.vue';
import type { ArticleSummary } from '@/types/article';
import { useT } from '@/composables/useT';

const { t } = useT();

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
    <Head :title="t('Articles')" />
    <SiteLayout>
        <h1 class="mb-8 text-3xl font-bold md:text-4xl">{{ t('Articles') }}</h1>
        <ArticleGrid :articles="articles.data" />
        <Pagination
            :current-page="articles.current_page"
            :last-page="articles.last_page"
            :previous-url="articles.prev_page_url"
            :next-url="articles.next_page_url"
        />
    </SiteLayout>
</template>
