<script setup lang="ts">
import { ref } from 'vue';
import { Button } from '@/components/ui/button';
import { useT } from '@/composables/useT';

const { t } = useT();

// Deleting takes two clicks: the first one only asks
const emit = defineEmits<{ confirm: [] }>();
const asking = ref(false);

const press = () => {
    if (asking.value) {
        asking.value = false;
        emit('confirm');
    } else {
        asking.value = true;
    }
};
</script>

<template>
    <Button :variant="asking ? 'destructive' : 'outline'" size="sm" :class="asking ? '' : 'text-destructive'" @click="press">
        {{ asking ? t('Delete for good') : t('Delete') }}
    </Button>
</template>
