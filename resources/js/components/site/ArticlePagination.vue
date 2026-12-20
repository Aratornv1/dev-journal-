<script setup lang="ts">
import { Button } from '@/components/ui/button';
</script>

<template>
    <nav class="mt-8 flex justify-center gap-2" aria-label="Pagination">
        <Button variant="outline">Previous</Button>
        <Button>1</Button>
        <Button variant="outline">2</Button>
        <Button variant="outline">Next</Button>
    </nav>
</template>
