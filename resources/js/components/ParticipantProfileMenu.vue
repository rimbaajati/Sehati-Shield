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
import { edit as editProfile } from '@/routes/profile';
import type { User } from '@/types/auth';

const props = withDefaults(
    defineProps<{
        defaultOpen?: boolean;
    }>(),
    { defaultOpen: false },
);

const page = usePage();
const user = computed<User | null>(() => page.props.auth.user ?? null);

const isProfileActive = computed(() => page.component === 'Profile');

const handleLogout = (): void => {
    router.flushAll();
};

const itemClass =
    'min-h-[44px] cursor-pointer gap-2.5 px-2.5 py-2 text-sm font-semibold';
</script>

<template>
    <DropdownMenu :default-open="props.defaultOpen">
        <DropdownMenuTrigger as-child>
            <button
                type="button"
                :class="[
                    'inline-flex min-h-[44px] items-center justify-center gap-1.5 rounded-xl border-2 border-cartoon-outline px-3 text-sm font-extrabold shadow-[0_3px_0_var(--color-cartoon-outline)] transition [text-shadow:none] hover:-translate-y-0.5 active:translate-y-[1px] active:shadow-[0_1px_0_var(--color-cartoon-outline)]',
                    isProfileActive
                        ? 'bg-[#ffe4f1] text-[#831843]'
                        : 'bg-[#fff9ec] text-[#2d1409] hover:bg-white',
                ]"
                :aria-current="isProfileActive ? 'page' : undefined"
                aria-label="Menu profil peserta"
                data-test="header-profile-link"
            >
                <CartoonIcon name="user" size-class="size-5" />
                <span class="[text-shadow:none]">Profil</span>
                <ChevronDown class="size-4 opacity-80" aria-hidden="true" />
            </button>
        </DropdownMenuTrigger>

        <DropdownMenuContent
            align="end"
            :side-offset="8"
            class="w-60 rounded-xl border-2 border-cartoon-outline bg-card p-1.5 shadow-[var(--shadow-card)]"
            data-test="participant-profile-menu"
        >
            <DropdownMenuLabel class="px-2.5 py-2">
                <span class="block truncate text-sm font-bold text-foreground">
                    {{ user?.name ?? 'Peserta' }}
                </span>
                <span
                    v-if="user?.username"
                    class="block truncate font-mono text-xs font-normal text-muted-foreground"
                >
                    @{{ user.username }}
                </span>
            </DropdownMenuLabel>

            <DropdownMenuSeparator class="bg-border/30" />

            <DropdownMenuItem as-child :class="itemClass">
                <Link
                    :href="editProfile()"
                    class="flex w-full items-center gap-2.5"
                    data-test="participant-menu-profil"
                >
                    <UserCircle2 class="size-4" aria-hidden="true" />
                    <span>Profil</span>
                </Link>
            </DropdownMenuItem>

            <DropdownMenuItem as-child :class="itemClass">
                <Link
                    :href="`${editProfile.url()}#pengaturan`"
                    class="flex w-full items-center gap-2.5"
                    data-test="participant-menu-pengaturan"
                >
                    <Settings class="size-4" aria-hidden="true" />
                    <span>Pengaturan</span>
                </Link>
            </DropdownMenuItem>

            <DropdownMenuSeparator class="bg-border/30" />

            <DropdownMenuItem as-child variant="destructive" :class="itemClass">
                <Link
                    :href="logout()"
                    method="post"
                    as="button"
                    class="flex w-full items-center gap-2.5 text-left"
                    data-test="logout-button"
                    @click="handleLogout"
                >
                    <LogOut class="size-4" aria-hidden="true" />
                    <span>Keluar</span>
                </Link>
            </DropdownMenuItem>
        </DropdownMenuContent>
    </DropdownMenu>
</template>
