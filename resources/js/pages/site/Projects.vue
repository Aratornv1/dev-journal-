<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import SiteLayout from '@/layouts/dj/SiteLayout.vue';
import { useT } from '@/composables/useT';

const { t } = useT();

defineProps<{ projects: { id: number; name: string; description: string; repositoryUrl: string | null; demoUrl: string | null }[] }>();
</script>

<template>
    <Head :title="t('Projects')" />
    <SiteLayout>
        <h1 class="mb-8 text-3xl font-bold md:text-5xl">{{ t('Projects') }}</h1>
        <p v-if="projects.length === 0" class="text-muted-foreground">{{ t('No projects here yet.') }}</p>
        <ul v-else class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            <li v-for="project in projects" :key="project.id" class="bg-card flex flex-col gap-3 rounded-xl border p-5">
                <h2 class="text-xl font-bold">{{ project.name }}</h2>
                <p class="text-muted-foreground flex-1">{{ project.description }}</p>
                <p class="flex gap-4 text-sm font-semibold">
                    <a v-if="project.repositoryUrl" :href="project.repositoryUrl" target="_blank" rel="noopener noreferrer" class="text-primary">{{ t('Code') }}</a>
                    <a v-if="project.demoUrl" :href="project.demoUrl" target="_blank" rel="noopener noreferrer" class="text-primary">{{ t('Live demo') }}</a>
                </p>
            </li>
        </ul>
    </SiteLayout>
</template>
