<script setup lang="ts">
import BookSection from '@/components/design-book/BookSection.vue';
import InputError from '@/components/InputError.vue';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
</script>

<template>
    <BookSection id="fields" title="Fields">
        <div class="grid gap-5 md:grid-cols-2">
            <div class="grid gap-2"><Label for="book-text">Text</Label><Input id="book-text" placeholder="Article name" /></div>
            <div class="grid gap-2"><Label for="book-date">Date and time</Label><Input id="book-date" type="datetime-local" /></div>
            <div class="grid gap-2">
                <Label for="book-select">Select</Label>
                <select id="book-select" class="bg-card h-9 rounded-md border px-3 text-sm"><option>Draft</option><option>Published</option></select>
            </div>
            <div class="grid gap-2"><Label for="book-error">With an error</Label><Input id="book-error" aria-invalid="true" aria-describedby="book-error-message" /><InputError id="book-error-message" message="The name field is required." /></div>
            <div class="grid gap-2 md:col-span-2"><Label for="book-area">Long text</Label><textarea id="book-area" rows="3" class="bg-card rounded-md border p-3 text-sm"></textarea></div>
        </div>
    </BookSection>
</template>
