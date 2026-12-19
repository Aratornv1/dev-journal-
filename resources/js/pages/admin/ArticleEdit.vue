<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import ArticleFields from '@/components/admin/ArticleFields.vue';
import ArticleSettings from '@/components/admin/ArticleSettings.vue';
import { Button } from '@/components/ui/button';
import AdminLayout from '@/layouts/dj/AdminLayout.vue';
</script>

<template>
    <Head title="Admin - Edit article" />
    <AdminLayout title="Edit article">
        <template #actions>
            <Button variant="outline">Preview</Button>
            <Button>Save</Button>
        </template>
        <form class="flex flex-col gap-6 lg:flex-row" @submit.prevent>
            <ArticleFields />
            <ArticleSettings />
        </form>
    </AdminLayout>
</template>
