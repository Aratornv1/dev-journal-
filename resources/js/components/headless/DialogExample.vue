<script setup lang="ts">
import { Dialog, DialogDescription, DialogPanel, DialogTitle } from '@headlessui/vue';
import { ref } from 'vue';
import { Button } from '@/components/ui/button';

const open = ref(false);
</script>

<template>
    <Button @click="open = true">Open dialog</Button>
    <!-- The dialog is rendered at the end of body, so it needs the theme class itself -->
    <Dialog :open="open" class="site-theme text-foreground relative z-50" @close="open = false">
        <div class="fixed inset-0 bg-black/40" aria-hidden="true"></div>
        <div class="fixed inset-0 flex items-center justify-center p-4">
            <DialogPanel class="bg-card w-full max-w-sm rounded-xl border p-6">
                <DialogTitle class="text-lg font-semibold">Delete article?</DialogTitle>
                <DialogDescription class="text-muted-foreground mt-2 text-sm">You can restore it later from the Deleted filter.</DialogDescription>
                <div class="mt-5 flex justify-end gap-2">
                    <Button variant="outline" @click="open = false">Cancel</Button>
                    <Button variant="outline" class="text-destructive" @click="open = false">Delete</Button>
                </div>
            </DialogPanel>
        </div>
    </Dialog>
</template>
