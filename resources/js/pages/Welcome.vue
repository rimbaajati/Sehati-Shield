<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { ArrowRight, LockKeyhole, ShieldCheck, UserPlus } from '@lucide/vue';
import { computed } from 'vue';
import AppLogo from '@/components/AppLogo.vue';
import { beranda, login, register } from '@/routes';
import { show as showConsent } from '@/routes/consent';
import { show as showPrivacy } from '@/routes/privacy';

const page = usePage();
const user = computed(() => page.props.auth.user);
const flashStatus = computed(() => page.props.flash?.status);
</script>

<template>
    <Head title="Selamat Datang di SEHATI" />

    <div
        class="flex min-h-dvh flex-col items-center justify-center bg-background px-4 py-8 text-foreground sm:px-6"
    >
        <div class="w-full max-w-md space-y-5">
            <header
                class="sehati-header-gradient rounded-[var(--radius-card)] p-6 shadow-[var(--shadow-card)]"
            >
                <div class="flex flex-wrap items-center gap-3.5">
                    <span
                        class="inline-flex items-center rounded-2xl border-2 border-cartoon-outline bg-card px-3.5 py-2 shadow-[0_2px_0_var(--color-card-lip)]"
                    >
                        <AppLogo
                            variant="full"
                            class="h-9 w-auto object-contain"
                            alt="SEHATI"
                        />
                    </span>
                    <div>
                        <h1 class="sr-only">SEHATI</h1>
                        <p
                            class="text-sm font-medium text-brand-on-gradient/95"
                        >
                            Belajar Pencegahan Kanker Serviks untuk Remaja
                        </p>
                    </div>
                </div>

                <p
                    class="mt-4 text-sm leading-relaxed text-brand-on-gradient/95"
                >
                    Remaja Sehat, Bebas Kanker Serviks, Masa Depan Cerah!
                </p>
            </header>

            <div
                v-if="flashStatus"
                role="status"
                class="rounded-[var(--radius-card)] border border-status-done-border bg-status-done-bg p-4 text-sm font-medium text-status-done-text"
            >
                {{ flashStatus }}
            </div>

            <main class="sehati-card space-y-5 p-6">
                <div class="space-y-2">
                    <h2 class="text-lg font-semibold text-foreground">
                        Mulai Perjalanan Belajarmu
                    </h2>
                    <p class="text-sm leading-relaxed text-muted-foreground">
                        Masuk memakai <strong>username</strong> unikmu atau buat
                        akun baru hanya dengan nama panggilan dan kata sandi.
                        Tanpa email, tanpa nama asli.
                    </p>
                </div>

                <div v-if="user" class="space-y-3">
                    <Link
                        :href="
                            user.has_consent === false
                                ? showConsent()
                                : beranda()
                        "
                        class="sehati-btn-primary inline-flex w-full items-center justify-center gap-2 rounded-xl px-4 py-3 text-sm font-semibold"
                    >
                        <span>
                            {{
                                user.has_consent === false
                                    ? 'Lanjutkan ke Persetujuan'
                                    : 'Masuk ke Beranda'
                            }}
                        </span>
                        <ArrowRight class="size-4" aria-hidden="true" />
                    </Link>
                </div>

                <div v-else class="flex flex-col gap-3">
                    <Link
                        :href="register()"
                        class="sehati-btn-primary inline-flex w-full items-center justify-center gap-2 rounded-xl px-4 py-3 text-sm font-semibold"
                    >
                        <UserPlus class="size-4" aria-hidden="true" />
                        <span>Daftar Akun Baru</span>
                    </Link>

                    <Link
                        :href="login()"
                        class="inline-flex min-h-[44px] w-full items-center justify-center gap-2 rounded-xl border border-border bg-secondary px-4 py-3 text-sm font-semibold text-secondary-foreground transition hover:bg-muted"
                    >
                        <LockKeyhole class="size-4" aria-hidden="true" />
                        <span>Masuk dengan Username</span>
                    </Link>
                </div>

                <div
                    class="rounded-xl border border-info-border bg-info-bg p-3.5 text-xs leading-relaxed text-info-text"
                >
                    <p>
                        Data belajarmu dijaga privat: kami tidak mengumpulkan
                        email, alamat, kontak, atau lokasi.
                    </p>
                </div>
            </main>

            <footer class="text-center">
                <Link
                    :href="showPrivacy()"
                    class="inline-flex min-h-[44px] items-center gap-1.5 px-3 text-xs font-medium text-primary underline underline-offset-4"
                >
                    <ShieldCheck class="size-4" aria-hidden="true" />
                    <span>Baca Kebijakan Privasi</span>
                </Link>
            </footer>
        </div>
    </div>
</template>
