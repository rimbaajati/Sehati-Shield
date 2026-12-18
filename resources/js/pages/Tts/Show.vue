<script setup lang="ts">
import { Head, Link, http } from '@inertiajs/vue3';
import {
    AlertCircle,
    ArrowLeft,
    ArrowRight,
    Clock,
    Play,
    RotateCcw,
    Volume2,
    VolumeX,
} from '@lucide/vue';
import { computed, nextTick, onUnmounted, ref, watch } from 'vue';
import Board from '@/components/Board.vue';
import CartoonIcon from '@/components/CartoonIcon.vue';
import ClueBar from '@/components/ClueBar.vue';
import ClueList from '@/components/ClueList.vue';
import GameVictoryDialog from '@/components/game/GameVictoryDialog.vue';
import ProgressBar from '@/components/ProgressBar.vue';
import Toolbar from '@/components/Toolbar.vue';
import {
    type ArrowDirectionKey,
    toCellKey,
    useCrossword,
} from '@/composables/useCrossword';
import {
    type CrosswordAutosaveResponse,
    useCrosswordAutosave,
} from '@/composables/useCrosswordAutosave';
import { parseHttpJson } from '@/lib/utils';
import { beranda } from '@/routes';
import { show as belajarShow } from '@/routes/belajar';
import { index as gameIndex } from '@/routes/game';
import { index as ttsIndex } from '@/routes/tts';
import type {
    CrosswordBoardData,
    CrosswordEntriesMap,
    CrosswordFactItem,
    CrosswordWordSpec,
} from '@/types/crossword';

const props = withDefaults(
    defineProps<{
        moduleNumber: number;
        totalModules?: number;
        passingPercent: number;
        board: CrosswordBoardData;
        isFullPuzzle?: boolean;
    }>(),
    {
        totalModules: 6,
        isFullPuzzle: false,
    },
);

const isFullMode = computed(
    () => props.isFullPuzzle || props.moduleNumber === 0,
);
const hasNextModule = computed(
    () =>
        !isFullMode.value &&
        props.moduleNumber > 0 &&
        props.moduleNumber < props.totalModules,
);
const primaryCompletionLabel = computed(() => {
    if (isFullMode.value) {
        return 'Kembali ke Pusat Game';
    }
    if (hasNextModule.value) {
        return 'Lanjut ke Modul Selanjutnya';
    }
    return 'Kembali ke Beranda';
});
const primaryCompletionHref = computed(() => {
    if (isFullMode.value) {
        return gameIndex();
    }
    if (hasNextModule.value) {
        return belajarShow(props.moduleNumber + 1);
    }
    return beranda();
});
const basePath = computed(() =>
    isFullMode.value ? '/game/crossword' : `/tts/${props.moduleNumber}`,
);
const fillUrl = computed(() => `${basePath.value}/isi`);
const checkUrl = computed(() => `${basePath.value}/periksa`);
const hintUrl = computed(() => `${basePath.value}/hint`);
const revealUrl = computed(() => `${basePath.value}/ungkap`);
const resetUrl = computed(() => `${basePath.value}/ulangi`);

const TEN_MINUTES_SECONDS = 600;
const secondsLeft = ref<number>(TEN_MINUTES_SECONDS);
const soundEnabled = ref(true);
let audioContext: AudioContext | null = null;

