<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowLeft,
    ArrowRight,
    Check,
    ChevronLeft,
    ChevronRight,
    Flame,
    Lightbulb,
    RotateCcw,
    ShieldAlert,
    ShieldCheck,
    Sparkles,
    Star,
    Trophy,
    Volume2,
    VolumeX,
    X,
} from '@lucide/vue';
import { computed, onUnmounted, ref } from 'vue';
import CartoonIcon, {
    type CartoonIconName,
} from '@/components/CartoonIcon.vue';
import GameVictoryDialog from '@/components/game/GameVictoryDialog.vue';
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

const props = withDefaults(
    defineProps<{
        gameType: string;
        pageTitle: string;
        subtitle: string;
        icon: CartoonIconName;
        cards: BinaryChoiceCard[];
        leftLabel: string;
        rightLabel: string;
        leftDescription?: string;
        rightDescription?: string;
        leftIcon?: CartoonIconName;
        rightIcon?: CartoonIconName;
        stageBadge?: string;
        initialStats: MiniGameStats;
        backgroundImage?: string;
    }>(),
    {
        leftDescription: undefined,
        rightDescription: undefined,
        leftIcon: 'check',
        rightIcon: 'sparkles',
        stageBadge: 'MINI-GAME ARENA',
        backgroundImage: undefined,
    },
);

const currentIndex = ref(0);
const answers = ref<Record<number, CardAnswerRecord>>({});
const hintsRemaining = ref(HINT_LIMIT);
const hintedCards = ref<Record<number, boolean>>({});
const streak = ref(0);
const bestStreak = ref(0);
const finished = ref(false);
const victoryDialogOpen = ref(false);
const achievedNewRecord = ref(false);
const soundEnabled = ref(true);

let audioContext: AudioContext | null = null;

const playTone = (
    frequency: number,
    duration = 0.09,
    type: OscillatorType = 'triangle',
) => {
    if (!soundEnabled.value || typeof window === 'undefined') return;
    try {
        const AudioCtx =
            window.AudioContext ??
            (window as unknown as { webkitAudioContext?: typeof AudioContext })
                .webkitAudioContext;
        if (!AudioCtx) return;
        audioContext ??= new AudioCtx();
        const oscillator = audioContext.createOscillator();
        const gain = audioContext.createGain();
        oscillator.type = type;
        oscillator.frequency.value = frequency;
        gain.gain.setValueAtTime(0.0001, audioContext.currentTime);
        gain.gain.exponentialRampToValueAtTime(
            0.12,
            audioContext.currentTime + 0.01,
        );
        gain.gain.exponentialRampToValueAtTime(
            0.0001,
            audioContext.currentTime + duration,
        );
        oscillator.connect(gain);
        gain.connect(audioContext.destination);
        oscillator.start();
        oscillator.stop(audioContext.currentTime + duration + 0.02);
    } catch {
        // Abaikan bila AudioContext tidak tersedia pada peramban/lingkungan uji.
    }
};

const playCorrect = () => {
    playTone(587, 0.08);
    window.setTimeout(() => playTone(880, 0.12), 75);
};

const playWrong = () => {
    playTone(260, 0.12, 'sawtooth');
    window.setTimeout(() => playTone(210, 0.14, 'sawtooth'), 95);
};

const playVictory = () => {
    playTone(523, 0.1);
    window.setTimeout(() => playTone(659, 0.12), 95);
    window.setTimeout(() => playTone(784, 0.2), 195);
};

onUnmounted(() => {
    if (audioContext) {
        void audioContext.close().catch(() => {});
        audioContext = null;
    }
});

