<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Lock, Play, Star, Trophy } from '@lucide/vue';
import { computed } from 'vue';
import CartoonIcon, {
    type CartoonIconName,
} from '@/components/CartoonIcon.vue';
import { crossword, healthyShield, memoryMatch, mythFact } from '@/routes/game';
import { index as ttsIndex } from '@/routes/tts';
import type {
    CrosswordFullSummary,
    EnabledGamesMap,
    MiniGameStats,
    TtsHubSummary,
} from '@/types/game';

const props = defineProps<{
    ttsSummary: TtsHubSummary;
    crosswordFullSummary: CrosswordFullSummary;
    fullDurationSeconds?: number;
    enabledGames?: EnabledGamesMap;
    stats: {
        myth_fact: MiniGameStats;
        memory_match: MiniGameStats;
        healthy_shield: MiniGameStats;
    };
}>();

const isGameActive = (key: keyof EnabledGamesMap): boolean =>
    props.enabledGames?.[key] ?? true;

const fullDurationMinutes = computed(() =>
    Math.max(1, Math.round((props.fullDurationSeconds ?? 600) / 60)),
);

const toStars = (ratio: number): number => {
    if (ratio >= 0.99) return 3;
    if (ratio >= 0.6) return 2;
    if (ratio > 0) return 1;
    return 0;
};

const crosswordRatio = computed(() =>
    props.crosswordFullSummary.totalWords > 0
        ? props.crosswordFullSummary.correctWords /
          props.crosswordFullSummary.totalWords
        : 0,
);

const crosswordStars = computed(() =>
    props.crosswordFullSummary.completed ? 3 : toStars(crosswordRatio.value),
);

const ttsRatio = computed(() =>
    props.ttsSummary.totalModules > 0
        ? props.ttsSummary.completedModules / props.ttsSummary.totalModules
        : 0,
);

const mythRatio = computed(() => {
    const total = props.stats.myth_fact.total ?? 8;
    const best = props.stats.myth_fact.bestScore ?? 0;
    return total > 0 ? best / total : 0;
});

const shieldRatio = computed(() => {
    const total = props.stats.healthy_shield.total ?? 8;
    const best = props.stats.healthy_shield.bestScore ?? 0;
    return total > 0 ? best / total : 0;
});

const memoryStars = computed(() => {
    if (!props.stats.memory_match.completed) return 0;
    const moves = props.stats.memory_match.bestMoves ?? 99;
    if (moves <= 10) return 3;
    if (moves <= 15) return 2;
    return 1;
});

type ArcadeCardItem = {
    key: string;
    stageLabel: string;
    title: string;
    badge: string;
    description: string;
    href: string;
    icon: CartoonIconName;
    bannerClass: string;
    tileBgClass: string;
    badgeClass: string;
    barClass: string;
    statusText: string;
    progressPercent: number;
    stars: number;
    plays: number;
    isLocked: boolean;
    lockHint?: string;
};

