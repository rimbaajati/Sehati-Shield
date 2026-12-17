<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowLeft,
    ArrowRight,
    Check,
    CheckCircle2,
    Lightbulb,
    RotateCcw,
    Sparkles,
    X,
} from '@lucide/vue';
import { computed, onUnmounted, ref } from 'vue';
import CartoonIcon from '@/components/CartoonIcon.vue';
import ProgressBar from '@/components/ProgressBar.vue';
import { useMiniGameStats } from '@/composables/useMiniGameStats';
import { index as gameIndex } from '@/routes/game';
import type { MemoryMatchPair, MiniGameStats } from '@/types/game';

const props = defineProps<{
    pairs: MemoryMatchPair[];
    stats: MiniGameStats;
}>();

type MemoryCard = {
    uid: string;
    pairId: string;
    kind: 'term' | 'meaning';
    text: string;
};

const HINT_LIMIT = 3;

function buildShuffledDeck(pairs: MemoryMatchPair[]): MemoryCard[] {
    const raw: MemoryCard[] = pairs.flatMap((pair) => [
        {
            uid: `${pair.id}-term`,
            pairId: pair.id,
            kind: 'term' as const,
            text: pair.term,
        },
        {
            uid: `${pair.id}-meaning`,
            pairId: pair.id,
            kind: 'meaning' as const,
            text: pair.meaning,
        },
    ]);

    for (let i = raw.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        const temp = raw[i];
        raw[i] = raw[j];
        raw[j] = temp;
    }

    return raw;
}

const deck = ref<MemoryCard[]>(buildShuffledDeck(props.pairs));
const flippedUids = ref<string[]>([]);
const wrongUids = ref<string[]>([]);
const hintedUids = ref<string[]>([]);
const matchedPairIds = ref<string[]>([]);
const hintsRemaining = ref(HINT_LIMIT);
const moves = ref(0);
const isChecking = ref(false);
let flipBackTimer: ReturnType<typeof setTimeout> | null = null;
let hintTimer: ReturnType<typeof setTimeout> | null = null;

const { stats, saving, recordCompletion } = useMiniGameStats(
    'memory_match',
    props.stats,
);

const totalPairs = computed(() => props.pairs.length);
const isCompleted = computed(
    () =>
        totalPairs.value > 0 &&
        matchedPairIds.value.length === totalPairs.value,
);
const progressPercent = computed(() =>
    totalPairs.value > 0
        ? Math.round((matchedPairIds.value.length / totalPairs.value) * 100)
        : 0,
);

const activeCard = computed(() => {
    const uid = flippedUids.value[flippedUids.value.length - 1];
    return uid ? (deck.value.find((c) => c.uid === uid) ?? null) : null;
});

function isMatched(card: MemoryCard): boolean {
    return matchedPairIds.value.includes(card.pairId);
}

function isWrong(card: MemoryCard): boolean {
    return wrongUids.value.includes(card.uid);
}

function isHinted(card: MemoryCard): boolean {
    return hintedUids.value.includes(card.uid);
}

function isRevealed(card: MemoryCard): boolean {
    return isMatched(card) || flippedUids.value.includes(card.uid);
}

function cardTileClasses(card: MemoryCard): string {
    if (isWrong(card)) {
        return 'bg-cell-wrong-bg border-2 border-dashed border-cell-wrong-border text-cell-wrong-text';
    }

    if (isMatched(card)) {
        return 'bg-cell-correct-bg border-2 border-cell-correct-border text-cell-correct-text';
    }

    if (flippedUids.value.includes(card.uid)) {
        return 'bg-cell-active-bg border-2 border-cell-active-ring ring-2 ring-cell-active-ring ring-inset text-cell-text z-10';
    }

    if (isHinted(card)) {
        return 'bg-cell-hint-bg border-2 border-dotted border-cell-hint-border text-cell-hint-text';
    }

    return 'bg-cell-block-bg border border-cell-block-border text-white/85 hover:opacity-95';
}

