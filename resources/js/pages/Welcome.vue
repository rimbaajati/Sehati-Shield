<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import {
    ArrowRight,
    LockKeyhole,
    Play,
    ShieldCheck,
    Sparkles,
    UserPlus,
} from '@lucide/vue';
import { computed } from 'vue';
import AppLogo from '@/components/AppLogo.vue';
import CartoonIcon, {
    type CartoonIconName,
} from '@/components/CartoonIcon.vue';
import ResearchInfoDialog from '@/components/ResearchInfoDialog.vue';
import { beranda, login, register } from '@/routes';
import { show as showConsent } from '@/routes/consent';
import { show as showPrivacy } from '@/routes/privacy';

const page = usePage();
const user = computed(() => page.props.auth.user);
const flashStatus = computed(() => page.props.flash?.status);

const gameModes: {
    title: string;
    subtitle: string;
    badge: string;
    icon: CartoonIconName;
    tintClass: string;
}[] = [
    {
        title: '6 Modul Cerita',
        subtitle: 'Materi bergambar & kuis',
        badge: 'Level 1–6',
        icon: 'book',
        tintClass: 'bg-[#fef3c7] border-[#ea580c]',
    },
    {
        title: 'Teka-Teki Silang',
        subtitle: 'Tantangan 20 kata resmi',
        badge: '20 Poin',
        icon: 'puzzle',
        tintClass: 'bg-[#ccfbf1] border-[#0d9488]',
    },
    {
        title: '3 Mini-Game Seru',
        subtitle: 'Mitos vs Fakta & Perisai',
        badge: 'Arcade',
        icon: 'gamepad',
        tintClass: 'bg-[#ffe4f1] border-[#db2777]',
    },
];
</script>