const arcadeGames = computed<ArcadeCardItem[]>(() => [
    {
        key: 'tts',
        stageLabel: 'STAGE 1',
        title: 'Kuis TTS per Modul',
        badge: '6 Level Wajib',
        description:
            'Taklukkan teka-teki silang di akhir setiap modul belajar (Modul 1–6) untuk membuka level berikutnya.',
        href: ttsIndex.url(),
        icon: 'puzzle',
        bannerClass: 'bg-[linear-gradient(135deg,#ffe4f1_0%,#fbcfe8_100%)]',
        tileBgClass: 'bg-white border-cartoon-outline',
        badgeClass: 'border-[#db2777] bg-white text-[#831843]',
        barClass: 'bg-[#f43f8e]',
        statusText: props.ttsSummary.lockedBeforePretest
            ? 'Terkunci sebelum Pretest'
            : `${props.ttsSummary.completedModules}/${props.ttsSummary.totalModules} modul tamat`,
        progressPercent: Math.round(ttsRatio.value * 100),
        stars: toStars(ttsRatio.value),
        plays: props.ttsSummary.completedModules,
        isLocked: props.ttsSummary.lockedBeforePretest,
        lockHint: 'Misi Pembuka: Selesaikan Pretest dulu',
    },
    {
        key: 'myth_fact',
        stageLabel: 'STAGE 2',
        title: 'Mitos vs Fakta',
        badge: 'Pilih Cepat',
        description:
            'Uji ketangkasanmu membedakan fakta medis dan mitos seputar HPV, vaksinasi, dan kanker serviks.',
        href: mythFact.url(),
        icon: 'sparkles',
        bannerClass: 'bg-[linear-gradient(135deg,#fef3c7_0%,#fde68a_100%)]',
        tileBgClass: 'bg-white border-cartoon-outline',
        badgeClass: 'border-[#ea580c] bg-white text-[#9a3412]',
        barClass: 'bg-[#f97316]',
        statusText:
            props.stats.myth_fact.bestScore !== null
                ? `Skor terbaik ${props.stats.myth_fact.bestScore}/${props.stats.myth_fact.total ?? 8}`
                : '8 kartu tantangan',
        progressPercent: Math.round(mythRatio.value * 100),
        stars: toStars(mythRatio.value),
        plays: props.stats.myth_fact.plays,
        isLocked: !isGameActive('myth_fact'),
        lockHint: 'Arena ini sedang dinonaktifkan sementara oleh Admin.',
    },
    {
        key: 'memory_match',
        stageLabel: 'STAGE 3',
        title: 'Cocokkan Kartu',
        badge: 'Memory Match',
        description:
            'Latih daya ingat dengan membuka pasangan kotak istilah kesehatan dan artinya dalam langkah sesedikit mungkin.',
        href: memoryMatch.url(),
        icon: 'compass',
        bannerClass: 'bg-[linear-gradient(135deg,#cffafe_0%,#a5f3fc_100%)]',
        tileBgClass: 'bg-white border-cartoon-outline',
        badgeClass: 'border-[#0284c7] bg-white text-[#0c4a6e]',
        barClass: 'bg-[#0ea5e9]',
        statusText:
            props.stats.memory_match.bestMoves !== null
                ? `Rekor terbaik ${props.stats.memory_match.bestMoves} langkah`
                : '6 pasang kartu (12 kotak)',
        progressPercent: props.stats.memory_match.completed ? 100 : 0,
        stars: memoryStars.value,
        plays: props.stats.memory_match.plays,
        isLocked: !isGameActive('memory_match'),
        lockHint: 'Arena ini sedang dinonaktifkan sementara oleh Admin.',
    },
    {
        key: 'healthy_shield',
        stageLabel: 'STAGE 4',
        title: 'Perisai Sehat',
        badge: 'Aksi Sehat',
        description:
            'Pilah kebiasaan harian mana yang menjadi perisai pelindung tubuh dan mana yang meningkatkan risiko.',
        href: healthyShield.url(),
        icon: 'shield',
        bannerClass: 'bg-[linear-gradient(135deg,#dcfce7_0%,#bbf7d0_100%)]',
        tileBgClass: 'bg-white border-cartoon-outline',
        badgeClass: 'border-[#15803d] bg-white text-[#14532d]',
        barClass: 'bg-[#22c55e]',
        statusText:
            props.stats.healthy_shield.bestScore !== null
                ? `Skor terbaik ${props.stats.healthy_shield.bestScore}/${props.stats.healthy_shield.total ?? 8}`
                : '8 skenario kebiasaan',
        progressPercent: Math.round(shieldRatio.value * 100),
        stars: toStars(shieldRatio.value),
        plays: props.stats.healthy_shield.plays,
        isLocked: !isGameActive('healthy_shield'),
        lockHint: 'Arena ini sedang dinonaktifkan sementara oleh Admin.',
    },
]);

const totalStars = computed(
    () =>
        crosswordStars.value +
        arcadeGames.value.reduce((sum, g) => sum + g.stars, 0),
);

const maxStars = 15;

const completedArenas = computed(() => {
    let count = props.crosswordFullSummary.completed ? 1 : 0;
    if (
        props.ttsSummary.totalModules > 0 &&
        props.ttsSummary.completedModules >= props.ttsSummary.totalModules
    ) {
        count++;
    }
    if (props.stats.myth_fact.completed) count++;
    if (props.stats.memory_match.completed) count++;
    if (props.stats.healthy_shield.completed) count++;
    return count;
});

