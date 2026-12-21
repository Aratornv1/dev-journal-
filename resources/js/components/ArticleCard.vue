<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import type { ArticleSummary } from '@/types/article';
import { useT } from '@/composables/useT';

const { t } = useT();

defineProps<{ article: ArticleSummary }>();
</script>

<template>
    <Link :href="`/articles/${article.slug}`" class="bg-card flex flex-col gap-3 rounded-xl border p-5 transition hover:shadow-md">
        <!-- The title follows, so the picture adds no information for screen readers -->
        <img v-if="article.coverUrl" :src="article.coverUrl" alt="" width="600" height="338" loading="lazy" class="aspect-video w-full rounded-lg object-cover" />
        <p class="text-muted-foreground text-xs font-medium">{{ article.publishedAt }} · {{ t(':count min read', { count: article.readingMinutes }) }}</p>
        <h3 class="text-xl font-semibold">{{ article.name }}</h3>
        <p v-if="article.description" class="text-muted-foreground text-sm">{{ article.description }}</p>
    </Link>
</template>
