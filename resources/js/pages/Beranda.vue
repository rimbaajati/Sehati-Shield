<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import {
    AlertCircle,
    ArrowRight,
    Award,
    BarChart3,
    BookOpen,
    CheckCircle2,
    Compass,
    Grid2x2,
    Lock,
    ShieldCheck,
    Sparkles,
    UserCircle2,
} from '@lucide/vue';
import { computed } from 'vue';
import JourneyCard from '@/components/JourneyCard.vue';
import ProgressBar from '@/components/ProgressBar.vue';
import { index as belajarIndex } from '@/routes/belajar';
import { show as showHasil } from '@/routes/hasil';
import { show as showPrivacy } from '@/routes/privacy';
import { edit as editProfile } from '@/routes/profile';
import { show as showTts } from '@/routes/tts';
import type { JourneyStatus, JourneyStep } from '@/types/journey';

const props = defineProps<{
    className: string | null;
    journeyStatus: JourneyStatus;
}>();

const page = usePage();
const user = computed(() => page.props.auth.user);
const journeyLockMessage = computed(() => page.props.flash?.journey_lock);

const allDone = computed(
    () =>
        props.journeyStatus.pretestTerkirim &&
        props.journeyStatus.semuaModulSelesai &&
        props.journeyStatus.crosswordSelesai &&
        props.journeyStatus.posttestTerkirim,
);

const activeStep = computed<JourneyStep>(() => {
    return (
        props.journeyStatus.steps.find((s) => s.status === 'berjalan') ??
        props.journeyStatus.steps[props.journeyStatus.steps.length - 1]
    );
});

const completedModulesCount = computed(
    () =>
        props.journeyStatus.modules.filter((m) => m.status === 'selesai')
            .length,
);

const currentModule = computed(
    () =>
        props.journeyStatus.modules.find((m) => m.status === 'berjalan') ??
        props.journeyStatus.modules[props.journeyStatus.modules.length - 1] ??
        null,
);

const heroCopy = computed(() => {
    if (allDone.value) {
        return {
            badge: 'Semua Tahap Selesai',
            title: 'Perjalanan Belajarmu Lengkap!',
            description:
                'Hebat! Kamu sudah menuntaskan pretest, 5 modul, teka-teki silang, dan posttest. Buka ringkasan hasilmu sekarang.',
            ctaLabel: 'Lihat Hasil Belajar',
            ctaHref: showHasil.url(),
        };
    }

    const step = activeStep.value;
    switch (step.key) {
        case 'pretest':
            return {
                badge: 'Langkah 1 • Aktif',
                title: step.label,
                description:
                    'Mulai dengan mengisi kuesioner singkat sesuai perasaanmu. Tidak ada jawaban benar atau salah.',
                ctaLabel: 'Mulai Pretest',
                ctaHref: step.href,
            };
        case 'modul':
            return {
                badge: 'Langkah 2 • Aktif',
                title: currentModule.value
                    ? `Modul ${currentModule.value.number}: ${currentModule.value.title}`
                    : step.label,
                description:
                    'Baca kartu materi singkat lalu kerjakan kuis ringan untuk membuka modul berikutnya secara bertahap.',
                ctaLabel: 'Lanjut Belajar',
                ctaHref: step.href,
            };
        case 'crossword':
            return {
                badge: 'Langkah 3 • Aktif',
                title: step.label,
                description:
                    'Ulangi kata kunci pencegahan kanker serviks lewat papan Teka-Teki Silang interaktif untuk membuka Posttest.',
                ctaLabel: 'Mainkan TTS',
                ctaHref: step.href,
            };
        case 'posttest':
            return {
                badge: 'Langkah 4 • Aktif',
                title: step.label,
                description:
                    'Langkah terakhir! Bagikan bagaimana perasaanmu setelah mempelajari seluruh materi di SEHATI.',
                ctaLabel: 'Mulai Posttest',
                ctaHref: step.href,
            };
    }
});

