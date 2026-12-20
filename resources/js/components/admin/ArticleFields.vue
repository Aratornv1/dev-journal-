<script setup lang="ts">
import type { ArticleFormData } from '@/components/admin/articleForm';
import InputError from '@/components/InputError.vue';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

defineProps<{ errors: Partial<Record<keyof ArticleFormData, string>> }>();

const name = defineModel<string>('name', { required: true });
const slug = defineModel<string>('slug', { required: true });
const description = defineModel<string>('description', { required: true });
const body = defineModel<string>('body', { required: true });
</script>

<template>
    <div class="flex flex-1 flex-col gap-4">
        <div class="grid gap-2"><Label for="name">Name</Label><Input id="name" v-model="name" class="bg-card" required /><InputError :message="errors.name" /></div>
        <div class="grid gap-2"><Label for="slug">Slug</Label><Input id="slug" v-model="slug" class="bg-card" placeholder="Made from the name when empty" /><InputError :message="errors.slug" /></div>
        <div class="grid gap-2"><Label for="description">Description</Label><Input id="description" v-model="description" class="bg-card" /><InputError :message="errors.description" /></div>
        <div class="grid gap-2"><Label for="body">Body</Label><textarea id="body" v-model="body" rows="16" class="bg-card rounded-md border p-3 text-sm" required></textarea><InputError :message="errors.body" /></div>
    </div>
</template>
