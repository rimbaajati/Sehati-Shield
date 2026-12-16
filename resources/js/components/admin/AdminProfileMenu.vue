<script setup lang="ts">
import { Link, router, usePage } from '@inertiajs/vue3';
import { ChevronDown, LogOut, Settings, UserCircle2 } from '@lucide/vue';
import { computed } from 'vue';
import CartoonIcon from '@/components/CartoonIcon.vue';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { logout } from '@/routes';
import type { User } from '@/types/auth';

const props = withDefaults(
    defineProps<{
        /** Membuka menu saat dipasang — dipakai oleh pengujian komponen. */
        defaultOpen?: boolean;
    }>(),
    { defaultOpen: false },
);

const page = usePage();

const user = computed<User | null>(() => page.props.auth.user ?? null);

const currentPath = computed(() => page.url.split('?')[0] ?? '/admin');

const initials = computed(() => {
    const source = user.value?.name || user.value?.username || 'A';

    return source
        .split(/\s+/)
        .slice(0, 2)
        .map((part) => part.charAt(0).toUpperCase())
        .join('');
});

const handleLogout = (): void => {
    router.flushAll();
};

const itemClass =
    'min-h-[44px] cursor-pointer gap-2.5 px-2.5 py-2 text-sm font-semibold';

/** Menandai tombol profil saat salah satu tujuan dropdown sedang dibuka. */
const isActive = computed(
    () =>
        currentPath.value === '/admin/profil' ||
        currentPath.value.startsWith('/admin/pengaturan'),
);
</script>

<template>
    <DropdownMenu :default-open="props.defaultOpen">
        <DropdownMenuTrigger as-child>
            <button
                type="button"
                :class="[
                    'inline-flex min-h-[44px] items-center gap-2 rounded-xl border px-2.5 text-sm font-medium text-brand-on-gradient transition',
                    isActive
                        ? 'border-brand-on-gradient bg-brand-on-gradient/30 font-bold'
                        : 'border-brand-on-gradient/30 bg-brand-on-gradient/15 hover:bg-brand-on-gradient/25',
                ]"
                :aria-current="isActive ? 'page' : undefined"
                aria-label="Menu profil admin"
                data-test="admin-profile-trigger"
            >
                <span
                    class="flex size-7 items-center justify-center rounded-full border-2 border-brand-on-gradient/60 bg-brand-on-gradient/25 text-[11px] font-bold text-brand-on-gradient"
                    aria-hidden="true"
                >
                    {{ initials }}
                </span>
                <span class="hidden max-w-[10rem] truncate sm:inline">
                    {{ user?.name ?? user?.username }}
                </span>
                <ChevronDown class="size-4 opacity-80" aria-hidden="true" />
            </button>
        </DropdownMenuTrigger>

        <DropdownMenuContent
            align="end"
            :side-offset="8"
            class="w-60 rounded-xl border-2 border-cartoon-outline bg-card p-1.5 shadow-[var(--shadow-card)]"
            data-test="admin-profile-menu"
        >
            <DropdownMenuLabel class="px-2.5 py-2">
                <span class="block truncate text-sm font-bold text-foreground">
                    {{ user?.name ?? 'Admin' }}
                </span>
                <span
                    class="block truncate font-mono text-xs font-normal text-muted-foreground"
                >
                    @{{ user?.username }}
                </span>
            </DropdownMenuLabel>

            <DropdownMenuSeparator class="bg-border" />

            <DropdownMenuItem as-child :class="itemClass">
                <Link
                    href="/admin/profil"
                    class="flex w-full items-center gap-2.5"
                >
                    <UserCircle2 class="size-4" aria-hidden="true" />
                    <span>Profil</span>
                </Link>
            </DropdownMenuItem>

            <DropdownMenuItem as-child :class="itemClass">
                <Link
                    href="/admin/pengaturan"
                    class="flex w-full items-center gap-2.5"
                >
                    <Settings class="size-4" aria-hidden="true" />
                    <span>Pengaturan</span>
                </Link>
            </DropdownMenuItem>

            <DropdownMenuSeparator class="bg-border" />

            <DropdownMenuItem as-child variant="destructive" :class="itemClass">
                <Link
                    :href="logout()"
                    method="post"
                    as="button"
                    class="flex w-full items-center gap-2.5 text-left"
                    data-test="admin-logout"
                    @click="handleLogout"
                >
                    <LogOut class="size-4" aria-hidden="true" />
                    <span>Keluar</span>
                </Link>
            </DropdownMenuItem>
        </DropdownMenuContent>
    </DropdownMenu>
</template>
