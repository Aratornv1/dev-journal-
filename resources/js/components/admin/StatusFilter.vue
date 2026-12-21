<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { useT } from '@/composables/useT';

const { t } = useT();

defineProps<{ current: string }>();

const filters = ['all', 'published', 'draft', 'archived', 'deleted'];
</script>

<template>
    <div class="mb-5 flex flex-wrap gap-2">
        <Button v-for="name in filters" :key="name" as-child :variant="current === name ? 'default' : 'outline'">
            <Link :href="name === 'all' ? '/admin' : `/admin?status=${name}`" class="capitalize">{{ t(name) }}</Link>
        </Button>
    </div>
</template>
