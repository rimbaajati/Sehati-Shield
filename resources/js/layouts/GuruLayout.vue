<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import AppHeader from '@/components/AppHeader.vue';
import AdminProfileMenu from '@/components/admin/AdminProfileMenu.vue';
import CartoonIcon from '@/components/CartoonIcon.vue';
import ResearchInfoDialog from '@/components/ResearchInfoDialog.vue';

const page = usePage();

type GuruNavItem = {
    key: string;
    label: string;
    href: string;
    icon: 'chart' | 'user' | 'home';
};

const nav = computed<GuruNavItem[]>(
    () =>
        ((page.props.guru as { nav?: GuruNavItem[] } | null)?.nav ??
            []) as GuruNavItem[],
);

const currentPath = computed(() => page.url.split('?')[0] ?? '/guru');

const isActive = (href: string): boolean => {
    if (href === '/guru') {
        return currentPath.value === '/guru' || currentPath.value === '/guru/';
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
                brand-href="/guru"
                badge-text="Area Guru"
                badge-icon="shield"
            >
                <template #actions>
                    <AdminProfileMenu />
                </template>
            </AppHeader>

            <nav
                aria-label="Navigasi area guru"
                class="border-b-2 border-cartoon-outline bg-card/95 backdrop-blur-sm"
                data-test="guru-nav-bar"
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
                        :data-test="`guru-nav-${item.key}`"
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
                data-test="guru-flash"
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
                    SEHATI - Area Guru · Universitas Muhammadiyah PKU Surakarta
                </span>
                <ResearchInfoDialog button-label="Tentang & Tim Penguji" />
            </div>
        </footer>
    </div>
</template>
