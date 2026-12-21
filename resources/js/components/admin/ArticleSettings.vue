<script setup lang="ts">
import type { ArticleFormData, Option } from '@/components/admin/articleForm';
import CoverField from '@/components/admin/CoverField.vue';
import InputError from '@/components/InputError.vue';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { useT } from '@/composables/useT';

const { t } = useT();

defineProps<{
    errors: Partial<Record<keyof ArticleFormData, string>>;
    readingMinutes: number | null;
    statuses: Option[];
    locales: Option[];
    coverUrl: string | null;
}>();

const status = defineModel<string>('status', { required: true });
const publishedAt = defineModel<string>('publishedAt', { required: true });
const locale = defineModel<string>('locale', { required: true });
const cover = defineModel<File | null>('cover', { required: true });
const removeCover = defineModel<boolean>('removeCover', { required: true });
const coverWidth = defineModel<number>('coverWidth', { required: true });
</script>

<template>
    <div class="flex flex-col gap-4 lg:w-72">
        <div class="grid gap-2">
            <Label for="status">{{ t('Status') }}</Label>
            <select id="status" v-model="status" class="bg-card h-9 rounded-md border px-3 text-sm">
                <option v-for="option in statuses" :key="option.code" :value="option.code">{{ t(option.name) }}</option>
            </select>
            <InputError :message="errors.status" />
        </div>
        <div class="grid gap-2"><Label for="published_at">{{ t('Published at (UTC)') }}</Label><Input id="published_at" v-model="publishedAt" type="datetime-local" class="bg-card" /><InputError :message="errors.published_at" /></div>
        <div class="grid gap-2">
            <Label for="locale">{{ t('Language') }}</Label>
            <select id="locale" v-model="locale" class="bg-card h-9 rounded-md border px-3 text-sm">
                <option v-for="option in locales" :key="option.code" :value="option.code">{{ t(option.name) }}</option>
            </select>
            <InputError :message="errors.locale" />
        </div>
        <CoverField v-model:file="cover" v-model:remove="removeCover" v-model:width="coverWidth" :saved-url="coverUrl" />
        <InputError :message="errors.cover" />
        <p v-if="readingMinutes !== null" class="text-muted-foreground text-sm">{{ t('Reading time: :count min', { count: readingMinutes }) }}</p>
    </div>
</template>
