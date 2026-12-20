<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import type { ArticleRowData } from '@/components/admin/articleForm';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';

defineProps<{ article: ArticleRowData }>();
</script>

<template>
    <li class="bg-card flex flex-col gap-3 rounded-xl border p-4 md:flex-row md:items-center md:rounded-none md:border-0 md:border-b">
        <p class="flex-1 font-medium">{{ article.name }}</p>
        <div class="text-muted-foreground flex items-center gap-4 text-sm">
            <Badge variant="secondary" class="w-24 justify-center capitalize">{{ article.status }}</Badge>
            <span class="md:w-28">{{ article.publishedAt ?? '—' }}</span>
            <span class="md:w-14">{{ article.readingMinutes }} min</span>
        </div>
        <div class="flex gap-2 md:w-44">
            <Button as-child variant="outline"><Link :href="`/admin/articles/${article.id}/edit`">Edit</Link></Button>
        </div>
    </li>
</template>
