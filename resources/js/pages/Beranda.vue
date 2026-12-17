<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { AlertCircle, ArrowRight, ChevronRight } from '@lucide/vue';
import { computed, onMounted, onUnmounted, ref } from 'vue';
import CartoonIcon, {
    type CartoonIconName,
} from '@/components/CartoonIcon.vue';
import JourneyCard from '@/components/JourneyCard.vue';
import ProgressBar from '@/components/ProgressBar.vue';
import { index as belajarIndex } from '@/routes/belajar';
import { index as gameIndex } from '@/routes/game';
import { show as showHasil } from '@/routes/hasil';
import { show as showPrivacy } from '@/routes/privacy';
import { edit as editProfile } from '@/routes/profile';
import type {
    JourneyStepKey,
    JourneyStatus,
    JourneyStep,
} from '@/types/journey';

const props = defineProps<{
    className: string | null;
    journeyStatus: JourneyStatus;
}>();

const page = usePage();
const user = computed(() => page.props.auth.user);
const journeyLockMessage = computed(() => page.props.flash?.journey_lock);

const galleryImages = [
    {
        id: 'klinik',
        src: '/storage/images/sehati-klinik.jpg',
        alt: 'Ilustrasi tenaga kesehatan menjelaskan edukasi kesehatan bersama remaja',
    },
    {
        id: 'belajar',
        src: '/storage/images/sehati-belajar.jpg',
        alt: 'Ilustrasi dua remaja belajar membaca buku dan tablet bersama',
    },
    {
        id: 'sehat',
        src: '/storage/images/sehati-sehat.jpg',
        alt: 'Ilustrasi dua remaja berolahraga dan membawa buah sehat di sekolah',
    },
] as const;

const healthTips = [
    {
        title: 'Tips Hari Ini',
        text: 'Cari informasi kesehatan dari sumber tepercaya dan jangan ragu bertanya kepada orang dewasa yang kamu percaya.',
        icon: 'sparkles' as CartoonIconName,
        tone: 'bg-status-active-bg text-status-active-text',
    },
    {
        title: 'Kebiasaan Sehat',
        text: 'Pilih makanan bergizi, bergerak aktif, dan jaga kebersihan diri sebagai langkah kecil setiap hari.',
        icon: 'gamepad' as CartoonIconName,
        tone: 'bg-info-bg text-info-text',
    },
    {
        title: 'Berani Bertanya',
        text: 'Pertanyaan tentang kesehatan itu wajar. Guru, orang tua, dan tenaga kesehatan siap membantu.',
        icon: 'compass' as CartoonIconName,
        tone: 'bg-warning-bg text-warning-text',
    },
    {
        title: 'Jaga Diri',
        text: 'Kenali tubuhmu, dengarkan sinyalnya, dan pilih tindakan yang mendukung kesehatanmu.',
        icon: 'shield' as CartoonIconName,
        tone: 'bg-status-done-bg text-status-done-text',
    },
] as const;

const activeTipIndex = ref(0);
const activeTip = computed(
    () => healthTips[activeTipIndex.value] ?? healthTips[0],
);
let tipTimer: ReturnType<typeof setInterval> | null = null;

onMounted(() => {
    tipTimer = setInterval(() => {
        activeTipIndex.value = (activeTipIndex.value + 1) % healthTips.length;
    }, 6000);
});

onUnmounted(() => {
    if (tipTimer) clearInterval(tipTimer);
});

const selectedHeroIndex = ref(0);
const activeHeroImage = computed(
    () => galleryImages[selectedHeroIndex.value] ?? galleryImages[0],
);

const stepImages: Record<JourneyStepKey, { src: string; alt: string }> = {
    pretest: galleryImages[0],
    modul: galleryImages[1],
    crossword: galleryImages[2],
    posttest: galleryImages[0],
};

