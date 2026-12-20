<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <aside class="bg-card flex gap-2 overflow-x-auto border-b p-4 md:w-62 md:flex-col md:border-r md:border-b-0 md:p-6">
        <p class="mr-2 text-lg font-bold whitespace-nowrap md:mb-2">Dev Journal Admin</p>
        <Link href="/admin" class="bg-accent text-accent-foreground rounded-lg px-3 py-2 font-semibold">Articles</Link>
        <span class="text-muted-foreground px-3 py-2 font-medium">Media</span>
        <span class="text-muted-foreground px-3 py-2 font-medium whitespace-nowrap">Users (later)</span>
        <Link href="/" class="text-muted-foreground px-3 py-2 font-medium whitespace-nowrap">View site</Link>
    </aside>
</template>
