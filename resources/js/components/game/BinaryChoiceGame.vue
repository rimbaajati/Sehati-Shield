<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowLeft,
    ArrowRight,
    Check,
    CheckCircle2,
    ChevronLeft,
    ChevronRight,
    Lightbulb,
    RotateCcw,
    Sparkles,
    X,
} from '@lucide/vue';
import { computed, ref } from 'vue';
import CartoonIcon, {
    type CartoonIconName,
} from '@/components/CartoonIcon.vue';
import GameVictoryDialog from '@/components/game/GameVictoryDialog.vue';
import ProgressBar from '@/components/ProgressBar.vue';
import { useMiniGameStats } from '@/composables/useMiniGameStats';
import { index as gameIndex } from '@/routes/game';
import type { MiniGameStats } from '@/types/game';

export type BinaryChoiceCard = {
    id: number;
    prompt: string;
    badge?: string;
    correctSide: 'left' | 'right';
    explanation: string;
};

type CardAnswerRecord = {
    selectedSide: 'left' | 'right';
    correct: boolean;
};

const HINT_LIMIT = 3;

const props = defineProps<{
    gameType: string;
    pageTitle: string;
    subtitle: string;
    icon: CartoonIconName;
    cards: BinaryChoiceCard[];
    leftLabel: string;
    rightLabel: string;
    initialStats: MiniGameStats;
    backgroundImage?: string;
}>();

const currentIndex = ref(0);
const answers = ref<Record<number, CardAnswerRecord>>({});
const hintsRemaining = ref(HINT_LIMIT);
const hintedCards = ref<Record<number, boolean>>({});
const streak = ref(0);
const bestStreak = ref(0);
const finished = ref(false);
const victoryDialogOpen = ref(false);
const achievedNewRecord = ref(false);

const { stats, saving, recordCompletion } = useMiniGameStats(
    props.gameType,
    props.initialStats,
);

const victoryStars = computed(() => {
    if (totalCards.value === 0) return 1;
    const pct = (score.value / totalCards.value) * 100;
    if (pct >= 90) return 3;
    if (pct >= 60) return 2;
    return 1;
});

const accuracyPercent = computed(() =>
    totalCards.value > 0
        ? Math.round((score.value / totalCards.value) * 100)
        : 0,
);

const totalCards = computed(() => props.cards.length);
const currentCard = computed(() => props.cards[currentIndex.value]);
const currentAnswer = computed(() =>
    currentCard.value ? answers.value[currentCard.value.id] : undefined,
);
const answeredCount = computed(() => Object.keys(answers.value).length);
const score = computed(
    () => Object.values(answers.value).filter((a) => a.correct).length,
);
const progressPercent = computed(() => {
    if (totalCards.value === 0) {
        return 0;
    }

    return Math.round((answeredCount.value / totalCards.value) * 100);
});

const allAnswered = computed(
    () => totalCards.value > 0 && answeredCount.value === totalCards.value,
);

const isCurrentHinted = computed(() =>
    currentCard.value
        ? Boolean(hintedCards.value[currentCard.value.id])
        : false,
);

function tileStateClass(card: BinaryChoiceCard, index: number): string {
    const isCurrent = index === currentIndex.value;
    const record = answers.value[card.id];

    if (isCurrent) {
        return 'bg-cell-active-bg border-2 border-cell-active-ring ring-2 ring-cell-active-ring ring-inset text-cell-text z-10';
    }

    if (record?.correct) {
        return 'bg-cell-correct-bg border-2 border-cell-correct-border text-cell-correct-text';
    }

    if (record && !record.correct) {
        return 'bg-cell-wrong-bg border-2 border-dashed border-cell-wrong-border text-cell-wrong-text';
    }

    if (hintedCards.value[card.id]) {
        return 'bg-cell-hint-bg border-2 border-dotted border-cell-hint-border text-cell-hint-text';
    }

    return 'bg-cell-bg border border-cell-border text-cell-text hover:bg-cell-word-highlight';
}

function selectCard(index: number): void {
    if (index < 0 || index >= totalCards.value) {
        return;
    }

    currentIndex.value = index;
}

function moveCard(delta: -1 | 1): void {
    if (totalCards.value === 0) {
        return;
    }

    const next =
        (currentIndex.value + delta + totalCards.value) % totalCards.value;
    currentIndex.value = next;
}

