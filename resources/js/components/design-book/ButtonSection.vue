<script setup lang="ts">
import BookSection from '@/components/design-book/BookSection.vue';
import { Button } from '@/components/ui/button';
</script>

<template>
    <BookSection id="buttons" title="Buttons">
        <div class="flex flex-wrap items-center gap-3">
            <Button>Primary</Button>
            <Button variant="outline">Secondary</Button>
            <Button variant="outline" class="text-destructive">Danger</Button>
            <Button variant="ghost">Ghost</Button>
            <Button disabled>Disabled</Button>
            <Button size="sm">Small</Button>
            <Button size="lg">Large</Button>
        </div>
    </BookSection>
</template>
