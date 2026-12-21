<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import Pagination from '@/components/Pagination.vue';
import type { ArticleRowData } from '@/components/admin/articleForm';
import ArticleRow from '@/components/admin/ArticleRow.vue';
import StatusFilter from '@/components/admin/StatusFilter.vue';
import { Button } from '@/components/ui/button';
import AdminLayout from '@/layouts/dj/AdminLayout.vue';
import { useT } from '@/composables/useT';

const { t } = useT();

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
    <Head :title="t('Admin') + ' - ' + t('Articles')" />
    <AdminLayout :title="t('Articles')">
        <template #actions>
            <Button as-child><Link href="/admin/articles/create">{{ t('New article') }}</Link></Button>
        </template>
        <StatusFilter :current="filter" />
        <p v-if="articles.data.length === 0" class="text-muted-foreground">{{ t('No articles here yet.') }}</p>
        <ul v-else class="flex flex-col gap-3 md:gap-0 md:overflow-hidden md:rounded-xl md:border">
            <ArticleRow v-for="article in articles.data" :key="article.id" :article="article" />
        </ul>
        <Pagination
            :current-page="articles.current_page"
            :last-page="articles.last_page"
            :previous-url="articles.prev_page_url"
            :next-url="articles.next_page_url"
        />
    </AdminLayout>
</template>
