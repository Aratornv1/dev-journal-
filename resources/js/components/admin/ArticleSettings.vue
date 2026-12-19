<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
</script>

<template>
    <div class="flex flex-col gap-4 lg:w-72">
        <div class="grid gap-2"><Label for="status">Status</Label><select id="status" class="bg-card h-9 rounded-md border px-3 text-sm"><option>Published</option><option>Draft</option><option>Archived</option></select></div>
        <div class="grid gap-2"><Label for="published_at">Published at</Label><Input id="published_at" type="datetime-local" class="bg-card" default-value="2026-12-12T14:00" /></div>
        <div class="grid gap-2"><Label for="language">Language</Label><select id="language" class="bg-card h-9 rounded-md border px-3 text-sm"><option>English</option><option>Ukrainian</option></select></div>
        <div class="bg-accent text-accent-foreground flex h-40 items-center justify-center rounded-lg text-sm font-medium">Upload cover image</div>
        <p class="text-muted-foreground text-sm">Reading time: 6 min</p>
        <Button type="button" variant="outline" class="text-destructive">Delete article</Button>
    </div>
</template>
