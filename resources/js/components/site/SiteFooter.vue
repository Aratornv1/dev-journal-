<script setup lang="ts">
import { useT } from '@/composables/useT';

const { t } = useT();
</script>

<template>
    <footer class="border-t">
        <div class="text-muted-foreground mx-auto flex max-w-[1200px] flex-col gap-2 px-5 py-8 text-sm md:flex-row md:justify-between">
            <p>Dev Journal. {{ t('Learning in public.') }}</p>
            <p>GitHub &nbsp; LinkedIn &nbsp; RSS</p>
        </div>
    </footer>
</template>
