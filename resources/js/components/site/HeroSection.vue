<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { useT } from '@/composables/useT';

const { t } = useT();
</script>

<template>
    <section class="mb-14 flex flex-col gap-5">
        <h1 class="text-3xl font-bold md:text-5xl">{{ t('Learning in public, one article at a time.') }}</h1>
        <p class="text-muted-foreground text-lg">{{ t('Notes on PHP, Laravel, Docker and everything I figure out along the way.') }}</p>
        <div class="flex flex-col gap-3 md:flex-row">
            <Button as-child><Link href="/articles">{{ t('Read articles') }}</Link></Button>
            <Button as-child variant="outline"><Link href="/about">{{ t('About me') }}</Link></Button>
        </div>
    </section>
</template>
