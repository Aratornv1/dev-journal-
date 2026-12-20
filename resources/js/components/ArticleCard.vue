<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import type { Post } from '@/lib/demoPosts';

defineProps<{ post: Post }>();
</script>

<template>
    <Link href="/articles/demo" class="bg-card flex flex-col gap-3 rounded-xl border p-5 transition hover:shadow-md">
        <div class="bg-accent text-accent-foreground flex h-44 items-center justify-center rounded-lg text-sm font-medium">Cover image</div>
        <p class="text-muted-foreground text-xs font-medium">{{ post.meta }}</p>
        <h3 class="text-xl font-semibold">{{ post.title }}</h3>
        <p class="text-muted-foreground text-sm">{{ post.excerpt }}</p>
    </Link>
</template>