async function chooseSide(side: 'left' | 'right'): Promise<void> {
    if (!currentCard.value || answers.value[currentCard.value.id]) {
        return;
    }

    const correct = side === currentCard.value.correctSide;

    answers.value = {
        ...answers.value,
        [currentCard.value.id]: {
            selectedSide: side,
            correct,
        },
    };

    if (correct) {
        streak.value += 1;
        bestStreak.value = Math.max(bestStreak.value, streak.value);
    } else {
        streak.value = 0;
    }

    if (Object.keys(answers.value).length === totalCards.value) {
        const prevBest = stats.value.bestScore;
        achievedNewRecord.value = prevBest === null || score.value > prevBest;
        await recordCompletion({
            score: score.value,
            total: totalCards.value,
        });
    }
}

function useHint(): void {
    if (
        !currentCard.value ||
        currentAnswer.value !== undefined ||
        hintsRemaining.value <= 0 ||
        isCurrentHinted.value
    ) {
        return;
    }

    hintsRemaining.value -= 1;
    hintedCards.value = {
        ...hintedCards.value,
        [currentCard.value.id]: true,
    };
}

async function nextOrFinish(): Promise<void> {
    if (allAnswered.value) {
        finished.value = true;
        victoryDialogOpen.value = true;
        return;
    }

    const nextUnanswered = props.cards.findIndex(
        (c, idx) => idx > currentIndex.value && !answers.value[c.id],
    );
    if (nextUnanswered !== -1) {
        currentIndex.value = nextUnanswered;
        return;
    }

    const firstUnanswered = props.cards.findIndex((c) => !answers.value[c.id]);
    if (firstUnanswered !== -1) {
        currentIndex.value = firstUnanswered;
    }
}

function restart(): void {
    currentIndex.value = 0;
    answers.value = {};
    hintsRemaining.value = HINT_LIMIT;
    hintedCards.value = {};
    streak.value = 0;
    bestStreak.value = 0;
    finished.value = false;
    victoryDialogOpen.value = false;
    achievedNewRecord.value = false;
}
</script>

