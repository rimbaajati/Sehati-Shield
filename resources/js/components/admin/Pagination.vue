<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import CartoonIcon from '@/components/CartoonIcon.vue';
import type { AdminPaginationLink } from '@/types/admin';

defineProps<{
    links: AdminPaginationLink[];
    total: number;
    from?: number | null;
    to?: number | null;
}>();

const isPrevious = (label: string): boolean =>
    /previous|pagination\.(previous|prev)|sebelum/i.test(
        label.replace(/<[^>]*>/g, ''),
    );

const isNext = (label: string): boolean =>
    /next|pagination\.(next|forward)|berikut/i.test(
        label.replace(/<[^>]*>/g, ''),
    );

const paginationLabel = (label: string): string => {
    if (isPrevious(label)) return 'Halaman sebelumnya';
    if (isNext(label)) return 'Halaman berikutnya';
    return label.replace(/<[^>]*>/g, '').trim();
};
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
                    :aria-label="paginationLabel(link.label)"
                    :title="paginationLabel(link.label)"
                    :class="[
                        'inline-flex min-h-[40px] min-w-[40px] items-center justify-center rounded-xl border-2 px-2 font-semibold transition hover:-translate-y-0.5',
                        link.active
                            ? 'border-cartoon-outline bg-primary text-primary-foreground shadow-[0_2px_0_var(--color-btn-primary-lip)]'
                            : 'border-border bg-card text-foreground hover:bg-secondary',
                    ]"
                >
                    <CartoonIcon
                        v-if="isPrevious(link.label)"
                        name="arrow-left"
                        size-class="size-6"
                    />
                    <CartoonIcon
                        v-else-if="isNext(link.label)"
                        name="arrow-right"
                        size-class="size-6"
                    />
                    <span v-else v-html="link.label" />
                </Link>
                <span
                    v-else
                    class="inline-flex min-h-[40px] min-w-[40px] items-center justify-center rounded-xl border-2 border-border bg-muted px-2 text-muted-foreground"
                    :aria-label="paginationLabel(link.label)"
                    :title="paginationLabel(link.label)"
                >
                    <CartoonIcon
                        v-if="isPrevious(link.label)"
                        name="arrow-left"
                        size-class="size-6"
                    />
                    <CartoonIcon
                        v-else-if="isNext(link.label)"
                        name="arrow-right"
                        size-class="size-6"
                    />
                    <span v-else v-html="paginationLabel(link.label)" />
                </span>
            </template>
        </nav>
    </div>
</template>