async function flipCard(card: MemoryCard): Promise<void> {
    if (isChecking.value || isRevealed(card)) {
        return;
    }

    hintedUids.value = [];
    flippedUids.value = [...flippedUids.value, card.uid];

    if (flippedUids.value.length < 2) {
        return;
    }

    moves.value += 1;
    const [firstUid, secondUid] = flippedUids.value;
    const firstCard = deck.value.find((c) => c.uid === firstUid);
    const secondCard = deck.value.find((c) => c.uid === secondUid);

    if (firstCard && secondCard && firstCard.pairId === secondCard.pairId) {
        matchedPairIds.value = [...matchedPairIds.value, firstCard.pairId];
        flippedUids.value = [];

        if (matchedPairIds.value.length === totalPairs.value) {
            await recordCompletion({
                score: totalPairs.value,
                total: totalPairs.value,
                moves: moves.value,
            });
        }

        return;
    }

    isChecking.value = true;
    wrongUids.value = [firstUid, secondUid];
    flipBackTimer = setTimeout(() => {
        flippedUids.value = [];
        wrongUids.value = [];
        isChecking.value = false;
    }, 850);
}

function triggerHint(): void {
    if (isChecking.value || isCompleted.value || hintsRemaining.value <= 0) {
        return;
    }

    const targetPair = props.pairs.find(
        (pair) => !matchedPairIds.value.includes(pair.id),
    );
    if (!targetPair) {
        return;
    }

    hintsRemaining.value -= 1;
    hintedUids.value = deck.value
        .filter((c) => c.pairId === targetPair.id)
        .map((c) => c.uid);

    if (hintTimer) {
        clearTimeout(hintTimer);
    }
    hintTimer = setTimeout(() => {
        hintedUids.value = [];
    }, 1500);
}

function restart(): void {
    if (flipBackTimer) {
        clearTimeout(flipBackTimer);
        flipBackTimer = null;
    }
    if (hintTimer) {
        clearTimeout(hintTimer);
        hintTimer = null;
    }

    deck.value = buildShuffledDeck(props.pairs);
    flippedUids.value = [];
    wrongUids.value = [];
    hintedUids.value = [];
    matchedPairIds.value = [];
    hintsRemaining.value = HINT_LIMIT;
    moves.value = 0;
    isChecking.value = false;
}

onUnmounted(() => {
    if (flipBackTimer) {
        clearTimeout(flipBackTimer);
    }
    if (hintTimer) {
        clearTimeout(hintTimer);
    }
});
</script>

