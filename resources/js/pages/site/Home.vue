<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import ArticleGrid from '@/components/site/ArticleGrid.vue';
import HeroSection from '@/components/site/HeroSection.vue';
import SiteLayout from '@/layouts/dj/SiteLayout.vue';
import type { ArticleSummary } from '@/types/article';
import { useT } from '@/composables/useT';

const { t } = useT();

defineProps<{ articles: ArticleSummary[] }>();
</script>

<template>
    <Head :title="t('Home')" />
    <SiteLayout>
        <HeroSection />
        <h2 class="mb-6 text-2xl font-semibold">{{ t('Latest articles') }}</h2>
        <ArticleGrid :articles="articles" />
    </SiteLayout>
</template>
