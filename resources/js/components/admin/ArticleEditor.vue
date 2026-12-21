<script setup lang="ts">
import { computed, nextTick, ref, useTemplateRef } from 'vue';
import ArticleBody from '@/components/ArticleBody.vue';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import { listPhotos, setPhotoWidth, WIDTHS } from '@/lib/photos';
import { postJson } from '@/lib/postJson';
import { snippets } from '@/lib/snippets';
import { useT } from '@/composables/useT';

const { t } = useT();

const body = defineModel<string>({ required: true });

const area = useTemplateRef('area');
const picker = useTemplateRef('picker');
const preview = ref<string | null>(null);
const problem = ref('');
const busy = ref(false);
const photos = computed(() => listPhotos(body.value));

const insert = async (make: (selected: string) => string) => {
    const field = area.value?.element;

    if (!field) {
        return;
    }

    const { selectionStart: start, selectionEnd: end } = field;
    const text = make(body.value.slice(start, end));
    body.value = body.value.slice(0, start) + text + body.value.slice(end);
    await nextTick();
    field.focus();
    field.setSelectionRange(start + text.length, start + text.length);
};

const run = async (work: () => Promise<void>) => {
    problem.value = '';
    busy.value = true;

    try {
        await work();
    } catch (error) {
        problem.value = error instanceof Error ? error.message : t('Something went wrong.');
    } finally {
        busy.value = false;
    }
};

const togglePreview = () => {
    if (preview.value !== null) {
        preview.value = null;

        return;
    }

    void run(async () => {
        const data = new FormData();
        data.append('body', body.value);
        preview.value = (await postJson<{ html: string }>('/admin/editor/preview', data)).html;
    });
};

const upload = (event: Event) => {
    const input = event.target as HTMLInputElement;
    const file = input.files?.[0];
    input.value = '';

    if (!file) {
        return;
    }

    void run(async () => {
        const data = new FormData();
        data.append('image', file);
        const { url } = await postJson<{ url: string }>('/admin/editor/upload', data);
        const description = file.name.replace(/\.[^.]+$/, '').replace(/[[\]]/g, '');
        await insert(() => `\n![${description}](${url})\n`);
    });
};
</script>

<template>
    <div class="grid gap-2">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <Label for="body">{{ t('Body (Markdown)') }}</Label>
            <Button type="button" variant="outline" size="sm" :aria-pressed="preview !== null" :disabled="busy" @click="togglePreview">{{ preview === null ? t('Preview') : t('Write') }}</Button>
        </div>
        <div v-show="preview === null" class="grid gap-2">
            <div class="flex flex-wrap gap-2" role="toolbar" :aria-label="t('Formatting')">
                <Button v-for="(make, name) in snippets" :key="name" type="button" variant="outline" size="sm" @click="insert(make)">{{ t(name) }}</Button>
                <Button type="button" variant="outline" size="sm" :disabled="busy" @click="picker?.click()">{{ t('Photo') }}</Button>
                <input ref="picker" type="file" accept="image/png,image/jpeg,image/webp,image/gif" class="sr-only" :aria-label="t('Photo file')" tabindex="-1" @change="upload" />
            </div>
            <Textarea id="body" ref="area" v-model="body" rows="18" class="font-mono" required />
        </div>
        <fieldset v-if="preview === null && photos.length > 0" class="grid gap-2 rounded-md border p-3">
            <legend class="px-1 text-sm font-medium">{{ t('Photos in the text: width on the page') }}</legend>
            <div v-for="(photo, index) in photos" :key="index" class="flex flex-wrap items-center gap-3">
                <img :src="photo.url" alt="" class="bg-muted h-12 w-20 rounded object-contain" />
                <span class="min-w-0 flex-1 truncate text-sm">{{ photo.alt || t('photo') }}</span>
                <div class="flex gap-1" role="group" :aria-label="t('Width of :name', { name: `${photo.alt || t('photo')} ${index + 1}` })">
                    <Button v-for="width in WIDTHS" :key="width" type="button" size="sm" :variant="photo.width === width ? 'default' : 'outline'" :aria-pressed="photo.width === width" @click="body = setPhotoWidth(body, index, width)">{{ width }}%</Button>
                </div>
            </div>
        </fieldset>
        <div v-if="preview !== null" class="bg-card min-h-40 rounded-md border p-4">
            <ArticleBody :html="preview" />
        </div>
        <p v-if="problem" class="text-destructive text-sm" role="alert">{{ problem }}</p>
    </div>
</template>
