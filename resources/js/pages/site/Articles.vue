<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import ArticleGrid from '@/components/site/ArticleGrid.vue';
import ArticlePagination from '@/components/site/ArticlePagination.vue';
import SiteLayout from '@/layouts/dj/SiteLayout.vue';
import { posts } from '@/lib/demoPosts';
</script>

<template>
    <Head title="Articles" />
    <SiteLayout>
        <h1 class="mb-8 text-3xl font-bold md:text-4xl">Articles</h1>
        <ArticleGrid :posts="posts" />
        <ArticlePagination />
    </SiteLayout>
</template>
