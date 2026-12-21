<script setup lang="ts">
import { nextTick, ref, useTemplateRef } from 'vue';
import ArticleBody from '@/components/ArticleBody.vue';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import { postJson } from '@/lib/postJson';
import { snippets } from '@/lib/snippets';

const body = defineModel<string>({ required: true });

const area = useTemplateRef('area');
const picker = useTemplateRef('picker');
const preview = ref<string | null>(null);
const problem = ref('');
const busy = ref(false);

const insert = async (make: (selected: string) => string) => {
    const field = area.value;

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
        problem.value = error instanceof Error ? error.message : 'Something went wrong.';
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
            <Label for="body">Body (Markdown)</Label>
            <Button type="button" variant="outline" size="sm" :aria-pressed="preview !== null" :disabled="busy" @click="togglePreview">{{ preview === null ? 'Preview' : 'Write' }}</Button>
        </div>
        <div v-show="preview === null" class="grid gap-2">
            <div class="flex flex-wrap gap-2" role="toolbar" aria-label="Formatting">
                <Button v-for="(make, name) in snippets" :key="name" type="button" variant="outline" size="sm" @click="insert(make)">{{ name }}</Button>
                <Button type="button" variant="outline" size="sm" :disabled="busy" @click="picker?.click()">Photo</Button>
                <input ref="picker" type="file" accept="image/png,image/jpeg,image/webp,image/gif" class="sr-only" aria-label="Photo file" tabindex="-1" @change="upload" />
            </div>
            <textarea id="body" ref="area" v-model="body" rows="18" class="bg-card rounded-md border p-3 font-mono text-sm" required></textarea>
        </div>
        <div v-if="preview !== null" class="bg-card min-h-40 rounded-md border p-4">
            <ArticleBody :html="preview" />
        </div>
        <p v-if="problem" class="text-destructive text-sm" role="alert">{{ problem }}</p>
    </div>
</template>
