<script setup lang="ts">
import { Link, router, usePage } from '@inertiajs/vue3';
import { LogOut } from '@lucide/vue';
import { computed } from 'vue';
import BottomNav from '@/components/BottomNav.vue';
import AppLogo from '@/components/AppLogo.vue';
import CartoonIcon from '@/components/CartoonIcon.vue';
import DesktopNav from '@/components/DesktopNav.vue';
import {
    MAIN_NAV_COMPONENTS,
    resolveMainNavTab,
    resolveMainNavTabFromComponent,
    type MainNavTabKey,
} from '@/composables/useMainNav';
import { beranda, logout } from '@/routes';
import { show as showPrivacy } from '@/routes/privacy';
import { edit as editProfile } from '@/routes/profile';

const page = usePage();
const user = computed(() => page.props.auth.user);

const isParticipant = computed(() => user.value?.role === 'peserta');

const showMainNav = computed(() => {
    if (!isParticipant.value) {
        return false;
    }

    return (MAIN_NAV_COMPONENTS as readonly string[]).includes(page.component);
});

const activeMainTab = computed<MainNavTabKey>(
    () =>
        resolveMainNavTabFromComponent(page.component) ??
        resolveMainNavTab(undefined, page.url),
);

const isProfilePage = computed(() => page.component === 'Profile');

const handleLogout = () => {
    router.flushAll();
};
</script>

<template>
    <div class="flex min-h-dvh flex-col bg-background text-foreground">
        <header class="sehati-header-gradient shadow-[var(--shadow-card)]">
            <div
                class="mx-auto flex w-full max-w-5xl items-center justify-between gap-2 px-4 py-3 sm:px-6"
            >
                <Link
                    :href="beranda()"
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
                    <div class="leading-tight">
                        <span
                            class="block font-display text-base font-bold tracking-tight"
                        >
                            SEHATI
                        </span>
                        <span
                            v-if="user"
                            class="block text-xs text-brand-on-gradient/90"
                            data-test="header-username"
                        >
                            @{{ user.username }}
                        </span>
                    </div>
                </Link>

                <nav
                    aria-label="Navigasi akun"
                    class="flex items-center gap-1.5"
                >
                    <Link
                        v-if="isParticipant"
                        :href="editProfile()"
                        :aria-current="isProfilePage ? 'page' : undefined"
                        aria-label="Profil akun"
                        :class="[
                            'inline-flex min-h-[44px] min-w-[44px] items-center justify-center gap-1.5 rounded-xl border px-3 text-sm font-medium text-brand-on-gradient transition',
                            isProfilePage
                                ? 'border-brand-on-gradient bg-brand-on-gradient/30 font-bold'
                                : 'border-brand-on-gradient/30 bg-brand-on-gradient/15 hover:bg-brand-on-gradient/25',
                        ]"
                        data-test="header-profile-link"
                    >
                        <CartoonIcon name="user" size-class="size-5" />
                        <span class="hidden sm:inline">Profil</span>
                    </Link>

                    <Link
                        :href="logout()"
                        method="post"
                        as="button"
                        @click="handleLogout"
                        aria-label="Keluar dari akun"
                        class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center gap-1.5 rounded-xl border border-brand-on-gradient/30 bg-brand-on-gradient/10 px-3 text-sm font-medium text-brand-on-gradient transition hover:bg-brand-on-gradient/25"
                        data-test="logout-button"
                    >
                        <LogOut class="size-4" aria-hidden="true" />
                        <span>Keluar</span>
                    </Link>
                </nav>
            </div>
        </header>

        <DesktopNav
            v-if="showMainNav"
            :active-tab="activeMainTab"
            :current-path="page.url"
            :journey-summary="page.props.journey"
        />

        <main
            :class="[
                'mx-auto w-full max-w-5xl flex-1 px-4 py-5 sm:px-6',
                showMainNav ? 'pb-24 md:pb-8' : 'pb-8',
            ]"
        >
            <slot />
        </main>

        <footer
            :class="[
                'border-t border-border bg-card/60',
                showMainNav ? 'hidden md:block' : '',
            ]"
        >
            <div
                class="mx-auto flex w-full max-w-5xl flex-wrap items-center justify-between gap-2 px-4 py-3 text-xs text-muted-foreground sm:px-6"
            >
                <span>SEHATI — Edukasi Pencegahan Kanker Serviks</span>
                <Link
                    :href="showPrivacy()"
                    class="inline-flex min-h-[44px] items-center gap-1.5 font-medium text-primary underline underline-offset-4"
                >
                    <CartoonIcon name="shield" size-class="size-4" />
                    <span>Kebijakan Privasi</span>
                </Link>
            </div>
        </footer>

        <BottomNav
            v-if="showMainNav"
            :active-tab="activeMainTab"
            :current-path="page.url"
            :journey-summary="page.props.journey"
        />
    </div>
</template>
