<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { ref, useTemplateRef } from 'vue';
import { Button } from '@/components/ui/button';
import AdminLayout from '@/layouts/dj/AdminLayout.vue';
import { postJson } from '@/lib/postJson';

defineProps<{ photos: { file: string; url: string; kilobytes: number; usedIn: number }[] }>();

const picker = useTemplateRef('picker');
const problem = ref('');
const copied = ref('');
const confirming = ref('');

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
        problem.value = error instanceof Error ? error.message : 'The upload failed.';
    }
};

const copy = async (file: string, url: string) => {
    await navigator.clipboard.writeText(`![photo](${url})`);
    copied.value = file;
};

const remove = (file: string) => router.delete(`/admin/media/${file}`, { preserveScroll: true, onFinish: () => (confirming.value = '') });
</script>

<template>
    <Head title="Admin - Media" />
    <AdminLayout title="Media">
        <template #actions>
            <Button @click="picker?.click()">Upload photo</Button>
            <input ref="picker" type="file" accept="image/png,image/jpeg,image/webp,image/gif" class="sr-only" aria-label="New photo file" tabindex="-1" @change="upload" />
        </template>
        <p v-if="problem" class="text-destructive mb-4 text-sm" role="alert">{{ problem }}</p>
        <p v-if="photos.length === 0" class="text-muted-foreground">No photos yet. Cover pictures are managed in their article.</p>
        <ul v-else class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <li v-for="photo in photos" :key="photo.file" class="bg-card flex flex-col gap-2 rounded-xl border p-3">
                <img :src="photo.url" alt="" loading="lazy" class="bg-muted aspect-video w-full rounded-lg object-contain" />
                <p class="text-muted-foreground text-sm">{{ photo.kilobytes }} KB · {{ photo.usedIn === 0 ? 'not used' : `used in ${photo.usedIn}` }}</p>
                <div class="flex flex-wrap gap-2">
                    <Button variant="outline" size="sm" @click="copy(photo.file, photo.url)">{{ copied === photo.file ? 'Copied' : 'Copy Markdown' }}</Button>
                    <template v-if="photo.usedIn === 0">
                        <Button v-if="confirming !== photo.file" variant="outline" size="sm" class="text-destructive" @click="confirming = photo.file">Delete</Button>
                        <Button v-else variant="destructive" size="sm" @click="remove(photo.file)">Delete for good</Button>
                    </template>
                </div>
            </li>
        </ul>
    </AdminLayout>
</template>
