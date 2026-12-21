<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import { useT } from '@/composables/useT';

const { t } = useT();

export type ProjectData = {
    id: number;
    name: string;
    description: string;
    repository_url: string | null;
    demo_url: string | null;
    position: number;
    is_published: boolean;
};

const props = defineProps<{ project?: ProjectData }>();
const emit = defineEmits<{ done: [] }>();

const fields = useForm<Omit<ProjectData, 'id' | 'repository_url' | 'demo_url'> & { repository_url: string; demo_url: string }>({
    name: props.project?.name ?? '',
    description: props.project?.description ?? '',
    repository_url: props.project?.repository_url ?? '',
    demo_url: props.project?.demo_url ?? '',
    position: props.project?.position ?? 0,
    is_published: props.project?.is_published ?? false,
});
// Keeps the labels of several forms on one page apart
const key = props.project?.id ?? 'new';

const save = () => {
    const options = {
        preserveScroll: true,
        onSuccess: () => {
            fields.reset();
            emit('done');
        },
    };

    if (props.project) {
        fields.put(`/admin/projects/${props.project.id}`, options);
    } else {
        fields.post('/admin/projects', options);
    }
};
</script>

<template>
    <form class="bg-card grid gap-3 rounded-xl border p-4 md:grid-cols-2" @submit.prevent="save">
        <div class="grid gap-1">
            <Label :for="`name-${key}`">{{ t('Name') }}</Label>
            <Input :id="`name-${key}`" v-model="fields.name" maxlength="100" required />
            <InputError :message="fields.errors.name" />
        </div>
        <div class="grid gap-1">
            <Label :for="`position-${key}`">{{ t('Order (smaller is first)') }}</Label>
            <Input :id="`position-${key}`" v-model.number="fields.position" type="number" min="0" max="999" />
            <InputError :message="fields.errors.position" />
        </div>
        <div class="grid gap-1 md:col-span-2">
            <Label :for="`description-${key}`">{{ t('Description') }}</Label>
            <Textarea :id="`description-${key}`" v-model="fields.description" maxlength="500" rows="3" required />
            <InputError :message="fields.errors.description" />
        </div>
        <div class="grid gap-1">
            <Label :for="`repository-${key}`">{{ t('Repository address') }}</Label>
            <Input :id="`repository-${key}`" v-model="fields.repository_url" inputmode="url" />
            <InputError :message="fields.errors.repository_url" />
        </div>
        <div class="grid gap-1">
            <Label :for="`demo-${key}`">{{ t('Live demo address') }}</Label>
            <Input :id="`demo-${key}`" v-model="fields.demo_url" inputmode="url" />
            <InputError :message="fields.errors.demo_url" />
        </div>
        <label class="flex items-center gap-2 text-sm"><input v-model="fields.is_published" type="checkbox" /> {{ t('Show on the site') }}</label>
        <div class="flex justify-end gap-2">
            <Button v-if="project" type="button" variant="outline" @click="emit('done')">{{ t('Cancel') }}</Button>
            <Button type="submit" :disabled="fields.processing">{{ project ? t('Save') : t('Add project') }}</Button>
        </div>
    </form>
</template>