const playTone = (
    frequency: number,
    duration = 0.08,
    type: OscillatorType = 'sine',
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

const playWordFilled = () => {
    playTone(587, 0.07, 'triangle');
    window.setTimeout(() => playTone(880, 0.1, 'triangle'), 70);
};

const playSuccess = () => {
    playTone(523, 0.1);
    window.setTimeout(() => playTone(659, 0.12), 90);
    window.setTimeout(() => playTone(784, 0.18), 190);
};

const toggleSound = () => {
    soundEnabled.value = !soundEnabled.value;
    if (soundEnabled.value) playTone(659, 0.1);
};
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

type CrosswordEvaluation = {
    passed: boolean;
    correctWords: number;
    totalWords: number;
    percent: number;
    passingPercent: number;
};

const lastEvaluation = ref<CrosswordEvaluation | null>(null);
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

const dialogPassed = computed(() => lastEvaluation.value?.passed ?? true);
const dialogBadgeLabel = computed(() =>
    dialogPassed.value ? 'STAGE CLEAR!' : 'BELUM LOLOS',
);
const dialogTitle = computed(() => {
    if (!dialogPassed.value) {
        return 'Skor Belum Memenuhi Target';
    }

    return isFullMode.value
        ? 'Crossword 20 Soal Selesai!'
        : `Kuis TTS Modul ${props.moduleNumber} Selesai!`;
});
const dialogSubtitle = computed(() => {
    const evalData = lastEvaluation.value;

    if (!dialogPassed.value) {
        const percent = evalData?.percent ?? 0;
        const target = evalData?.passingPercent ?? props.passingPercent;
        return `Skor kata kamu ${percent}% (minimal ${target}%). Perbaiki kotak yang bertanda salah atau ulangi papan untuk membuka modul berikutnya.`;
    }

    if (isFullMode.value) {
        return 'Seluruh 20 kata teka-teki silang resmi berhasil kamu lengkapi.';
    }

    const percentText = evalData ? ` dengan skor ${evalData.percent}%` : '';

    return hasNextModule.value
        ? `Modul ${props.moduleNumber} selesai${percentText} dan Modul ${props.moduleNumber + 1} kini terbuka.`
        : `Modul ${props.moduleNumber} selesai${percentText}. Seluruh modul belajar telah kamu tuntaskan!`;
});
const dialogStars = computed(() => {
    const evalData = lastEvaluation.value;

    if (evalData && !evalData.passed) {
        return evalData.percent >= 50 ? 1 : 0;
    }

    if (evalData && evalData.percent < 100) {
        return hintsRemaining.value > 0 ? 2 : 1;
    }

    return hintsRemaining.value === hintLimit.value
        ? 3
        : hintsRemaining.value > 0
          ? 2
          : 1;
});
const dialogMetrics = computed(() => {
    const evalData = lastEvaluation.value;
    const totalWords = evalData?.totalWords ?? boardData?.words.length ?? 0;
    const correctWords = evalData?.correctWords ?? totalWords;
    const percent = evalData?.percent ?? 100;

    return [
        {
            label: 'Kata Benar',
            value: `${correctWords}/${totalWords}`,
        },
        {
            label: 'Skor',
            value: `${percent}%`,
        },
        {
            label: isFullMode.value
                ? 'Sisa Waktu'
                : dialogPassed.value
                  ? 'Sisa Hint'
                  : 'Target Lulus',
            value: isFullMode.value
                ? formattedTimer.value
                : dialogPassed.value
                  ? `${hintsRemaining.value}/${hintLimit.value}`
                  : `${evalData?.passingPercent ?? props.passingPercent}%`,
        },
    ];
});

const handleCompletionPayload = (payload: CrosswordAutosaveResponse) => {
    if (typeof payload.completed === 'boolean') {
        isCompleted.value = payload.completed;
    }

    if (typeof payload.hintsRemaining === 'number') {
        hintsRemaining.value = payload.hintsRemaining;
    }

    const passed = payload.passed ?? Boolean(payload.selesai);
    const allFilled = payload.allFilled ?? Boolean(payload.selesai);

    if (!allFilled) {
        return;
    }

    const totalWords = payload.totalWords ?? boardData?.words.length ?? 0;
    const correctWords = payload.correctWords ?? (passed ? totalWords : 0);
    const percent =
        payload.percent ??
        (totalWords > 0 ? Math.round((correctWords / totalWords) * 100) : 0);
    const passingPercent = payload.passingPercent ?? props.passingPercent;

    lastEvaluation.value = {
        passed,
        correctWords,
        totalWords,
        percent,
        passingPercent,
    };

    if (
        (payload.correctCells && payload.correctCells.length > 0) ||
        (payload.incorrectCells && payload.incorrectCells.length > 0)
    ) {
        crossword?.applyCheckResult(
            payload.correctCells ?? [],
            payload.incorrectCells ?? [],
        );
    }

    if (passed) {
        boardSolvedNow.value = true;
        playSuccess();
        isReplaying.value = false;
        victoryDialogOpen.value = true;
        if (payload.facts && payload.facts.length > 0) {
            facts.value = payload.facts;
        }
        liveAnnouncement.value = isFullMode.value
            ? 'Selamat! Crossword 20 soal selesai.'
            : hasNextModule.value
              ? `Selamat! Kuis TTS Modul ${props.moduleNumber} selesai dengan skor ${percent}%. Modul berikutnya kini terbuka.`
              : `Selamat! Kuis TTS Modul ${props.moduleNumber} selesai dengan skor ${percent}%.`;
        void focusCompletionCard();
    } else {
        boardSolvedNow.value = false;
        playTone(330, 0.14);
        victoryDialogOpen.value = true;
        feedbackMessage.value = `Semua kotak terisi: ${correctWords} dari ${totalWords} kata benar (${percent}%). Target minimal ${passingPercent}% untuk lolos ke modul selanjutnya.`;
        liveAnnouncement.value = feedbackMessage.value;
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

const isWordCompletelyFilled = (word: CrosswordWordSpec): boolean => {
    if (!crossword) {
        return false;
    }

    for (let i = 0; i < word.length; i++) {
        const row = word.direction === 'menurun' ? word.row + i : word.row;
        const col = word.direction === 'mendatar' ? word.col + i : word.col;
        if (!crossword.entries[toCellKey(row, col)]) {
            return false;
        }
    }

    return word.length > 0;
};

const filledWordsCount = computed(() => {
    if (!boardData || !crossword) {
        return 0;
    }

    return boardData.words.filter((word) => isWordCompletelyFilled(word))
        .length;
});

const totalCellsCount = computed(() => boardData?.grid.cells.length ?? 0);

const filledCellsCount = computed(() => {
    if (!boardData || !crossword) {
        return 0;
    }

    let count = 0;
    for (const cell of boardData.grid.cells) {
        if (crossword.entries[cell.key]) {
            count += 1;
        }
    }

    return count;
});

const boardProgressPercent = computed(() => {
    if (totalCellsCount.value === 0) {
        return 0;
    }

    return Math.round((filledCellsCount.value / totalCellsCount.value) * 100);
});

const activeWordLetters = computed<string[]>(() => {
    const word = crossword?.activeWord.value;
    if (!word || !crossword) {
        return [];
    }

    const letters: string[] = [];
    for (let i = 0; i < word.length; i++) {
        const row = word.direction === 'menurun' ? word.row + i : word.row;
        const col = word.direction === 'mendatar' ? word.col + i : word.col;
        letters.push(crossword.entries[toCellKey(row, col)] ?? '');
    }

    return letters;
});

const activeWordPlaceholders = computed<string[]>(() => {
    const word = crossword?.activeWord.value;
    const starterClues = boardData?.starterClues;
    if (!word || !starterClues) {
        return [];
    }

    const placeholders: string[] = [];
    for (let i = 0; i < word.length; i++) {
        const row = word.direction === 'menurun' ? word.row + i : word.row;
        const col = word.direction === 'mendatar' ? word.col + i : word.col;
        placeholders.push(starterClues[toCellKey(row, col)] ?? '');
    }

    return placeholders;
});

const canToggleActiveDirection = computed(() => {
    const cellKey = crossword?.selectedCell.value;
    if (!cellKey || !crossword) {
        return false;
    }

    const membership = crossword.lookup.wordsByCell[cellKey];
    return Boolean(membership?.mendatar && membership?.menurun);
});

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

    const activeBefore = crossword.activeWord.value;
    const wasFilled = activeBefore
        ? isWordCompletelyFilled(activeBefore)
        : false;

    const change = crossword.typeLetter(letter);
    if (change) {
        const nowFilled = activeBefore
            ? isWordCompletelyFilled(activeBefore)
            : false;
        if (!wasFilled && nowFilled) {
            playWordFilled();
        } else {
            playTone(440, 0.045, 'triangle');
        }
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

    return parseHttpJson<T>(response);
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

        const data = await postTtsAction<
            CrosswordAutosaveResponse & {
                correctCells?: string[];
                incorrectCells?: string[];
                correctWords?: number;
                totalWords?: number;
            }
        >(checkUrl.value);

        const correctCells = data.correctCells ?? [];
        playTone((data.incorrectCells ?? []).length > 0 ? 220 : 660, 0.12);
        const incorrectCells = data.incorrectCells ?? [];
        const correctWords = data.correctWords ?? 0;
        const totalWords = data.totalWords ?? boardData?.words.length ?? 0;
        crossword.applyCheckResult(correctCells, incorrectCells);

        if (data.allFilled || data.passed) {
            handleCompletionPayload(data);
        }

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

        const data = await postTtsAction<
            CrosswordAutosaveResponse & {
                cell?: string;
                letter?: string;
                hintLimit?: number;
            }
        >(hintUrl.value, { cell: targetCell });

        if (data.cell && data.letter) {
            playTone(720, 0.1, 'triangle');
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
        lastEvaluation.value = null;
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

    <!-- Latar belakang ilustrasi crossword dengan overlay lembut senada tema -->
    <div class="pointer-events-none fixed inset-0 z-0" aria-hidden="true">
        <div class="absolute inset-0 bg-background" />
        <div
            class="absolute inset-0 bg-cover bg-center"
            style="background-image: url('/storage/images/crossword.jpeg')"
        />
        <div class="absolute inset-0 bg-background/80 backdrop-blur-[1px]" />
    </div>

    <div class="relative z-10 space-y-5">
        <GameVictoryDialog
            v-if="boardData"
            v-model:open="victoryDialogOpen"
            :passed="dialogPassed"
            :badge-label="dialogBadgeLabel"
            :title="dialogTitle"
            :subtitle="dialogSubtitle"
            :stars="dialogStars"
            :metrics="dialogMetrics"
            :primary-label="primaryCompletionLabel"
            :primary-href="primaryCompletionHref"
            :play-again-label="dialogPassed ? 'Main Lagi' : 'Ulangi Papan'"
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
                    <button
                        type="button"
                        class="inline-flex min-h-[40px] items-center gap-1.5 rounded-full border-2 border-cartoon-outline bg-card px-3 text-xs font-bold text-foreground shadow-[0_2px_0_var(--color-card-lip)] transition hover:-translate-y-0.5"
                        :aria-label="
                            soundEnabled
                                ? 'Matikan suara game'
                                : 'Nyalakan suara game'
                        "
                        :title="
                            soundEnabled
                                ? 'Matikan suara game'
                                : 'Nyalakan suara game'
                        "
                        data-test="tts-sound-toggle"
                        @click="toggleSound"
                    >
                        <Volume2
                            v-if="soundEnabled"
                            class="size-4"
                            aria-hidden="true"
                        />
                        <VolumeX v-else class="size-4" aria-hidden="true" />
                        <span class="hidden sm:inline">{{
                            soundEnabled ? 'Suara' : 'Senyap'
                        }}</span>
                    </button>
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
                class="sehati-card space-y-5 p-5 sm:p-6"
                data-test="tts-intro-screen"
            >
                <div class="grid gap-2.5 sm:grid-cols-3">
                    <div
                        class="rounded-2xl border-2 border-cartoon-outline bg-status-active-bg p-3 text-center shadow-[0_3px_0_var(--color-card-lip)]"
                    >
                        <span
                            class="block text-[10px] font-bold tracking-wide text-status-active-text uppercase"
                        >
                            Tantangan
                        </span>
                        <strong class="font-display text-lg text-foreground">
                            {{ boardData.words.length }} Kata
                        </strong>
                    </div>
                    <div
                        class="rounded-2xl border-2 border-cartoon-outline bg-warning-bg p-3 text-center shadow-[0_3px_0_var(--color-card-lip)]"
                    >
                        <span
                            class="block text-[10px] font-bold tracking-wide text-warning-text uppercase"
                        >
                            Bantuan Hint
                        </span>
                        <strong class="font-display text-lg text-warning-text">
                            {{ hintLimit }} Huruf
                        </strong>
                    </div>
                    <div
                        class="rounded-2xl border-2 border-cartoon-outline bg-info-bg p-3 text-center shadow-[0_3px_0_var(--color-card-lip)]"
                    >
                        <span
                            class="block text-[10px] font-bold tracking-wide text-info-text uppercase"
                        >
                            {{ isFullMode ? 'Batas Waktu' : 'Target Selesai' }}
                        </span>
                        <strong class="font-display text-lg text-info-text">
                            {{ isFullMode ? '10 Menit' : `${passingPercent}%` }}
                        </strong>
                    </div>
                </div>

                <div
                    class="space-y-2 text-sm leading-relaxed text-text-secondary"
                >
                    <h2
                        class="flex items-center gap-2 text-base font-bold text-foreground"
                    >
                        <CartoonIcon name="sparkles" size-class="size-5" />
                        <span>Cara Bermain</span>
                    </h2>
                    <ul class="list-disc space-y-1.5 pl-5">
                        <li>
                            Isilah kotak teka-teki silang (mendatar &amp;
                            menurun) sesuai petunjuk yang tersedia, tulis
                            <strong>satu kata tanpa spasi</strong>.
                        </li>
                        <li>
                            Ketik huruf langsung lewat keyboard atau papan ketik
                            ponsel pada kotak yang dipilih.
                        </li>
                        <li>
                            Mengetuk kotak persimpangan yang sama atau menekan
                            Enter/Spasi akan memutar arah mendatar atau menurun.
                        </li>
                        <li>
                            Gunakan <strong>Periksa</strong> kapan saja untuk
                            mengecek kotak benar, atau
                            <strong>Hint</strong> (maksimal
                            {{ hintLimit }} huruf per percobaan).
                        </li>
                        <li v-if="!isFullMode">
                            Capai minimal
                            <strong>{{ passingPercent }}% kata benar</strong>
                            tanpa memakai <strong>Tampilkan Jawaban</strong>
                            untuk membuka modul berikutnya.
                        </li>
                    </ul>
                </div>

                <div class="pt-1">
                    <button
                        type="button"
                        class="sehati-btn-primary inline-flex min-h-[48px] items-center justify-center gap-2 rounded-2xl px-6 py-3 text-sm font-bold"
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
                                    ? 'Lanjutkan Permainan'
                                    : 'Mulai Bermain!'
                            }}
                        </span>
                    </button>
                </div>
            </section>

            <!-- Area permainan TTS nyata -->
            <section
                v-else
                class="tts-game-area space-y-4 rounded-[var(--radius-card)] border-2 border-cartoon-outline bg-info-bg/35 p-3 shadow-[var(--shadow-card)] sm:p-5"
                data-test="tts-game-area"
            >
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
                                    {{
                                        hasNextModule
                                            ? `Modul ${moduleNumber} dinyatakan selesai dan Modul ${moduleNumber + 1} terbuka.`
                                            : `Modul ${moduleNumber} dinyatakan selesai. Seluruh modul belajar telah kamu selesaikan!`
                                    }}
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
                            :href="primaryCompletionHref"
                            class="sehati-btn-primary inline-flex min-h-[44px] items-center justify-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold"
                            data-test="tts-next-module-link"
                        >
                            <span>{{ primaryCompletionLabel }}</span>
                            <ArrowRight class="size-4" aria-hidden="true" />
                        </Link>
                        <Link
                            v-if="hasNextModule"
                            :href="beranda()"
                            class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-xl border border-border bg-card px-4 py-2.5 text-sm font-semibold text-foreground transition hover:bg-secondary"
                            data-test="tts-back-beranda-link"
                        >
                            <span>Kembali ke Beranda</span>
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

                <div
                    class="tts-game-hud space-y-2.5 rounded-2xl border-2 border-cartoon-outline bg-card p-3 shadow-[0_4px_0_var(--color-card-lip)] sm:p-4"
                    data-test="tts-game-hud"
                >
                    <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">
                        <div
                            class="rounded-xl border-2 border-cartoon-outline bg-status-done-bg p-2.5 text-center"
                        >
                            <span
                                class="block text-[10px] font-bold tracking-wide text-status-done-text uppercase"
                            >
                                Kata Terisi
                            </span>
                            <strong
                                class="font-display text-lg text-status-done-text"
                            >
                                {{ filledWordsCount }}/{{
                                    boardData.words.length
                                }}
                            </strong>
                        </div>
                        <div
                            class="rounded-xl border-2 border-cartoon-outline bg-status-active-bg p-2.5 text-center"
                        >
                            <span
                                class="block text-[10px] font-bold tracking-wide text-status-active-text uppercase"
                            >
                                Kotak Huruf
                            </span>
                            <strong
                                class="font-display text-lg text-status-active-text"
                            >
                                {{ filledCellsCount }}/{{ totalCellsCount }}
                            </strong>
                        </div>
                        <div
                            class="rounded-xl border-2 border-cartoon-outline bg-warning-bg p-2.5 text-center"
                        >
                            <span
                                class="block text-[10px] font-bold tracking-wide text-warning-text uppercase"
                            >
                                Sisa Hint
                            </span>
                            <strong
                                class="font-display text-lg text-warning-text"
                            >
                                {{ hintsRemaining }}/{{ hintLimit }}
                            </strong>
                        </div>
                        <div
                            class="rounded-xl border-2 border-cartoon-outline bg-info-bg p-2.5 text-center"
                        >
                            <span
                                class="block text-[10px] font-bold tracking-wide text-info-text uppercase"
                            >
                                {{ isFullMode ? 'Sisa Waktu' : 'Target Lulus' }}
                            </span>
                            <strong class="font-display text-lg text-info-text">
                                {{
                                    isFullMode
                                        ? formattedTimer
                                        : `${passingPercent}%`
                                }}
                            </strong>
                        </div>
                    </div>

                    <ProgressBar
                        :value="boardProgressPercent"
                        label="Progres Isian Papan"
                    />
                </div>

                <div class="grid gap-4 lg:grid-cols-12 lg:items-start">
                    <div class="min-w-0 space-y-3 lg:col-span-7">
                        <ClueBar
                            :active-word="crossword.activeWord.value"
                            :word-letters="activeWordLetters"
                            :word-placeholders="activeWordPlaceholders"
                            :can-toggle-direction="canToggleActiveDirection"
                            @prev="handleMoveWord(-1)"
                            @next="handleMoveWord(1)"
                            @toggle-direction="handleToggleDirection"
                        />

                        <Board
                            ref="boardRef"
                            :grid="boardData.grid"
                            :entries="crossword.entries"
                            :starter-clues="boardData.starterClues ?? {}"
                            :selected-cell="crossword.selectedCell.value"
                            :active-word-cell-set="
                                crossword.activeWordCellSet.value
                            "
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
                            :can-run-server-actions="
                                autosave.canRunServerActions.value
                            "
                            :hints-remaining="hintsRemaining"
                            :hint-limit="hintLimit"
                            :revealed="crossword.revealed.value"
                            :completed="isCompleted"
                            :has-selected-cell="
                                crossword.selectedCell.value !== null
                            "
                            :action-busy="actionBusy"
                            @check="handleCheck"
                            @hint="handleHint"
                            @reveal="handleReveal"
                            @reset="handleReset(false)"
                            @retry-save="autosave.retryNow"
                        />
                    </div>

                    <div class="min-w-0 lg:col-span-5">
                        <ClueList
                            :words="boardData.words"
                            :active-word-id="
                                crossword.activeWord.value?.id ?? null
                            "
                            :entries="crossword.entries"
                            :stack-on-desktop="true"
                            @select-word="handleSelectWord"
                        />
                    </div>
                </div>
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
