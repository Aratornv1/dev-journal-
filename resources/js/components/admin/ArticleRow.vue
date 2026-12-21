<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import type { ArticleRowData } from '@/components/admin/articleForm';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { useT } from '@/composables/useT';

const { t } = useT();

const props = defineProps<{ article: ArticleRowData }>();

const remove = () => router.delete(`/admin/articles/${props.article.id}`, { preserveScroll: true });
const restore = () => router.patch(`/admin/articles/${props.article.id}/restore`, {}, { preserveScroll: true });
</script>

<template>
    <li class="bg-card flex flex-col gap-3 rounded-xl border p-4 md:flex-row md:items-center md:rounded-none md:border-0 md:border-b">
        <img v-if="article.coverUrl" :src="article.coverUrl" alt="" width="96" height="54" loading="lazy" class="aspect-video w-24 rounded-md object-cover" />
        <div v-else class="bg-muted text-muted-foreground hidden aspect-video w-24 items-center justify-center rounded-md text-xs md:flex">{{ t('No cover') }}</div>
        <p class="flex-1 font-medium">{{ article.name }}</p>
        <div class="text-muted-foreground flex items-center gap-4 text-sm">
            <Badge variant="secondary" class="w-24 justify-center capitalize">{{ t(article.status) }}</Badge>
            <span class="md:w-28">{{ article.publishedAt ?? '—' }}</span>
            <span class="md:w-14">{{ t(':count min', { count: article.readingMinutes }) }}</span>
        </div>
        <div class="flex gap-2 md:w-44">
            <Button v-if="article.status === 'deleted'" variant="outline" @click="restore">{{ t('Restore') }}</Button>
            <template v-else>
                <Button as-child variant="outline"><Link :href="`/admin/articles/${article.id}/edit`">{{ t('Edit') }}</Link></Button>
                <Button variant="outline" class="text-destructive" @click="remove">{{ t('Delete') }}</Button>
            </template>
        </div>
    </li>
</template>
