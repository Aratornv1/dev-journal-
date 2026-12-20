<script setup lang="ts">
import ArticleCard from '@/components/ArticleCard.vue';
import type { Post } from '@/lib/demoPosts';

defineProps<{ posts: Post[] }>();
</script>

<template>
    <div class="grid gap-6 md:grid-cols-3">
        <ArticleCard v-for="post in posts" :key="post.title" :post="post" />
    </div>
</template>