<template>
    <Head title="Cocokkan Kartu" />

    <div class="space-y-4">
        <div>
            <Link
                :href="gameIndex()"
                class="inline-flex min-h-[44px] items-center gap-2 rounded-xl border-2 border-cartoon-outline bg-card px-3.5 text-sm font-bold text-foreground shadow-[0_3px_0_var(--color-card-lip)] transition hover:bg-secondary"
            >
                <ArrowLeft class="size-4" aria-hidden="true" />
                <span>Kembali ke Pusat Game</span>
            </Link>
        </div>

        <!-- Header ala Tts/Show.vue -->
        <header class="sehati-card space-y-3 p-5 sm:p-6">
            <div class="flex flex-wrap items-start justify-between gap-2">
                <div class="flex items-center gap-2.5">
                    <CartoonIcon name="compass" size-class="size-6" />
                    <div>
                        <p class="text-xs font-semibold text-primary">
                            Mini-Game Edukasi SEHATI
                        </p>
                        <h1 class="text-xl font-bold text-foreground">
                            Cocokkan Kartu (Memory Match)
                        </h1>
                    </div>
                </div>

                <span
                    :class="[
                        'rounded-full border px-2.5 py-0.5 text-xs font-semibold',
                        isCompleted
                            ? 'border-status-done-border bg-status-done-bg text-status-done-text'
                            : 'border-status-active-border bg-status-active-bg text-status-active-text',
                    ]"
                >
                    {{ isCompleted ? 'Selesai' : 'Berjalan' }}
                </span>
            </div>

            <p class="text-sm text-text-secondary">
                Ketuk dua kotak papan untuk menjodohkan istilah kesehatan dengan
                artinya yang tepat.
            </p>

            <ProgressBar
                :value="progressPercent"
                label="Progres Cocokkan Kartu"
            />
        </header>

        <!-- Kartu ucapan selamat & ringkasan fakta (ala Tts/Show.vue) -->
        <section
            v-if="isCompleted"
            class="sehati-card space-y-4 border-status-done-border bg-status-done-bg/90 p-5 sm:p-6"
            role="status"
            data-test="memory-summary"
        >
            <div class="flex items-start gap-3">
                <div
                    class="flex size-12 shrink-0 items-center justify-center rounded-2xl border-2 border-cartoon-outline bg-card"
                    aria-hidden="true"
                >
                    <CartoonIcon name="award" size-class="size-7" />
                </div>
                <div class="space-y-1">
                    <h2 class="text-lg font-bold text-status-done-text">
                        Hebat! Semua Pasangan Ditemukan
                    </h2>
                    <p class="text-sm leading-relaxed text-foreground">
                        Kamu menuntaskan {{ totalPairs }} pasangan dalam
                        <strong>{{ moves }} langkah</strong>.
                        <span v-if="saving"> Menyimpan capaian...</span>
                    </p>
                </div>
            </div>

            <div class="space-y-2.5">
                <h3
                    class="flex items-center gap-1.5 text-sm font-bold text-foreground"
                >
                    <CartoonIcon name="sparkles" size-class="size-4" />
                    <span>Kartu Penjelasan Singkat</span>
                </h3>
                <ul class="space-y-2">
                    <li
                        v-for="(pair, idx) in pairs"
                        :key="pair.id"
                        class="rounded-xl border border-status-done-border bg-card p-3 text-sm leading-relaxed text-text-secondary"
                    >
                        <span class="font-semibold text-foreground">
                            {{ idx + 1 }}. {{ pair.term }}:
                        </span>
                        {{ pair.meaning }}
                    </li>
                </ul>
            </div>

            <div class="flex flex-wrap gap-2.5 pt-1">
                <Link
                    :href="gameIndex()"
                    class="sehati-btn-primary inline-flex min-h-[44px] items-center justify-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold"
                >
                    <span>Kembali ke Pusat Game</span>
                    <ArrowRight class="size-4" aria-hidden="true" />
                </Link>
                <button
                    type="button"
                    class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-xl border border-border bg-card px-4 py-2.5 text-sm font-semibold text-foreground transition hover:bg-secondary"
                    @click="restart"
                >
                    <RotateCcw class="size-4" aria-hidden="true" />
                    <span>Main lagi</span>
                </button>
            </div>
        </section>

        <!-- ClueBar ala TTS -->
        <section
            aria-label="Petunjuk kartu aktif"
            class="sehati-card p-3.5 sm:p-4"
        >
            <div class="space-y-1">
                <div class="flex flex-wrap items-center gap-1.5">
                    <span
                        :class="[
                            'inline-flex items-center gap-1 rounded-full border px-2.5 py-0.5 text-xs font-semibold',
                            activeCard?.kind === 'meaning'
                                ? 'border-clue-down-border bg-clue-down-bg text-clue-down-text'
                                : 'border-clue-across-border bg-clue-across-bg text-clue-across-text',
                        ]"
                    >
                        <span>
                            {{
                                activeCard
                                    ? activeCard.kind === 'term'
                                        ? 'Kartu Istilah'
                                        : 'Kartu Arti'
                                    : 'Cari Pasangan'
                            }}
                        </span>
                    </span>
                    <span class="text-xs font-medium text-text-muted">
                        ({{ matchedPairIds.length }}/{{ totalPairs }} pasangan ·
                        {{ moves }} langkah)
                    </span>
                </div>
                <p class="text-sm leading-snug font-medium text-foreground">
                    {{
                        activeCard
                            ? activeCard.text
                            : 'Ketuk kotak gelap pada papan di bawah untuk membuka kartu.'
                    }}
                </p>
            </div>
        </section>

        <!-- Papan kotak gaya Board.vue & Cell.vue -->
        <div
            role="grid"
            aria-label="Papan kartu memory match"
            class="grid grid-cols-3 gap-1.5 rounded-2xl border-2 border-cartoon-outline bg-card p-2.5 shadow-[var(--shadow-card)] sm:grid-cols-4 sm:gap-2 sm:p-3.5"
            data-test="memory-grid"
        >
            <button
                v-for="(card, idx) in deck"
                :key="card.uid"
                type="button"
                @click="flipCard(card)"
                :aria-label="
                    isRevealed(card)
                        ? `${card.kind === 'term' ? 'Istilah' : 'Arti'}: ${card.text}`
                        : `Kartu tertutup nomor ${idx + 1}`
                "
                :class="[
                    'relative flex min-h-[96px] w-full flex-col items-center justify-center rounded-xl p-2.5 text-center transition select-none focus:outline-none sm:min-h-[110px]',
                    cardTileClasses(card),
                ]"
                :data-test="`memory-card-${idx}`"
            >
                <span
                    aria-hidden="true"
                    :class="[
                        'pointer-events-none absolute top-1 left-1.5 text-[10px] leading-none font-bold',
                        isRevealed(card)
                            ? 'text-text-secondary'
                            : 'text-white/60',
                    ]"
                >
                    {{ idx + 1 }}
                </span>

                <template v-if="isRevealed(card)">
                    <span
                        :class="[
                            'mb-1 rounded-full border px-2 py-0.5 text-[10px] font-bold uppercase',
                            card.kind === 'term'
                                ? 'border-clue-across-border bg-clue-across-bg text-clue-across-text'
                                : 'border-clue-down-border bg-clue-down-bg text-clue-down-text',
                        ]"
                    >
                        {{ card.kind === 'term' ? 'Istilah' : 'Arti' }}
                    </span>
                    <span class="text-xs leading-snug font-bold sm:text-sm">
                        {{ card.text }}
                    </span>
                </template>
                <template v-else>
                    <span class="text-base font-extrabold tracking-widest">
                        ?
                    </span>
                </template>

                <span
                    v-if="isMatched(card)"
                    aria-hidden="true"
                    class="pointer-events-none absolute right-1 bottom-1 text-cell-correct-text"
                >
                    <Check class="size-3.5 stroke-[3]" />
                </span>
                <span
                    v-else-if="isWrong(card)"
                    aria-hidden="true"
                    class="pointer-events-none absolute right-1 bottom-1 text-cell-wrong-text"
                >
                    <X class="size-3.5 stroke-[3]" />
                </span>
                <span
                    v-else-if="isHinted(card)"
                    aria-hidden="true"
                    class="pointer-events-none absolute right-1 bottom-1 text-cell-hint-text"
                >
                    <Sparkles class="size-3.5" />
                </span>
            </button>
        </div>

        <!-- Toolbar ala Toolbar.vue -->
        <section
            aria-label="Alat bantu permainan"
            class="sehati-card space-y-3 p-3.5 sm:p-4"
        >
            <div
                class="flex flex-wrap items-center justify-between gap-2 text-xs"
            >
                <div class="flex items-center gap-1.5">
                    <CheckCircle2
                        class="size-3.5 text-status-done-text"
                        aria-hidden="true"
                    />
                    <span class="font-medium text-status-done-text">
                        Pasangan ditemukan: {{ matchedPairIds.length }}/{{
                            totalPairs
                        }}
                        · {{ moves }} langkah
                    </span>
                </div>
                <span
                    v-if="stats.bestMoves !== null"
                    class="font-semibold text-text-muted"
                >
                    Rekor terbaik: {{ stats.bestMoves }} langkah
                </span>
            </div>

            <div class="grid grid-cols-2 gap-2">
                <button
                    type="button"
                    :disabled="isChecking || isCompleted || hintsRemaining <= 0"
                    @click="triggerHint"
                    class="inline-flex min-h-[44px] items-center justify-center gap-1.5 rounded-xl border-2 border-cartoon-outline bg-warning-bg px-3 py-2 text-xs font-bold text-warning-text shadow-[0_3px_0_var(--color-warning-border)] transition hover:opacity-90 active:translate-y-0.5 disabled:cursor-not-allowed disabled:opacity-50 sm:text-sm"
                >
                    <Lightbulb class="size-4" aria-hidden="true" />
                    <span>Hint ({{ hintsRemaining }}/{{ HINT_LIMIT }})</span>
                </button>

                <button
                    type="button"
                    @click="restart"
                    class="inline-flex min-h-[44px] items-center justify-center gap-1.5 rounded-xl border-2 border-cartoon-outline bg-secondary px-3 py-2 text-xs font-bold text-foreground shadow-[0_3px_0_var(--color-card-lip)] transition hover:bg-muted active:translate-y-0.5 sm:text-sm"
                    data-test="memory-restart"
                >
                    <RotateCcw class="size-4" aria-hidden="true" />
                    <span>Acak Ulang</span>
                </button>
            </div>
        </section>
    </div>
</template>
