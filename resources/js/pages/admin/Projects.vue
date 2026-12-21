<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import ConfirmButton from '@/components/admin/ConfirmButton.vue';
import ProjectForm from '@/components/admin/ProjectForm.vue';
import type { ProjectData } from '@/components/admin/ProjectForm.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import AdminLayout from '@/layouts/dj/AdminLayout.vue';
import { useT } from '@/composables/useT';

const { t } = useT();

defineProps<{ projects: ProjectData[] }>();

const editing = ref<number | null>(null);

const remove = (id: number) => router.delete(`/admin/projects/${id}`, { preserveScroll: true });
</script>

<template>
    <Head :title="t('Admin') + ' - ' + t('Projects')" />
    <AdminLayout :title="t('Projects')">
        <ProjectForm class="mb-6" />
        <p v-if="projects.length === 0" class="text-muted-foreground">{{ t('No projects yet.') }}</p>
        <ul v-else class="flex flex-col gap-3">
            <li v-for="project in projects" :key="project.id">
                <ProjectForm v-if="editing === project.id" :project="project" @done="editing = null" />
                <div v-else class="bg-card flex flex-col gap-3 rounded-xl border p-4 md:flex-row md:items-center">
                    <div class="min-w-0 flex-1">
                        <p class="font-medium">{{ project.name }}</p>
                        <p class="text-muted-foreground truncate text-sm">{{ project.description }}</p>
                    </div>
                    <Badge variant="secondary">{{ project.is_published ? t('Shown') : t('Hidden') }}</Badge>
                    <div class="flex gap-2">
                        <Button variant="outline" size="sm" @click="editing = project.id">{{ t('Edit') }}</Button>
                        <ConfirmButton @confirm="remove(project.id)" />
                    </div>
                </div>
            </li>
        </ul>
    </AdminLayout>
</template>
