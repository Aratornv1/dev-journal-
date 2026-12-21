<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import Pagination from '@/components/Pagination.vue';
import ConfirmButton from '@/components/admin/ConfirmButton.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import AdminLayout from '@/layouts/dj/AdminLayout.vue';
import { useT } from '@/composables/useT';

const { t } = useT();

defineProps<{
    waiting: number;
    comments: {
        current_page: number;
        last_page: number;
        data: { id: number; authorName: string; body: string; isApproved: boolean; writtenAt: string | null; article: string | null }[];
        prev_page_url: string | null;
        next_page_url: string | null;
    };
}>();

const approve = (id: number) => router.patch(`/admin/comments/${id}`, {}, { preserveScroll: true });
const remove = (id: number) => router.delete(`/admin/comments/${id}`, { preserveScroll: true });
</script>

<template>
    <Head :title="t('Admin') + ' - ' + t('Comments')" />
    <AdminLayout :title="t('Comments')">
        <p class="text-muted-foreground mb-4 text-sm">{{ t(':count waiting for approval', { count: waiting }) }}</p>
        <p v-if="comments.data.length === 0" class="text-muted-foreground">{{ t('No comments yet.') }}</p>
        <ul v-else class="flex flex-col gap-3">
            <li v-for="comment in comments.data" :key="comment.id" class="bg-card flex flex-col gap-2 rounded-xl border p-4">
                <div class="flex flex-wrap items-center gap-2 text-sm">
                    <span class="font-medium">{{ comment.authorName }}</span>
                    <span class="text-muted-foreground">{{ t('on :article', { article: comment.article ?? '' }) }} · {{ comment.writtenAt }}</span>
                    <Badge variant="secondary">{{ comment.isApproved ? t('Approved') : t('Waiting') }}</Badge>
                </div>
                <p class="break-words whitespace-pre-line">{{ comment.body }}</p>
                <div class="flex gap-2">
                    <Button v-if="!comment.isApproved" size="sm" @click="approve(comment.id)">{{ t('Approve') }}</Button>
                    <ConfirmButton @confirm="remove(comment.id)" />
                </div>
            </li>
        </ul>
        <Pagination
            :current-page="comments.current_page"
            :last-page="comments.last_page"
            :previous-url="comments.prev_page_url"
            :next-url="comments.next_page_url"
        />
    </AdminLayout>
</template>
