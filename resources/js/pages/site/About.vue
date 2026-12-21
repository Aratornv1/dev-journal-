<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import SiteLayout from '@/layouts/dj/SiteLayout.vue';
import { useT } from '@/composables/useT';

const { t } = useT();
</script>

<template>
    <Head :title="t('About')" />
    <SiteLayout>
        <div class="mx-auto flex max-w-3xl flex-col gap-5">
            <div class="bg-accent text-accent-foreground flex size-28 items-center justify-center rounded-full text-sm font-medium">{{ t('Photo') }}</div>
            <h1 class="text-3xl font-bold md:text-4xl">{{ t('About me') }}</h1>
            <p class="text-lg">{{ t('I am Vlad, a student learning backend development with PHP and Laravel. This site is my public journal.') }}</p>
            <h2 class="text-2xl font-semibold">{{ t('What is learn in public?') }}</h2>
            <p class="text-muted-foreground text-lg">{{ t('Writing down what I learn while I learn it: the working solutions, the mistakes and the open questions.') }}</p>
            <h2 class="text-2xl font-semibold">{{ t('What you will find here') }}</h2>
            <ul class="list-disc pl-6 text-lg">
                <li>{{ t('Laravel and PHP notes') }}</li>
                <li>{{ t('Docker, nginx and deployment') }}</li>
                <li>{{ t('Lessons from code review') }}</li>
            </ul>
        </div>
    </SiteLayout>
</template>
