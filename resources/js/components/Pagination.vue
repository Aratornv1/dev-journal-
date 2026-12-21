<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';

defineProps<{
    currentPage: number;
    lastPage: number;
    previousUrl: string | null;
    nextUrl: string | null;
}>();
</script>

<template>
    <nav v-if="lastPage > 1" class="mt-8 flex items-center justify-center gap-3" aria-label="Pagination">
        <Button v-if="previousUrl" as-child variant="outline"><Link :href="previousUrl">Previous</Link></Button>
        <span class="text-muted-foreground text-sm">Page {{ currentPage }} of {{ lastPage }}</span>
        <Button v-if="nextUrl" as-child variant="outline"><Link :href="nextUrl">Next</Link></Button>
    </nav>
</template>
