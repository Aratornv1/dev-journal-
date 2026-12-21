<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import ArticleBody from '@/components/ArticleBody.vue';
import ArticleComments from '@/components/site/ArticleComments.vue';
import type { PublicComment } from '@/components/site/ArticleComments.vue';
import SiteLayout from '@/layouts/dj/SiteLayout.vue';
import type { ArticleSummary } from '@/types/article';
import { useT } from '@/composables/useT';

const { t, locale } = useT();

defineProps<{ article: ArticleSummary & { html: string; locale: string; coverWidth: number; translation: { slug: string; locale: string } | null }; comments: PublicComment[] }>();
</script>

<template>
    <Head :title="article.name" />
    <SiteLayout>
        <article class="mx-auto flex max-w-3xl flex-col gap-5" :lang="article.locale">
            <Link href="/articles" class="text-primary text-sm font-medium" :lang="locale">← {{ t('All articles') }}</Link>
            <p class="text-muted-foreground text-sm font-medium" :lang="locale">{{ article.publishedAt }} · {{ t(':count min read', { count: article.readingMinutes }) }}</p>
            <h1 class="text-3xl font-bold md:text-5xl">{{ article.name }}</h1>
            <Link v-if="article.translation" :href="`/articles/${article.translation.slug}`" class="text-primary text-sm font-semibold" :lang="locale">
                {{ article.translation.locale === 'en' ? t('Read in English') : t('Read in Ukrainian') }}
            </Link>
            <p v-if="article.description" class="text-muted-foreground text-lg">{{ article.description }}</p>
            <img v-if="article.coverUrl" :src="article.coverUrl" alt="" class="mx-auto rounded-xl max-sm:!w-full" :style="{ width: `${article.coverWidth}%` }" />
            <ArticleBody :key="article.slug" :html="article.html" />
            <ArticleComments :key="`comments-${article.slug}`" :slug="article.slug" :comments="comments" />
        </article>
    </SiteLayout>
</template>
