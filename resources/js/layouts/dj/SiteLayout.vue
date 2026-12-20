<script setup lang="ts">
import SiteFooter from '@/components/site/SiteFooter.vue';
import SiteHeader from '@/components/site/SiteHeader.vue';
</script>

<template>
    <div class="site-theme bg-background text-foreground flex min-h-screen flex-col">
        <SiteHeader />
        <main class="mx-auto w-full max-w-[1200px] flex-1 px-5 py-8 md:py-16">
            <slot />
        </main>
        <SiteFooter />
    </div>
</template>
