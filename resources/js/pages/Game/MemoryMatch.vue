<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowLeft,
    ArrowRight,
    Check,
    Clock,
    Flame,
    Lightbulb,
    RotateCcw,
    Sparkles,
    Star,
    Trophy,
    Volume2,
    VolumeX,
    X,
} from '@lucide/vue';
import { computed, onUnmounted, ref } from 'vue';
import CartoonIcon from '@/components/CartoonIcon.vue';
import GameVictoryDialog from '@/components/game/GameVictoryDialog.vue';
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
const combo = ref(0);
const maxCombo = ref(0);
const elapsedSeconds = ref(0);
const hasStarted = ref(false);
const soundEnabled = ref(true);
const feedbackBanner = ref<{
    tone: 'neutral' | 'match' | 'wrong' | 'hint';
    message: string;
}>({
    tone: 'neutral',
    message: 'Ketuk dua kartu untuk menjodohkan Istilah dan Artinya!',
});
const isChecking = ref(false);
const achievedNewRecord = ref(false);
const victoryDialogOpen = ref(false);

let flipBackTimer: ReturnType<typeof setTimeout> | null = null;
let hintTimer: ReturnType<typeof setTimeout> | null = null;
let victoryPopupTimer: ReturnType<typeof setTimeout> | null = null;
let stopwatchTimer: ReturnType<typeof setInterval> | null = null;
let audioCtx: AudioContext | null = null;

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

