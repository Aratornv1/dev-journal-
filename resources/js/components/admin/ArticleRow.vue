<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';

defineProps<{ title: string; status: string; date: string; reading: string }>();
</script>

<template>
    <li class="bg-card flex flex-col gap-3 rounded-xl border p-4 md:flex-row md:items-center md:rounded-none md:border-0 md:border-b">
        <p class="flex-1 font-medium">{{ title }}</p>
        <div class="text-muted-foreground flex items-center gap-4 text-sm">
            <Badge variant="secondary" class="w-24 justify-center">{{ status }}</Badge>
            <span class="md:w-28">{{ date }}</span>
            <span class="md:w-14">{{ reading }}</span>
        </div>
        <div class="flex gap-2 md:w-44">
            <Button v-if="status === 'Deleted'" variant="outline">Restore</Button>
            <template v-else>
                <Button as-child variant="outline"><Link href="/admin/articles/edit">Edit</Link></Button>
                <Button variant="outline" class="text-destructive">Delete</Button>
            </template>
        </div>
    </li>
</template>
