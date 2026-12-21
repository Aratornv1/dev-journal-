<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import AdminLayout from '@/layouts/dj/AdminLayout.vue';

defineProps<{
    waiting: number;
    comments: {
        data: { id: number; authorName: string; body: string; isApproved: boolean; writtenAt: string | null; article: string | null }[];
        prev_page_url: string | null;
        next_page_url: string | null;
    };
}>();

const confirming = ref<number | null>(null);

const approve = (id: number) => router.patch(`/admin/comments/${id}`, {}, { preserveScroll: true });
const remove = (id: number) => router.delete(`/admin/comments/${id}`, { preserveScroll: true });
</script>

<template>
    <Head title="Admin - Comments" />
    <AdminLayout title="Comments">
        <p class="text-muted-foreground mb-4 text-sm">{{ waiting }} waiting for approval</p>
        <p v-if="comments.data.length === 0" class="text-muted-foreground">No comments yet.</p>
        <ul v-else class="flex flex-col gap-3">
            <li v-for="comment in comments.data" :key="comment.id" class="bg-card flex flex-col gap-2 rounded-xl border p-4">
                <div class="flex flex-wrap items-center gap-2 text-sm">
                    <span class="font-medium">{{ comment.authorName }}</span>
                    <span class="text-muted-foreground">on {{ comment.article }} · {{ comment.writtenAt }}</span>
                    <Badge variant="secondary">{{ comment.isApproved ? 'Approved' : 'Waiting' }}</Badge>
                </div>
                <p class="break-words whitespace-pre-line">{{ comment.body }}</p>
                <div class="flex gap-2">
                    <Button v-if="!comment.isApproved" size="sm" @click="approve(comment.id)">Approve</Button>
                    <Button v-if="confirming !== comment.id" variant="outline" size="sm" class="text-destructive" @click="confirming = comment.id">Delete</Button>
                    <Button v-else variant="destructive" size="sm" @click="remove(comment.id)">Delete for good</Button>
                </div>
            </li>
        </ul>
        <nav class="mt-6 flex justify-center gap-3" aria-label="Pagination">
            <Button v-if="comments.prev_page_url" as-child variant="outline"><Link :href="comments.prev_page_url">Previous</Link></Button>
            <Button v-if="comments.next_page_url" as-child variant="outline"><Link :href="comments.next_page_url">Next</Link></Button>
        </nav>
    </AdminLayout>
</template>
