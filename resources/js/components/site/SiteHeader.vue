<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { Menu } from '@lucide/vue';
import { computed, ref } from 'vue';
import { Button } from '@/components/ui/button';

const open = ref(false);
const page = usePage();
const links = computed(() => [
    { label: 'Home', href: '/' },
    { label: 'Articles', href: '/articles' },
    { label: 'Projects', href: '/projects' },
    { label: 'About', href: '/about' },
    ...(page.props.auth.user?.is_admin ? [{ label: 'Admin', href: '/admin' }] : []),
]);
</script>

<template>
    <header class="bg-card border-b">
        <div class="mx-auto flex max-w-[1200px] flex-wrap items-center justify-between gap-y-3 px-5 py-4">
            <Link href="/" class="text-lg font-bold">Dev Journal</Link>
            <div class="flex items-center gap-4 md:order-last">
                <span class="text-primary text-sm font-semibold">EN | UA</span>
                <Button as-child variant="outline" class="hidden md:inline-flex"><Link href="/login">Sign in</Link></Button>
                <button type="button" class="md:hidden" aria-label="Toggle menu" :aria-expanded="open" @click="open = !open"><Menu /></button>
            </div>
            <nav class="text-muted-foreground w-full flex-col gap-3 font-medium md:mr-8 md:ml-auto md:flex md:w-auto md:flex-row md:gap-8" :class="open ? 'flex' : 'hidden'">
                <Link v-for="link in links" :key="link.href" :href="link.href" class="hover:text-foreground" @click="open = false">{{ link.label }}</Link>
            </nav>
        </div>
    </header>
</template>