const { stats, saving, recordCompletion } = useMiniGameStats(
    props.gameType,
    props.initialStats,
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

const victoryStars = computed(() => {
    if (totalCards.value === 0) return 1;
    const pct = (score.value / totalCards.value) * 100;
    if (pct >= 90) return 3;
    if (pct >= 60) return 2;
    return 1;
});

const liveStars = computed(() => {
    if (answeredCount.value === 0 || totalCards.value === 0) return 0;
    const pct = (score.value / totalCards.value) * 100;
    if (pct >= 85) return 3;
    if (pct >= 50) return 2;
    return score.value > 0 ? 1 : 0;
});

const accuracyPercent = computed(() =>
    totalCards.value > 0
        ? Math.round((score.value / totalCards.value) * 100)
        : 0,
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
        return 'scale-[1.06] bg-cell-active-bg border-2 border-cell-active-ring ring-2 ring-cell-active-ring ring-inset text-cell-text shadow-[0_3px_0_var(--color-cell-active-ring)] z-10';
    }

    if (record?.correct) {
        return 'bg-cell-correct-bg border-2 border-cell-correct-border text-cell-correct-text shadow-[0_2px_0_var(--color-cell-correct-border)]';
    }

    if (record && !record.correct) {
        return 'bg-cell-wrong-bg border-2 border-dashed border-cell-wrong-border text-cell-wrong-text shadow-[0_2px_0_var(--color-cell-wrong-border)]';
    }

    if (hintedCards.value[card.id]) {
        return 'bg-cell-hint-bg border-2 border-dotted border-cell-hint-border text-cell-hint-text shadow-[0_2px_0_var(--color-cell-hint-border)]';
    }

    return 'bg-cell-bg border-2 border-cell-border text-cell-text shadow-[0_2px_0_var(--color-card-lip)] hover:-translate-y-0.5 hover:bg-cell-word-highlight';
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
        playCorrect();
    } else {
        streak.value = 0;
        playWrong();
    }

    if (Object.keys(answers.value).length === totalCards.value) {
        const prevBest = stats.value.bestScore;
        achievedNewRecord.value = prevBest === null || score.value > prevBest;
        playVictory();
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
    playTone(720, 0.1);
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

        <!-- Bar Kontrol Cepat Game -->
        <div class="flex flex-wrap items-center justify-between gap-2">
            <Link
                :href="gameIndex()"
                class="inline-flex min-h-[44px] items-center gap-1.5 rounded-xl border-2 border-cartoon-outline bg-card px-3.5 text-xs font-extrabold text-foreground shadow-[0_3px_0_var(--color-cartoon-outline)] transition hover:-translate-y-0.5 hover:bg-secondary sm:text-sm"
            >
                <ArrowLeft class="size-4" aria-hidden="true" />
                <span>Pusat Game</span>
            </Link>

            <div class="flex flex-wrap items-center gap-2">
                <button
                    type="button"
                    class="inline-flex min-h-[44px] items-center gap-1.5 rounded-xl border-2 border-cartoon-outline bg-bg-soft px-3 text-xs font-extrabold text-foreground shadow-[0_3px_0_var(--color-cartoon-outline)] transition hover:-translate-y-0.5 hover:bg-secondary"
                    :aria-label="
                        soundEnabled
                            ? 'Matikan efek suara'
                            : 'Nyalakan efek suara'
                    "
                    @click="soundEnabled = !soundEnabled"
                >
                    <Volume2
                        v-if="soundEnabled"
                        class="size-4 text-primary"
                        aria-hidden="true"
                    />
                    <VolumeX
                        v-else
                        class="size-4 text-text-muted"
                        aria-hidden="true"
                    />
                    <span class="hidden sm:inline">{{
                        soundEnabled ? 'Suara On' : 'Senyap'
                    }}</span>
                </button>

                <button
                    type="button"
                    :disabled="
                        finished ||
                        currentAnswer !== undefined ||
                        hintsRemaining <= 0 ||
                        isCurrentHinted
                    "
                    class="inline-flex min-h-[44px] items-center gap-1.5 rounded-xl border-2 border-cartoon-outline bg-warning-bg px-3 text-xs font-extrabold text-warning-text shadow-[0_3px_0_var(--color-cartoon-outline)] transition hover:-translate-y-0.5 disabled:cursor-not-allowed disabled:opacity-50"
                    @click="useHint"
                >
                    <Lightbulb class="size-4" aria-hidden="true" />
                    <span>Hint {{ hintsRemaining }}/{{ HINT_LIMIT }}</span>
                </button>

                <button
                    type="button"
                    class="inline-flex min-h-[44px] items-center gap-1.5 rounded-xl border-2 border-cartoon-outline bg-card px-3 text-xs font-extrabold text-foreground shadow-[0_3px_0_var(--color-cartoon-outline)] transition hover:-translate-y-0.5 hover:bg-secondary"
                    @click="restart"
                >
                    <RotateCcw class="size-4" aria-hidden="true" />
                    <span class="hidden sm:inline">Ulangi</span>
                </button>
            </div>
        </div>

        <!-- Arcade Game Header Banner -->
        <header
            class="sehati-header-gradient rounded-[var(--radius-card)] border-[3px] border-cartoon-outline p-4 shadow-[0_6px_0_var(--color-cartoon-outline)] sm:p-5"
        >
            <div
                class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between"
            >
                <div class="flex items-center gap-3.5">
                    <span
                        class="flex size-12 shrink-0 items-center justify-center rounded-2xl border-2 border-cartoon-outline bg-bg-soft shadow-[0_3px_0_var(--color-cartoon-outline)] sm:size-14"
                        aria-hidden="true"
                    >
                        <CartoonIcon :name="icon" size-class="size-8" />
                    </span>

                    <div class="min-w-0 space-y-1">
                        <div class="flex flex-wrap items-center gap-1.5">
                            <span
                                class="inline-flex items-center gap-1 rounded-full border-2 border-cartoon-outline bg-cell-active-bg px-2.5 py-0.5 text-[10px] font-extrabold tracking-wide text-cell-text uppercase [text-shadow:none]"
                            >
                                <Sparkles class="size-3" aria-hidden="true" />
                                {{ stageBadge }}
                            </span>

                            <span
                                v-if="streak >= 2"
                                class="inline-flex animate-bounce items-center gap-1 rounded-full border-2 border-cartoon-outline bg-warning-bg px-2.5 py-0.5 text-[10px] font-extrabold text-warning-text [text-shadow:none]"
                            >
                                <Flame class="size-3" aria-hidden="true" />
                                COMBO ×{{ streak }}
                            </span>

                            <span
                                v-if="allAnswered"
                                class="inline-flex items-center rounded-full border-2 border-cartoon-outline bg-status-done-bg px-2.5 py-0.5 text-[10px] font-extrabold text-status-done-text [text-shadow:none]"
                            >
                                STAGE CLEAR!
                            </span>
                        </div>

                        <h1
                            class="font-display text-xl font-extrabold tracking-wide text-brand-on-gradient sm:text-2xl"
                        >
                            {{ pageTitle }}
                        </h1>
                        <p
                            class="text-xs leading-snug font-semibold text-brand-on-gradient/95 sm:text-sm"
                        >
                            {{ subtitle }}
                        </p>
                    </div>
                </div>

                <!-- Indikator Bintang & Progres Mini -->
                <div
                    class="flex items-center justify-between gap-3 rounded-2xl border-2 border-cartoon-outline bg-bg-soft/95 px-3.5 py-2 text-foreground shadow-[0_3px_0_var(--color-cartoon-outline)] sm:shrink-0 sm:justify-end"
                >
                    <div class="flex items-center gap-1" aria-hidden="true">
                        <Star
                            v-for="n in 3"
                            :key="n"
                            :class="[
                                'size-4',
                                n <= liveStars
                                    ? 'fill-warning-border text-cartoon-outline'
                                    : 'fill-bg-muted text-status-locked-border',
                            ]"
                        />
                    </div>
                    <div class="text-right [text-shadow:none]">
                        <p
                            class="text-[10px] font-extrabold tracking-wide text-text-muted uppercase"
                        >
                            Progres Arena
                        </p>
                        <p
                            class="font-display text-sm font-extrabold text-foreground"
                        >
                            {{ answeredCount }}/{{ totalCards }} Kartu ({{
                                progressPercent
                            }}%)
                        </p>
                    </div>
                </div>
            </div>
        </header>

        <!-- HUD 4 Ubin Statistik Game -->
        <div
            class="grid grid-cols-2 gap-2.5 rounded-2xl border-2 border-cartoon-outline bg-bg-soft/95 p-3 shadow-[0_4px_0_var(--color-card-lip)] sm:grid-cols-4 sm:p-3.5"
        >
            <div
                class="rounded-xl border-2 border-cartoon-outline bg-status-done-bg p-2.5 text-center shadow-[0_3px_0_var(--color-cartoon-outline)]"
            >
                <span
                    class="block text-[10px] font-extrabold tracking-wide text-status-done-text uppercase"
                >
                    Skor Benar
                </span>
                <strong
                    class="font-display text-lg font-extrabold text-status-done-text"
                >
                    {{ score }}/{{ totalCards }}
                </strong>
            </div>
            <div
                class="rounded-xl border-2 border-cartoon-outline bg-status-active-bg p-2.5 text-center shadow-[0_3px_0_var(--color-cartoon-outline)]"
            >
                <span
                    class="block text-[10px] font-extrabold tracking-wide text-status-active-text uppercase"
                >
                    Streak Aktif
                </span>
                <strong
                    class="font-display text-lg font-extrabold text-status-active-text"
                >
                    {{ streak }}×
                </strong>
            </div>
            <div
                class="rounded-xl border-2 border-cartoon-outline bg-warning-bg p-2.5 text-center shadow-[0_3px_0_var(--color-cartoon-outline)]"
            >
                <span
                    class="block text-[10px] font-extrabold tracking-wide text-warning-text uppercase"
                >
                    Rekor Terbaik
                </span>
                <strong
                    class="font-display text-lg font-extrabold text-warning-text"
                >
                    {{
                        stats.bestScore !== null
                            ? `${stats.bestScore}/${stats.total ?? totalCards}`
                            : '-'
                    }}
                </strong>
            </div>
            <div
                class="rounded-xl border-2 border-cartoon-outline bg-info-bg p-2.5 text-center shadow-[0_3px_0_var(--color-cartoon-outline)]"
            >
                <span
                    class="block text-[10px] font-extrabold tracking-wide text-info-text uppercase"
                >
                    Akurasi
                </span>
                <strong
                    class="font-display text-lg font-extrabold text-info-text"
                >
                    {{ accuracyPercent }}%
                </strong>
            </div>
        </div>

        <!-- Kartu ringkasan saat permainan tuntas -->
        <section
            v-if="finished"
            aria-labelledby="game-completion-heading"
            class="sehati-card space-y-4 border-[3px] border-cartoon-outline bg-status-done-bg/95 p-5 shadow-[0_8px_0_var(--color-cartoon-outline)] sm:p-6"
            data-test="binary-game-summary"
        >
            <div class="flex items-start gap-3.5">
                <div
                    class="flex size-12 shrink-0 items-center justify-center rounded-2xl border-2 border-cartoon-outline bg-card shadow-[0_3px_0_var(--color-cartoon-outline)]"
                    aria-hidden="true"
                >
                    <CartoonIcon name="award" size-class="size-7" />
                </div>
                <div class="space-y-1">
                    <h2
                        id="game-completion-heading"
                        class="font-display text-xl font-extrabold text-status-done-text"
                    >
                        Hebat! {{ pageTitle }} Selesai
                    </h2>
                    <p class="text-sm leading-relaxed text-foreground">
                        Kamu menjawab tepat
                        <strong>{{ score }} dari {{ totalCards }}</strong>
                        kartu (streak terbaik
                        <strong>{{ bestStreak }}×</strong>).
                        <span v-if="saving"> Menyimpan capaian...</span>
                    </p>
                </div>
            </div>

            <div class="space-y-2.5">
                <h3
                    class="flex items-center gap-1.5 text-sm font-extrabold text-foreground"
                >
                    <CartoonIcon name="sparkles" size-class="size-4" />
                    <span>Pembahasan Setiap Kartu</span>
                </h3>
                <ul class="space-y-2">
                    <li
                        v-for="(card, idx) in cards"
                        :key="card.id"
                        class="rounded-xl border-2 border-cartoon-outline/30 bg-card p-3 text-sm leading-relaxed text-text-secondary"
                    >
                        <span class="font-bold text-foreground">
                            {{ idx + 1 }}. {{ card.prompt }} —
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
                    class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-xl border-2 border-cartoon-outline bg-card px-4 py-2.5 text-sm font-extrabold text-foreground shadow-[0_3px_0_var(--color-cartoon-outline)] transition hover:bg-secondary"
                    data-test="binary-game-restart"
                    @click="restart"
                >
                    <RotateCcw class="size-4" aria-hidden="true" />
                    <span>Main lagi</span>
                </button>
            </div>
        </section>

        <template v-else-if="currentCard">
            <!-- Peta Level / Stage Nodes & Kontrol Navigasi -->
            <section
                aria-label="Peta tahapan kartu"
                class="sehati-card space-y-3 border-[3px] border-cartoon-outline bg-card/95 p-4 shadow-[0_6px_0_var(--color-cartoon-outline)] sm:p-5"
            >
                <div class="flex items-center justify-between gap-2">
                    <button
                        type="button"
                        aria-label="Kartu sebelumnya"
                        class="inline-flex min-h-[44px] min-w-[44px] shrink-0 items-center justify-center rounded-xl border-2 border-cartoon-outline bg-secondary text-foreground shadow-[0_3px_0_var(--color-cartoon-outline)] transition hover:bg-muted active:translate-y-0.5"
                        @click="moveCard(-1)"
                    >
                        <ChevronLeft class="size-5" aria-hidden="true" />
                    </button>

                    <div class="min-w-0 text-center">
                        <span
                            class="inline-flex items-center gap-1 rounded-full border-2 border-cartoon-outline bg-clue-across-bg px-3 py-0.5 text-xs font-extrabold text-clue-across-text"
                        >
                            <Trophy class="size-3.5" aria-hidden="true" />
                            <span>
                                Tantangan {{ currentIndex + 1 }} dari
                                {{ totalCards }}
                            </span>
                        </span>
                    </div>

                    <button
                        type="button"
                        aria-label="Kartu berikutnya"
                        class="inline-flex min-h-[44px] min-w-[44px] shrink-0 items-center justify-center rounded-xl border-2 border-cartoon-outline bg-secondary text-foreground shadow-[0_3px_0_var(--color-cartoon-outline)] transition hover:bg-muted active:translate-y-0.5"
                        @click="moveCard(1)"
                    >
                        <ChevronRight class="size-5" aria-hidden="true" />
                    </button>
                </div>

                <div
                    role="grid"
                    aria-label="Peta nomor kartu"
                    class="grid grid-cols-4 gap-2 sm:grid-cols-8"
                >
                    <button
                        v-for="(card, idx) in cards"
                        :key="card.id"
                        type="button"
                        :aria-label="`Kartu nomor ${idx + 1}`"
                        :aria-current="
                            idx === currentIndex ? 'true' : undefined
                        "
                        :class="[
                            'relative flex h-11 w-full items-center justify-center rounded-xl font-display text-sm font-extrabold transition select-none focus:outline-none',
                            tileStateClass(card, idx),
                        ]"
                        @click="selectCard(idx)"
                    >
                        <span>{{ idx + 1 }}</span>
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
            </section>

            <!-- Arena Kartu Tantangan & Tombol Pilihan -->
            <section
                aria-label="Arena pilihan kartu"
                class="space-y-4 rounded-[var(--radius-card)] border-[3px] border-cartoon-outline bg-card/95 p-4 shadow-[0_8px_0_var(--color-cartoon-outline)] sm:p-6"
                data-test="binary-game-card"
            >
                <!-- Kartu Tantangan Utama -->
                <div
                    class="relative overflow-hidden rounded-2xl border-2 border-cartoon-outline bg-cell-word-highlight/55 p-5 text-center shadow-[inset_0_2px_0_var(--color-card),0_4px_0_var(--color-card-lip)] sm:p-7"
                >
                    <div
                        v-if="currentCard.badge"
                        class="mb-2.5 flex justify-center"
                    >
                        <span
                            class="rounded-full border-2 border-cartoon-outline bg-card px-3 py-0.5 text-[11px] font-extrabold tracking-wide text-foreground uppercase"
                        >
                            {{ currentCard.badge }}
                        </span>
                    </div>
                    <p
                        class="font-display text-lg leading-relaxed font-extrabold text-cell-text sm:text-xl"
                    >
                        {{ currentCard.prompt }}
                    </p>
                </div>

                <!-- Pilihan Aksi Bergaya Kartu Game -->
                <div class="grid gap-3.5 sm:grid-cols-2">
                    <button
                        type="button"
                        :disabled="currentAnswer !== undefined"
                        :class="[
                            'group relative flex min-h-[76px] items-center gap-3.5 rounded-2xl border-[2.5px] px-4 py-3.5 text-left transition active:translate-y-0.5',
                            currentAnswer === undefined
                                ? isCurrentHinted &&
                                  currentCard.correctSide === 'left'
                                    ? 'border-dotted border-cell-hint-border bg-cell-hint-bg text-cell-hint-text shadow-[0_5px_0_var(--color-warning-border)]'
                                    : 'border-cartoon-outline bg-status-done-bg text-status-done-text shadow-[0_5px_0_var(--color-cartoon-outline)] hover:-translate-y-0.5'
                                : currentAnswer.selectedSide === 'left'
                                  ? currentAnswer.correct
                                      ? 'border-cell-correct-border bg-cell-correct-bg text-cell-correct-text shadow-[0_3px_0_var(--color-cell-correct-border)]'
                                      : 'border-dashed border-cell-wrong-border bg-cell-wrong-bg text-cell-wrong-text shadow-[0_3px_0_var(--color-cell-wrong-border)]'
                                  : currentCard.correctSide === 'left'
                                    ? 'border-cell-correct-border bg-cell-correct-bg text-cell-correct-text opacity-95'
                                    : 'border-border bg-secondary text-text-muted opacity-55',
                        ]"
                        data-test="binary-choice-left"
                        @click="chooseSide('left')"
                    >
                        <span
                            class="flex size-12 shrink-0 items-center justify-center rounded-xl border-2 border-cartoon-outline bg-card shadow-[0_2px_0_var(--color-cartoon-outline)]"
                            aria-hidden="true"
                        >
                            <ShieldCheck
                                v-if="gameType === 'healthy_shield'"
                                class="size-6 text-status-done-text"
                            />
                            <CartoonIcon
                                v-else
                                :name="leftIcon"
                                size-class="size-7"
                            />
                        </span>
                        <span class="min-w-0 flex-1">
                            <span
                                class="block font-display text-base font-extrabold sm:text-lg"
                            >
                                {{ leftLabel }}
                            </span>
                            <span
                                v-if="leftDescription"
                                class="block text-xs font-semibold opacity-85"
                            >
                                {{ leftDescription }}
                            </span>
                        </span>
                        <span
                            class="inline-flex size-7 shrink-0 items-center justify-center rounded-lg border-2 border-cartoon-outline bg-card font-display text-xs font-extrabold text-foreground"
                            aria-hidden="true"
                        >
                            A
                        </span>
                    </button>

                    <button
                        type="button"
                        :disabled="currentAnswer !== undefined"
                        :class="[
                            'group relative flex min-h-[76px] items-center gap-3.5 rounded-2xl border-[2.5px] px-4 py-3.5 text-left transition active:translate-y-0.5',
                            currentAnswer === undefined
                                ? isCurrentHinted &&
                                  currentCard.correctSide === 'right'
                                    ? 'border-dotted border-cell-hint-border bg-cell-hint-bg text-cell-hint-text shadow-[0_5px_0_var(--color-warning-border)]'
                                    : 'border-cartoon-outline bg-warning-bg text-warning-text shadow-[0_5px_0_var(--color-cartoon-outline)] hover:-translate-y-0.5'
                                : currentAnswer.selectedSide === 'right'
                                  ? currentAnswer.correct
                                      ? 'border-cell-correct-border bg-cell-correct-bg text-cell-correct-text shadow-[0_3px_0_var(--color-cell-correct-border)]'
                                      : 'border-dashed border-cell-wrong-border bg-cell-wrong-bg text-cell-wrong-text shadow-[0_3px_0_var(--color-cell-wrong-border)]'
                                  : currentCard.correctSide === 'right'
                                    ? 'border-cell-correct-border bg-cell-correct-bg text-cell-correct-text opacity-95'
                                    : 'border-border bg-secondary text-text-muted opacity-55',
                        ]"
                        data-test="binary-choice-right"
                        @click="chooseSide('right')"
                    >
                        <span
                            class="flex size-12 shrink-0 items-center justify-center rounded-xl border-2 border-cartoon-outline bg-card shadow-[0_2px_0_var(--color-cartoon-outline)]"
                            aria-hidden="true"
                        >
                            <ShieldAlert
                                v-if="gameType === 'healthy_shield'"
                                class="size-6 text-warning-text"
                            />
                            <CartoonIcon
                                v-else
                                :name="rightIcon"
                                size-class="size-7"
                            />
                        </span>
                        <span class="min-w-0 flex-1">
                            <span
                                class="block font-display text-base font-extrabold sm:text-lg"
                            >
                                {{ rightLabel }}
                            </span>
                            <span
                                v-if="rightDescription"
                                class="block text-xs font-semibold opacity-85"
                            >
                                {{ rightDescription }}
                            </span>
                        </span>
                        <span
                            class="inline-flex size-7 shrink-0 items-center justify-center rounded-lg border-2 border-cartoon-outline bg-card font-display text-xs font-extrabold text-foreground"
                            aria-hidden="true"
                        >
                            B
                        </span>
                    </button>
                </div>

                <!-- Banner Umpan Balik Setelah Memilih -->
                <div
                    v-if="currentAnswer"
                    :class="[
                        'space-y-3 rounded-2xl border-2 p-4 text-sm shadow-[0_4px_0_var(--color-card-lip)]',
                        currentAnswer.correct
                            ? 'border-cell-correct-border bg-cell-correct-bg text-cell-correct-text'
                            : 'border-warning-border bg-warning-bg text-warning-text',
                    ]"
                    role="status"
                    data-test="binary-choice-feedback"
                >
                    <div
                        class="flex flex-wrap items-center justify-between gap-2"
                    >
                        <p class="font-display text-base font-extrabold">
                            {{
                                currentAnswer.correct
                                    ? streak >= 2
                                        ? `Tepat Sekali! Combo ×${streak}`
                                        : 'Tepat Sekali! +1 Poin'
                                    : 'Belum Tepat — Yuk Simak Penjelasannya!'
                            }}
                        </p>
                    </div>
                    <p class="leading-relaxed font-medium">
                        {{ currentCard.explanation }}
                    </p>
                    <button
                        type="button"
                        class="sehati-btn-primary inline-flex min-h-[46px] items-center gap-2 rounded-xl px-5 text-sm font-extrabold"
                        data-test="binary-choice-next"
                        @click="nextOrFinish"
                    >
                        <span>
                            {{
                                allAnswered
                                    ? 'Lihat Ringkasan Hasil'
                                    : 'Lanjut Kartu Berikutnya'
                            }}
                        </span>
                        <ArrowRight class="size-4" aria-hidden="true" />
                    </button>
                </div>

                <div v-else-if="allAnswered" class="flex justify-center pt-1">
                    <button
                        type="button"
                        class="sehati-btn-primary inline-flex min-h-[46px] items-center gap-2 rounded-xl px-6 text-sm font-extrabold"
                        @click="finished = true"
                    >
                        <span>Lihat Ringkasan Hasil</span>
                        <ArrowRight class="size-4" aria-hidden="true" />
                    </button>
                </div>
            </section>
        </template>
    </div>
</template>