<template>
    <Head title="Selamat Datang di SEHATI" />

    <div
        class="relative isolate flex min-h-dvh flex-col justify-between overflow-x-hidden px-4 py-5 text-foreground sm:px-6 sm:py-8"
    >
        <!-- Latar belakang ilustrasi game SEHATI -->
        <div class="absolute inset-0 z-0 bg-[#7c2d12]" aria-hidden="true" />
        <div
            class="absolute inset-0 z-0 bg-cover bg-center"
            style="background-image: url('/storage/images/sehati-sehat.jpg')"
            aria-hidden="true"
        />
        <div
            class="absolute inset-0 z-0 bg-[linear-gradient(135deg,rgba(63,29,13,0.82)_0%,rgba(124,45,18,0.68)_52%,rgba(234,88,12,0.52)_100%)]"
            aria-hidden="true"
        />

        <!-- Aksen cahaya dekoratif -->
        <div
            class="pointer-events-none absolute -top-24 -left-24 z-0 size-72 rounded-full bg-[#ff9924]/25 blur-3xl"
            aria-hidden="true"
        />
        <div
            class="pointer-events-none absolute -right-24 bottom-0 z-0 size-80 rounded-full bg-[#ff4fa3]/20 blur-3xl"
            aria-hidden="true"
        />

        <!-- Konten Utama -->
        <div
            class="relative z-10 mx-auto flex w-full max-w-5xl flex-1 flex-col justify-center gap-5 py-2 lg:grid lg:grid-cols-12 lg:items-center lg:gap-10"
        >
            <!-- Kolom Kiri: Title Showcase Game -->
            <div class="contents lg:col-span-7 lg:block lg:space-y-5">
                <section
                    class="order-1 space-y-4 text-center lg:order-none lg:text-left"
                >
                    <div
                        class="inline-flex max-w-full flex-wrap items-center justify-center gap-1.5 rounded-full border-2 border-[#111111] bg-[#fff9ec] px-3 py-1 text-[11px] font-extrabold tracking-wide text-[#2d1409] uppercase shadow-[0_3px_0_#111111] sm:gap-2 sm:px-3.5 sm:py-1.5 sm:text-xs"
                    >
                        <Sparkles
                            class="size-3.5 shrink-0 text-[#ea580c]"
                            aria-hidden="true"
                        />
                        <span>Game Edukasi Pencegahan Kanker Serviks</span>
                    </div>

                    <div
                        class="flex flex-col items-center gap-3 sm:flex-row sm:gap-4 lg:items-center"
                    >
                        <div
                            class="flex size-20 shrink-0 items-center justify-center rounded-full border-[4px] border-[#111111] bg-[radial-gradient(circle_at_50%_38%,#fff7ed_0%,#ffb347_45%,#f97316_75%,#ea580c_100%)] p-2 shadow-[0_5px_0_#111111,0_12px_24px_rgba(0,0,0,0.35)] sm:size-28 sm:p-2.5"
                        >
                            <AppLogo
                                variant="mark"
                                class="sehati-logo-cartoon-outline size-full object-contain"
                                alt="Logo SEHATI"
                            />
                        </div>

                        <div class="space-y-1 sm:space-y-1.5">
                            <h1
                                class="font-display text-3xl font-extrabold tracking-wide text-white drop-shadow-[0_3px_0_#111111] sm:text-5xl"
                            >
                                SEHATI
                            </h1>
                            <p
                                class="text-sm font-bold text-[#fef0d5] drop-shadow-[0_1.5px_0_rgba(17,17,17,0.75)] sm:text-lg"
                            >
                                Remaja Sehat, Bebas Kanker Serviks, Masa Depan
                                Cerah!
                            </p>
                        </div>
                    </div>

                    <p
                        class="mx-auto max-w-xl text-xs leading-relaxed font-medium text-white/95 drop-shadow-[0_1px_2px_rgba(17,17,17,0.7)] sm:text-base lg:mx-0"
                    >
                        Selesaikan petualangan belajar interaktif lewat cerita
                        bergambar, tantang dirimu di Teka-Teki Silang, dan raih
                        skor tertinggi di arena mini-game!
                    </p>
                </section>

                <!-- Kartu Fitur Mode Game -->
                <div
                    class="order-3 grid gap-2.5 sm:grid-cols-3 sm:gap-3 lg:mt-5"
                >
                    <article
                        v-for="mode in gameModes"
                        :key="mode.title"
                        class="flex items-center gap-3 rounded-2xl border-2 border-[#111111] bg-white/95 p-3 text-left shadow-[0_4px_0_#111111] backdrop-blur-sm transition hover:-translate-y-0.5 sm:flex-col sm:items-start sm:gap-2 sm:p-3.5"
                    >
                        <div
                            class="flex shrink-0 items-center justify-between sm:w-full"
                        >
                            <span
                                :class="[
                                    'inline-flex size-10 shrink-0 items-center justify-center rounded-xl border-2',
                                    mode.tintClass,
                                ]"
                            >
                                <CartoonIcon
                                    :name="mode.icon"
                                    size-class="size-6"
                                />
                            </span>
                            <span
                                class="hidden rounded-full border border-[#111111] bg-[#fff9ec] px-2 py-0.5 text-[10px] font-extrabold text-[#3f1d0d] sm:inline-flex"
                            >
                                {{ mode.badge }}
                            </span>
                        </div>
                        <div class="min-w-0 flex-1 sm:w-full">
                            <div
                                class="flex flex-wrap items-center justify-between gap-1.5"
                            >
                                <h2
                                    class="font-display text-sm font-extrabold text-[#2d1409]"
                                >
                                    {{ mode.title }}
                                </h2>
                                <span
                                    class="inline-flex rounded-full border border-[#111111] bg-[#fff9ec] px-2 py-0.5 text-[10px] font-extrabold text-[#3f1d0d] sm:hidden"
                                >
                                    {{ mode.badge }}
                                </span>
                            </div>
                            <p class="text-xs font-medium text-[#6d4735]">
                                {{ mode.subtitle }}
                            </p>
                        </div>
                    </article>
                </div>
            </div>

            <!-- Kolom Kanan: Kartu Lobby / Start Bermain -->
            <div
                class="order-2 mx-auto w-full max-w-md space-y-3 lg:order-none lg:col-span-5"
            >
                <div
                    v-if="flashStatus"
                    role="status"
                    class="rounded-2xl border-2 border-[#111111] bg-status-done-bg p-4 text-sm font-bold text-status-done-text shadow-[0_4px_0_#111111]"
                >
                    {{ flashStatus }}
                </div>

                <main
                    class="rounded-3xl border-[3px] border-[#111111] bg-white p-5 shadow-[0_8px_0_#111111,0_24px_48px_rgba(17,17,17,0.45)] sm:p-7"
                >
                    <div class="space-y-1.5 text-center sm:text-left">
                        <div
                            class="inline-flex items-center gap-1.5 rounded-full border border-[#ea580c]/30 bg-[#fef3c7] px-2.5 py-0.5 text-[11px] font-extrabold text-[#9a3412]"
                        >
                            <Play
                                class="size-3 fill-current"
                                aria-hidden="true"
                            />
                            <span>SIAP BERMAIN</span>
                        </div>
                        <h2
                            class="font-display text-2xl font-extrabold text-[#2d1409]"
                        >
                            Mulai Petualanganmu
                        </h2>
                        <p class="text-sm leading-relaxed text-[#6d4735]">
                            Masuk pakai <strong>username</strong> unikmu atau
                            buat akun baru hanya dengan nama panggilan dan kata
                            sandi. Tanpa email, tanpa nama asli.
                        </p>
                    </div>

                    <div v-if="user" class="mt-5 space-y-3">
                        <Link
                            :href="
                                user.has_consent === false
                                    ? showConsent()
                                    : beranda()
                            "
                            class="sehati-auth-pill-btn inline-flex min-h-[50px] w-full items-center justify-center gap-2 rounded-2xl border-2 border-[#111111] px-5 py-3 text-base font-extrabold tracking-wide text-white shadow-[0_4px_0_#111111] transition hover:-translate-y-0.5 active:translate-y-[2px] active:shadow-[0_1px_0_#111111]"
                        >
                            <span>
                                {{
                                    user.has_consent === false
                                        ? 'Lanjutkan ke Persetujuan'
                                        : 'Lanjut Bermain'
                                }}
                            </span>
                            <ArrowRight class="size-5" aria-hidden="true" />
                        </Link>
                    </div>

                    <div v-else class="mt-5 flex flex-col gap-3">
                        <Link
                            :href="register()"
                            class="sehati-auth-pill-btn inline-flex min-h-[50px] w-full items-center justify-center gap-2 rounded-2xl border-2 border-[#111111] px-5 py-3 text-base font-extrabold tracking-wide text-white shadow-[0_4px_0_#111111] transition hover:-translate-y-0.5 active:translate-y-[2px] active:shadow-[0_1px_0_#111111]"
                        >
                            <UserPlus class="size-5" aria-hidden="true" />
                            <span>Daftar Akun Baru</span>
                        </Link>

                        <Link
                            :href="login()"
                            class="inline-flex min-h-[48px] w-full items-center justify-center gap-2 rounded-2xl border-2 border-[#111111] bg-[#fff9ec] px-5 py-3 text-sm font-extrabold text-[#2d1409] shadow-[0_3px_0_#111111] transition hover:-translate-y-0.5 hover:bg-[#fef0d5] active:translate-y-[2px] active:shadow-[0_1px_0_#111111]"
                        >
                            <LockKeyhole class="size-4" aria-hidden="true" />
                            <span>Masuk dengan Username</span>
                        </Link>
                    </div>

                    <div
                        class="mt-5 flex items-start gap-2.5 rounded-2xl border-2 border-info-border bg-info-bg p-3.5 text-xs leading-relaxed font-semibold text-info-text"
                    >
                        <CartoonIcon
                            name="shield"
                            size-class="mt-0.5 size-5 shrink-0"
                        />
                        <p>
                            Data belajarmu dijaga privat: kami tidak
                            mengumpulkan email, alamat, kontak, atau lokasi.
                        </p>
                    </div>
                </main>
            </div>
        </div>

        <footer class="relative z-10 mt-6 space-y-2.5 text-center">
            <div class="flex justify-center">
                <span
                    class="inline-flex items-center rounded-2xl border-2 border-[#111111] bg-white px-3.5 py-1.5 shadow-[0_3px_0_#111111]"
                >
                    <img
                        src="/storage/images/Logo%20Keperawatan%20UMPKU.png"
                        alt="Logo Prodi Keperawatan UMPKU"
                        class="h-8 w-auto object-contain sm:h-9"
                    />
                </span>
            </div>
            <div class="flex flex-wrap items-center justify-center gap-2">
                <Link
                    :href="showPrivacy()"
                    class="inline-flex min-h-[44px] items-center gap-1.5 rounded-full bg-black/25 px-4 text-xs font-bold text-white backdrop-blur-xs transition hover:bg-black/40"
                >
                    <ShieldCheck class="size-4" aria-hidden="true" />
                    <span>Baca Kebijakan Privasi</span>
                </Link>
                <ResearchInfoDialog
                    button-label="Tentang & Tim Penelitian"
                    trigger-class="inline-flex min-h-[44px] items-center gap-1.5 rounded-full bg-black/25 px-4 text-xs font-bold text-white backdrop-blur-xs transition hover:bg-black/40"
                />
            </div>
            <p
                class="text-[11px] font-semibold text-white/90 drop-shadow-[0_1px_2px_rgba(17,17,17,0.75)]"
            >
                Peneliti: Nadia Anjilni Putri (NIM 1202306048) · Universitas
                Muhammadiyah PKU Surakarta
            </p>
        </footer>
    </div>
</template>
