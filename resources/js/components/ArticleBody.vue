<script setup lang="ts">
import { nextTick, onBeforeUnmount, onMounted, useTemplateRef, watch } from 'vue';
import { enhanceArticle } from '@/lib/articleBlocks';
import { useT } from '@/composables/useT';

const { locale } = useT();

// The HTML comes from MarkdownRenderer on the server, which removes raw HTML and unsafe links
const props = defineProps<{ html: string }>();
const root = useTemplateRef('root');

let cleanup = () => {};
let version = 0;

const draw = async () => {
    const current = ++version;
    cleanup();
    cleanup = () => {};
    await nextTick();

    if (!root.value) {
        return;
    }

    const dispose = await enhanceArticle(root.value);

    // The text changed or the page was left while the library was loading
    if (current === version) {
        cleanup = dispose;
    } else {
        dispose();
    }
};

onMounted(draw);
watch([() => props.html, locale], draw);
onBeforeUnmount(() => {
    version += 1;
    cleanup();
});
</script>

<template>
    <div ref="root" class="article-body" v-html="html"></div>
</template>
