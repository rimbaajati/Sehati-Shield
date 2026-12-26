<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import AppHeader from '@/components/AppHeader.vue';
import AdminProfileMenu from '@/components/admin/AdminProfileMenu.vue';
import CartoonIcon from '@/components/CartoonIcon.vue';
import ResearchInfoDialog from '@/components/ResearchInfoDialog.vue';
import type { AdminShared } from '@/types/admin';

const page = usePage();

const admin = computed<AdminShared | null>(
    () => (page.props.admin as AdminShared | null) ?? null,
);
const nav = computed(() => admin.value?.nav ?? []);

const currentPath = computed(() => page.url.split('?')[0] ?? '/admin');

const isActive = (href: string): boolean => {
    if (href === '/admin') {
        return (
            currentPath.value === '/admin' || currentPath.value === '/admin/'
        );
    }

    return (
        currentPath.value === href || currentPath.value.startsWith(href + '/')
    );
};

const flashStatus = computed<string | null>(
    () =>
        (page.props.flash as { status?: string | null } | undefined)?.status ??
        null,
);
</script>

<template>
    <div class="flex min-h-dvh flex-col bg-background text-foreground">
        <div class="sticky top-0 z-30">
            <AppHeader
                brand-href="/admin"
                badge-text="Panel Admin"
                badge-icon="shield"
            >
                <template #actions>
                    <AdminProfileMenu />
                </template>
            </AppHeader>

            <!-- Navigasi atas: pola yang sama dengan DesktopNav peserta. -->
            <nav
                aria-label="Navigasi panel admin"
                class="border-b-2 border-cartoon-outline bg-card/95 backdrop-blur-sm"
                data-test="admin-nav-bar"
            >
                <div
                    class="mx-auto flex w-full max-w-5xl items-center gap-1.5 overflow-x-auto px-4 py-2 sm:px-6"
                >
                    <Link
                        v-for="item in nav"
                        :key="item.key"
                        :href="item.href"
                        :aria-current="isActive(item.href) ? 'page' : undefined"
                        :class="[
                            'inline-flex min-h-[44px] shrink-0 items-center justify-center gap-1.5 rounded-xl border-2 px-3 py-2 text-sm transition',
                            isActive(item.href)
                                ? 'border-cartoon-outline bg-status-active-bg font-bold text-status-active-text shadow-[0_3px_0_var(--color-card-lip)]'
                                : 'border-transparent font-semibold text-text-muted hover:bg-secondary hover:text-foreground',
                        ]"
                        :data-test="`admin-nav-${item.key}`"
                    >
                        <CartoonIcon :name="item.icon" size-class="size-5" />
                        <span class="whitespace-nowrap">{{ item.label }}</span>
                    </Link>
                </div>
            </nav>
        </div>

        <main
            class="mx-auto w-full max-w-5xl flex-1 space-y-5 px-4 py-5 sm:px-6"
        >
            <div
                v-if="flashStatus"
                class="rounded-xl border border-status-done-border bg-status-done-bg px-4 py-3 text-sm font-medium text-status-done-text"
                role="status"
                data-test="admin-flash"
            >
                {{ flashStatus }}
            </div>

            <slot />
        </main>

        <footer class="border-t border-border bg-card/60">
            <div
                class="mx-auto flex w-full max-w-5xl flex-wrap items-center justify-between gap-2 px-4 py-3 text-xs text-muted-foreground sm:px-6"
            >
                <span>
                    SEHATI - Panel Admin · Universitas Muhammadiyah PKU
                    Surakarta
                </span>
                <ResearchInfoDialog button-label="Tentang & Tim Penguji" />
            </div>
        </footer>
    </div>
</template>
