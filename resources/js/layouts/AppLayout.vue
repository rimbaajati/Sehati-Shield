<script setup lang="ts">
import { Link, router, usePage } from '@inertiajs/vue3';
import { LogOut } from '@lucide/vue';
import { computed } from 'vue';
import AppHeader from '@/components/AppHeader.vue';
import BottomNav from '@/components/BottomNav.vue';
import CartoonIcon from '@/components/CartoonIcon.vue';
import DesktopNav from '@/components/DesktopNav.vue';
import ParticipantProfileMenu from '@/components/ParticipantProfileMenu.vue';
import ResearchInfoDialog from '@/components/ResearchInfoDialog.vue';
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
            <AppHeader
                :brand-href="beranda()"
                :badge-text="journey ? `${journey.progressPercent}%` : null"
                badge-icon="sparkles"
                badge-mobile-hidden
            >
                <template #actions>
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
                </template>
            </AppHeader>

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
                'relative z-10 border-t border-border bg-card/85 backdrop-blur-xs',
                showMainNav ? 'hidden md:block' : '',
            ]"
        >
            <div
                class="mx-auto flex w-full max-w-5xl flex-wrap items-center justify-between gap-2 px-4 py-3 text-xs text-muted-foreground sm:px-6"
            >
                <span>SEHATI · Universitas Muhammadiyah PKU Surakarta</span>
                <div class="flex flex-wrap items-center gap-3">
                    <ResearchInfoDialog button-label="Tentang & Tim Penguji" />
                    <Link
                        :href="showPrivacy()"
                        class="inline-flex min-h-[44px] items-center gap-1.5 font-medium text-primary transition hover:opacity-80"
                    >
                        <CartoonIcon name="shield" size-class="size-4" />
                        <span>Kebijakan Privasi</span>
                    </Link>
                </div>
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
