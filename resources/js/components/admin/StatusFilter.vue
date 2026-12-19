<script setup lang="ts">
import { Button } from '@/components/ui/button';

const filter = defineModel<string>({ required: true });
const filters = ['All', 'Published', 'Draft', 'Archived', 'Deleted'];
</script>

<template>
    <div class="mb-5 flex flex-wrap gap-2">
        <Button v-for="name in filters" :key="name" :variant="filter === name ? 'default' : 'outline'" @click="filter = name">{{ name }}</Button>
    </div>
</template>
