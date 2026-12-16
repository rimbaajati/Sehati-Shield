<script setup lang="ts">
import { Link, router, usePage } from '@inertiajs/vue3';
import { LogOut, ShieldCheck, UserCircle2 } from '@lucide/vue';
import { computed } from 'vue';
import BottomNav from '@/components/BottomNav.vue';
import DesktopNav from '@/components/DesktopNav.vue';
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

    return ['Beranda', 'Belajar', 'Tts', 'Hasil'].includes(page.component);
});

const handleLogout = () => {
    router.flushAll();
};
</script>

<template>
    <div class="flex min-h-dvh flex-col bg-background text-foreground">
        <header class="sehati-header-gradient shadow-[var(--shadow-card)]">
            <div
                class="mx-auto flex w-full max-w-4xl items-center justify-between gap-2 px-4 py-3 sm:px-6"
            >
                <Link
                    :href="beranda()"
                    class="inline-flex min-h-[44px] items-center gap-2.5 font-semibold text-brand-on-gradient"
                >
                    <span
                        class="flex size-9 items-center justify-center rounded-xl border border-brand-on-gradient/30 bg-brand-on-gradient/15 text-base font-bold"
                        aria-hidden="true"
                    >
                        S
                    </span>
                    <div class="leading-tight">
                        <span class="block text-base font-bold tracking-tight">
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
                        aria-label="Profil akun"
                        class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center gap-1.5 rounded-xl border border-brand-on-gradient/30 bg-brand-on-gradient/15 px-3 text-sm font-medium text-brand-on-gradient transition hover:bg-brand-on-gradient/25"
                        data-test="header-profile-link"
                    >
                        <UserCircle2 class="size-5" aria-hidden="true" />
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

        <DesktopNav v-if="showMainNav" />

        <main
            :class="[
                'mx-auto w-full max-w-4xl flex-1 px-4 py-5 sm:px-6',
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
                class="mx-auto flex w-full max-w-4xl flex-wrap items-center justify-between gap-2 px-4 py-3 text-xs text-muted-foreground sm:px-6"
            >
                <span>SEHATI — Edukasi Pencegahan Kanker Serviks</span>
                <Link
                    :href="showPrivacy()"
                    class="inline-flex min-h-[44px] items-center gap-1.5 font-medium text-primary underline underline-offset-4"
                >
                    <ShieldCheck class="size-4" aria-hidden="true" />
                    <span>Kebijakan Privasi</span>
                </Link>
            </div>
        </footer>

        <BottomNav v-if="showMainNav" />
    </div>
</template>