const allDone = computed(
    () =>
        props.journeyStatus.pretestTerkirim &&
        props.journeyStatus.semuaModulSelesai &&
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

const nextMission = computed(() => {
    if (!props.journeyStatus.pretestTerkirim) {
        return {
            title: 'Misi Berikutnya',
            text: 'Selesaikan pretest untuk memulai perjalanan belajarmu.',
            label: 'Mulai Pretest',
            href: '/pretest',
            icon: 'pencil' as CartoonIconName,
        };
    }

    if (!props.journeyStatus.semuaModulSelesai) {
        const module = currentModule.value;
        return {
            title: 'Misi Berikutnya',
            text: module
                ? `Baca materi Modul ${module.number} lalu selesaikan kuis TTS-nya.`
                : 'Lanjutkan modul belajar berikutnya.',
            label: 'Lanjut Belajar',
            href: '/belajar',
            icon: 'gamepad' as CartoonIconName,
        };
    }

    if (!props.journeyStatus.posttestTerkirim) {
        return {
            title: 'Misi Berikutnya',
            text: 'Semua modul selesai. Bagikan perasaanmu lewat posttest.',
            label: 'Mulai Posttest',
            href: '/posttest',
            icon: 'award' as CartoonIconName,
        };
    }

    return {
        title: 'Misi Selesai',
        text: 'Perjalanan belajarmu lengkap. Lihat ringkasan hasilmu.',
        label: 'Lihat Hasil',
        href: showHasil.url(),
        icon: 'check' as CartoonIconName,
    };
});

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

const quickShortcuts = computed<
    Array<{
        key: string;
        label: string;
        sub: string;
        href: string;
        icon: CartoonIconName;
        toneClass: string;
    }>
>(() => [
    {
        key: 'belajar',
        label: 'Belajar',
        sub: `${completedModulesCount.value}/5 Modul`,
        href: belajarIndex.url(),
        icon: 'book',
        toneClass:
            'border-status-active-border bg-status-active-bg text-status-active-text',
    },
    {
        key: 'game',
        label: 'Game',
        sub: 'TTS & Mini-Game',
        href: gameIndex.url(),
        icon: 'gamepad',
        toneClass: 'border-warning-border bg-warning-bg text-warning-text',
    },
    {
        key: 'hasil',
        label: 'Hasil',
        sub: `${props.journeyStatus.progressPercent}%`,
        href: showHasil.url(),
        icon: 'chart',
        toneClass: 'border-info-border bg-info-bg text-info-text',
    },
    {
        key: 'profil',
        label: 'Profil',
        sub: user.value?.username ?? 'Akun',
        href: editProfile.url(),
        icon: 'user',
        toneClass:
            'border-status-done-border bg-status-done-bg text-status-done-text',
    },
]);
</script>

<template>
    <Head title="Beranda" />

    <div class="min-w-0 space-y-4 sm:space-y-6">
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

        <!-- Baris Sapaan Atas (ringkas di mobile, lengkap di tablet/desktop) -->
        <section
            aria-label="Sapaan peserta"
            class="flex flex-col gap-2.5 sm:flex-row sm:flex-wrap sm:items-center sm:justify-between sm:gap-3"
            data-test="beranda-greeting-row"
        >
            <div class="min-w-0 space-y-0.5 sm:space-y-1">
                <h1 class="text-xl font-extrabold text-foreground sm:text-3xl">
                    Halo, {{ user?.name ?? 'Teman' }}!
                </h1>
                <p
                    class="text-xs leading-relaxed font-medium text-text-secondary sm:text-sm"
                >
                    Remaja Sehat, Bebas Kanker Serviks, Masa Depan Cerah!
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-1.5 sm:gap-2">
                <span
                    class="inline-flex min-h-[36px] items-center gap-1 rounded-full border-2 border-cartoon-outline bg-card px-3 py-1 text-xs font-bold text-foreground shadow-[0_3px_0_var(--color-card-lip)] sm:min-h-[40px] sm:px-4"
                >
                    <span>@</span>
                    <strong data-test="beranda-username">
                        {{ user?.username }}
                    </strong>
                </span>

                <span
                    v-if="className"
                    class="inline-flex min-h-[36px] items-center rounded-full border-2 border-info-border bg-info-bg px-3 py-1 text-xs font-bold text-info-text sm:min-h-[40px] sm:px-3.5"
                >
                    Kelas: {{ className }}
                </span>

                <Link
                    :href="editProfile.url()"
                    aria-label="Profil peserta"
                    class="hidden size-11 items-center justify-center rounded-full border-2 border-cartoon-outline bg-card text-foreground shadow-[0_3px_0_var(--color-card-lip)] transition hover:bg-secondary sm:inline-flex"
                >
                    <CartoonIcon name="user" size-class="size-6" />
                </Link>
            </div>
        </section>

        <!-- Bento Hero: Kartu Ilustrasi Utama (kiri) + Kartu Progres & Modul Aktif (kanan) -->
        <section
            aria-label="Sorotan langkah belajar"
            class="grid min-w-0 gap-3 sm:gap-4 lg:grid-cols-12"
            data-test="beranda-hero-bento"
        >
            <!-- Kartu Hero Utama Berilustrasi -->
            <article
                class="sehati-card relative min-h-[250px] min-w-0 overflow-hidden sm:min-h-[300px] lg:col-span-8 lg:min-h-[340px]"
                data-test="beranda-hero-card"
            >
                <img
                    :src="activeHeroImage.src"
                    :alt="activeHeroImage.alt"
                    class="absolute inset-0 size-full object-cover"
                />

                <div
                    class="sehati-hero-scrim relative z-10 flex h-full min-h-[250px] flex-col justify-between gap-4 p-4 sm:min-h-[300px] sm:gap-5 sm:p-6 lg:min-h-[340px]"
                >
                    <div class="max-w-lg space-y-2">
                        <div
                            class="flex flex-wrap items-center justify-between gap-2"
                        >
                            <span
                                :class="[
                                    'inline-flex items-center gap-1.5 rounded-full border-2 border-cartoon-outline px-2.5 py-0.5 text-[11px] font-extrabold tracking-wide uppercase sm:px-3 sm:py-1 sm:text-xs',
                                    allDone
                                        ? 'bg-status-done-bg text-status-done-text'
                                        : 'bg-warning-bg text-warning-text',
                                ]"
                            >
                                <CartoonIcon
                                    :name="allDone ? 'award' : 'sparkles'"
                                    size-class="size-4"
                                />
                                <span>{{ heroCopy.badge }}</span>
                            </span>

                            <span
                                class="rounded-full border-2 border-cartoon-outline bg-card/95 px-2.5 py-0.5 text-[11px] font-bold text-foreground sm:hidden"
                            >
                                {{ activeStep.progressText }}
                            </span>
                        </div>

                        <h2
                            class="text-lg leading-tight font-extrabold break-words sm:text-3xl"
                        >
                            {{ heroCopy.title }}
                        </h2>

                        <p
                            class="text-xs leading-relaxed opacity-95 sm:text-sm"
                        >
                            {{ heroCopy.description }}
                        </p>

                        <div class="pt-1">
                            <Link
                                :href="heroCopy.ctaHref"
                                class="sehati-btn-primary inline-flex min-h-[44px] w-full items-center justify-center gap-2 rounded-full px-5 py-2.5 text-sm font-bold sm:w-auto sm:px-6"
                                data-test="beranda-hero-cta"
                            >
                                <span>{{ heroCopy.ctaLabel }}</span>
                                <ArrowRight class="size-4" aria-hidden="true" />
                            </Link>
                        </div>
                    </div>

                    <!-- Deret Mini Thumbnail Ilustrasi (gaya strip lingkaran bawah di Santorini) -->
                    <div
                        class="flex flex-wrap items-center justify-between gap-2 sm:gap-3"
                    >
                        <div class="flex items-center gap-2">
                            <button
                                v-for="(img, index) in galleryImages"
                                :key="img.id"
                                type="button"
                                :aria-label="`Tampilkan ilustrasi ${index + 1}`"
                                :aria-pressed="selectedHeroIndex === index"
                                :class="[
                                    'size-11 overflow-hidden rounded-full border-2 transition focus:outline-none',
                                    selectedHeroIndex === index
                                        ? 'scale-105 border-warning-border ring-2 ring-card'
                                        : 'border-card/90 opacity-85 hover:opacity-100',
                                ]"
                                @click="selectedHeroIndex = index"
                            >
                                <img
                                    :src="img.src"
                                    :alt="img.alt"
                                    class="size-full object-cover"
                                />
                            </button>

                            <span
                                class="inline-flex size-11 items-center justify-center rounded-full border-2 border-cartoon-outline bg-card text-xs font-extrabold text-foreground shadow-[0_2px_0_var(--color-card-lip)]"
                                title="4 Tahap Belajar"
                            >
                                4★
                            </span>
                        </div>

                        <span
                            class="hidden rounded-full border-2 border-cartoon-outline bg-card/95 px-3 py-1 text-xs font-bold text-foreground sm:inline-flex"
                        >
                            {{ activeStep.progressText }}
                        </span>
                    </div>
                </div>
            </article>

            <!-- Tumpukan 2 Kartu Samping -->
            <div
                class="grid min-w-0 gap-3 sm:grid-cols-2 sm:gap-4 lg:col-span-4 lg:grid-cols-1"
            >
                <!-- Kartu Progres Berilustrasi (pengganti kartu 27° Sunny) -->
                <article
                    class="sehati-card relative min-w-0 overflow-hidden"
                    data-test="beranda-progress-card"
                >
                    <img
                        src="/storage/images/sehati-sehat.jpg"
                        alt="Ilustrasi aktivitas sehat"
                        class="absolute inset-0 size-full object-cover"
                    />
                    <div
                        class="sehati-teal-scrim relative z-10 flex h-full flex-col justify-between gap-3 p-5"
                    >
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <p
                                    class="text-3xl leading-none font-extrabold text-info-text"
                                    aria-hidden="true"
                                >
                                    {{ journeyStatus.progressPercent }}%
                                </p>
                                <p
                                    class="mt-1 text-xs font-extrabold text-info-text"
                                >
                                    Progres Belajarmu
                                </p>
                            </div>
                            <span
                                class="rounded-full border-2 border-cartoon-outline bg-card px-2.5 py-0.5 text-[11px] font-extrabold text-foreground"
                            >
                                {{ completedModulesCount }}/5 Modul
                            </span>
                        </div>

                        <ProgressBar
                            :value="journeyStatus.progressPercent"
                            label="Progres Perjalanan Belajarmu"
                        />
                    </div>
                </article>

                <!-- Kartu Modul Aktif (pengganti Upcoming Trip) -->
                <article
                    class="sehati-card flex min-w-0 flex-col justify-between gap-3 overflow-hidden bg-card p-4 sm:p-5"
                    data-test="beranda-module-summary"
                >
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="text-sm font-extrabold text-foreground">
                            Modul Aktif
                        </h3>
                        <Link
                            :href="belajarIndex.url()"
                            class="inline-flex min-h-[36px] items-center gap-1 text-xs font-bold text-primary transition hover:opacity-80"
                        >
                            <span>Lihat Semua</span>
                            <ArrowRight class="size-3.5" aria-hidden="true" />
                        </Link>
                    </div>

                    <Link
                        :href="belajarIndex.url()"
                        class="flex min-h-[44px] items-center gap-3 rounded-2xl border-2 border-border bg-secondary/70 p-2.5 transition hover:bg-secondary"
                    >
                        <img
                            src="/storage/images/sehati-belajar.jpg"
                            alt="Ilustrasi belajar modul"
                            class="size-14 shrink-0 rounded-xl border-2 border-cartoon-outline object-cover"
                        />
                        <div class="min-w-0 flex-1 space-y-0.5">
                            <p
                                class="truncate text-sm font-extrabold text-foreground"
                            >
                                {{
                                    journeyStatus.pretestTerkirim
                                        ? currentModule
                                            ? `Modul ${currentModule.number}`
                                            : 'Semua Modul'
                                        : 'Pretest Terlebih Dulu'
                                }}
                            </p>
                            <p
                                class="truncate text-xs font-medium text-text-secondary"
                            >
                                {{
                                    journeyStatus.pretestTerkirim &&
                                    currentModule
                                        ? currentModule.title
                                        : 'Buka modul bertahap'
                                }}
                            </p>
                        </div>
                        <span
                            class="flex size-9 shrink-0 items-center justify-center rounded-full border-2 border-cartoon-outline bg-card text-foreground"
                            aria-hidden="true"
                        >
                            <ChevronRight class="size-4" />
                        </span>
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
                        Ikuti {{ journeyStatus.steps.length }} tahap berurutan
                        dari Pretest sampai Posttest.
                    </p>
                </div>

                <Link
                    :href="showHasil.url()"
                    class="inline-flex min-h-[44px] items-center gap-1.5 rounded-full border-2 border-cartoon-outline bg-card px-4 py-1.5 text-xs font-bold text-foreground shadow-[0_3px_0_var(--color-card-lip)] transition hover:bg-secondary"
                >
                    <span>Lihat Hasil</span>
                    <ArrowRight class="size-3.5" aria-hidden="true" />
                </Link>
            </div>

            <div class="grid gap-3 sm:grid-cols-2 sm:gap-4 lg:grid-cols-4">
                <JourneyCard
                    v-for="(step, index) in journeyStatus.steps"
                    :key="step.key"
                    :step="step"
                    :step-number="index + 1"
                    :image-url="stepImages[step.key].src"
                    :image-alt="stepImages[step.key].alt"
                />
            </div>
        </section>

        <!-- Bento Bawah: Inspirasi + Bar Akun/Privasi (kiri) & 4 Pintasan + Peta Modul (kanan) -->
        <section
            aria-label="Pintasan dan peta topik"
            class="grid min-w-0 gap-4 lg:grid-cols-12"
            data-test="beranda-bottom-bento"
        >
            <!-- Kolom Kiri (pengganti Travel Inspiration + mini bar bawah) -->
            <div class="flex min-w-0 flex-col gap-4 lg:col-span-6">
                <article
                    class="sehati-card relative flex-1 overflow-hidden"
                    data-test="beranda-inspiration-card"
                >
                    <img
                        src="/storage/images/sehati-belajar.jpg"
                        alt="Ilustrasi belajar bersama"
                        class="absolute inset-0 size-full object-cover"
                    />
                    <div
                        class="sehati-light-scrim relative z-10 flex h-full flex-col justify-between gap-3 p-5 sm:p-6"
                    >
                        <div class="space-y-2">
                            <transition name="tip-swap" mode="out-in">
                                <div
                                    :key="activeTipIndex"
                                    class="space-y-2"
                                    data-test="health-tip"
                                >
                                    <span
                                        :class="[
                                            'inline-flex items-center gap-1.5 rounded-full border-2 border-cartoon-outline px-3 py-1 text-xs font-extrabold',
                                            activeTip.tone,
                                        ]"
                                    >
                                        <CartoonIcon
                                            :name="activeTip.icon"
                                            size-class="size-4"
                                        />
                                        <span>Catatan Semangat SEHATI</span>
                                    </span>
                                    <h2
                                        class="text-lg leading-snug font-extrabold text-foreground sm:text-xl"
                                    >
                                        {{ activeTip.title }}
                                    </h2>
                                    <p
                                        class="text-sm leading-relaxed font-semibold text-text-secondary"
                                    >
                                        {{ activeTip.text }}
                                    </p>
                                    <div
                                        class="flex items-center gap-1 pt-1"
                                        aria-label="Tips kesehatan"
                                    >
                                        <span
                                            v-for="(_, index) in healthTips"
                                            :key="index"
                                            :class="[
                                                'h-1.5 rounded-full transition-all duration-300',
                                                index === activeTipIndex
                                                    ? 'w-6 bg-brand-rose'
                                                    : 'w-1.5 bg-cartoon-outline/35',
                                            ]"
                                        />
                                    </div>
                                </div>
                            </transition>
                        </div>

                        <div
                            class="mt-4 rounded-2xl border-2 border-cartoon-outline bg-card/90 p-3 shadow-[0_3px_0_var(--color-card-lip)]"
                            data-test="next-mission"
                        >
                            <div class="flex items-start gap-2.5">
                                <div
                                    class="flex size-9 shrink-0 items-center justify-center rounded-xl border-2 border-cartoon-outline bg-warning-bg"
                                >
                                    <CartoonIcon
                                        :name="nextMission.icon"
                                        size-class="size-5"
                                    />
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p
                                        class="text-xs font-extrabold text-foreground"
                                    >
                                        {{ nextMission.title }}
                                    </p>
                                    <p
                                        class="mt-0.5 text-xs leading-relaxed text-text-secondary"
                                    >
                                        {{ nextMission.text }}
                                    </p>
                                </div>
                                <a
                                    :href="nextMission.href"
                                    class="inline-flex min-h-[36px] shrink-0 items-center rounded-xl border-2 border-cartoon-outline bg-primary px-3 text-[11px] font-extrabold text-primary-foreground shadow-[0_2px_0_var(--color-btn-primary-lip)] transition hover:-translate-y-0.5"
                                    >{{ nextMission.label }}</a
                                >
                            </div>
                        </div>
                    </div>
                </article>

                <!-- Bar Ringkas Akun & Privasi (pengganti posisi strip mini bawah) -->
                <div
                    class="sehati-card flex flex-wrap items-center justify-between gap-3 bg-card p-3.5"
                >
                    <div class="flex min-w-0 items-center gap-3">
                        <img
                            src="/storage/images/sehati-klinik.jpg"
                            alt="Avatar SEHATI"
                            class="size-12 shrink-0 rounded-xl border-2 border-cartoon-outline object-cover"
                        />
                        <div class="min-w-0">
                            <p
                                class="truncate text-sm font-extrabold text-foreground"
                            >
                                Akun &amp; Privasi
                            </p>
                            <p class="truncate text-xs text-text-muted">
                                Data terjaga untuk @{{ user?.username }}
                            </p>
                        </div>
                    </div>

                    <div class="flex w-full items-center gap-2 sm:w-auto">
                        <Link
                            :href="editProfile.url()"
                            class="inline-flex min-h-[44px] flex-1 items-center justify-center gap-1.5 rounded-xl border-2 border-cartoon-outline bg-secondary px-3.5 py-2 text-xs font-bold text-foreground transition hover:bg-muted sm:flex-initial"
                        >
                            <CartoonIcon name="user" size-class="size-4" />
                            <span>Profil</span>
                        </Link>
                        <Link
                            :href="showPrivacy.url()"
                            class="inline-flex min-h-[44px] flex-1 items-center justify-center gap-1.5 rounded-xl border-2 border-cartoon-outline bg-info-bg px-3.5 py-2 text-xs font-bold text-info-text transition hover:opacity-90 sm:flex-initial"
                        >
                            <CartoonIcon name="shield" size-class="size-4" />
                            <span>Privasi</span>
                        </Link>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan (pengganti 4 ikon cepat + Explore the Map) -->
            <div class="flex min-w-0 flex-col gap-4 lg:col-span-6">
                <div
                    class="grid grid-cols-2 gap-3 sm:grid-cols-4"
                    data-test="beranda-quick-shortcuts"
                >
                    <Link
                        v-for="item in quickShortcuts"
                        :key="item.key"
                        :href="item.href"
                        class="sehati-card flex min-h-[44px] min-w-0 flex-col items-center justify-center gap-1.5 p-3 text-center transition hover:-translate-y-0.5"
                        :data-test="`beranda-shortcut-${item.key}`"
                    >
                        <span
                            :class="[
                                'flex size-11 items-center justify-center rounded-xl border-2',
                                item.toneClass,
                            ]"
                            aria-hidden="true"
                        >
                            <CartoonIcon
                                :name="item.icon"
                                size-class="size-7"
                            />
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
                    class="sehati-card relative min-w-0 flex-1 overflow-hidden"
                    data-test="beranda-module-map-card"
                >
                    <img
                        src="/storage/images/sehati-sehat.jpg"
                        alt="Ilustrasi peta belajar SEHATI"
                        class="absolute inset-0 size-full object-cover"
                    />
                    <div
                        class="sehati-light-scrim relative z-10 flex h-full flex-col justify-between gap-4 p-5"
                    >
                        <div class="space-y-1.5">
                            <h3
                                class="flex items-center gap-1.5 text-base font-extrabold text-foreground"
                            >
                                <CartoonIcon
                                    name="compass"
                                    size-class="size-5"
                                />
                                <span>Peta 5 Modul Belajar</span>
                            </h3>
                            <p class="text-xs font-medium text-text-secondary">
                                Pantau modul yang sudah selesai dan yang siap
                                dibuka berikutnya.
                            </p>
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
                                <CartoonIcon
                                    v-if="mod.status === 'selesai'"
                                    name="check"
                                    size-class="size-4"
                                />
                                <CartoonIcon
                                    v-else-if="mod.status === 'terkunci'"
                                    name="lock"
                                    size-class="size-3.5"
                                />
                            </span>
                        </div>

                        <div>
                            <Link
                                :href="belajarIndex.url()"
                                class="inline-flex min-h-[44px] w-full items-center justify-center gap-1.5 rounded-full border-2 border-cartoon-outline bg-card px-4 py-2 text-xs font-extrabold text-foreground shadow-[0_3px_0_var(--color-card-lip)] transition hover:bg-secondary sm:w-auto"
                            >
                                <span>Buka Peta Modul</span>
                                <ArrowRight
                                    class="size-3.5"
                                    aria-hidden="true"
                                />
                            </Link>
                        </div>
                    </div>
                </article>
            </div>
        </section>
    </div>
</template>

<style scoped>
.tip-swap-enter-active,
.tip-swap-leave-active {
    transition:
        opacity 280ms ease,
        transform 280ms ease;
}
.tip-swap-enter-from {
    opacity: 0;
    transform: translateY(10px) rotate(-1deg);
}
.tip-swap-leave-to {
    opacity: 0;
    transform: translateY(-10px) rotate(1deg);
}
</style>
