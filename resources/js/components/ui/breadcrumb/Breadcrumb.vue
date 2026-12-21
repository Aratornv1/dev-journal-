<script lang="ts" setup>
import { useT } from "@/composables/useT"
import type { HTMLAttributes } from "vue"

const props = defineProps<{
  class?: HTMLAttributes["class"]
}>()

const { t } = useT()
</script>

<template>
  <nav
    :aria-label="t('Breadcrumb')"
    data-slot="breadcrumb"
    :class="props.class"
  >
    <slot />
  </nav>
</template>
