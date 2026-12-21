<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import ArticleFields from '@/components/admin/ArticleFields.vue';
import type { ArticleFormData, Option } from '@/components/admin/articleForm';
import ArticleSettings from '@/components/admin/ArticleSettings.vue';
import { Button } from '@/components/ui/button';
import AdminLayout from '@/layouts/dj/AdminLayout.vue';
import { useT } from '@/composables/useT';

const { t } = useT();

const props = defineProps<{
    statuses: Option[];
    locales: Option[];
    article: {
        id: number;
        name: string;
        slug: string;
        description: string | null;
        body: string;
        locale: string;
        status: string;
        publishedAt: string | null;
        readingMinutes: number;
        coverUrl: string | null;
        coverWidth: number;
    } | null;
}>();

const form = useForm<ArticleFormData>({
    name: props.article?.name ?? '',
    slug: props.article?.slug ?? '',
    description: props.article?.description ?? '',
    body: props.article?.body ?? '',
    locale: props.article?.locale ?? 'en',
    status: props.article?.status ?? 'draft',
    published_at: props.article?.publishedAt ?? '',
    cover: null,
    remove_cover: false,
    cover_width: props.article?.coverWidth ?? 100,
});

// Creating moves to the edit page of the same component, so the values the server filled in are copied back
const syncServerValues = () => {
    form.slug = props.article?.slug ?? '';
    form.published_at = props.article?.publishedAt ?? '';
    // The picture is saved now, so the next save must not send it again
    form.cover = null;
    form.remove_cover = false;
};

const save = () => {
    const options = { preserveScroll: true, onSuccess: syncServerValues };

    if (props.article) {
        // PHP reads files only from POST requests, so an update says it is a PUT inside the data
        form.transform((data) => ({ ...data, _method: 'put' })).post(`/admin/articles/${props.article.id}`, options);
    } else {
        form.transform((data) => data).post('/admin/articles', options);
    }
};
</script>

<template>
    <Head :title="article ? t('Edit article') : t('New article')" />
    <AdminLayout :title="article ? t('Edit article') : t('New article')">
        <template #actions>
            <Button as-child variant="outline"><Link href="/admin">{{ t('Back') }}</Link></Button>
            <Button :disabled="form.processing" @click="save">{{ t('Save') }}</Button>
        </template>
        <form class="flex flex-col gap-6 lg:flex-row" @submit.prevent="save">
            <ArticleFields v-model:name="form.name" v-model:slug="form.slug" v-model:description="form.description" v-model:body="form.body" :errors="form.errors" />
            <ArticleSettings v-model:status="form.status" v-model:published-at="form.published_at" v-model:locale="form.locale" :errors="form.errors" :reading-minutes="article?.readingMinutes ?? null" v-model:cover="form.cover" v-model:remove-cover="form.remove_cover" v-model:cover-width="form.cover_width" :cover-url="article?.coverUrl ?? null" :statuses="statuses" :locales="locales" />
        </form>
    </AdminLayout>
</template>
