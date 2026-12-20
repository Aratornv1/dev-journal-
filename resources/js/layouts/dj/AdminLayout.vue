<script setup lang="ts">
import AdminSidebar from '@/components/admin/AdminSidebar.vue';
import { Toaster } from '@/components/ui/sonner';

defineProps<{ title: string }>();
</script>

<template>
    <div class="site-theme bg-background text-foreground flex min-h-screen flex-col md:flex-row">
        <AdminSidebar />
        <main class="min-w-0 flex-1 p-5 md:p-10">
            <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
                <h1 class="text-2xl font-bold md:text-3xl">{{ title }}</h1>
                <div class="flex gap-2"><slot name="actions" /></div>
            </div>
            <slot />
        </main>
        <Toaster />
    </div>
</template>
