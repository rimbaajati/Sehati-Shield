<script setup lang="ts">
import { Head, Link, http } from '@inertiajs/vue3';
import {
    AlertCircle,
    ArrowRight,
    ArrowLeft,
    Clock,
    Play,
    RotateCcw,
} from '@lucide/vue';
import { computed, nextTick, onUnmounted, ref, watch } from 'vue';
import Board from '@/components/Board.vue';
import CartoonIcon from '@/components/CartoonIcon.vue';
import ClueBar from '@/components/ClueBar.vue';
import ClueList from '@/components/ClueList.vue';
import GameVictoryDialog from '@/components/game/GameVictoryDialog.vue';
import Toolbar from '@/components/Toolbar.vue';
import type { ArrowDirectionKey } from '@/composables/useCrossword';
import { useCrossword } from '@/composables/useCrossword';
import { useCrosswordAutosave } from '@/composables/useCrosswordAutosave';
import { beranda } from '@/routes';
import { index as gameIndex } from '@/routes/game';
import { index as ttsIndex } from '@/routes/tts';

const props = withDefaults(
    defineProps<{
        moduleNumber: number;
        passingPercent: number;
        board: CrosswordBoardData;
        isFullPuzzle?: boolean;
    }>(),
    {
        isFullPuzzle: false,
    },
);

const isFullMode = computed(
    () => props.isFullPuzzle || props.moduleNumber === 0,
);
const basePath = computed(() =>
    isFullMode.value ? '/game/crossword' : `/tts/${props.moduleNumber}`,
);
const fillUrl = computed(() => `${basePath.value}/isi`);
const checkUrl = computed(() => `${basePath.value}/periksa`);
const hintUrl = computed(() => `${basePath.value}/hint`);
const revealUrl = computed(() => `${basePath.value}/ungkap`);
const resetUrl = computed(() => `${basePath.value}/ulangi`);
import type {
    CrosswordBoardData,
    CrosswordEntriesMap,
    CrosswordFactItem,
    CrosswordWordSpec,
} from '@/types/crossword';

const TEN_MINUTES_SECONDS = 600;
const secondsLeft = ref<number>(TEN_MINUTES_SECONDS);
let timerHandle: ReturnType<typeof setInterval> | null = null;

