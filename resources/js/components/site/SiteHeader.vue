<script setup lang="ts">
import { Link, router, usePage } from '@inertiajs/vue3';
import { Menu } from '@lucide/vue';
import { computed, ref } from 'vue';
import { Button } from '@/components/ui/button';
import { useT } from '@/composables/useT';

const { t, locale } = useT();

const languages = [
    { code: 'en', label: 'EN' },
    { code: 'uk', label: 'UA' },
];
// Inertia swaps only the page content, so the language of the document is set here
const choose = (code: string) => router.post(`/locale/${code}`, {}, { preserveScroll: true, onSuccess: () => (document.documentElement.lang = code) });

const open = ref(false);
const page = usePage();
const links = computed(() => [
    { label: t('Home'), href: '/' },
    { label: t('Articles'), href: '/articles' },
    { label: t('Projects'), href: '/projects' },
    { label: t('About'), href: '/about' },
    ...(page.props.auth.user?.is_admin ? [{ label: t('Admin'), href: '/admin' }] : []),
]);
</script>

<template>
    <header class="bg-card border-b">
        <div class="mx-auto flex max-w-[1200px] flex-wrap items-center justify-between gap-y-3 px-5 py-4">
            <Link href="/" class="text-lg font-bold">Dev Journal</Link>
            <div class="flex items-center gap-4 md:order-last">
                <div class="flex gap-1 text-sm font-semibold" role="group" :aria-label="t('Language')">
                    <button
                        v-for="choice in languages"
                        :key="choice.code"
                        type="button"
                        class="rounded px-1.5 py-0.5"
                        :class="locale === choice.code ? 'bg-accent text-accent-foreground' : 'text-muted-foreground hover:text-foreground'"
                        :aria-pressed="locale === choice.code"
                        :lang="choice.code"
                        @click="choose(choice.code)"
                    >
                        {{ choice.label }}
                    </button>
                </div>
                <Button as-child variant="outline" class="hidden md:inline-flex"><Link href="/login">{{ t('Sign in') }}</Link></Button>
                <button type="button" class="md:hidden" :aria-label="t('Toggle menu')" :aria-expanded="open" @click="open = !open"><Menu /></button>
            </div>
            <nav class="text-muted-foreground w-full flex-col gap-3 font-medium md:mr-8 md:ml-auto md:flex md:w-auto md:flex-row md:gap-8" :class="open ? 'flex' : 'hidden'">
                <Link v-for="link in links" :key="link.href" :href="link.href" class="hover:text-foreground" @click="open = false">{{ link.label }}</Link>
            </nav>
        </div>
    </header>
</template>