const formattedTime = computed(() => {
    const mins = Math.floor(elapsedSeconds.value / 60);
    const secs = elapsedSeconds.value % 60;
    return `${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
});

const currentStars = computed(() => {
    if (moves.value <= 10) return 3;
    if (moves.value <= 15) return 2;
    return 1;
});

function playTone(
    frequency: number,
    durationSec: number,
    type: OscillatorType = 'sine',
    delaySec = 0,
    gainPeak = 0.08,
): void {
    if (!soundEnabled.value || typeof window === 'undefined') return;

    try {
        const AudioContextCtor =
            window.AudioContext ||
            (window as unknown as { webkitAudioContext?: typeof AudioContext })
                .webkitAudioContext;
        if (!AudioContextCtor) return;

        audioCtx ??= new AudioContextCtor();
        if (audioCtx.state === 'suspended') {
            void audioCtx.resume();
        }

        const now = audioCtx.currentTime + delaySec;
        const osc = audioCtx.createOscillator();
        const gain = audioCtx.createGain();
        osc.type = type;
        osc.frequency.setValueAtTime(frequency, now);
        gain.gain.setValueAtTime(0.001, now);
        gain.gain.exponentialRampToValueAtTime(gainPeak, now + 0.015);
        gain.gain.exponentialRampToValueAtTime(0.0001, now + durationSec);

        osc.connect(gain);
        gain.connect(audioCtx.destination);
        osc.start(now);
        osc.stop(now + durationSec + 0.02);
    } catch {
        // Abaikan bila peramban memblokir Web Audio API.
    }
}

function sfxFlip(): void {
    playTone(440, 0.07, 'triangle', 0, 0.06);
    playTone(620, 0.06, 'triangle', 0.03, 0.05);
}

function sfxMatch(streak: number): void {
    const step = Math.min(streak, 5) * 40;
    playTone(523 + step, 0.12, 'sine', 0, 0.08);
    playTone(659 + step, 0.16, 'sine', 0.07, 0.09);
}

function sfxWrong(): void {
    playTone(230, 0.12, 'sawtooth', 0, 0.045);
    playTone(175, 0.16, 'sawtooth', 0.09, 0.045);
}

function sfxWin(): void {
    playTone(523, 0.12, 'triangle', 0, 0.09);
    playTone(659, 0.12, 'triangle', 0.1, 0.09);
    playTone(784, 0.14, 'triangle', 0.2, 0.09);
    playTone(1046, 0.28, 'triangle', 0.32, 0.11);
}

function ensureStopwatchStarted(): void {
    if (hasStarted.value) return;
    hasStarted.value = true;
    stopwatchTimer = setInterval(() => {
        if (!isCompleted.value) {
            elapsedSeconds.value += 1;
        }
    }, 1000);
}

function stopStopwatch(): void {
    if (stopwatchTimer) {
        clearInterval(stopwatchTimer);
        stopwatchTimer = null;
    }
}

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

function frontFaceClasses(card: MemoryCard): string {
    if (isWrong(card)) {
        return 'bg-cell-wrong-bg border-2 border-dashed border-cell-wrong-border text-cell-wrong-text memory-shake';
    }

    if (isMatched(card)) {
        return 'bg-cell-correct-bg border-2 border-cartoon-outline text-cell-correct-text shadow-[0_3px_0_var(--color-cell-correct-border)] memory-pop';
    }

    if (card.kind === 'term') {
        return 'bg-[#fffbeb] border-2 border-cartoon-outline ring-2 ring-[#f59e0b]/45 ring-inset text-[#2d1409] shadow-[0_4px_0_var(--color-cartoon-outline)]';
    }

    return 'bg-[#f0fdfa] border-2 border-cartoon-outline ring-2 ring-[#14b8a6]/45 ring-inset text-[#0f172a] shadow-[0_4px_0_var(--color-cartoon-outline)]';
}

async function flipCard(card: MemoryCard): Promise<void> {
    if (isChecking.value || isRevealed(card)) {
        return;
    }

    ensureStopwatchStarted();
    sfxFlip();
    hintedUids.value = [];
    flippedUids.value = [...flippedUids.value, card.uid];

    if (flippedUids.value.length < 2) {
        feedbackBanner.value = {
            tone: 'neutral',
            message: `${card.kind === 'term' ? 'Istilah' : 'Arti'} "${card.text}" dibuka - cari pasangannya!`,
        };
        return;
    }

    moves.value += 1;
    const [firstUid, secondUid] = flippedUids.value;
    const firstCard = deck.value.find((c) => c.uid === firstUid);
    const secondCard = deck.value.find((c) => c.uid === secondUid);

    if (firstCard && secondCard && firstCard.pairId === secondCard.pairId) {
        matchedPairIds.value = [...matchedPairIds.value, firstCard.pairId];
        flippedUids.value = [];
        combo.value += 1;
        if (combo.value > maxCombo.value) {
            maxCombo.value = combo.value;
        }

        if (matchedPairIds.value.length === totalPairs.value) {
            stopStopwatch();
            sfxWin();
            const prevBest = stats.value.bestMoves;
            achievedNewRecord.value =
                prevBest === null || moves.value < prevBest;
            feedbackBanner.value = {
                tone: 'match',
                message: 'Luar biasa! Semua pasangan berhasil ditemukan!',
            };

            if (victoryPopupTimer) {
                clearTimeout(victoryPopupTimer);
            }
            victoryPopupTimer = setTimeout(() => {
                victoryDialogOpen.value = true;
            }, 350);

            await recordCompletion({
                score: totalPairs.value,
                total: totalPairs.value,
                moves: moves.value,
            });
        } else {
            sfxMatch(combo.value);
            feedbackBanner.value = {
                tone: 'match',
                message:
                    combo.value >= 2
                        ? `🔥 Combo ×${combo.value}! Pasangan cocok!`
                        : '✓ Tepat! Pasangan istilah & artinya cocok.',
            };
        }

        return;
    }

    combo.value = 0;
    sfxWrong();
    isChecking.value = true;
    wrongUids.value = [firstUid, secondUid];
    feedbackBanner.value = {
        tone: 'wrong',
        message: 'Belum cocok! Ingat posisi kedua kartu ini.',
    };

    flipBackTimer = setTimeout(() => {
        flippedUids.value = [];
        wrongUids.value = [];
        isChecking.value = false;
    }, 800);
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

    sfxFlip();
    hintsRemaining.value -= 1;
    hintedUids.value = deck.value
        .filter((c) => c.pairId === targetPair.id)
        .map((c) => c.uid);
    feedbackBanner.value = {
        tone: 'hint',
        message: `Petunjuk aktif! Perhatikan 2 kartu yang berkilau untuk "${targetPair.term}".`,
    };

    if (hintTimer) {
        clearTimeout(hintTimer);
    }
    hintTimer = setTimeout(() => {
        hintedUids.value = [];
    }, 1800);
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
    if (victoryPopupTimer) {
        clearTimeout(victoryPopupTimer);
        victoryPopupTimer = null;
    }
    stopStopwatch();

    deck.value = buildShuffledDeck(props.pairs);
    flippedUids.value = [];
    wrongUids.value = [];
    hintedUids.value = [];
    matchedPairIds.value = [];
    hintsRemaining.value = HINT_LIMIT;
    moves.value = 0;
    combo.value = 0;
    maxCombo.value = 0;
    elapsedSeconds.value = 0;
    hasStarted.value = false;
    achievedNewRecord.value = false;
    victoryDialogOpen.value = false;
    isChecking.value = false;
    feedbackBanner.value = {
        tone: 'neutral',
        message: 'Kartu dikocok ulang! Ketuk dua kartu untuk memulai.',
    };
}

onUnmounted(() => {
    if (flipBackTimer) clearTimeout(flipBackTimer);
    if (hintTimer) clearTimeout(hintTimer);
    if (victoryPopupTimer) clearTimeout(victoryPopupTimer);
    stopStopwatch();
    if (audioCtx) {
        void audioCtx.close();
        audioCtx = null;
    }
});
</script>

<template>
    <Head title="Cocokkan Kartu" />

    <!-- Latar belakang ilustrasi cocokankartu dengan overlay krem lembut senada tema -->
    <div class="pointer-events-none fixed inset-0 z-0" aria-hidden="true">
        <div class="absolute inset-0 bg-[#fff9ec]" />
        <div
            class="absolute inset-0 bg-cover bg-center"
            style="background-image: url('/storage/images/cocokankartu.jpeg')"
        />
        <div
            class="absolute inset-0 bg-[linear-gradient(180deg,rgba(255,249,236,0.72)_0%,rgba(254,240,213,0.78)_100%)]"
        />
    </div>

    <div class="relative z-10 space-y-3.5">
        <GameVictoryDialog
            v-model:open="victoryDialogOpen"
            title="Cocokkan Kartu Selesai!"
            subtitle="Semua pasangan istilah dan artinya berhasil kamu jodohkan."
            :stars="currentStars"
            :is-new-record="achievedNewRecord"
            :metrics="[
                { label: 'Langkah', value: `${moves}` },
                { label: 'Waktu', value: formattedTime },
                { label: 'Combo Max', value: `×${maxCombo}` },
            ]"
            primary-label="Kembali ke Pusat Game"
            :primary-href="gameIndex()"
            review-label="Lihat Istilah"
            :saving="saving"
            @play-again="restart"
        />

        <!-- Bar Navigasi Ringkas -->
        <div class="flex flex-wrap items-center justify-between gap-2">
            <Link
                :href="gameIndex()"
                class="inline-flex min-h-[40px] items-center gap-1.5 rounded-xl border-2 border-cartoon-outline bg-card px-3 text-xs font-extrabold text-foreground shadow-[0_2px_0_var(--color-cartoon-outline)] transition hover:-translate-y-0.5 hover:bg-secondary sm:text-sm"
            >
                <ArrowLeft class="size-4" aria-hidden="true" />
                <span>Pusat Game</span>
            </Link>

            <div class="flex items-center gap-2">
                <button
                    type="button"
                    @click="soundEnabled = !soundEnabled"
                    class="inline-flex min-h-[40px] items-center gap-1.5 rounded-xl border-2 border-cartoon-outline bg-[#fff9ec] px-3 text-xs font-bold text-foreground shadow-[0_2px_0_var(--color-cartoon-outline)] transition hover:bg-secondary"
                    :aria-label="
                        soundEnabled
                            ? 'Matikan efek suara'
                            : 'Nyalakan efek suara'
                    "
                    :title="soundEnabled ? 'Suara Aktif' : 'Suara Mati'"
                >
                    <Volume2 v-if="soundEnabled" class="size-4" />
                    <VolumeX v-else class="size-4 text-muted-foreground" />
                    <span class="hidden sm:inline">{{
                        soundEnabled ? 'Suara On' : 'Suara Off'
                    }}</span>
                </button>

                <button
                    type="button"
                    :disabled="isChecking || isCompleted || hintsRemaining <= 0"
                    @click="triggerHint"
                    class="inline-flex min-h-[40px] items-center gap-1.5 rounded-xl border-2 border-cartoon-outline bg-warning-bg px-3 text-xs font-extrabold text-warning-text shadow-[0_2px_0_var(--color-warning-border)] transition hover:-translate-y-0.5 disabled:cursor-not-allowed disabled:opacity-50"
                >
                    <Lightbulb class="size-4" aria-hidden="true" />
                    <span>Hint {{ hintsRemaining }}/{{ HINT_LIMIT }}</span>
                </button>

                <button
                    type="button"
                    @click="restart"
                    class="inline-flex min-h-[40px] items-center gap-1.5 rounded-xl border-2 border-cartoon-outline bg-card px-3 text-xs font-extrabold text-foreground shadow-[0_2px_0_var(--color-cartoon-outline)] transition hover:-translate-y-0.5 hover:bg-secondary"
                    data-test="memory-restart"
                >
                    <RotateCcw class="size-4" aria-hidden="true" />
                    <span class="hidden sm:inline">Acak</span>
                </button>
            </div>
        </div>

        <!-- Arcade Game HUD Bar (1 baris ringkas agar papan 12 kartu terlihat penuh) -->
        <header
            class="sehati-header-gradient rounded-2xl border-2 border-cartoon-outline px-4 py-3 shadow-[0_4px_0_var(--color-cartoon-outline)]"
        >
            <div
                class="flex flex-col gap-2.5 sm:flex-row sm:items-center sm:justify-between"
            >
                <div class="flex items-center gap-2.5">
                    <span
                        class="flex size-10 shrink-0 items-center justify-center rounded-xl border-2 border-cartoon-outline bg-[#fff9ec] shadow-[0_2px_0_var(--color-cartoon-outline)]"
                    >
                        <CartoonIcon name="compass" size-class="size-6" />
                    </span>
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <h1
                                class="font-display text-base font-extrabold text-white sm:text-lg"
                            >
                                Cocokkan Kartu
                            </h1>
                            <span
                                v-if="combo >= 2"
                                class="inline-flex animate-bounce items-center gap-0.5 rounded-full border border-cartoon-outline bg-[#fde047] px-2 py-0.5 text-[11px] font-extrabold text-[#7c2d12] [text-shadow:none]"
                            >
                                <Flame class="size-3.5" aria-hidden="true" />
                                ×{{ combo }}
                            </span>
                        </div>
                        <div class="mt-1 flex items-center gap-2">
                            <div
                                class="h-2 w-28 overflow-hidden rounded-full border border-cartoon-outline bg-white/80 sm:w-36"
                            >
                                <div
                                    class="h-full rounded-full bg-[#4ade80] transition-all duration-300"
                                    :style="{ width: `${progressPercent}%` }"
                                />
                            </div>
                            <span class="text-xs font-extrabold text-white">
                                {{ matchedPairIds.length }}/{{ totalPairs }}
                                pasang
                            </span>
                        </div>
                    </div>
                </div>

                <!-- HUD Counters -->
                <div class="flex flex-wrap items-center gap-1.5 sm:gap-2">
                    <span
                        class="inline-flex items-center gap-1 rounded-xl border-2 border-cartoon-outline bg-[#fff9ec] px-2.5 py-1 text-xs font-extrabold text-[#2d1409] [text-shadow:none]"
                    >
                        <Clock class="size-3.5 text-[#ea580c]" />
                        <span class="font-mono [text-shadow:none]">{{
                            formattedTime
                        }}</span>
                    </span>
                    <span
                        class="inline-flex items-center gap-1 rounded-xl border-2 border-cartoon-outline bg-[#fff9ec] px-2.5 py-1 text-xs font-extrabold text-[#2d1409] [text-shadow:none]"
                    >
                        <span class="[text-shadow:none]"
                            >{{ moves }} langkah</span
                        >
                    </span>
                    <span
                        v-if="stats.bestMoves !== null"
                        class="inline-flex items-center gap-1 rounded-xl border-2 border-cartoon-outline bg-[#fef3c7] px-2.5 py-1 text-xs font-extrabold text-[#92400e] [text-shadow:none]"
                    >
                        <Trophy class="size-3.5" />
                        <span class="[text-shadow:none]"
                            >Best {{ stats.bestMoves }}</span
                        >
                    </span>
                </div>
            </div>
        </header>

        <!-- Stage Clear Victory Podium -->
        <section
            v-if="isCompleted"
            class="sehati-card space-y-4 border-2 border-cartoon-outline bg-[linear-gradient(135deg,#f0fdf4_0%,#dcfce7_100%)] p-5 shadow-[0_6px_0_var(--color-cartoon-outline)]"
            role="status"
            data-test="memory-summary"
        >
            <div
                class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between"
            >
                <div class="flex items-start gap-3">
                    <div
                        class="flex size-14 shrink-0 items-center justify-center rounded-2xl border-2 border-cartoon-outline bg-[#fef3c7] shadow-[0_3px_0_var(--color-cartoon-outline)]"
                        aria-hidden="true"
                    >
                        <CartoonIcon name="award" size-class="size-8" />
                    </div>
                    <div class="space-y-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span
                                class="rounded-full border border-status-done-border bg-white px-2.5 py-0.5 text-[11px] font-extrabold text-status-done-text uppercase"
                            >
                                Stage Clear!
                            </span>
                            <span
                                v-if="achievedNewRecord"
                                class="rounded-full border border-cartoon-outline bg-[#fde047] px-2.5 py-0.5 text-[11px] font-extrabold text-[#7c2d12]"
                            >
                                ★ Rekor Baru!
                            </span>
                        </div>
                        <h2
                            class="font-display text-xl font-extrabold text-status-done-text"
                        >
                            Hebat! Semua Pasangan Ditemukan
                        </h2>
                        <p class="text-sm text-foreground">
                            Tuntas dalam <strong>{{ moves }} langkah</strong> ·
                            waktu <strong>{{ formattedTime }}</strong> · combo
                            terbaik <strong>×{{ maxCombo }}</strong>.
                            <span v-if="saving"> Menyimpan capaian...</span>
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-1 self-start sm:self-center">
                    <Star
                        v-for="n in 3"
                        :key="n"
                        :class="[
                            'size-7',
                            n <= currentStars
                                ? 'fill-[#fbbf24] text-[#92400e]'
                                : 'fill-white text-[#94a3b8]',
                        ]"
                        aria-hidden="true"
                    />
                </div>
            </div>

            <div class="space-y-2">
                <h3
                    class="flex items-center gap-1.5 text-sm font-bold text-foreground"
                >
                    <CartoonIcon name="sparkles" size-class="size-4" />
                    <span>Ringkasan Istilah yang Kamu Cocokkan</span>
                </h3>
                <ul class="grid gap-2 sm:grid-cols-2">
                    <li
                        v-for="(pair, idx) in pairs"
                        :key="pair.id"
                        class="rounded-xl border border-status-done-border bg-white p-3 text-xs leading-relaxed text-text-secondary sm:text-sm"
                    >
                        <span class="font-bold text-foreground">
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
                    class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-xl border-2 border-cartoon-outline bg-white px-4 py-2.5 text-sm font-bold text-foreground shadow-[0_3px_0_var(--color-cartoon-outline)] transition hover:bg-secondary"
                    @click="restart"
                >
                    <RotateCcw class="size-4" aria-hidden="true" />
                    <span>Main Lagi</span>
                </button>
            </div>
        </section>

        <!-- Status Umpan Balik Langsung (1 baris ringkas) -->
        <div
            :class="[
                'flex items-center justify-between gap-2 rounded-xl border-2 px-3.5 py-2 text-xs font-bold transition sm:text-sm',
                feedbackBanner.tone === 'match'
                    ? 'border-status-done-border bg-status-done-bg text-status-done-text'
                    : feedbackBanner.tone === 'wrong'
                      ? 'border-cell-wrong-border bg-cell-wrong-bg text-cell-wrong-text'
                      : feedbackBanner.tone === 'hint'
                        ? 'border-cell-hint-border bg-cell-hint-bg text-cell-hint-text'
                        : 'border-cartoon-outline/30 bg-card text-foreground',
            ]"
        >
            <span>{{ feedbackBanner.message }}</span>
            <span class="hidden shrink-0 text-[11px] opacity-80 sm:inline">
                Target ★★★ ≤ 10 langkah
            </span>
        </div>

        <!-- Papan Kartu 3D Kartun (3x4 di layar normal, 3 kolom di mobile) -->
        <div
            role="grid"
            aria-label="Papan kartu memory match"
            class="grid grid-cols-3 gap-2 rounded-3xl border-[3px] border-cartoon-outline bg-[#fff9ec]/80 p-3 shadow-[0_6px_0_var(--color-cartoon-outline)] backdrop-blur-[2px] sm:grid-cols-4 sm:gap-3 sm:p-4"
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
                class="memory-card-slot group relative h-[112px] w-full focus:outline-none sm:h-[124px]"
                :data-test="`memory-card-${idx}`"
            >
                <div
                    :class="[
                        'memory-card-inner relative h-full min-h-[112px] w-full transition-transform duration-300 sm:min-h-[124px]',
                        isRevealed(card) ? 'is-flipped' : '',
                    ]"
                >
                    <!-- Punggung Kartu (Tertutup) -->
                    <div
                        :class="[
                            'memory-card-face memory-card-back absolute inset-0 flex flex-col items-center justify-center rounded-2xl border-2 border-cartoon-outline p-2 text-white shadow-[0_4px_0_var(--color-cartoon-outline)] transition group-hover:-translate-y-0.5 group-active:translate-y-0.5',
                            isHinted(card)
                                ? 'animate-pulse ring-4 ring-[#fde047]'
                                : '',
                        ]"
                    >
                        <span
                            class="pointer-events-none absolute top-1.5 left-2 rounded-full bg-black/25 px-1.5 py-0.5 text-[10px] leading-none font-extrabold text-white"
                            aria-hidden="true"
                        >
                            {{ idx + 1 }}
                        </span>
                        <span
                            v-if="isHinted(card)"
                            aria-hidden="true"
                            class="pointer-events-none absolute top-1.5 right-1.5 text-[#fde047]"
                        >
                            <Sparkles class="size-4" />
                        </span>
                        <CartoonIcon name="shield" size-class="size-8" />
                        <span
                            class="mt-1 rounded-full bg-black/20 px-2 py-0.5 font-display text-[10px] font-extrabold tracking-widest uppercase"
                        >
                            SEHATI
                        </span>
                    </div>

                    <!-- Muka Kartu (Terbuka) -->
                    <div
                        :class="[
                            'memory-card-face memory-card-front absolute inset-0 flex flex-col items-center justify-center rounded-2xl p-2.5 text-center select-none',
                            frontFaceClasses(card),
                        ]"
                    >
                        <span
                            :class="[
                                'mb-1 rounded-full border px-2 py-0.5 text-[10px] font-extrabold uppercase',
                                card.kind === 'term'
                                    ? 'border-[#ea580c] bg-[#fef3c7] text-[#9a3412]'
                                    : 'border-[#0d9488] bg-[#ccfbf1] text-[#115e59]',
                            ]"
                        >
                            {{ card.kind === 'term' ? 'Istilah' : 'Arti' }}
                        </span>
                        <span
                            class="text-xs leading-snug font-extrabold sm:text-sm"
                        >
                            {{ card.text }}
                        </span>

                        <span
                            v-if="isMatched(card)"
                            aria-hidden="true"
                            class="pointer-events-none absolute right-1.5 bottom-1.5 rounded-full bg-white p-0.5 text-cell-correct-text shadow-xs"
                        >
                            <Check class="size-3.5 stroke-[3]" />
                        </span>
                        <span
                            v-else-if="isWrong(card)"
                            aria-hidden="true"
                            class="pointer-events-none absolute right-1.5 bottom-1.5 text-cell-wrong-text"
                        >
                            <X class="size-3.5 stroke-[3]" />
                        </span>
                    </div>
                </div>
            </button>
        </div>
    </div>
</template>

<style scoped>
.memory-card-slot {
    perspective: 900px;
}

.memory-card-inner {
    transform-style: preserve-3d;
}

.memory-card-inner.is-flipped {
    transform: rotateY(180deg);
}

.memory-card-face {
    backface-visibility: hidden;
    -webkit-backface-visibility: hidden;
}

.memory-card-back {
    background-color: #f97316;
    background-image:
        radial-gradient(rgba(255, 255, 255, 0.22) 1.5px, transparent 1.5px),
        linear-gradient(145deg, #ff9924 0%, #f97316 55%, #f43f8e 100%);
    background-size:
        12px 12px,
        100% 100%;
}

.memory-card-front {
    transform: rotateY(180deg);
}

.memory-shake {
    animation: memoryShake 0.4s ease-in-out;
}

.memory-pop {
    animation: memoryPop 0.35s ease-out;
}

@keyframes memoryShake {
    0%,
    100% {
        transform: rotateY(180deg) translateX(0);
    }
    25% {
        transform: rotateY(180deg) translateX(-6px);
    }
    50% {
        transform: rotateY(180deg) translateX(6px);
    }
    75% {
        transform: rotateY(180deg) translateX(-4px);
    }
}

@keyframes memoryPop {
    0% {
        transform: rotateY(180deg) scale(0.95);
    }
    55% {
        transform: rotateY(180deg) scale(1.05);
    }
    100% {
        transform: rotateY(180deg) scale(1);
    }
}
</style>
