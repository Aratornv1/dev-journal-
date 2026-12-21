<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import type { ArticleSummary } from '@/types/article';

defineProps<{ article: ArticleSummary }>();
</script>

<template>
    <Link :href="`/articles/${article.slug}`" class="bg-card flex flex-col gap-3 rounded-xl border p-5 transition hover:shadow-md">
        <p class="text-muted-foreground text-xs font-medium">{{ article.publishedAt }} · {{ article.readingMinutes }} min read</p>
        <h3 class="text-xl font-semibold">{{ article.name }}</h3>
        <p v-if="article.description" class="text-muted-foreground text-sm">{{ article.description }}</p>
    </Link>
</template>
