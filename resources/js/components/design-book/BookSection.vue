<script setup lang="ts">
defineProps<{ id: string; title: string }>();
</script>

<template>
    <section :id="id" :aria-labelledby="`${id}-title`" class="scroll-mt-6 border-t py-10 first:border-t-0 first:pt-0">
        <h2 :id="`${id}-title`" class="mb-5 text-2xl font-semibold">{{ title }}</h2>
        <slot />
    </section>
</template>