const formattedTimer = computed(() => {
    const mins = Math.floor(secondsLeft.value / 60);
    const secs = secondsLeft.value % 60;
    return `${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
});

const stopTimer = () => {
    if (timerHandle !== null) {
        clearInterval(timerHandle);
        timerHandle = null;
    }
};

const startTimerIfFullMode = () => {
    if (!isFullMode.value || isCompleted.value || timerHandle !== null) {
        return;
    }

    timerHandle = setInterval(() => {
        if (secondsLeft.value > 0) {
            secondsLeft.value -= 1;
        } else {
            stopTimer();
        }
    }, 1000);
};

onUnmounted(() => {
    stopTimer();
});

const boardData = props.board;

const started = ref<boolean>(props.board.completed);
const isCompleted = ref<boolean>(props.board.completed);
const boardSolvedNow = ref<boolean>(props.board.completed);
const victoryDialogOpen = ref<boolean>(false);
const isReplaying = ref<boolean>(false);
const facts = ref<CrosswordFactItem[]>(boardData?.facts ?? []);
const hintsRemaining = ref<number>(boardData?.hintsRemaining ?? 0);
const hintLimit = ref<number>(boardData?.hintLimit ?? 3);

const actionBusy = ref<boolean>(false);
const feedbackMessage = ref<string | null>(null);
const actionError = ref<string | null>(null);
const liveAnnouncement = ref<string>('');

const boardRef = ref<InstanceType<typeof Board> | null>(null);
const completionCardRef = ref<HTMLElement | null>(null);

const crossword = boardData
    ? useCrossword({
          grid: boardData.grid,
          words: boardData.words,
          initialEntries: boardData.entries,
          initialRevealed: boardData.revealed,
      })
    : null;

const focusCompletionCard = async () => {
    await nextTick();
    completionCardRef.value?.focus();
    completionCardRef.value?.scrollIntoView({
        behavior: 'smooth',
        block: 'start',
    });
};

const handleCompletionPayload = (payload: {
    selesai?: boolean;
    completed?: boolean;
    facts?: CrosswordFactItem[];
}) => {
    if (typeof payload.completed === 'boolean') {
        isCompleted.value = payload.completed;
    }

    if (payload.selesai) {
        boardSolvedNow.value = true;
        isReplaying.value = false;
        victoryDialogOpen.value = true;
        if (payload.facts && payload.facts.length > 0) {
            facts.value = payload.facts;
        }
        liveAnnouncement.value =
            'Selamat! Kuis TTS modul ini selesai. Modul berikutnya kini terbuka.';
        void focusCompletionCard();
    }
};

const autosave = boardData
    ? useCrosswordAutosave({
          fillUrl: fillUrl.value,
          initialHasEntries: !Array.isArray(boardData.entries)
              ? Object.keys(boardData.entries).length > 0
              : false,
          onSaved: (response) => {
              handleCompletionPayload(response);
          },
      })
    : null;

const showCompletionCard = computed(
    () => isCompleted.value && boardSolvedNow.value && !isReplaying.value,
);

const isAtFirstWord = computed(() => {
    if (!crossword || !crossword.activeWord.value) {
        return true;
    }
    const first = crossword.lookup.orderedWords[0];
    return first ? crossword.activeWord.value.id === first.id : true;
});

const isAtLastWord = computed(() => {
    if (!crossword || !crossword.activeWord.value) {
        return true;
    }
    const words = crossword.lookup.orderedWords;
    const last = words[words.length - 1];
    return last ? crossword.activeWord.value.id === last.id : true;
});

if (crossword) {
    watch(
        () => crossword.activeWord.value,
        (word) => {
            if (!word) {
                return;
            }
            const dirLabel =
                word.direction === 'mendatar' ? 'Mendatar' : 'Menurun';
            liveAnnouncement.value = `${word.number} ${dirLabel}: ${word.clue} (${word.length} huruf)`;
        },
    );

    watch(
        () => isCompleted.value,
        (done) => {
            if (done) {
                stopTimer();
            }
        },
    );
}

const extractHttpError = (err: unknown, fallback: string): string => {
    const maybeErr = err as {
        response?: {
            data?: {
                message?: string;
                errors?: Record<string, string[]>;
            };
        };
    };

    const errors = maybeErr?.response?.data?.errors;
    if (errors) {
        const firstGroup = Object.values(errors)[0];
        if (Array.isArray(firstGroup) && firstGroup[0]) {
            return firstGroup[0];
        }
    }

    return maybeErr?.response?.data?.message || fallback;
};

const startOrResumeGame = async () => {
    started.value = true;
    await nextTick();
    boardRef.value?.focusActiveCellButton();
};

const handleSelectCell = (cellKey: string) => {
    if (!crossword) {
        return;
    }
    actionError.value = null;
    crossword.selectCell(cellKey);
};

const handleSelectWord = (word: CrosswordWordSpec) => {
    if (!crossword) {
        return;
    }
    actionError.value = null;
    crossword.selectWord(word);
    void boardRef.value?.focusMobileInput();
};

const handleMoveWord = (delta: 1 | -1) => {
    if (!crossword) {
        return;
    }
    actionError.value = null;
    crossword.moveWord(delta);
};

const handleArrow = (key: ArrowDirectionKey) => {
    if (!crossword) {
        return;
    }
    crossword.moveByArrow(key);
};

const handleToggleDirection = () => {
    if (!crossword) {
        return;
    }
    crossword.toggleDirection();
};

const handleTypeLetter = (letter: string) => {
    if (!crossword || !autosave) {
        return;
    }
    actionError.value = null;
    feedbackMessage.value = null;

    if (crossword.revealed.value) {
        actionError.value =
            'Jawaban sedang ditampilkan. Tekan Ulangi terlebih dahulu untuk mengisi sendiri.';
        return;
    }

    const change = crossword.typeLetter(letter);
    if (change) {
        autosave.queueChange(change.cellKey, change.value);
    }
};

const handleBackspace = () => {
    if (!crossword || !autosave) {
        return;
    }
    actionError.value = null;
    feedbackMessage.value = null;

    const change = crossword.handleBackspace();
    if (change) {
        autosave.queueChange(change.cellKey, null);
    }
};

const postTtsAction = async <T extends object>(
    url: string,
    payload?: Record<string, unknown>,
): Promise<T> => {
    const response = await http.getClient().request({
        url,
        method: 'post',
        ...(payload ? { data: payload } : {}),
        headers: {
            Accept: 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
        },
    });

    const raw = (response as unknown as { data?: unknown }).data;
    if (typeof raw === 'string') {
        return JSON.parse(raw) as T;
    }

    return (raw ?? {}) as T;
};

const handleCheck = async () => {
    if (!crossword || !autosave || actionBusy.value) {
        return;
    }

    actionError.value = null;
    feedbackMessage.value = null;
    actionBusy.value = true;

    try {
        const flushed = await autosave.flushPending();
        if (!flushed) {
            actionError.value =
                'Menunggu perubahan tersimpan dulu sebelum memeriksa jawaban.';
            return;
        }

        const data = await postTtsAction<{
            correctCells?: string[];
            incorrectCells?: string[];
            correctWords?: number;
            totalWords?: number;
        }>(checkUrl.value);

        const correctCells = data.correctCells ?? [];
        const incorrectCells = data.incorrectCells ?? [];
        const correctWords = data.correctWords ?? 0;
        const totalWords = data.totalWords ?? boardData?.words.length ?? 0;
        crossword.applyCheckResult(correctCells, incorrectCells);

        if (correctCells.length === 0 && incorrectCells.length === 0) {
            feedbackMessage.value =
                'Belum ada kotak yang terisi untuk diperiksa.';
        } else if (incorrectCells.length === 0) {
            feedbackMessage.value = `Skor kata sementara: ${correctWords} dari ${totalWords} kata benar (${correctCells.length} kotak sudah diisi tepat).`;
        } else {
            feedbackMessage.value = `Hasil periksa: ${correctWords} dari ${totalWords} kata benar (${correctCells.length} kotak benar, ${incorrectCells.length} kotak perlu diperbaiki).`;
        }

        liveAnnouncement.value = feedbackMessage.value;
    } catch (err) {
        actionError.value = extractHttpError(
            err,
            'Gagal memeriksa jawaban saat ini.',
        );
    } finally {
        actionBusy.value = false;
    }
};

const handleHint = async () => {
    if (!crossword || !autosave || actionBusy.value) {
        return;
    }

    const targetCell = crossword.selectedCell.value;
    if (!targetCell) {
        actionError.value = 'Pilih salah satu kotak huruf dulu.';
        return;
    }

    actionError.value = null;
    feedbackMessage.value = null;
    actionBusy.value = true;

    try {
        const flushed = await autosave.flushPending();
        if (!flushed) {
            actionError.value =
                'Menunggu perubahan tersimpan dulu sebelum memakai hint.';
            return;
        }

        const data = await postTtsAction<{
            cell?: string;
            letter?: string;
            hintsRemaining?: number;
            hintLimit?: number;
            selesai?: boolean;
            completed?: boolean;
            facts?: CrosswordFactItem[];
        }>(hintUrl.value, { cell: targetCell });

        if (data.cell && data.letter) {
            crossword.applyHintLetter(data.cell, data.letter);
            hintsRemaining.value =
                data.hintsRemaining ?? Math.max(0, hintsRemaining.value - 1);
            hintLimit.value = data.hintLimit ?? hintLimit.value;
            feedbackMessage.value = `Hint mengisi huruf ${data.letter}. Sisa hint: ${hintsRemaining.value} dari ${hintLimit.value}.`;
            liveAnnouncement.value = feedbackMessage.value;
            handleCompletionPayload(data);
        }
    } catch (err) {
        actionError.value = extractHttpError(
            err,
            'Hint belum bisa dipakai pada kotak ini.',
        );
    } finally {
        actionBusy.value = false;
    }
};

const handleReveal = async () => {
    if (!crossword || !autosave || actionBusy.value) {
        return;
    }

    actionError.value = null;
    feedbackMessage.value = null;
    actionBusy.value = true;

    try {
        autosave.clearQueue();

        const data = await postTtsAction<{
            entries?: CrosswordEntriesMap;
            revealed?: boolean;
        }>(revealUrl.value);

        crossword.replaceAllEntries(data.entries ?? {}, true);
        boardSolvedNow.value = false;
        feedbackMessage.value =
            'Seluruh jawaban ditampilkan. Tekan Ulangi dan isi sendiri agar TTS dapat diselesaikan.';
        liveAnnouncement.value = feedbackMessage.value;
    } catch (err) {
        actionError.value = extractHttpError(err, 'Gagal menampilkan jawaban.');
    } finally {
        actionBusy.value = false;
    }
};

const handleReset = async (asPlayAgain = false) => {
    if (!crossword || !autosave || actionBusy.value) {
        return;
    }

    actionError.value = null;
    feedbackMessage.value = null;
    actionBusy.value = true;

    try {
        autosave.clearQueue();

        const data = await postTtsAction<{
            entries?: CrosswordEntriesMap | [];
            hintsRemaining?: number;
            hintLimit?: number;
            completed?: boolean;
        }>(resetUrl.value);

        crossword.replaceAllEntries([], false);
        hintsRemaining.value = data?.hintsRemaining ?? hintLimit.value;
        hintLimit.value = data?.hintLimit ?? hintLimit.value;
        boardSolvedNow.value = false;
        victoryDialogOpen.value = false;

        if (asPlayAgain && isCompleted.value) {
            isReplaying.value = true;
            started.value = true;
        }

        if (isFullMode.value) {
            stopTimer();
            secondsLeft.value = TEN_MINUTES_SECONDS;
            startTimerIfFullMode();
        }

        feedbackMessage.value = 'Papan dikosongkan. Selamat mengisi kembali.';
        liveAnnouncement.value = feedbackMessage.value;
        await nextTick();
        boardRef.value?.focusActiveCellButton();
    } catch (err) {
        actionError.value = extractHttpError(
            err,
            'Gagal mengosongkan papan TTS.',
        );
    } finally {
        actionBusy.value = false;
    }
};
</script>

<template>
    <Head
        :title="
            isFullMode ? 'Crossword Puzzle (20 Soal)' : 'Teka-Teki Silang (TTS)'
        "
    />

    <div class="space-y-5">
        <GameVictoryDialog
            v-if="boardData"
            v-model:open="victoryDialogOpen"
            :title="
                isFullMode
                    ? 'Crossword 20 Soal Selesai!'
                    : `Kuis TTS Modul ${moduleNumber} Selesai!`
            "
            :subtitle="
                isFullMode
                    ? 'Seluruh 20 kata teka-teki silang resmi berhasil kamu lengkapi.'
                    : `Modul ${moduleNumber} selesai dan modul berikutnya kini terbuka.`
            "
            :stars="
                hintsRemaining === hintLimit ? 3 : hintsRemaining > 0 ? 2 : 1
            "
            :metrics="[
                {
                    label: 'Kata Benar',
                    value: `${boardData.words.length}/${boardData.words.length}`,
                },
                {
                    label: 'Poin',
                    value: `${boardData.words.length}`,
                },
                {
                    label: isFullMode ? 'Sisa Waktu' : 'Sisa Hint',
                    value: isFullMode
                        ? formattedTimer
                        : `${hintsRemaining}/${hintLimit}`,
                },
            ]"
            :primary-label="
                isFullMode ? 'Kembali ke Pusat Game' : 'Kembali ke Beranda'
            "
            :primary-href="isFullMode ? gameIndex() : beranda()"
            @play-again="handleReset(true)"
        />

        <header class="sehati-card space-y-2 p-5 sm:p-6">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center gap-2.5">
                    <CartoonIcon name="puzzle" size-class="size-6" />
                    <div>
                        <p class="text-xs font-semibold text-primary">
                            {{
                                isFullMode
                                    ? 'Pencegahan Kanker Serviks pada Remaja'
                                    : `Kuis Modul ${moduleNumber}`
                            }}
                        </p>
                        <h1 class="text-xl font-bold text-foreground">
                            {{
                                isFullMode
                                    ? 'Crossword Puzzle (20 Soal)'
                                    : 'Teka-Teki Silang (TTS)'
                            }}
                        </h1>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <span
                        v-if="isFullMode && started && !isCompleted"
                        :class="[
                            'inline-flex items-center gap-1.5 rounded-full border px-3 py-1 text-xs font-bold',
                            secondsLeft <= 60
                                ? 'border-warning-border bg-warning-bg text-warning-text'
                                : 'border-info-border bg-info-bg text-info-text',
                        ]"
                        data-test="tts-full-timer"
                    >
                        <Clock class="size-3.5" aria-hidden="true" />
                        <span>{{ formattedTimer }}</span>
                    </span>
                    <span
                        v-if="isCompleted"
                        class="inline-flex items-center gap-1.5 rounded-full border border-status-done-border bg-status-done-bg px-3 py-1 text-xs font-semibold text-status-done-text"
                        data-test="tts-completed-badge"
                    >
                        <CartoonIcon name="check" size-class="size-4" />
                        <span>{{
                            isFullMode ? '20/20 Kata Selesai' : 'Kuis Selesai'
                        }}</span>
                    </span>
                </div>
            </div>
            <p class="text-sm leading-relaxed text-text-secondary">
                <template v-if="isFullMode">
                    Isilah seluruh <strong>20 kata</strong> (mendatar dan
                    menurun) secara mandiri. Tiap jawaban benar bernilai
                    <strong>1 poin</strong> (waktu pencocokan 10 menit).
                </template>
                <template v-else>
                    Selesaikan minimal
                    <strong>{{ passingPercent }}% kata benar</strong> agar Modul
                    {{ moduleNumber }} dinyatakan selesai.
                </template>
            </p>
            <Link
                :href="isFullMode ? gameIndex() : ttsIndex()"
                class="inline-flex text-xs font-semibold text-primary transition hover:opacity-80"
            >
                {{
                    isFullMode
                        ? '← Kembali ke Pusat Game'
                        : '← Semua kuis TTS modul'
                }}
            </Link>
        </header>

        <template v-if="crossword && autosave">
            <!-- Layar pembuka (F-15) -->
            <section
                v-if="!started && !isCompleted"
                class="sehati-card space-y-4 p-5 sm:p-6"
                data-test="tts-intro-screen"
            >
                <div
                    class="space-y-2 text-sm leading-relaxed text-text-secondary"
                >
                    <h2 class="text-base font-semibold text-foreground">
                        Petunjuk Pengerjaan
                    </h2>
                    <ul class="list-disc space-y-1.5 pl-5">
                        <li>
                            Kerjakan secara mandiri. Isilah kotak teka-teki
                            silang (mendatar dan menurun) sesuai petunjuk di
                            bawah ini.
                        </li>
                        <li>
                            Jangan khawatir salah, ayo coba! Setiap jawaban
                            ditulis <strong>satu kata tanpa spasi</strong>.
                        </li>
                        <li>
                            Mengetuk kotak persimpangan yang sama atau menekan
                            Enter/Spasi akan mengalihkan arah mendatar atau
                            menurun.
                        </li>
                        <li>
                            Gunakan tombol <strong>Periksa</strong> kapan saja
                            untuk mengecek isian, atau
                            <strong>Hint</strong> (maksimal
                            {{ hintLimit }} huruf per percobaan).
                        </li>
                        <li v-if="!isFullMode">
                            Capai minimal
                            <strong>{{ passingPercent }}% kata benar</strong>
                            tanpa memakai
                            <strong>Tampilkan Jawaban</strong> agar modul ini
                            dinyatakan selesai.
                        </li>
                    </ul>
                </div>

                <div class="pt-1">
                    <button
                        type="button"
                        class="sehati-btn-primary inline-flex min-h-[44px] items-center justify-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold"
                        data-test="tts-start-btn"
                        @click="
                            startOrResumeGame();
                            startTimerIfFullMode();
                        "
                    >
                        <Play class="size-4" aria-hidden="true" />
                        <span>
                            {{
                                boardData.status === 'berjalan'
                                    ? 'Lanjutkan'
                                    : 'Mulai'
                            }}
                        </span>
                    </button>
                </div>
            </section>

            <!-- Area permainan TTS nyata -->
            <section v-else class="space-y-4" data-test="tts-game-area">
                <p
                    class="sr-only"
                    aria-live="polite"
                    data-test="tts-live-region"
                >
                    {{ liveAnnouncement }}
                </p>

                <!-- Kartu ucapan selamat & fakta edukatif saat selesai (F-13) -->
                <section
                    v-if="showCompletionCard"
                    ref="completionCardRef"
                    tabindex="-1"
                    aria-labelledby="tts-completion-heading"
                    class="sehati-card space-y-4 border-status-done-border bg-status-done-bg/90 p-5 focus:outline-none sm:p-6"
                    data-test="tts-completion-card"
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
                                id="tts-completion-heading"
                                class="text-lg font-bold text-status-done-text"
                            >
                                {{
                                    isFullMode
                                        ? 'Hebat! Crossword Puzzle 20 Soal Selesai'
                                        : `Hebat! Kuis TTS Modul ${moduleNumber} Selesai`
                                }}
                            </h2>
                            <p class="text-sm leading-relaxed text-foreground">
                                Kamu mengisi
                                <strong>
                                    {{ boardData.words.length }} dari
                                    {{ boardData.words.length }} kata
                                </strong>
                                dengan tepat ({{ boardData.words.length }}
                                poin).
                                <template v-if="!isFullMode">
                                    Modul {{ moduleNumber }} dinyatakan selesai
                                    dan modul berikutnya terbuka.
                                </template>
                            </p>
                        </div>
                    </div>

                    <div v-if="facts.length > 0" class="space-y-2.5">
                        <h3
                            class="flex items-center gap-1.5 text-sm font-bold text-foreground"
                        >
                            <CartoonIcon name="sparkles" size-class="size-4" />
                            <span>Kartu Penjelasan Singkat</span>
                        </h3>
                        <ul class="space-y-2">
                            <li
                                v-for="fact in facts"
                                :key="fact.id"
                                class="rounded-xl border border-status-done-border bg-card p-3 text-sm leading-relaxed text-text-secondary"
                                data-test="tts-fact-item"
                            >
                                <span class="font-semibold text-foreground">
                                    {{ fact.urutan }}.
                                </span>
                                {{ fact.teks }}
                            </li>
                        </ul>
                    </div>

                    <div class="flex flex-wrap gap-2.5 pt-1">
                        <Link
                            :href="isFullMode ? gameIndex() : beranda()"
                            class="sehati-btn-primary inline-flex min-h-[44px] items-center justify-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold"
                            data-test="tts-next-module-link"
                        >
                            <span>{{
                                isFullMode
                                    ? 'Kembali ke Pusat Game'
                                    : 'Kembali ke Beranda'
                            }}</span>
                            <ArrowRight class="size-4" aria-hidden="true" />
                        </Link>
                        <button
                            type="button"
                            class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-xl border border-border bg-card px-4 py-2.5 text-sm font-semibold text-foreground transition hover:bg-secondary"
                            data-test="tts-play-again-btn"
                            @click="handleReset(true)"
                        >
                            <RotateCcw class="size-4" aria-hidden="true" />
                            <span>Main lagi</span>
                        </button>
                    </div>
                </section>

                <!-- Peringatan saat jawaban ditampilkan (F-12) -->
                <div
                    v-if="crossword.revealed.value"
                    role="status"
                    class="flex items-start gap-2.5 rounded-xl border border-warning-border bg-warning-bg p-3.5 text-sm text-warning-text"
                    data-test="tts-revealed-banner"
                >
                    <AlertCircle
                        class="mt-0.5 size-4 shrink-0"
                        aria-hidden="true"
                    />
                    <p>
                        Jawaban seluruh kata sedang ditampilkan. TTS baru
                        dihitung selesai setelah kamu menekan
                        <strong>Ulangi</strong> dan mengisinya sendiri.
                    </p>
                </div>

                <!-- Umpan balik aksi Periksa / Hint / Error -->
                <div
                    v-if="actionError"
                    role="alert"
                    class="flex items-start gap-2 rounded-xl border border-danger-border bg-danger-bg p-3 text-sm text-danger-text"
                    data-test="tts-action-error"
                >
                    <AlertCircle
                        class="mt-0.5 size-4 shrink-0"
                        aria-hidden="true"
                    />
                    <span>{{ actionError }}</span>
                </div>

                <div
                    v-else-if="feedbackMessage"
                    role="status"
                    class="rounded-xl border border-info-border bg-info-bg p-3 text-sm font-medium text-info-text"
                    data-test="tts-feedback-banner"
                >
                    {{ feedbackMessage }}
                </div>

                <ClueBar
                    :active-word="crossword.activeWord.value"
                    @prev="handleMoveWord(-1)"
                    @next="handleMoveWord(1)"
                />

                <Board
                    ref="boardRef"
                    :grid="boardData.grid"
                    :entries="crossword.entries"
                    :selected-cell="crossword.selectedCell.value"
                    :active-word-cell-set="crossword.activeWordCellSet.value"
                    :check-marks="crossword.checkMarks"
                    :hint-cells="crossword.hintCells"
                    :revealed="crossword.revealed.value"
                    :words-by-cell="crossword.lookup.wordsByCell"
                    :is-at-first-word="isAtFirstWord"
                    :is-at-last-word="isAtLastWord"
                    @select-cell="handleSelectCell"
                    @type-letter="handleTypeLetter"
                    @backspace="handleBackspace"
                    @arrow="handleArrow"
                    @toggle-direction="handleToggleDirection"
                    @move-word="handleMoveWord"
                />

                <Toolbar
                    :save-status="autosave.saveStatus.value"
                    :save-error-message="autosave.errorMessage.value"
                    :can-run-server-actions="autosave.canRunServerActions.value"
                    :hints-remaining="hintsRemaining"
                    :hint-limit="hintLimit"
                    :revealed="crossword.revealed.value"
                    :completed="isCompleted"
                    :has-selected-cell="crossword.selectedCell.value !== null"
                    :action-busy="actionBusy"
                    @check="handleCheck"
                    @hint="handleHint"
                    @reveal="handleReveal"
                    @reset="handleReset(false)"
                    @retry-save="autosave.retryNow"
                />

                <ClueList
                    :words="boardData.words"
                    :active-word-id="crossword.activeWord.value?.id ?? null"
                    @select-word="handleSelectWord"
                />
            </section>
        </template>

        <section
            v-if="!isFullMode"
            aria-labelledby="extra-modes-heading"
            class="sehati-card flex flex-wrap items-center justify-between gap-3 p-4 sm:p-5"
        >
            <div class="space-y-0.5">
                <h2
                    id="extra-modes-heading"
                    class="text-sm font-bold text-foreground"
                >
                    Ingin Tantangan TTS Lengkap 20 Soal atau Mini-Game Lain?
                </h2>
                <p class="text-xs text-text-muted">
                    Buka Pusat Game Edukasi untuk memainkan Crossword Puzzle 20
                    soal, Mitos vs Fakta, Cocokkan Kartu, dan Perisai Sehat.
                </p>
            </div>
            <Link
                :href="gameIndex()"
                class="inline-flex min-h-[44px] items-center gap-1.5 rounded-xl border-2 border-cartoon-outline bg-secondary px-4 py-2 text-xs font-bold text-foreground shadow-[0_3px_0_var(--color-card-lip)] transition hover:bg-muted"
            >
                <span>Buka Pusat Game</span>
                <ArrowRight class="size-4" aria-hidden="true" />
            </Link>
        </section>
    </div>
</template>
