<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import AppLogo from '@/components/AppLogo.vue';
import AdminProfileMenu from '@/components/admin/AdminProfileMenu.vue';
import CartoonIcon from '@/components/CartoonIcon.vue';
import type { AdminShared } from '@/types/admin';
import type { User } from '@/types/auth';

const page = usePage();

const user = computed<User | null>(() => page.props.auth.user ?? null);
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
        <header class="sehati-header-gradient">
            <div
                class="mx-auto flex w-full max-w-5xl items-center justify-between gap-3 px-4 py-3 sm:px-6"
            >
                <Link
                    href="/admin"
                    class="inline-flex min-h-[44px] items-center gap-2.5 font-semibold text-brand-on-gradient"
                >
                    <span
                        class="flex size-10 items-center justify-center rounded-xl border-2 border-cartoon-outline bg-card p-1 shadow-[0_2px_0_var(--color-card-lip)]"
                        aria-hidden="true"
                    >
                        <AppLogo
                            variant="mark"
                            class="size-full object-contain"
                            alt=""
                        />
                    </span>
                    <span class="leading-tight">
                        <span
                            class="block font-display text-base font-bold tracking-tight"
                        >
                            SEHATI
                        </span>
                        <span class="block text-xs text-brand-on-gradient/90">
                            @{{ user?.username }} · Panel Admin
                        </span>
                    </span>
                </Link>

                <AdminProfileMenu />
            </div>
        </header>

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
                class="mx-auto w-full max-w-5xl px-4 py-3 text-xs text-muted-foreground sm:px-6"
            >
                SEHATI — Panel Admin · Data ekspor selalu teranonimkan (P-0001)
            </div>
        </footer>
    </div>
</template>