const totalPlays = computed(
    () =>
        props.stats.myth_fact.plays +
        props.stats.memory_match.plays +
        props.stats.healthy_shield.plays +
        props.ttsSummary.completedModules +
        (props.crosswordFullSummary.correctWords > 0 ? 1 : 0),
);

const badges = computed<
    { key: string; label: string; icon: CartoonIconName; unlocked: boolean }[]
>(() => [
    {
        key: 'master-tts',
        label: 'Master 20 Kata',
        icon: 'award',
        unlocked: props.crosswordFullSummary.completed,
    },
    {
        key: 'modul-tamat',
        label: 'Penjelajah Modul',
        icon: 'book',
        unlocked:
            props.ttsSummary.totalModules > 0 &&
            props.ttsSummary.completedModules >= props.ttsSummary.totalModules,
    },
    {
        key: 'detektif-mitos',
        label: 'Detektif Mitos',
        icon: 'sparkles',
        unlocked:
            (props.stats.myth_fact.bestScore ?? 0) >=
            (props.stats.myth_fact.total ?? 8),
    },
    {
        key: 'ahli-ingatan',
        label: 'Daya Ingat Tajam',
        icon: 'compass',
        unlocked: props.stats.memory_match.completed,
    },
    {
        key: 'penjaga-perisai',
        label: 'Penjaga Perisai',
        icon: 'shield',
        unlocked:
            (props.stats.healthy_shield.bestScore ?? 0) >=
            (props.stats.healthy_shield.total ?? 8),
    },
]);

// Pratinjau mini papan 4x4 untuk kartu tantangan utama TTS.
const previewGrid: (string | null)[][] = [
    ['H', 'P', 'V', null],
    [null, null, 'A', null],
    ['S', 'E', 'K', null],
    [null, null, 'S', 'I'],
];
</script>

