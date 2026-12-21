<script setup lang="ts">
import { useTemplateRef } from 'vue';
import type { HTMLAttributes } from 'vue';
import { cn } from '@/lib/utils';

const props = defineProps<{ class?: HTMLAttributes['class'] }>();
const model = defineModel<string>({ required: true });
const element = useTemplateRef('element');

// The editor reads and moves the selection, so it needs the field itself
defineExpose({ element });
</script>

<template>
    <textarea ref="element" v-model="model" data-slot="textarea" :class="cn('bg-card rounded-md border p-3 text-sm', props.class)"></textarea>
</template>
