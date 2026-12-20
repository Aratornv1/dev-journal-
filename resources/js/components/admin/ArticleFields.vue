<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

const tools = ['Bold', 'Heading', 'Table', 'Image', 'Chart', 'Code'];
</script>

<template>
    <div class="flex flex-1 flex-col gap-4">
        <div class="grid gap-2"><Label for="name">Name</Label><Input id="name" class="bg-card" default-value="How nginx talks to PHP-FPM" /></div>
        <div class="grid gap-2"><Label for="slug">Slug</Label><Input id="slug" class="bg-card" default-value="how-nginx-talks-to-php-fpm" /></div>
        <div class="grid gap-2"><Label for="description">Description</Label><Input id="description" class="bg-card" default-value="What happens between the browser and Laravel, step by step." /></div>
        <div class="flex flex-wrap gap-2"><Button v-for="tool in tools" :key="tool" type="button" variant="outline">{{ tool }}</Button></div>
        <div class="grid gap-2"><Label for="body">Body</Label><textarea id="body" rows="14" class="bg-card rounded-md border p-3 text-sm">nginx serves static files itself and passes PHP requests to PHP-FPM over FastCGI.</textarea></div>
    </div>
</template>
