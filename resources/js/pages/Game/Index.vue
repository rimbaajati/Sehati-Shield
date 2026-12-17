<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowRight, Lock } from '@lucide/vue';
import CartoonIcon, {
    type CartoonIconName,
} from '@/components/CartoonIcon.vue';
import { crossword, healthyShield, memoryMatch, mythFact } from '@/routes/game';
import { index as ttsIndex } from '@/routes/tts';
import type {
    CrosswordFullSummary,
    MiniGameStats,
    TtsHubSummary,
} from '@/types/game';

const props = defineProps<{
    ttsSummary: TtsHubSummary;
    crosswordFullSummary: CrosswordFullSummary;
    stats: {
        myth_fact: MiniGameStats;
        memory_match: MiniGameStats;
        healthy_shield: MiniGameStats;
    };
}>();

type GameCardItem = {
    key: string;
    title: string;
    badge: string;
    description: string;
    href: string;
    icon: CartoonIconName;
    badgeClass: string;
    tileBgClass: string;
    statusText: string;
    isLocked?: boolean;
};

const games: GameCardItem[] = [
    {
        key: 'crossword_full',
        title: 'Crossword Puzzle (20 Soal)',
        badge: 'TTS Lengkap · 10 Menit',
        description:
            'Papan Teka-Teki Silang resmi berisi seluruh 20 kata kunci pencegahan kanker serviks (1 poin per kata benar).',
        href: crossword.url(),
        icon: 'puzzle',
        badgeClass:
            'border-clue-across-border bg-clue-across-bg text-clue-across-text',
        tileBgClass: 'bg-cell-active-bg border-cell-active-ring',
        statusText: props.crosswordFullSummary.completed
            ? `Selesai · ${props.crosswordFullSummary.totalWords}/${props.crosswordFullSummary.totalWords} kata`
            : `${props.crosswordFullSummary.correctWords}/${props.crosswordFullSummary.totalWords} kata terisi`,
    },
    {
        key: 'tts',
        title: 'Kuis TTS per Modul',
        badge: 'Wajib per Modul',
        description:
            'Kuis teka-teki silang di akhir setiap modul belajar (Modul 1–5) untuk membuka modul berikutnya dan Posttest.',
        href: ttsIndex.url(),
        icon: 'puzzle',
        badgeClass:
            'border-clue-down-border bg-clue-down-bg text-clue-down-text',
        tileBgClass: 'bg-clue-across-bg border-clue-across-border',
        statusText: props.ttsSummary.lockedBeforePretest
            ? 'Selesaikan Pretest dulu untuk membuka TTS modul'
            : `${props.ttsSummary.completedModules} dari ${props.ttsSummary.totalModules} modul selesai`,
        isLocked: props.ttsSummary.lockedBeforePretest,
    },
    {
        key: 'myth_fact',
        title: 'Mitos vs Fakta',
        badge: 'Pilih Cepat',
        description:
            'Uji pengetahuanmu dengan papan kartu pernyataan seputar HPV, vaksinasi, dan kanker serviks.',
        href: mythFact.url(),
        icon: 'sparkles',
        badgeClass:
            'border-cell-hint-border bg-cell-hint-bg text-cell-hint-text',
        tileBgClass: 'bg-clue-across-bg border-clue-across-border',
        statusText:
            props.stats.myth_fact.bestScore !== null
                ? `Skor terbaik: ${props.stats.myth_fact.bestScore}/${props.stats.myth_fact.total ?? 8}`
                : '8 kartu pernyataan · Latihan seru',
    },
    {
        key: 'memory_match',
        title: 'Cocokkan Kartu',
        badge: 'Memory Match',
        description:
            'Buka kotak papan secara berpasangan dan jodohkan istilah kesehatan dengan artinya yang tepat.',
        href: memoryMatch.url(),
        icon: 'compass',
        badgeClass:
            'border-clue-down-border bg-clue-down-bg text-clue-down-text',
        tileBgClass: 'bg-cell-word-highlight border-cell-active-ring/60',
        statusText:
            props.stats.memory_match.bestMoves !== null
                ? `Rekor terbaik: ${props.stats.memory_match.bestMoves} langkah`
                : '12 kotak papan · Latih ingatan',
    },
    {
        key: 'healthy_shield',
        title: 'Perisai Sehat',
        badge: 'Pilihan Sehat',
        description:
            'Pilah kebiasaan sehari-hari mana yang menjadi perisai pencegah kanker serviks dan mana yang berisiko.',
        href: healthyShield.url(),
        icon: 'shield',
        badgeClass:
            'border-cell-correct-border bg-cell-correct-bg text-cell-correct-text',
        tileBgClass: 'bg-cell-correct-bg border-cell-correct-border',
        statusText:
            props.stats.healthy_shield.bestScore !== null
                ? `Skor terbaik: ${props.stats.healthy_shield.bestScore}/${props.stats.healthy_shield.total ?? 8}`
                : '8 skenario · Bangun kebiasaan sehat',
    },
];
</script>

