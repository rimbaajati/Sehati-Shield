<script setup lang="ts">
import { Link, router, usePage } from '@inertiajs/vue3';
import { LogOut } from '@lucide/vue';
import { computed } from 'vue';
import AppLogo from '@/components/AppLogo.vue';
import BottomNav from '@/components/BottomNav.vue';
import CartoonIcon from '@/components/CartoonIcon.vue';
import DesktopNav from '@/components/DesktopNav.vue';
import ParticipantProfileMenu from '@/components/ParticipantProfileMenu.vue';
import {
    resolveMainNavTab,
    resolveMainNavTabFromComponent,
    type MainNavTabKey,
} from '@/composables/useMainNav';
import { beranda, logout } from '@/routes';
import { show as showPrivacy } from '@/routes/privacy';

const page = usePage();
const user = computed(() => page.props.auth.user);
const journey = computed(() => page.props.journey);

const isParticipant = computed(() => user.value?.role === 'peserta');

const showMainNav = computed(() => isParticipant.value);

const activeMainTab = computed<MainNavTabKey | null>(() => {
    const fromComponent = resolveMainNavTabFromComponent(page.component);
    if (fromComponent !== null) {
        return fromComponent;
    }

    if (page.component) {
        return null;
    }

    return resolveMainNavTab(undefined, page.url);
});

const handleLogout = () => {
    router.flushAll();
};
</script>

<template>
    <div class="flex min-h-dvh flex-col bg-background text-foreground">
        <div class="sticky top-0 z-30">
            <header
                class="sehati-header-gradient relative overflow-hidden shadow-[0_4px_0_rgba(63,29,13,0.16)]"
            >
                <div
                    class="pointer-events-none absolute -top-10 -left-10 size-36 rounded-full bg-white/15 blur-xl"
                    aria-hidden="true"
                />
                <div
                    class="pointer-events-none absolute -right-8 -bottom-10 size-40 rounded-full bg-[#ff4fa3]/30 blur-xl"
                    aria-hidden="true"
                />
                <div
                    class="pointer-events-none absolute top-2 right-1/3 size-3 rounded-full bg-white/25"
                    aria-hidden="true"
                />
                <div
                    class="pointer-events-none absolute bottom-2 left-1/3 size-2 rounded-full bg-white/20"
                    aria-hidden="true"
                />

                <div
                    class="relative mx-auto flex w-full max-w-5xl items-center justify-between gap-2 px-4 py-2.5 sm:px-6 sm:py-3"
                >
                    <Link
                        :href="beranda()"
                        class="group inline-flex min-h-[44px] items-center gap-3 font-semibold text-brand-on-gradient"
                    >
                        <AppLogo
                            variant="mark"
                            class="sehati-logo-cartoon-outline-sm size-11 shrink-0 object-contain transition-transform duration-150 group-hover:scale-105 group-hover:-rotate-3 sm:size-12"
                            alt=""
                            aria-hidden="true"
                        />
                        <div class="leading-tight">
                            <div class="flex items-center gap-2">
                                <span
                                    class="block font-display text-lg font-extrabold tracking-wide sm:text-xl"
                                >
                                    SEHATI
                                </span>
                                <span
                                    v-if="journey"
                                    class="hidden items-center gap-1 rounded-full border-[1.5px] border-cartoon-outline bg-[#fff9ec] px-2 py-0.5 text-[11px] font-extrabold text-[#3f1d0d] shadow-[0_2px_0_rgba(63,29,13,0.3)] [text-shadow:none] sm:inline-flex"
                                >
                                    <CartoonIcon
                                        name="sparkles"
                                        size-class="size-3.5"
                                    />
                                    <span>{{ journey.progressPercent }}%</span>
                                </span>
                            </div>
                            <span
                                v-if="user"
                                class="mt-0.5 inline-flex items-center rounded-full border border-cartoon-outline/75 bg-[#3f1d0d]/35 px-2.5 py-0.5 text-xs font-bold text-brand-on-gradient shadow-[inset_0_1px_0_rgba(255,255,255,0.2)]"
                                data-test="header-username"
                            >
                                @{{ user.username }}
                            </span>
                        </div>
                    </Link>

                    <nav
                        aria-label="Navigasi akun"
                        class="flex items-center gap-2"
                    >
                        <ParticipantProfileMenu v-if="isParticipant" />

                        <Link
                            v-else
                            :href="logout()"
                            method="post"
                            as="button"
                            @click="handleLogout"
                            aria-label="Keluar dari akun"
                            class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center gap-1.5 rounded-xl border-2 border-cartoon-outline bg-[#be125c] px-3 text-sm font-extrabold text-white shadow-[0_3px_0_var(--color-cartoon-outline)] transition hover:-translate-y-0.5 hover:bg-[#e11d74] active:translate-y-[1px] active:shadow-[0_1px_0_var(--color-cartoon-outline)]"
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
        </div>

        <main
            :class="[
                'mx-auto w-full max-w-5xl min-w-0 flex-1 px-4 py-5 sm:px-6',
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
                    class="inline-flex min-h-[44px] items-center gap-1.5 font-medium text-primary transition hover:opacity-80"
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