<template>
    <Head title="Pusat Game Edukasi" />

    <div class="space-y-5">
        <!-- 1. Arcade Player HUD Hero -->
        <header
            class="sehati-header-gradient relative overflow-hidden rounded-3xl border-[3px] border-cartoon-outline p-5 shadow-[0_6px_0_var(--color-cartoon-outline)] sm:p-6"
        >
            <div
                class="pointer-events-none absolute -top-10 -right-10 size-40 rounded-full bg-white/15 blur-xl"
                aria-hidden="true"
            />
            <div
                class="pointer-events-none absolute -bottom-12 left-1/3 size-44 rounded-full bg-[#ff4fa3]/25 blur-xl"
                aria-hidden="true"
            />

            <div
                class="relative flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between"
            >
                <div class="space-y-1.5">
                    <div
                        class="inline-flex items-center gap-1.5 rounded-full border-2 border-cartoon-outline bg-[#fff9ec] px-3 py-0.5 text-[11px] font-extrabold tracking-wide text-[#3f1d0d] uppercase shadow-[0_2px_0_var(--color-cartoon-outline)] [text-shadow:none]"
                    >
                        <CartoonIcon name="gamepad" size-class="size-4" />
                        <span class="[text-shadow:none]">Arcade SEHATI</span>
                    </div>
                    <h1
                        class="font-display text-2xl font-extrabold tracking-wide text-white sm:text-3xl"
                    >
                        Pusat Game Edukasi
                    </h1>
                    <p
                        class="max-w-xl text-xs leading-relaxed font-semibold text-white/95 sm:text-sm"
                    >
                        Kumpulkan bintang dari setiap arena, buka seluruh
                        lencana trofi, dan uji pengetahuanmu mencegah kanker
                        serviks!
                    </p>
                </div>

                <!-- Player HUD Stats -->
                <div class="grid grid-cols-3 gap-2 sm:gap-3 lg:shrink-0">
                    <div
                        class="rounded-2xl border-2 border-cartoon-outline bg-[#fff9ec] px-3 py-2 text-center shadow-[0_3px_0_var(--color-cartoon-outline)] [text-shadow:none]"
                    >
                        <p
                            class="text-[10px] font-extrabold tracking-wide text-[#6d4735] uppercase [text-shadow:none]"
                        >
                            Bintang
                        </p>
                        <p
                            class="mt-0.5 inline-flex items-center gap-1 font-display text-lg font-extrabold text-[#b45309] [text-shadow:none] sm:text-xl"
                        >
                            <Star
                                class="size-4 fill-[#fbbf24] text-[#b45309]"
                                aria-hidden="true"
                            />
                            <span class="[text-shadow:none]"
                                >{{ totalStars }}/{{ maxStars }}</span
                            >
                        </p>
                    </div>
                    <div
                        class="rounded-2xl border-2 border-cartoon-outline bg-[#fff9ec] px-3 py-2 text-center shadow-[0_3px_0_var(--color-cartoon-outline)] [text-shadow:none]"
                    >
                        <p
                            class="text-[10px] font-extrabold tracking-wide text-[#6d4735] uppercase [text-shadow:none]"
                        >
                            Tamat
                        </p>
                        <p
                            class="mt-0.5 inline-flex items-center gap-1 font-display text-lg font-extrabold text-[#0f766e] [text-shadow:none] sm:text-xl"
                        >
                            <Trophy class="size-4" aria-hidden="true" />
                            <span class="[text-shadow:none]"
                                >{{ completedArenas }}/5</span
                            >
                        </p>
                    </div>
                    <div
                        class="rounded-2xl border-2 border-cartoon-outline bg-[#fff9ec] px-3 py-2 text-center shadow-[0_3px_0_var(--color-cartoon-outline)] [text-shadow:none]"
                    >
                        <p
                            class="text-[10px] font-extrabold tracking-wide text-[#6d4735] uppercase [text-shadow:none]"
                        >
                            Main
                        </p>
                        <p
                            class="mt-0.5 font-display text-lg font-extrabold text-[#be125c] [text-shadow:none] sm:text-xl"
                        >
                            {{ totalPlays }}×
                        </p>
                    </div>
                </div>
            </div>
        </header>

        <!-- 2. Rak Koleksi Lencana -->
        <section class="sehati-card p-4" aria-label="Koleksi lencana game">
            <div class="mb-2.5 flex items-center justify-between gap-2">
                <h2
                    class="flex items-center gap-1.5 font-display text-sm font-extrabold text-foreground"
                >
                    <CartoonIcon name="award" size-class="size-5" />
                    <span>Piala &amp; Lencana Kamu</span>
                </h2>
                <span class="text-xs font-bold text-muted-foreground">
                    {{ badges.filter((b) => b.unlocked).length }}/{{
                        badges.length
                    }}
                    terbuka
                </span>
            </div>

            <div class="grid grid-cols-2 gap-2 sm:grid-cols-5">
                <div
                    v-for="badge in badges"
                    :key="badge.key"
                    :class="[
                        'flex items-center gap-2 rounded-2xl border-2 px-2.5 py-2 text-xs font-bold transition',
                        badge.unlocked
                            ? 'border-cartoon-outline bg-[#fef3c7] text-[#7c2d12] shadow-[0_2px_0_var(--color-cartoon-outline)]'
                            : 'border-border bg-secondary/40 text-muted-foreground opacity-70',
                    ]"
                >
                    <CartoonIcon
                        :name="badge.unlocked ? badge.icon : 'lock'"
                        size-class="size-5"
                    />
                    <span class="truncate">{{ badge.label }}</span>
                </div>
            </div>
        </section>

        <!-- 3. Featured Boss Challenge: Crossword Puzzle 20 Soal -->
        <article
            class="sehati-card overflow-hidden p-0"
            data-test="game-card-crossword_full"
        >
            <div
                class="flex flex-col gap-5 bg-[linear-gradient(135deg,#fffbeb_0%,#fef3c7_55%,#fde68a_100%)] p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6"
            >
                <div
                    class="flex flex-1 flex-col gap-4 sm:flex-row sm:items-center"
                >
                    <!-- Mini Papan TTS Visual -->
                    <div
                        class="grid w-fit shrink-0 grid-cols-4 gap-1 rounded-2xl border-2 border-cartoon-outline bg-white p-2 shadow-[0_3px_0_var(--color-cartoon-outline)]"
                        aria-hidden="true"
                    >
                        <template
                            v-for="(row, rIdx) in previewGrid"
                            :key="rIdx"
                        >
                            <span
                                v-for="(letter, cIdx) in row"
                                :key="`${rIdx}-${cIdx}`"
                                :class="[
                                    'flex size-6 items-center justify-center rounded-md border text-[11px] font-extrabold',
                                    letter
                                        ? 'border-cartoon-outline bg-[#fde047] text-[#2d1409]'
                                        : 'border-transparent bg-[#271b24]',
                                ]"
                            >
                                {{ letter ?? '' }}
                            </span>
                        </template>
                    </div>

                    <div class="flex-1 space-y-2">
                        <div class="flex flex-wrap items-center gap-2">
                            <span
                                class="inline-flex items-center gap-1 rounded-full border-2 border-cartoon-outline bg-[#ff9924] px-2.5 py-0.5 text-[11px] font-extrabold text-white shadow-[0_2px_0_var(--color-cartoon-outline)]"
                            >
                                ★ TANTANGAN UTAMA
                            </span>
                            <span
                                class="inline-flex items-center rounded-full border border-[#ea580c] bg-white px-2.5 py-0.5 text-[11px] font-bold text-[#9a3412]"
                            >
                                TTS Lengkap · {{ fullDurationMinutes }} Menit
                            </span>
                            <div
                                class="inline-flex items-center gap-0.5"
                                aria-label="Peringkat bintang"
                            >
                                <Star
                                    v-for="n in 3"
                                    :key="n"
                                    :class="[
                                        'size-4',
                                        n <= crosswordStars
                                            ? 'fill-[#fbbf24] text-[#92400e]'
                                            : 'fill-white/70 text-[#b45309]/40',
                                    ]"
                                    aria-hidden="true"
                                />
                            </div>
                        </div>

                        <h2
                            class="font-display text-xl font-extrabold text-[#2d1409]"
                        >
                            Crossword Puzzle (20 Soal)
                        </h2>
                        <p
                            class="text-xs leading-relaxed text-[#532c19] sm:text-sm"
                        >
                            Papan Teka-Teki Silang resmi berisi seluruh 20 kata
                            kunci pencegahan kanker serviks (1 poin per kata
                            benar).
                        </p>

                        <!-- Progress Bar -->
                        <div class="space-y-1 pt-0.5">
                            <div
                                class="flex items-center justify-between text-xs font-bold text-[#7c2d12]"
                            >
                                <span>
                                    {{
                                        crosswordFullSummary.completed
                                            ? `Tamat · ${crosswordFullSummary.totalWords}/${crosswordFullSummary.totalWords} kata benar`
                                            : `${crosswordFullSummary.correctWords}/${crosswordFullSummary.totalWords} kata benar`
                                    }}
                                </span>
                                <span
                                    >{{
                                        Math.round(crosswordRatio * 100)
                                    }}%</span
                                >
                            </div>
                            <div
                                class="h-2.5 w-full overflow-hidden rounded-full border border-cartoon-outline bg-white/90"
                            >
                                <div
                                    class="h-full rounded-full bg-[#f97316] transition-all duration-300"
                                    :style="{
                                        width: `${Math.round(crosswordRatio * 100)}%`,
                                    }"
                                />
                            </div>
                        </div>
                    </div>
                </div>

                <Link
                    v-if="isGameActive('crossword_full')"
                    :href="crossword.url()"
                    class="sehati-btn-primary inline-flex min-h-[50px] shrink-0 items-center justify-center gap-2 rounded-2xl px-6 text-base font-extrabold tracking-wide"
                    data-test="game-open-crossword_full"
                >
                    <Play class="size-4 fill-current" aria-hidden="true" />
                    <span>PLAY</span>
                </Link>
                <span
                    v-else
                    class="inline-flex min-h-[50px] shrink-0 items-center justify-center gap-2 rounded-2xl border-2 border-warning-border bg-warning-bg px-5 text-xs font-extrabold text-warning-text"
                    data-test="game-disabled-crossword_full"
                >
                    <Lock class="size-4" aria-hidden="true" />
                    <span>Nonaktif sementara</span>
                </span>
            </div>
        </article>

        <!-- 4. Grid 2x2 Arcade Games -->
        <section
            class="grid gap-4 sm:grid-cols-2"
            aria-label="Daftar game edukasi"
            data-test="game-hub-grid"
        >
            <article
                v-for="game in arcadeGames"
                :key="game.key"
                :class="[
                    'sehati-card flex flex-col justify-between overflow-hidden p-0 transition hover:-translate-y-0.5',
                    game.isLocked ? 'opacity-90' : '',
                ]"
                :data-test="`game-card-${game.key}`"
            >
                <!-- Sampul Atas Berwarna -->
                <div>
                    <div
                        :class="[
                            'flex items-center justify-between gap-3 border-b-2 border-cartoon-outline px-4 py-3',
                            game.bannerClass,
                        ]"
                    >
                        <div class="flex items-center gap-2.5">
                            <span
                                :class="[
                                    'flex size-11 shrink-0 items-center justify-center rounded-xl border-2 shadow-[0_2px_0_var(--color-cartoon-outline)]',
                                    game.tileBgClass,
                                ]"
                            >
                                <CartoonIcon
                                    :name="game.icon"
                                    size-class="size-6"
                                />
                            </span>
                            <div>
                                <div class="flex items-center gap-1.5">
                                    <span
                                        class="text-[10px] font-extrabold tracking-wider text-[#2d1409]/80 uppercase"
                                    >
                                        {{ game.stageLabel }}
                                    </span>
                                    <span
                                        :class="[
                                            'rounded-full border px-2 py-0.5 text-[10px] font-extrabold',
                                            game.badgeClass,
                                        ]"
                                    >
                                        {{ game.badge }}
                                    </span>
                                </div>
                                <h2
                                    class="mt-0.5 font-display text-base font-extrabold text-[#2d1409]"
                                >
                                    {{ game.title }}
                                </h2>
                            </div>
                        </div>

                        <div
                            class="flex shrink-0 items-center gap-0.5"
                            aria-label="Rating bintang"
                        >
                            <Star
                                v-for="n in 3"
                                :key="n"
                                :class="[
                                    'size-4',
                                    n <= game.stars
                                        ? 'fill-[#fbbf24] text-[#92400e]'
                                        : 'fill-white/75 text-[#532c19]/35',
                                ]"
                                aria-hidden="true"
                            />
                        </div>
                    </div>

                    <div class="space-y-3 p-4">
                        <p
                            class="text-xs leading-relaxed text-text-secondary sm:text-sm"
                        >
                            {{ game.description }}
                        </p>

                        <div
                            v-if="game.isLocked && game.lockHint"
                            class="flex items-center gap-2 rounded-xl border border-warning-border bg-warning-bg px-3 py-2 text-xs font-bold text-warning-text"
                        >
                            <Lock
                                class="size-3.5 shrink-0"
                                aria-hidden="true"
                            />
                            <span>{{ game.lockHint }}</span>
                        </div>

                        <div class="space-y-1">
                            <div
                                class="flex items-center justify-between text-xs font-bold text-text-muted"
                            >
                                <span>{{ game.statusText }}</span>
                                <span
                                    v-if="game.plays > 0"
                                    class="rounded-full bg-secondary px-2 py-0.5 text-[10px] font-extrabold text-foreground"
                                >
                                    {{ game.plays }}× main
                                </span>
                            </div>
                            <div
                                class="h-2 w-full overflow-hidden rounded-full border border-cartoon-outline/40 bg-secondary"
                            >
                                <div
                                    :class="[
                                        'h-full rounded-full transition-all duration-300',
                                        game.barClass,
                                    ]"
                                    :style="{
                                        width: `${game.progressPercent}%`,
                                    }"
                                />
                            </div>
                        </div>
                    </div>
                </div>

                <div class="px-4 pb-4">
                    <Link
                        :href="game.href"
                        :class="[
                            'inline-flex min-h-[44px] w-full items-center justify-center gap-2 rounded-xl border-2 border-cartoon-outline px-4 text-sm font-extrabold tracking-wide transition',
                            game.isLocked
                                ? 'bg-secondary text-foreground shadow-[0_2px_0_var(--color-cartoon-outline)] hover:bg-muted'
                                : 'sehati-btn-primary',
                        ]"
                        :data-test="`game-open-${game.key}`"
                    >
                        <Lock
                            v-if="game.isLocked"
                            class="size-4"
                            aria-hidden="true"
                        />
                        <Play
                            v-else
                            class="size-4 fill-current"
                            aria-hidden="true"
                        />
                        <span>{{
                            game.isLocked ? 'Terkunci' : 'Mainkan'
                        }}</span>
                    </Link>
                </div>
            </article>
        </section>
    </div>
</template>
