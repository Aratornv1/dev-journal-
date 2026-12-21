<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import SiteLayout from '@/layouts/dj/SiteLayout.vue';
import type { ArticleSummary } from '@/types/article';

defineProps<{ article: ArticleSummary & { body: string; locale: string } }>();
</script>

<template>
    <Head :title="article.name" />
    <SiteLayout>
        <article class="mx-auto flex max-w-3xl flex-col gap-5" :lang="article.locale">
            <Link href="/articles" class="text-primary text-sm font-medium" lang="en">← All articles</Link>
            <p class="text-muted-foreground text-sm font-medium" lang="en">{{ article.publishedAt }} · {{ article.readingMinutes }} min read</p>
            <h1 class="text-3xl font-bold md:text-5xl">{{ article.name }}</h1>
            <p v-if="article.description" class="text-muted-foreground text-lg">{{ article.description }}</p>
            <!-- Plain text with its line breaks: nothing from the article is read as HTML -->
            <div class="text-lg leading-relaxed break-words whitespace-pre-line">{{ article.body }}</div>
        </article>
    </SiteLayout>
</template>