const quickShortcuts = computed(() => [
    {
        key: 'belajar',
        label: 'Belajar',
        sub: `${completedModulesCount.value}/5 Modul`,
        href: belajarIndex.url(),
        icon: BookOpen,
        toneClass:
            'border-status-active-border bg-status-active-bg text-status-active-text',
    },
    {
        key: 'tts',
        label: 'TTS',
        sub: props.journeyStatus.crosswordSelesai
            ? 'Selesai'
            : props.journeyStatus.semuaModulSelesai
              ? 'Siap main'
              : 'Terkunci',
        href: showTts.url(),
        icon: Grid2x2,
        toneClass: 'border-warning-border bg-warning-bg text-warning-text',
    },
    {
        key: 'hasil',
        label: 'Hasil',
        sub: `${props.journeyStatus.progressPercent}%`,
        href: showHasil.url(),
        icon: BarChart3,
        toneClass: 'border-info-border bg-info-bg text-info-text',
    },
    {
        key: 'profil',
        label: 'Profil',
        sub: user.value?.username ?? 'Akun',
        href: editProfile.url(),
        icon: UserCircle2,
        toneClass:
            'border-status-done-border bg-status-done-bg text-status-done-text',
    },
]);
</script>

<template>
    <Head title="Beranda" />

    <div class="space-y-6">
        <div
            v-if="journeyLockMessage"
            role="alert"
            class="flex items-start gap-3 rounded-[var(--radius-card)] border-2 border-warning-border bg-warning-bg p-4 text-sm text-warning-text shadow-[var(--shadow-card)]"
            data-test="journey-lock-banner"
        >
            <AlertCircle class="mt-0.5 size-5 shrink-0" aria-hidden="true" />
            <p class="leading-relaxed font-semibold">
                {{ journeyLockMessage }}
            </p>
        </div>

        <!-- Baris Sapaan Atas (gaya header bento) -->
        <section
            aria-label="Sapaan peserta"
            class="flex flex-wrap items-center justify-between gap-3"
            data-test="beranda-greeting-row"
        >
            <div class="space-y-1">
                <h1 class="text-2xl font-extrabold text-foreground sm:text-3xl">
                    Halo, {{ user?.name ?? 'Teman' }}!
                </h1>
                <p class="text-sm font-medium text-text-secondary">
                    Remaja Sehat, Bebas Kanker Serviks, Masa Depan Cerah!
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <span
                    class="inline-flex min-h-[38px] items-center gap-1.5 rounded-full border-2 border-cartoon-outline bg-card px-3.5 py-1 text-xs font-bold text-foreground shadow-[0_3px_0_var(--color-card-lip)]"
                >
                    <span>@</span>
                    <strong data-test="beranda-username">
                        {{ user?.username }}
                    </strong>
                </span>

                <span
                    v-if="className"
                    class="inline-flex min-h-[38px] items-center rounded-full border-2 border-info-border bg-info-bg px-3.5 py-1 text-xs font-bold text-info-text"
                >
                    Kelas: {{ className }}
                </span>

                <Link
                    :href="showPrivacy()"
                    class="inline-flex min-h-[44px] items-center gap-1.5 rounded-full border-2 border-border bg-card px-3.5 py-1.5 text-xs font-bold text-primary transition hover:bg-secondary"
                >
                    <ShieldCheck class="size-4" aria-hidden="true" />
                    <span>Privasi</span>
                </Link>
            </div>
        </section>

        <!-- Bento Hero: Langkah Aktif Utama (kiri) + Progres & Modul (kanan) -->
        <section
            aria-label="Sorotan langkah belajar"
            class="grid gap-4 lg:grid-cols-12"
            data-test="beranda-hero-bento"
        >
            <!-- Kartu Hero Utama -->
            <article
                class="sehati-card flex flex-col justify-between gap-5 p-5 sm:p-6 lg:col-span-8"
                data-test="beranda-hero-card"
            >
                <div class="space-y-3">
                    <div class="flex flex-wrap items-center gap-2">
                        <span
                            :class="[
                                'inline-flex items-center gap-1.5 rounded-full border-2 px-3 py-1 text-xs font-extrabold tracking-wide uppercase',
                                allDone
                                    ? 'border-status-done-border bg-status-done-bg text-status-done-text'
                                    : 'border-status-active-border bg-status-active-bg text-status-active-text',
                            ]"
                        >
                            <Award
                                v-if="allDone"
                                class="size-3.5"
                                aria-hidden="true"
                            />
                            <Sparkles
                                v-else
                                class="size-3.5"
                                aria-hidden="true"
                            />
                            <span>{{ heroCopy.badge }}</span>
                        </span>

                        <span class="text-xs font-semibold text-text-muted">
                            {{ activeStep.progressText }}
                        </span>
                    </div>

                    <h2
                        class="text-xl leading-tight font-extrabold text-foreground sm:text-2xl"
                    >
                        {{ heroCopy.title }}
                    </h2>

                    <p
                        class="max-w-2xl text-sm leading-relaxed text-text-secondary"
                    >
                        {{ heroCopy.description }}
                    </p>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3">
                    <Link
                        :href="heroCopy.ctaHref"
                        class="sehati-btn-primary inline-flex min-h-[44px] items-center justify-center gap-2 rounded-2xl px-6 py-2.5 text-sm font-bold"
                        data-test="beranda-hero-cta"
                    >
                        <span>{{ heroCopy.ctaLabel }}</span>
                        <ArrowRight class="size-4" aria-hidden="true" />
                    </Link>

                    <div class="flex items-center gap-1.5">
                        <span
                            v-for="(step, idx) in journeyStatus.steps"
                            :key="step.key"
                            :title="`${step.label}: ${step.status}`"
                            :class="[
                                'inline-flex size-8 items-center justify-center rounded-full border-2 text-xs font-extrabold',
                                step.status === 'selesai'
                                    ? 'border-status-done-border bg-status-done-bg text-status-done-text'
                                    : step.status === 'berjalan'
                                      ? 'border-status-active-border bg-status-active-bg text-status-active-text'
                                      : 'border-status-locked-border bg-status-locked-bg text-status-locked-text',
                            ]"
                        >
                            <CheckCircle2
                                v-if="step.status === 'selesai'"
                                class="size-4"
                                aria-hidden="true"
                            />
                            <Lock
                                v-else-if="step.status === 'terkunci'"
                                class="size-3.5"
                                aria-hidden="true"
                            />
                            <span v-else>{{ idx + 1 }}</span>
                            <span class="sr-only">
                                {{ step.label }}: {{ step.status }}
                            </span>
                        </span>
                    </div>
                </div>
            </article>

            <!-- Tumpukan 2 Kartu Samping -->
            <div class="grid gap-4 sm:grid-cols-2 lg:col-span-4 lg:grid-cols-1">
                <!-- Kartu Persentase Progres (pengganti kartu 27° Sunny) -->
                <article
                    class="sehati-card flex flex-col justify-between gap-3 bg-info-bg p-5"
                    data-test="beranda-progress-card"
                >
                    <div class="flex items-baseline justify-between gap-2">
                        <span
                            class="text-xs font-extrabold tracking-wide text-info-text uppercase"
                        >
                            Total Kemajuan
                        </span>
                        <span
                            class="text-3xl font-extrabold text-info-text"
                            aria-hidden="true"
                        >
                            {{ journeyStatus.progressPercent }}%
                        </span>
                    </div>

                    <ProgressBar
                        :value="journeyStatus.progressPercent"
                        label="Progres Perjalanan Belajarmu"
                    />
                </article>

                <!-- Kartu Ringkasan Modul (pengganti Upcoming Trip) -->
                <article
                    class="sehati-card flex flex-col justify-between gap-3 bg-warning-bg/75 p-5"
                    data-test="beranda-module-summary"
                >
                    <div class="flex items-center justify-between gap-2">
                        <span
                            class="text-xs font-extrabold tracking-wide text-warning-text uppercase"
                        >
                            Ringkasan Modul
                        </span>
                        <span
                            class="rounded-full border border-warning-border bg-card px-2.5 py-0.5 text-xs font-bold text-warning-text"
                        >
                            {{ completedModulesCount }} / 5 Selesai
                        </span>
                    </div>

                    <p
                        class="line-clamp-2 text-sm leading-snug font-bold text-foreground"
                    >
                        {{
                            journeyStatus.pretestTerkirim
                                ? currentModule
                                    ? `Modul ${currentModule.number}: ${currentModule.title}`
                                    : 'Siap belajar 5 modul'
                                : 'Terbuka setelah kamu menyelesaikan Pretest'
                        }}
                    </p>

                    <Link
                        :href="belajarIndex.url()"
                        class="inline-flex min-h-[44px] items-center justify-between rounded-xl border-2 border-cartoon-outline bg-card px-3.5 py-2 text-xs font-bold text-foreground shadow-[0_3px_0_var(--color-card-lip)] transition hover:bg-secondary"
                    >
                        <span>Lihat Daftar Modul</span>
                        <ArrowRight class="size-4" aria-hidden="true" />
                    </Link>
                </article>
            </div>
        </section>

        <!-- Baris 4 Kartu Sejajar: Perjalanan Belajarmu (pengganti Popular Destinations) -->
        <section aria-labelledby="journey-heading" class="space-y-3">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2
                        id="journey-heading"
                        class="text-lg font-extrabold text-foreground sm:text-xl"
                    >
                        Perjalanan Belajarmu
                    </h2>
                    <p class="text-xs text-text-muted">
                        Ikuti 4 tahap berurutan dari Pretest sampai Posttest.
                    </p>
                </div>

                <Link
                    :href="showHasil.url()"
                    class="inline-flex min-h-[44px] items-center gap-1.5 rounded-full border-2 border-border bg-card px-4 py-1.5 text-xs font-bold text-foreground transition hover:bg-secondary"
                >
                    <span>Lihat Hasil</span>
                    <ArrowRight class="size-3.5" aria-hidden="true" />
                </Link>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <JourneyCard
                    v-for="(step, index) in journeyStatus.steps"
                    :key="step.key"
                    :step="step"
                    :step-number="index + 1"
                />
            </div>
        </section>

        <!-- Bento Bawah: Catatan Semangat + 4 Pintasan + Peta Topik 5 Modul -->
        <section
            aria-label="Pintasan dan peta topik"
            class="grid gap-4 lg:grid-cols-12"
            data-test="beranda-bottom-bento"
        >
            <!-- Kartu Kutipan / Dukungan (kiri) -->
            <article
                class="sehati-card flex flex-col justify-between gap-4 bg-status-active-bg/55 p-5 sm:p-6 lg:col-span-6"
                data-test="beranda-inspiration-card"
            >
                <div class="space-y-2.5">
                    <span
                        class="inline-flex items-center gap-1.5 rounded-full border border-status-active-border bg-card px-3 py-1 text-xs font-bold text-status-active-text"
                    >
                        <Sparkles class="size-3.5" aria-hidden="true" />
                        <span>Catatan Semangat SEHATI</span>
                    </span>
                    <blockquote
                        class="text-base leading-relaxed font-bold text-foreground sm:text-lg"
                    >
                        "Merawat kesehatan dimulai dari rasa ingin tahu yang
                        berani dan informasi yang tepat."
                    </blockquote>
                    <p class="text-xs leading-relaxed text-text-secondary">
                        Pelajari materi sesuai ritmemu sendiri. Tidak ada nilai
                        lulus atau gagal pada pretest, posttest, maupun kuis.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2.5 pt-1">
                    <Link
                        :href="editProfile.url()"
                        class="inline-flex min-h-[44px] items-center gap-1.5 rounded-xl border-2 border-cartoon-outline bg-card px-4 py-2 text-xs font-bold text-foreground shadow-[0_3px_0_var(--color-card-lip)] transition hover:bg-secondary"
                    >
                        <UserCircle2 class="size-4" aria-hidden="true" />
                        <span>Kelola Akun</span>
                    </Link>
                    <Link
                        :href="showPrivacy.url()"
                        class="inline-flex min-h-[44px] items-center gap-1.5 rounded-xl border-2 border-cartoon-outline bg-card px-4 py-2 text-xs font-bold text-primary shadow-[0_3px_0_var(--color-card-lip)] transition hover:bg-secondary"
                    >
                        <ShieldCheck class="size-4" aria-hidden="true" />
                        <span>Kebijakan Privasi</span>
                    </Link>
                </div>
            </article>

            <!-- Kanan: 4 Pintasan Ikon + Kartu Peta Topik 5 Modul -->
            <div class="flex flex-col gap-4 lg:col-span-6">
                <div
                    class="grid grid-cols-2 gap-3 sm:grid-cols-4"
                    data-test="beranda-quick-shortcuts"
                >
                    <Link
                        v-for="item in quickShortcuts"
                        :key="item.key"
                        :href="item.href"
                        class="sehati-card flex min-h-[44px] flex-col items-center justify-center gap-1.5 p-3 text-center transition hover:-translate-y-0.5"
                        :data-test="`beranda-shortcut-${item.key}`"
                    >
                        <span
                            :class="[
                                'flex size-10 items-center justify-center rounded-xl border-2',
                                item.toneClass,
                            ]"
                            aria-hidden="true"
                        >
                            <component :is="item.icon" class="size-5" />
                        </span>
                        <span class="text-xs font-extrabold text-foreground">
                            {{ item.label }}
                        </span>
                        <span class="text-[11px] font-semibold text-text-muted">
                            {{ item.sub }}
                        </span>
                    </Link>
                </div>

                <article
                    class="sehati-card flex flex-1 flex-col justify-between gap-3 bg-info-bg/55 p-5"
                    data-test="beranda-module-map-card"
                >
                    <div class="flex items-start justify-between gap-3">
                        <div class="space-y-1">
                            <h3
                                class="flex items-center gap-1.5 text-base font-extrabold text-foreground"
                            >
                                <Compass
                                    class="size-4 text-info-text"
                                    aria-hidden="true"
                                />
                                <span>Peta 5 Modul Belajar</span>
                            </h3>
                            <p class="text-xs text-text-secondary">
                                Pantau modul yang sudah selesai dan yang siap
                                dibuka berikutnya.
                            </p>
                        </div>

                        <Link
                            :href="belajarIndex.url()"
                            class="inline-flex min-h-[44px] shrink-0 items-center gap-1 rounded-xl border-2 border-cartoon-outline bg-card px-3.5 py-2 text-xs font-bold text-foreground shadow-[0_3px_0_var(--color-card-lip)] transition hover:bg-secondary"
                        >
                            <span>Buka</span>
                            <ArrowRight class="size-3.5" aria-hidden="true" />
                        </Link>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <span
                            v-for="mod in journeyStatus.modules"
                            :key="mod.number"
                            :class="[
                                'inline-flex items-center gap-1.5 rounded-xl border-2 px-3 py-1 text-xs font-bold',
                                mod.status === 'selesai'
                                    ? 'border-status-done-border bg-status-done-bg text-status-done-text'
                                    : mod.status === 'berjalan'
                                      ? 'border-status-active-border bg-status-active-bg text-status-active-text'
                                      : 'border-status-locked-border bg-card text-status-locked-text',
                            ]"
                        >
                            <span>Modul {{ mod.number }}</span>
                            <CheckCircle2
                                v-if="mod.status === 'selesai'"
                                class="size-3.5"
                                aria-hidden="true"
                            />
                            <Lock
                                v-else-if="mod.status === 'terkunci'"
                                class="size-3"
                                aria-hidden="true"
                            />
                        </span>
                    </div>
                </article>
            </div>
        </section>
    </div>
</template>
