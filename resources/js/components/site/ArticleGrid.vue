<script setup lang="ts">
import ArticleCard from '@/components/ArticleCard.vue';
import type { ArticleSummary } from '@/types/article';
import { useT } from '@/composables/useT';

const { t } = useT();

defineProps<{ articles: ArticleSummary[] }>();
</script>

<template>
    <p v-if="articles.length === 0" class="text-muted-foreground">{{ t('No articles yet.') }}</p>
    <div v-else class="grid gap-6 md:grid-cols-3">
        <ArticleCard v-for="article in articles" :key="article.slug" :article="article" />
    </div>
</template>
