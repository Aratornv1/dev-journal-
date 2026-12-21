<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { useT } from '@/composables/useT';

const { t } = useT();

defineProps<{
    currentPage: number;
    lastPage: number;
    previousUrl: string | null;
    nextUrl: string | null;
}>();
</script>

<template>
    <nav v-if="lastPage > 1" class="mt-8 flex items-center justify-center gap-3" :aria-label="t('Pagination')">
        <Button v-if="previousUrl" as-child variant="outline"><Link :href="previousUrl">{{ t('Previous') }}</Link></Button>
        <span class="text-muted-foreground text-sm">{{ t('Page :current of :last', { current: currentPage, last: lastPage }) }}</span>
        <Button v-if="nextUrl" as-child variant="outline"><Link :href="nextUrl">{{ t('Next') }}</Link></Button>
    </nav>
</template>
