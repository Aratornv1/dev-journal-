<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import AdminLayout from '@/layouts/dj/AdminLayout.vue';

defineProps<{
    users: { id: number; name: string; email: string; isAdmin: boolean; isVerified: boolean; articles: number; isYou: boolean }[];
}>();

const setAdmin = (id: number, is_admin: boolean) => router.patch(`/admin/users/${id}`, { is_admin }, { preserveScroll: true });
</script>

<template>
    <Head title="Admin - Users" />
    <AdminLayout title="Users">
        <ul class="flex flex-col gap-3">
            <li v-for="user in users" :key="user.id" class="bg-card flex flex-col gap-3 rounded-xl border p-4 md:flex-row md:items-center">
                <div class="min-w-0 flex-1">
                    <p class="font-medium">{{ user.name }} <span v-if="user.isYou" class="text-muted-foreground text-sm">(you)</span></p>
                    <p class="text-muted-foreground truncate text-sm">{{ user.email }}</p>
                </div>
                <div class="text-muted-foreground flex items-center gap-3 text-sm">
                    <Badge variant="secondary" class="w-16 justify-center">{{ user.isAdmin ? 'Admin' : 'User' }}</Badge>
                    <span class="w-28">{{ user.isVerified ? 'Email confirmed' : 'Not confirmed' }}</span>
                    <span class="w-20">{{ user.articles }} articles</span>
                </div>
                <div class="md:w-40">
                    <Button v-if="!user.isYou" variant="outline" size="sm" @click="setAdmin(user.id, !user.isAdmin)">{{ user.isAdmin ? 'Remove admin' : 'Make admin' }}</Button>
                </div>
            </li>
        </ul>
    </AdminLayout>
</template>
