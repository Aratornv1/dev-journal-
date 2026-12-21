<script setup lang="ts">
import ArticleEditor from '@/components/admin/ArticleEditor.vue';
import type { ArticleFormData } from '@/components/admin/articleForm';
import InputError from '@/components/InputError.vue';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { useT } from '@/composables/useT';

const { t } = useT();

defineProps<{ errors: Partial<Record<keyof ArticleFormData, string>> }>();

const name = defineModel<string>('name', { required: true });
const slug = defineModel<string>('slug', { required: true });
const description = defineModel<string>('description', { required: true });
const body = defineModel<string>('body', { required: true });
</script>

<template>
    <div class="flex min-w-0 flex-1 flex-col gap-4">
        <div class="grid gap-2"><Label for="name">{{ t('Name') }}</Label><Input id="name" v-model="name" class="bg-card" required /><InputError :message="errors.name" /></div>
        <div class="grid gap-2"><Label for="slug">{{ t('Slug') }}</Label><Input id="slug" v-model="slug" class="bg-card" :placeholder="t('Made from the name when empty')" /><InputError :message="errors.slug" /></div>
        <div class="grid gap-2"><Label for="description">{{ t('Description') }}</Label><Input id="description" v-model="description" class="bg-card" /><InputError :message="errors.description" /></div>
        <ArticleEditor v-model="body" />
        <InputError :message="errors.body" />
    </div>
</template>
