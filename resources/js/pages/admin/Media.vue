<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { ref, useTemplateRef } from 'vue';
import ConfirmButton from '@/components/admin/ConfirmButton.vue';
import { Button } from '@/components/ui/button';
import AdminLayout from '@/layouts/dj/AdminLayout.vue';
import { postJson } from '@/lib/postJson';
import { useT } from '@/composables/useT';

const { t } = useT();

defineProps<{ photos: { file: string; url: string; kilobytes: number; usedIn: number }[] }>();

const picker = useTemplateRef('picker');
const problem = ref('');
const copied = ref('');

const upload = async (event: Event) => {
    const input = event.target as HTMLInputElement;
    const file = input.files?.[0];
    input.value = '';

    if (!file) {
        return;
    }

    problem.value = '';
    const data = new FormData();
    data.append('image', file);

    try {
        await postJson('/admin/editor/upload', data);
        router.reload();
    } catch (error) {
        problem.value = error instanceof Error ? error.message : t('The upload failed.');
    }
};

const copy = async (file: string, url: string) => {
    await navigator.clipboard.writeText(`![photo](${url})`);
    copied.value = file;
};

const remove = (file: string) => router.delete(`/admin/media/${file}`, { preserveScroll: true });
</script>

<template>
    <Head :title="t('Admin') + ' - ' + t('Media')" />
    <AdminLayout :title="t('Media')">
        <template #actions>
            <Button @click="picker?.click()">{{ t('Upload photo') }}</Button>
            <input ref="picker" type="file" accept="image/png,image/jpeg,image/webp,image/gif" class="sr-only" :aria-label="t('New photo file')" tabindex="-1" @change="upload" />
        </template>
        <p v-if="problem" class="text-destructive mb-4 text-sm" role="alert">{{ problem }}</p>
        <p v-if="photos.length === 0" class="text-muted-foreground">{{ t('No photos yet. Cover pictures are managed in their article.') }}</p>
        <ul v-else class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <li v-for="photo in photos" :key="photo.file" class="bg-card flex flex-col gap-2 rounded-xl border p-3">
                <img :src="photo.url" alt="" loading="lazy" class="bg-muted aspect-video w-full rounded-lg object-contain" />
                <p class="text-muted-foreground text-sm">{{ photo.kilobytes }} KB · {{ photo.usedIn === 0 ? t('not used') : t('used in :count', { count: photo.usedIn }) }}</p>
                <div class="flex flex-wrap gap-2">
                    <Button variant="outline" size="sm" @click="copy(photo.file, photo.url)">{{ copied === photo.file ? t('Copied') : t('Copy Markdown') }}</Button>
                    <ConfirmButton v-if="photo.usedIn === 0" @confirm="remove(photo.file)" />
                </div>
            </li>
        </ul>
    </AdminLayout>
</template>
