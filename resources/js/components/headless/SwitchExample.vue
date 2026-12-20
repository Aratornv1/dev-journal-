<script setup lang="ts">
import { Switch, SwitchGroup, SwitchLabel } from '@headlessui/vue';
import { ref } from 'vue';

const enabled = ref(false);
</script>

<template>
    <SwitchGroup as="div" class="flex items-center gap-3">
        <Switch v-model="enabled" class="focus-visible:ring-ring relative inline-flex h-6 w-11 cursor-pointer items-center rounded-full transition-colors duration-150 focus-visible:ring-2 focus-visible:ring-offset-2" :class="enabled ? 'bg-primary' : 'bg-border'">
            <span class="inline-block size-4 rounded-full bg-white transition-transform duration-150" :class="enabled ? 'translate-x-6' : 'translate-x-1'"></span>
        </Switch>
        <SwitchLabel class="text-sm">Show on the home page: {{ enabled ? 'yes' : 'no' }}</SwitchLabel>
    </SwitchGroup>
</template>
