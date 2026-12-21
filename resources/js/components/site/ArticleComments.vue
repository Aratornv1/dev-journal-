<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import { useT } from '@/composables/useT';

const { t, locale } = useT();

export type PublicComment = { id: number; authorName: string; body: string; writtenAt: string | null };

const props = defineProps<{ slug: string; comments: PublicComment[] }>();

const form = useForm({ author_name: '', body: '', website: '' });

const send = () => form.post(`/articles/${props.slug}/comments`, { preserveScroll: true, onSuccess: () => form.reset('body') });
</script>

<template>
    <section class="flex flex-col gap-4 border-t pt-8" :lang="locale" aria-labelledby="comments-title">
        <h2 id="comments-title" class="text-2xl font-bold">{{ t('Comments (:count)', { count: comments.length }) }}</h2>
        <ul v-if="comments.length > 0" class="flex flex-col gap-3">
            <li v-for="comment in comments" :key="comment.id" class="bg-card rounded-xl border p-4">
                <p class="text-sm font-medium">{{ comment.authorName }} <span class="text-muted-foreground font-normal">· {{ comment.writtenAt }}</span></p>
                <p class="mt-1 break-words whitespace-pre-line">{{ comment.body }}</p>
            </li>
        </ul>
        <form class="flex flex-col gap-3" @submit.prevent="send">
            <div class="grid gap-1">
                <Label for="comment-name">{{ t('Your name') }}</Label>
                <Input id="comment-name" v-model="form.author_name" maxlength="60" required />
                <InputError :message="form.errors.author_name" />
            </div>
            <div class="grid gap-1">
                <Label for="comment-body">{{ t('Comment') }}</Label>
                <Textarea id="comment-body" v-model="form.body" maxlength="2000" rows="4" required />
                <InputError :message="form.errors.body" />
            </div>
            <!-- Hidden from people; a robot that fills it in is ignored -->
            <input v-model="form.website" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" class="hidden" />
            <p v-if="form.wasSuccessful" class="text-primary text-sm" role="status">{{ t('Thank you. Your comment will appear after it is approved.') }}</p>
            <Button type="submit" class="self-start" :disabled="form.processing">{{ t('Send comment') }}</Button>
        </form>
    </section>
</template>