<template>
    <Head :title="pageTitle" />

    <!-- Latar belakang ilustrasi game dengan overlay lembut senada tema -->
    <div
        v-if="backgroundImage"
        class="pointer-events-none fixed inset-0 z-0"
        aria-hidden="true"
    >
        <div class="absolute inset-0 bg-background" />
        <div
            class="absolute inset-0 bg-cover bg-center"
            :style="{ backgroundImage: `url('${backgroundImage}')` }"
        />
        <div class="absolute inset-0 bg-background/80 backdrop-blur-[1px]" />
    </div>

    <div class="relative z-10 space-y-4">
        <GameVictoryDialog
            v-model:open="victoryDialogOpen"
            :title="`${pageTitle} Selesai!`"
            subtitle="Kamu menuntaskan seluruh kartu tantangan di arena ini."
            :stars="victoryStars"
            :is-new-record="achievedNewRecord"
            :metrics="[
                { label: 'Skor Benar', value: `${score}/${totalCards}` },
                { label: 'Akurasi', value: `${accuracyPercent}%` },
                { label: 'Streak Max', value: `${bestStreak}×` },
            ]"
            primary-label="Kembali ke Pusat Game"
            :primary-href="gameIndex()"
            :saving="saving"
            @play-again="restart"
        />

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
                    <CartoonIcon :name="icon" size-class="size-6" />
                    <div>
                        <p class="text-xs font-semibold text-primary">
                            Mini-Game Edukasi SEHATI
                        </p>
                        <h1 class="text-xl font-bold text-foreground">
                            {{ pageTitle }}
                        </h1>
                    </div>
                </div>

                <span
                    :class="[
                        'rounded-full border px-2.5 py-0.5 text-xs font-semibold',
                        allAnswered
                            ? 'border-status-done-border bg-status-done-bg text-status-done-text'
                            : 'border-status-active-border bg-status-active-bg text-status-active-text',
                    ]"
                >
                    {{ allAnswered ? 'Selesai' : 'Berjalan' }}
                </span>
            </div>

            <p class="text-sm text-text-secondary">
                {{ subtitle }}
            </p>

            <ProgressBar
                :value="progressPercent"
                :label="`Progres ${pageTitle}`"
            />
        </header>

        <!-- Kartu ucapan selamat & ringkasan fakta (ala Tts/Show.vue) -->
        <section
            v-if="finished"
            aria-labelledby="game-completion-heading"
            class="sehati-card space-y-4 border-status-done-border bg-status-done-bg/90 p-5 sm:p-6"
            data-test="binary-game-summary"
        >
            <div class="flex items-start gap-3">
                <div
                    class="flex size-12 shrink-0 items-center justify-center rounded-2xl border-2 border-cartoon-outline bg-card"
                    aria-hidden="true"
                >
                    <CartoonIcon name="award" size-class="size-7" />
                </div>
                <div class="space-y-1">
                    <h2
                        id="game-completion-heading"
                        class="text-lg font-bold text-status-done-text"
                    >
                        Hebat! {{ pageTitle }} Selesai
                    </h2>
                    <p class="text-sm leading-relaxed text-foreground">
                        Kamu menjawab tepat
                        <strong>{{ score }} dari {{ totalCards }}</strong>
                        kartu (streak terbaik
                        <strong>{{ bestStreak }}x</strong>).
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
                        v-for="(card, idx) in cards"
                        :key="card.id"
                        class="rounded-xl border border-status-done-border bg-card p-3 text-sm leading-relaxed text-text-secondary"
                    >
                        <span class="font-semibold text-foreground">
                            {{ idx + 1 }}.
                        </span>
                        {{ card.explanation }}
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
                    data-test="binary-game-restart"
                    @click="restart"
                >
                    <RotateCcw class="size-4" aria-hidden="true" />
                    <span>Main lagi</span>
                </button>
            </div>
        </section>

        <template v-else-if="currentCard">
            <!-- ClueBar ala TTS -->
            <section
                aria-label="Petunjuk kartu aktif"
                class="sehati-card p-3.5 sm:p-4"
            >
                <div class="flex items-center justify-between gap-2.5">
                    <button
                        type="button"
                        aria-label="Kartu sebelumnya"
                        class="inline-flex min-h-[44px] min-w-[44px] shrink-0 items-center justify-center rounded-xl border border-border bg-secondary text-foreground transition hover:bg-muted"
                        @click="moveCard(-1)"
                    >
                        <ChevronLeft class="size-5" aria-hidden="true" />
                    </button>

                    <div
                        class="min-w-0 flex-1 space-y-1 text-center sm:text-left"
                    >
                        <div
                            class="flex flex-wrap items-center justify-center gap-1.5 sm:justify-start"
                        >
                            <span
                                class="inline-flex items-center gap-1 rounded-full border border-clue-across-border bg-clue-across-bg px-2.5 py-0.5 text-xs font-semibold text-clue-across-text"
                            >
                                <span>
                                    {{ currentIndex + 1 }}
                                    {{ currentCard.badge ?? pageTitle }}
                                </span>
                            </span>
                            <span class="text-xs font-medium text-text-muted">
                                (Kartu {{ currentIndex + 1 }} dari
                                {{ totalCards }})
                            </span>
                        </div>
                        <p
                            class="text-sm leading-snug font-medium text-foreground"
                        >
                            Pilih jawaban paling tepat pada papan di bawah ini.
                        </p>
                    </div>

                    <button
                        type="button"
                        aria-label="Kartu berikutnya"
                        class="inline-flex min-h-[44px] min-w-[44px] shrink-0 items-center justify-center rounded-xl border border-border bg-secondary text-foreground transition hover:bg-muted"
                        @click="moveCard(1)"
                    >
                        <ChevronRight class="size-5" aria-hidden="true" />
                    </button>
                </div>
            </section>

            <!-- Papan kotak bernomor ala Board.vue & Cell.vue -->
            <section
                aria-label="Papan permainan"
                class="space-y-4 rounded-2xl border-2 border-cartoon-outline bg-card p-3 shadow-[var(--shadow-card)] sm:p-4"
                data-test="binary-game-card"
            >
                <!-- Strip kotak bernomor mirip Cell.vue -->
                <div
                    role="grid"
                    aria-label="Peta nomor kartu"
                    class="grid grid-cols-4 gap-1.5 sm:grid-cols-8 sm:gap-2"
                >
                    <button
                        v-for="(card, idx) in cards"
                        :key="card.id"
                        type="button"
                        @click="selectCard(idx)"
                        :aria-label="`Kartu nomor ${idx + 1}`"
                        :aria-current="
                            idx === currentIndex ? 'true' : undefined
                        "
                        :class="[
                            'relative flex h-11 w-full items-center justify-center rounded-md transition select-none focus:outline-none',
                            tileStateClass(card, idx),
                        ]"
                    >
                        <span
                            class="pointer-events-none absolute top-0.5 left-1 text-[10px] leading-none font-bold"
                        >
                            {{ idx + 1 }}
                        </span>
                        <span class="text-xs font-extrabold uppercase">
                            {{
                                answers[card.id]?.selectedSide === 'left'
                                    ? 'A'
                                    : answers[card.id]?.selectedSide === 'right'
                                      ? 'B'
                                      : '?'
                            }}
                        </span>
                        <span
                            v-if="answers[card.id]?.correct"
                            aria-hidden="true"
                            class="pointer-events-none absolute right-1 bottom-0.5 text-cell-correct-text"
                        >
                            <Check class="size-3 stroke-[3]" />
                        </span>
                        <span
                            v-else-if="
                                answers[card.id] && !answers[card.id]?.correct
                            "
                            aria-hidden="true"
                            class="pointer-events-none absolute right-1 bottom-0.5 text-cell-wrong-text"
                        >
                            <X class="size-3 stroke-[3]" />
                        </span>
                        <span
                            v-else-if="hintedCards[card.id]"
                            aria-hidden="true"
                            class="pointer-events-none absolute right-1 bottom-0.5 text-cell-hint-text"
                        >
                            <Sparkles class="size-3" />
                        </span>
                    </button>
                </div>

                <!-- Kotak pernyataan dengan sorotan cyan TTS -->
                <div
                    class="rounded-xl border border-cell-border bg-cell-word-highlight/55 p-4 text-center sm:p-5"
                >
                    <p
                        class="font-display text-base leading-relaxed font-bold text-cell-text sm:text-lg"
                    >
                        {{ currentCard.prompt }}
                    </p>
                </div>

                <!-- Pilihan jawaban gaya tombol kotak TTS -->
                <div class="grid gap-3 sm:grid-cols-2">
                    <button
                        type="button"
                        :disabled="currentAnswer !== undefined"
                        @click="chooseSide('left')"
                        :class="[
                            'relative flex min-h-[56px] items-center justify-center rounded-xl border-2 px-4 py-3 text-base font-extrabold transition',
                            currentAnswer === undefined
                                ? isCurrentHinted &&
                                  currentCard.correctSide === 'left'
                                    ? 'border-dotted border-cell-hint-border bg-cell-hint-bg text-cell-hint-text shadow-[0_3px_0_var(--color-warning-border)]'
                                    : 'border-clue-across-border bg-clue-across-bg text-clue-across-text shadow-[0_3px_0_var(--color-card-lip)] hover:-translate-y-0.5'
                                : currentAnswer.selectedSide === 'left'
                                  ? currentAnswer.correct
                                      ? 'border-cell-correct-border bg-cell-correct-bg text-cell-correct-text'
                                      : 'border-dashed border-cell-wrong-border bg-cell-wrong-bg text-cell-wrong-text'
                                  : currentCard.correctSide === 'left'
                                    ? 'border-cell-correct-border bg-cell-correct-bg text-cell-correct-text opacity-90'
                                    : 'border-border bg-secondary text-text-muted opacity-55',
                        ]"
                        data-test="binary-choice-left"
                    >
                        <span
                            class="absolute top-1.5 left-2.5 text-[10px] font-bold opacity-75"
                        >
                            A
                        </span>
                        <span>{{ leftLabel }}</span>
                    </button>

                    <button
                        type="button"
                        :disabled="currentAnswer !== undefined"
                        @click="chooseSide('right')"
                        :class="[
                            'relative flex min-h-[56px] items-center justify-center rounded-xl border-2 px-4 py-3 text-base font-extrabold transition',
                            currentAnswer === undefined
                                ? isCurrentHinted &&
                                  currentCard.correctSide === 'right'
                                    ? 'border-dotted border-cell-hint-border bg-cell-hint-bg text-cell-hint-text shadow-[0_3px_0_var(--color-warning-border)]'
                                    : 'border-clue-down-border bg-clue-down-bg text-clue-down-text shadow-[0_3px_0_var(--color-card-lip)] hover:-translate-y-0.5'
                                : currentAnswer.selectedSide === 'right'
                                  ? currentAnswer.correct
                                      ? 'border-cell-correct-border bg-cell-correct-bg text-cell-correct-text'
                                      : 'border-dashed border-cell-wrong-border bg-cell-wrong-bg text-cell-wrong-text'
                                  : currentCard.correctSide === 'right'
                                    ? 'border-cell-correct-border bg-cell-correct-bg text-cell-correct-text opacity-90'
                                    : 'border-border bg-secondary text-text-muted opacity-55',
                        ]"
                        data-test="binary-choice-right"
                    >
                        <span
                            class="absolute top-1.5 left-2.5 text-[10px] font-bold opacity-75"
                        >
                            B
                        </span>
                        <span>{{ rightLabel }}</span>
                    </button>
                </div>

                <!-- Banner penjelasan setelah menjawab -->
                <div
                    v-if="currentAnswer"
                    :class="[
                        'space-y-3 rounded-xl border p-3.5 text-sm',
                        currentAnswer.correct
                            ? 'border-cell-correct-border bg-cell-correct-bg text-cell-correct-text'
                            : 'border-warning-border bg-warning-bg text-warning-text',
                    ]"
                    role="status"
                    data-test="binary-choice-feedback"
                >
                    <p class="font-bold">
                        {{
                            currentAnswer.correct
                                ? `Benar! Streak ${streak}x`
                                : 'Belum tepat - simak penjelasannya:'
                        }}
                    </p>
                    <p class="leading-relaxed">
                        {{ currentCard.explanation }}
                    </p>
                    <button
                        type="button"
                        @click="nextOrFinish"
                        class="sehati-btn-primary inline-flex min-h-[44px] items-center gap-2 rounded-xl px-5 text-sm font-semibold"
                        data-test="binary-choice-next"
                    >
                        <span>
                            {{
                                allAnswered
                                    ? 'Lihat Ringkasan Hasil'
                                    : 'Kartu Berikutnya'
                            }}
                        </span>
                        <ArrowRight class="size-4" aria-hidden="true" />
                    </button>
                </div>
            </section>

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
                            Skor saat ini: {{ score }}/{{ totalCards }} ·
                            Terjawab {{ answeredCount }}/{{ totalCards }}
                        </span>
                    </div>
                    <span
                        v-if="stats.bestScore !== null"
                        class="font-semibold text-text-muted"
                    >
                        Rekor terbaik: {{ stats.bestScore }}/{{
                            stats.total ?? totalCards
                        }}
                    </span>
                </div>

                <div class="grid grid-cols-2 gap-2 sm:grid-cols-3">
                    <button
                        type="button"
                        :disabled="
                            currentAnswer !== undefined ||
                            hintsRemaining <= 0 ||
                            isCurrentHinted
                        "
                        @click="useHint"
                        class="inline-flex min-h-[44px] items-center justify-center gap-1.5 rounded-xl border-2 border-cartoon-outline bg-warning-bg px-3 py-2 text-xs font-bold text-warning-text shadow-[0_3px_0_var(--color-warning-border)] transition hover:opacity-90 active:translate-y-0.5 disabled:cursor-not-allowed disabled:opacity-50 sm:text-sm"
                    >
                        <Lightbulb class="size-4" aria-hidden="true" />
                        <span
                            >Hint ({{ hintsRemaining }}/{{ HINT_LIMIT }})</span
                        >
                    </button>

                    <button
                        type="button"
                        @click="restart"
                        class="inline-flex min-h-[44px] items-center justify-center gap-1.5 rounded-xl border-2 border-cartoon-outline bg-secondary px-3 py-2 text-xs font-bold text-foreground shadow-[0_3px_0_var(--color-card-lip)] transition hover:bg-muted active:translate-y-0.5 sm:text-sm"
                    >
                        <RotateCcw class="size-4" aria-hidden="true" />
                        <span>Ulangi</span>
                    </button>

                    <button
                        v-if="allAnswered"
                        type="button"
                        @click="finished = true"
                        class="sehati-btn-primary col-span-2 inline-flex min-h-[44px] items-center justify-center gap-1.5 rounded-xl px-3 py-2 text-xs font-bold sm:col-span-1 sm:text-sm"
                    >
                        <span>Lihat Hasil</span>
                        <ArrowRight class="size-4" aria-hidden="true" />
                    </button>
                </div>
            </section>
        </template>
    </div>
</template>
