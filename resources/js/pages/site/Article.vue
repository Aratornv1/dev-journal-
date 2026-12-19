<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import SiteLayout from '@/layouts/dj/SiteLayout.vue';

const snippet = 'location / {\n    try_files $uri $uri/ /index.php?$query_string;\n}';
const rows = [
    ['nginx', 'Serves files, forwards PHP'],
    ['PHP-FPM', 'Runs PHP worker processes'],
    ['Laravel', 'Builds the response'],
];
</script>

<template>
    <Head title="How nginx talks to PHP-FPM" />
    <SiteLayout>
        <article class="mx-auto flex max-w-3xl flex-col gap-5">
            <p class="text-muted-foreground text-sm font-medium">12 Dec 2026 · 6 min read</p>
            <h1 class="text-3xl font-bold md:text-5xl">How nginx talks to PHP-FPM</h1>
            <div class="bg-accent text-accent-foreground flex h-52 items-center justify-center rounded-lg text-sm font-medium md:h-96">Cover image</div>
            <p class="text-lg">nginx serves static files itself and passes PHP requests to PHP-FPM over FastCGI. PHP-FPM keeps a pool of worker processes, so many requests can run at the same time.</p>
            <h2 class="text-2xl font-semibold">The front controller</h2>
            <pre class="overflow-x-auto rounded-lg bg-[#1f2421] p-5 text-sm text-[#f2f1ec]"><code>{{ snippet }}</code></pre>
            <div class="overflow-x-auto">
                <table class="bg-card w-full border text-left text-sm">
                    <thead><tr><th class="px-4 py-3">Part</th><th class="px-4 py-3">Role</th></tr></thead>
                    <tbody>
                        <tr v-for="row in rows" :key="row[0]" class="border-t"><td class="px-4 py-3">{{ row[0] }}</td><td class="px-4 py-3">{{ row[1] }}</td></tr>
                    </tbody>
                </table>
            </div>
            <div class="bg-accent text-accent-foreground flex h-56 items-center justify-center rounded-lg text-sm font-medium">Chart / diagram block</div>
        </article>
    </SiteLayout>
</template>
