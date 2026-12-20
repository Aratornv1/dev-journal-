<script setup lang="ts">
import BookSection from '@/components/design-book/BookSection.vue';
</script>

<template>
    <BookSection id="typography" title="Typography">
        <p class="text-muted-foreground mb-4 text-sm">Instrument Sans, weights 400, 500 and 600</p>
        <div class="flex flex-col gap-3">
            <p class="text-3xl font-bold md:text-5xl">Heading 1</p>
            <p class="text-2xl font-semibold">Heading 2</p>
            <p class="text-xl font-semibold">Heading 3</p>
            <p class="text-lg">Lead paragraph for introductions.</p>
            <p>Body text for articles.</p>
            <p class="text-muted-foreground text-sm">Small text for dates and reading time.</p>
        </div>
    </BookSection>
</template>
