<script setup lang="ts">
import { computed, onBeforeUnmount, useTemplateRef, watch } from 'vue';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';

const props = defineProps<{ savedUrl: string | null }>();
const file = defineModel<File | null>('file', { required: true });
const remove = defineModel<boolean>('remove', { required: true });
const input = useTemplateRef('input');

// A chosen file is shown before it is saved
const chosenUrl = computed(() => (file.value ? URL.createObjectURL(file.value) : null));
watch(chosenUrl, (_, previous) => previous && URL.revokeObjectURL(previous));
onBeforeUnmount(() => chosenUrl.value && URL.revokeObjectURL(chosenUrl.value));

const shown = computed(() => chosenUrl.value ?? (remove.value ? null : props.savedUrl));

const choose = (event: Event) => {
    file.value = (event.target as HTMLInputElement).files?.[0] ?? null;
    remove.value = false;
};

const clear = () => {
    // Only forget a new file; a saved cover is removed when the article is saved
    remove.value = file.value === null;
    file.value = null;

    if (input.value) {
        input.value.value = '';
    }
};

watch(file, (value) => {
    if (!value && input.value) {
        input.value.value = '';
    }
});
</script>

<template>
    <div class="grid gap-2">
        <Label for="cover">Cover image</Label>
        <img v-if="shown" :src="shown" alt="Cover preview" class="aspect-video w-full rounded-lg border object-cover" />
        <input id="cover" ref="input" type="file" accept="image/png,image/jpeg,image/webp" class="bg-card w-full rounded-md border p-2 text-sm" @change="choose" />
        <p class="text-muted-foreground text-xs">JPG, PNG or WebP up to 2 MB</p>
        <Button v-if="shown" type="button" variant="outline" size="sm" class="justify-self-start" @click="clear">Remove cover</Button>
    </div>
</template>
