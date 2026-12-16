<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import type { AdminPaginationLink } from '@/types/admin';

defineProps<{
    links: AdminPaginationLink[];
    total: number;
    from?: number | null;
    to?: number | null;
}>();
</script>

<template>
    <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
        <p class="text-muted-foreground">
            Menampilkan {{ from ?? 0 }}–{{ to ?? 0 }} dari {{ total }} baris
        </p>
        <nav
            class="flex flex-wrap items-center gap-1"
            aria-label="Navigasi halaman"
        >
            <template v-for="(link, index) in links" :key="index">
                <Link
                    v-if="link.url"
                    :href="link.url"
                    preserve-scroll
                    :class="[
                        'inline-flex min-h-[36px] min-w-[36px] items-center justify-center rounded-lg border px-2 font-semibold',
                        link.active
                            ? 'border-cartoon-outline bg-primary text-primary-foreground'
                            : 'border-border bg-card text-foreground hover:bg-secondary',
                    ]"
                    v-html="link.label"
                />
                <span
                    v-else
                    class="inline-flex min-h-[36px] min-w-[36px] items-center justify-center rounded-lg border border-border bg-muted px-2 text-muted-foreground"
                    v-html="link.label"
                />
            </template>
        </nav>
    </div>
</template>