<template>
    <Head title="Pusat Game Edukasi" />

    <div class="space-y-4">
        <header class="sehati-card space-y-2 p-5 sm:p-6">
            <div class="flex items-center gap-2.5">
                <CartoonIcon name="gamepad" size-class="size-6" />
                <h1 class="text-xl font-bold text-foreground">
                    Pusat Game Edukasi SEHATI
                </h1>
            </div>
            <p class="text-sm leading-relaxed text-text-secondary">
                Pilih game favoritmu dengan papan permainan interaktif gaya TTS
                untuk belajar pencegahan kanker serviks secara seru.
            </p>
        </header>

        <section
            class="grid gap-3 sm:grid-cols-2"
            aria-label="Daftar game edukasi"
            data-test="game-hub-grid"
        >
            <article
                v-for="(game, idx) in games"
                :key="game.key"
                class="sehati-card flex flex-col justify-between gap-4 p-4 sm:p-5"
                :data-test="`game-card-${game.key}`"
            >
                <div class="space-y-3">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <span
                                :class="[
                                    'relative flex size-12 shrink-0 items-center justify-center rounded-xl border-2 shadow-[0_2px_0_var(--color-card-lip)]',
                                    game.tileBgClass,
                                ]"
                            >
                                <span
                                    class="absolute top-0.5 left-1 text-[9px] leading-none font-bold text-text-secondary"
                                >
                                    {{ idx + 1 }}
                                </span>
                                <CartoonIcon
                                    :name="game.icon"
                                    size-class="size-6"
                                />
                            </span>
                            <div>
                                <span
                                    :class="[
                                        'inline-block rounded-full border px-2.5 py-0.5 text-[11px] font-semibold',
                                        game.badgeClass,
                                    ]"
                                >
                                    {{ game.badge }}
                                </span>
                                <h2
                                    class="mt-1 text-base font-bold text-foreground"
                                >
                                    {{ game.title }}
                                </h2>
                            </div>
                        </div>
                    </div>

                    <p
                        class="text-xs leading-relaxed text-text-secondary sm:text-sm"
                    >
                        {{ game.description }}
                    </p>
                </div>

                <div
                    class="flex flex-wrap items-center justify-between gap-2 border-t border-border/20 pt-3"
                >
                    <span class="text-xs font-medium text-text-muted">
                        {{ game.statusText }}
                    </span>

                    <Link
                        :href="game.href"
                        class="sehati-btn-primary inline-flex min-h-[44px] items-center gap-1.5 rounded-xl px-4 text-sm font-semibold"
                        :data-test="`game-open-${game.key}`"
                    >
                        <Lock
                            v-if="game.isLocked"
                            class="size-4"
                            aria-hidden="true"
                        />
                        <span>Mainkan</span>
                        <ArrowRight class="size-4" aria-hidden="true" />
                    </Link>
                </div>
            </article>
        </section>
    </div>
</template>
