<script setup lang="ts">
import { Head, Link, http } from '@inertiajs/vue3';
import {
    AlertCircle,
    ArrowLeft,
    ArrowRight,
    Clock,
    Lightbulb,
    Play,
    Puzzle,
    RotateCcw,
    Sparkles,
    Star,
    Trophy,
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
    Dialog,
    DialogContent,
    DialogDescription,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import {
    type ArrowDirectionKey,
    toCellKey,
    useCrossword,
} from '@/composables/useCrossword';
import {
    type CrosswordAutosaveResponse,
    useCrosswordAutosave,
} from '@/composables/useCrosswordAutosave';
import { useCrosswordCountdown } from '@/composables/useCrosswordCountdown';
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
        durationSeconds?: number;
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

const timerTotalSeconds = computed(
    () =>
        props.board.durationSeconds ??
        props.durationSeconds ??
        (isFullMode.value ? 600 : 180),
);
const formattedDurationLabel = computed(() => {
    const secs = timerTotalSeconds.value;
    const mins = Math.floor(secs / 60);
    const rem = secs % 60;
    return `${mins} menit ${String(rem).padStart(2, '0')} detik`;
});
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

onUnmounted(() => {
    if (wordNoticeTimer !== null) {
        clearTimeout(wordNoticeTimer);
    }
});

const boardData = props.board;

const started = ref<boolean>(props.board.completed);
const startModalOpen = ref<boolean>(!props.board.completed);
const isCompleted = ref<boolean>(props.board.completed);
const boardSolvedNow = ref<boolean>(props.board.completed);
const victoryDialogOpen = ref<boolean>(false);
const isReplaying = ref<boolean>(false);
const isTimerActive = computed(
    () => started.value && (!isCompleted.value || isReplaying.value),
);

type CrosswordEvaluation = {
    passed: boolean;
    timedOut?: boolean;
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
const wordCompletedNotice = ref<string | null>(null);
let wordNoticeTimer: ReturnType<typeof setTimeout> | null = null;

const triggerWordNotice = (word: CrosswordWordSpec) => {
    if (wordNoticeTimer !== null) {
        clearTimeout(wordNoticeTimer);
    }
    const dirLabel = word.direction === 'mendatar' ? 'Mendatar' : 'Menurun';
    wordCompletedNotice.value = `Mantap! Kata ${word.number} ${dirLabel} sudah penuh.`;
    wordNoticeTimer = setTimeout(() => {
        wordCompletedNotice.value = null;
        wordNoticeTimer = null;
    }, 2400);
};

const previewGrid: (string | null)[][] = [
    ['H', 'P', 'V', null],
    ['I', null, 'A', 'S'],
    ['D', 'U', 'K', 'E'],
    ['U', null, 'S', 'H'],
];

const introSteps = computed(() => {
    const steps = [
        'Isi kotak mendatar dan menurun tanpa spasi sesuai petunjuk.',
        'Ketuk kotak untuk mengetik huruf; ketuk dua kali di persimpangan untuk memutar arah.',
        `Gunakan Periksa kapan saja atau Hint (maks. ${hintLimit.value} huruf) bila buntu.`,
    ];

    if (!isFullMode.value) {
        steps.push(
            `Selesaikan dalam ${formattedDurationLabel.value.toLowerCase()} dengan minimal ${passingPercentLabel.value} kata benar (tanpa Tampilkan Jawaban) untuk lanjut ke modul berikutnya.`,
        );
    } else {
        steps.push(
            `Isi seluruh 20 kata resmi dalam batas waktu ${formattedDurationLabel.value.toLowerCase()} untuk meraih bintang maksimal.`,
        );
    }

    return steps;
});

const passingPercentLabel = computed(() => `${props.passingPercent}%`);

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
const dialogBadgeLabel = computed(() => {
    if (lastEvaluation.value?.timedOut) {
        return dialogPassed.value ? 'WAKTU HABIS • LOLOS' : 'WAKTU HABIS';
    }
    return dialogPassed.value ? 'STAGE CLEAR!' : 'BELUM LOLOS';
});
const dialogTitle = computed(() => {
    if (lastEvaluation.value?.timedOut) {
        return dialogPassed.value
            ? 'Waktu Habis, Kamu Lolos!'
            : 'Waktu Habis! Skor Belum Cukup';
    }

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
        if (evalData?.timedOut) {
            return `Batas waktu ${formattedDurationLabel.value.toLowerCase()} sudah berakhir. Skor kata kamu ${percent}% (minimal ${target}%). Perbaiki kotak yang bertanda salah atau ulangi papan untuk mencoba lagi.`;
        }
        return `Skor kata kamu ${percent}% (minimal ${target}%). Perbaiki kotak yang bertanda salah atau ulangi papan untuk membuka modul berikutnya.`;
    }

    if (isFullMode.value) {
        return evalData?.timedOut
            ? 'Waktu berakhir dan seluruh 20 kata resmi berhasil kamu selesaikan!'
            : 'Seluruh 20 kata teka-teki silang resmi berhasil kamu lengkapi.';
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
            label:
                isFullMode.value || lastEvaluation.value?.timedOut
                    ? 'Sisa Waktu'
                    : dialogPassed.value
                      ? 'Sisa Hint'
                      : 'Target Lulus',
            value:
                isFullMode.value || lastEvaluation.value?.timedOut
                    ? countdown.formattedVerboseTimer.value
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
    const timedOut = Boolean(payload.timedOut);

    if (!allFilled && !timedOut) {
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
        timedOut,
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
        countdown.stop();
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
        feedbackMessage.value = timedOut
            ? `Waktu habis: ${correctWords} dari ${totalWords} kata benar (${percent}%). Target minimal ${passingPercent}%.`
            : `Semua kotak terisi: ${correctWords} dari ${totalWords} kata benar (${percent}%). Target minimal ${passingPercent}% untuk lolos ke modul selanjutnya.`;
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
            if (done && !isReplaying.value) {
                countdown.stop();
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
    startModalOpen.value = false;
    countdown.start();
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
        if (!wasFilled && nowFilled && activeBefore) {
            playWordFilled();
            triggerWordNotice(activeBefore);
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

const handleTimeUp = async () => {
    if (
        !crossword ||
        !autosave ||
        (isCompleted.value && !isReplaying.value) ||
        victoryDialogOpen.value
    ) {
        return;
    }

    actionError.value = null;
    feedbackMessage.value = null;
    actionBusy.value = true;

    try {
        await autosave.flushPending();

        const data = await postTtsAction<
            CrosswordAutosaveResponse & {
                correctCells?: string[];
                incorrectCells?: string[];
                correctWords?: number;
                totalWords?: number;
            }
        >(checkUrl.value, { timeout: true });

        const correctCells = data.correctCells ?? [];
        const incorrectCells = data.incorrectCells ?? [];
        crossword.applyCheckResult(correctCells, incorrectCells);

        handleCompletionPayload({
            ...data,
            timedOut: true,
        });
    } catch (err) {
        actionError.value = extractHttpError(
            err,
            'Waktu habis, namun gagal memeriksa jawaban ke server. Tekan Periksa untuk mencoba ulang.',
        );
    } finally {
        actionBusy.value = false;
    }
};

const countdown = useCrosswordCountdown({
    initialSeconds: timerTotalSeconds.value,
    onFiveSecondTick: () => playTone(880, 0.05),
    onTimeout: handleTimeUp,
});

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

        countdown.reset(timerTotalSeconds.value);

        if (asPlayAgain) {
            isReplaying.value = true;
            if (isCompleted.value) {
                started.value = false;
                startModalOpen.value = true;
            } else {
                started.value = true;
                startModalOpen.value = false;
                countdown.start();
            }
        } else if (started.value) {
            if (isCompleted.value) {
                isReplaying.value = true;
            }
            countdown.start();
        }

        feedbackMessage.value = 'Papan dikosongkan. Selamat mengisi kembali.';
        liveAnnouncement.value = feedbackMessage.value;
        await nextTick();
        if (started.value) {
            boardRef.value?.focusActiveCellButton();
        }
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

        <!-- Bar Navigasi & Kontrol Cepat Game -->
        <div class="flex flex-wrap items-center justify-between gap-2">
            <Link
                :href="isFullMode ? gameIndex() : ttsIndex()"
                class="inline-flex min-h-[44px] items-center gap-1.5 rounded-xl border-2 border-cartoon-outline bg-card px-3.5 text-xs font-extrabold text-foreground shadow-[0_3px_0_var(--color-cartoon-outline)] transition hover:-translate-y-0.5 hover:bg-secondary sm:text-sm"
                data-test="tts-back-link"
            >
                <ArrowLeft class="size-4" aria-hidden="true" />
                <span>{{ isFullMode ? 'Pusat Game' : 'Daftar Kuis TTS' }}</span>
            </Link>

            <div class="flex flex-wrap items-center gap-2">
                <span
                    v-if="isTimerActive"
                    :class="[
                        'inline-flex min-h-[44px] items-center gap-1.5 rounded-xl border-2 border-cartoon-outline px-3 text-xs font-extrabold shadow-[0_3px_0_var(--color-cartoon-outline)] sm:text-sm',
                        countdown.isLowTime.value
                            ? 'bg-warning-bg text-warning-text'
                            : 'bg-info-bg text-info-text',
                    ]"
                    :data-test="isFullMode ? 'tts-full-timer' : 'tts-timer'"
                >
                    <Clock class="size-4" aria-hidden="true" />
                    <span class="tabular-nums">{{
                        countdown.formattedVerboseTimer.value
                    }}</span>
                </span>

                <span
                    v-if="isCompleted && !isReplaying"
                    class="inline-flex min-h-[44px] items-center gap-1.5 rounded-xl border-2 border-cartoon-outline bg-status-done-bg px-3 text-xs font-extrabold text-status-done-text shadow-[0_3px_0_var(--color-cartoon-outline)]"
                    data-test="tts-completed-badge"
                >
                    <CartoonIcon name="check" size-class="size-4" />
                    <span>{{
                        isFullMode ? '20/20 Selesai' : 'Stage Clear!'
                    }}</span>
                </span>

                <button
                    type="button"
                    class="inline-flex min-h-[44px] items-center gap-1.5 rounded-xl border-2 border-cartoon-outline bg-bg-soft px-3 text-xs font-extrabold text-foreground shadow-[0_3px_0_var(--color-cartoon-outline)] transition hover:-translate-y-0.5 hover:bg-secondary"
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
            </div>
        </div>

        <!-- Banner Game Header Arcade -->
        <header
            class="sehati-header-gradient relative overflow-hidden rounded-[var(--radius-card)] border-[3px] border-cartoon-outline p-4 shadow-[0_6px_0_var(--color-cartoon-outline)] sm:p-5"
        >
            <div
                class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between"
            >
                <div class="flex items-center gap-3.5">
                    <span
                        class="flex size-12 shrink-0 items-center justify-center rounded-2xl border-2 border-cartoon-outline bg-bg-soft shadow-[0_3px_0_var(--color-cartoon-outline)] sm:size-14"
                        aria-hidden="true"
                    >
                        <CartoonIcon name="puzzle" size-class="size-8" />
                    </span>
                    <div class="min-w-0 space-y-1">
                        <div class="flex flex-wrap items-center gap-1.5">
                            <span
                                class="inline-flex items-center gap-1 rounded-full border-2 border-cartoon-outline bg-cell-active-bg px-2.5 py-0.5 text-[10px] font-extrabold tracking-wide text-cell-text uppercase [text-shadow:none]"
                            >
                                <Sparkles class="size-3" aria-hidden="true" />
                                {{
                                    isFullMode
                                        ? 'ARENA 20 SOAL'
                                        : `STAGE MODUL ${moduleNumber}`
                                }}
                            </span>
                            <span
                                class="inline-flex items-center rounded-full border-2 border-cartoon-outline bg-bg-soft px-2.5 py-0.5 text-[10px] font-extrabold text-foreground [text-shadow:none]"
                            >
                                {{
                                    isFullMode
                                        ? '1 Poin / Kata'
                                        : `Target Lulus ${passingPercent}%`
                                }}
                            </span>
                        </div>
                        <h1
                            class="font-display text-xl font-extrabold tracking-wide text-brand-on-gradient sm:text-2xl"
                        >
                            {{
                                isFullMode
                                    ? 'Crossword Puzzle (20 Soal)'
                                    : 'Teka-Teki Silang (TTS)'
                            }}
                        </h1>
                    </div>
                </div>

                <!-- Indikator Bintang & Progres Mini pada Header -->
                <div
                    class="flex items-center justify-between gap-3 rounded-2xl border-2 border-cartoon-outline bg-bg-soft/95 px-3.5 py-2 text-foreground shadow-[0_3px_0_var(--color-cartoon-outline)] sm:justify-end"
                >
                    <div class="flex items-center gap-1" aria-hidden="true">
                        <Star
                            v-for="n in 3"
                            :key="n"
                            :class="[
                                'size-4',
                                (isCompleted && n <= 3) ||
                                (!isCompleted && boardProgressPercent >= n * 33)
                                    ? 'fill-warning-border text-cartoon-outline'
                                    : 'fill-bg-muted text-status-locked-border',
                            ]"
                        />
                    </div>
                    <div class="text-right [text-shadow:none]">
                        <p
                            class="text-[10px] font-extrabold tracking-wide text-text-muted uppercase"
                        >
                            Progres Papan
                        </p>
                        <p
                            class="font-display text-sm font-extrabold text-foreground"
                        >
                            {{ filledWordsCount }}/{{
                                boardData.words.length
                            }}
                            Kata ({{ boardProgressPercent }}%)
                        </p>
                    </div>
                </div>
            </div>
        </header>

        <template v-if="crossword && autosave">
            <!-- Pop-up Modal Start Permainan TTS (F-15) -->
            <Dialog :open="startModalOpen">
                <DialogContent
                    :show-close-button="false"
                    class="max-h-[90vh] overflow-y-auto rounded-3xl border-[3px] border-cartoon-outline bg-[#fff9ec] p-0 shadow-[0_8px_0_var(--color-cartoon-outline)] sm:max-w-xl"
                    data-test="tts-intro-screen"
                    @escape-key-down.prevent
                    @pointer-down-outside.prevent
                    @interact-outside.prevent
                >
                    <DialogHeader
                        class="sehati-header-gradient border-b-2 border-cartoon-outline px-5 py-5 text-left sm:px-6"
                    >
                        <div class="flex items-center justify-between gap-4">
                            <div class="space-y-1.5">
                                <span
                                    class="inline-flex items-center gap-1.5 rounded-full border-2 border-cartoon-outline bg-warning-bg px-3 py-0.5 text-[11px] font-extrabold tracking-wide text-warning-text uppercase shadow-[0_2px_0_var(--color-cartoon-outline)] [text-shadow:none]"
                                >
                                    <Trophy
                                        class="size-3.5"
                                        aria-hidden="true"
                                    />
                                    <span>{{
                                        isReplaying
                                            ? 'MAIN LAGI'
                                            : boardData.status === 'berjalan'
                                              ? 'PERMAINAN TERSIMPAN'
                                              : 'SIAP TANTANG DIRIMU!'
                                    }}</span>
                                </span>
                                <DialogTitle
                                    class="font-display text-xl font-extrabold text-brand-on-gradient sm:text-2xl"
                                >
                                    {{
                                        isFullMode
                                            ? 'Taklukkan 20 Kata Rahasia!'
                                            : `Misi Kuis TTS Modul ${moduleNumber}`
                                    }}
                                </DialogTitle>
                                <DialogDescription
                                    class="text-xs leading-relaxed font-medium text-brand-on-gradient/95 sm:text-sm"
                                >
                                    <template v-if="isFullMode">
                                        Isilah seluruh 20 kata (mendatar &amp;
                                        menurun) sebelum waktu habis.
                                    </template>
                                    <template v-else>
                                        Capai minimal {{ passingPercent }}% kata
                                        benar dalam {{ formattedDurationLabel }}
                                        untuk membuka modul berikutnya!
                                    </template>
                                </DialogDescription>
                            </div>

                            <div
                                class="hidden w-fit shrink-0 grid-cols-4 gap-1 rounded-2xl border-2 border-cartoon-outline bg-card p-2 shadow-[0_4px_0_var(--color-cartoon-outline)] sm:grid"
                                aria-hidden="true"
                            >
                                <template
                                    v-for="(row, rIdx) in previewGrid"
                                    :key="`intro-row-${rIdx}`"
                                >
                                    <span
                                        v-for="(letter, cIdx) in row"
                                        :key="`intro-cell-${rIdx}-${cIdx}`"
                                        :class="[
                                            'flex size-6 items-center justify-center rounded-md border font-display text-[11px] font-extrabold',
                                            letter
                                                ? 'border-cartoon-outline bg-cell-active-bg text-cell-text'
                                                : 'border-cell-block-border bg-cell-block-bg',
                                        ]"
                                    >
                                        {{ letter ?? '' }}
                                    </span>
                                </template>
                            </div>
                        </div>
                    </DialogHeader>

                    <div class="space-y-4 p-5 sm:p-6">
                        <div class="grid grid-cols-3 gap-2.5">
                            <div
                                class="rounded-2xl border-2 border-cartoon-outline bg-status-active-bg p-2.5 text-center shadow-[0_3px_0_var(--color-cartoon-outline)] sm:p-3"
                            >
                                <Puzzle
                                    class="mx-auto mb-1 size-4 text-status-active-text sm:size-5"
                                    aria-hidden="true"
                                />
                                <span
                                    class="block text-[10px] font-extrabold tracking-wide text-status-active-text uppercase"
                                >
                                    Tantangan
                                </span>
                                <strong
                                    class="font-display text-sm text-foreground sm:text-base"
                                >
                                    {{ boardData.words.length }} Kata
                                </strong>
                            </div>

                            <div
                                class="rounded-2xl border-2 border-cartoon-outline bg-warning-bg p-2.5 text-center shadow-[0_3px_0_var(--color-cartoon-outline)] sm:p-3"
                            >
                                <Lightbulb
                                    class="mx-auto mb-1 size-4 text-warning-text sm:size-5"
                                    aria-hidden="true"
                                />
                                <span
                                    class="block text-[10px] font-extrabold tracking-wide text-warning-text uppercase"
                                >
                                    Bantuan Hint
                                </span>
                                <strong
                                    class="font-display text-sm text-warning-text sm:text-base"
                                >
                                    {{ hintLimit }} Huruf
                                </strong>
                            </div>

                            <div
                                class="rounded-2xl border-2 border-cartoon-outline bg-info-bg p-2.5 text-center shadow-[0_3px_0_var(--color-cartoon-outline)] sm:p-3"
                            >
                                <Clock
                                    class="mx-auto mb-1 size-4 text-info-text sm:size-5"
                                    aria-hidden="true"
                                />
                                <span
                                    class="block text-[10px] font-extrabold tracking-wide text-info-text uppercase"
                                >
                                    Batas Waktu
                                </span>
                                <strong
                                    class="font-display text-xs text-info-text sm:text-sm"
                                >
                                    {{ formattedDurationLabel }}
                                </strong>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <h3
                                class="flex items-center gap-2 text-xs font-extrabold tracking-wide text-foreground uppercase sm:text-sm"
                            >
                                <CartoonIcon
                                    name="sparkles"
                                    size-class="size-4"
                                />
                                <span>Cara Bermain</span>
                            </h3>
                            <ol class="grid gap-2 sm:grid-cols-2">
                                <li
                                    v-for="(step, idx) in introSteps"
                                    :key="idx"
                                    class="flex items-start gap-2 rounded-2xl border-2 border-cartoon-outline/25 bg-bg-soft p-2.5 text-xs leading-relaxed font-medium text-text-secondary"
                                >
                                    <span
                                        class="flex size-5 shrink-0 items-center justify-center rounded-md border-2 border-cartoon-outline bg-cell-active-bg font-display text-[11px] font-extrabold text-cell-text"
                                    >
                                        {{ idx + 1 }}
                                    </span>
                                    <span>{{ step }}</span>
                                </li>
                            </ol>
                        </div>

                        <div
                            class="flex flex-col-reverse gap-2.5 pt-1 sm:flex-row sm:items-center sm:justify-between"
                        >
                            <Link
                                :href="isFullMode ? gameIndex() : ttsIndex()"
                                class="inline-flex min-h-[44px] items-center justify-center gap-1.5 rounded-xl border-2 border-cartoon-outline bg-card px-4 py-2 text-xs font-extrabold text-foreground shadow-[0_3px_0_var(--color-cartoon-outline)] transition hover:bg-secondary sm:text-sm"
                            >
                                <ArrowLeft class="size-4" aria-hidden="true" />
                                <span>{{
                                    isFullMode
                                        ? 'Kembali ke Pusat Game'
                                        : 'Nanti Saja'
                                }}</span>
                            </Link>

                            <button
                                type="button"
                                class="sehati-btn-primary inline-flex min-h-[48px] flex-1 items-center justify-center gap-2 rounded-2xl px-6 py-3 text-base font-extrabold tracking-wide"
                                data-test="tts-start-btn"
                                @click="startOrResumeGame"
                            >
                                <Play
                                    class="size-5 fill-current"
                                    aria-hidden="true"
                                />
                                <span>
                                    {{
                                        boardData.status === 'berjalan' &&
                                        !isReplaying
                                            ? 'Lanjutkan Permainan'
                                            : 'Mulai Bermain!'
                                    }}
                                </span>
                            </button>
                        </div>
                    </div>
                </DialogContent>
            </Dialog>

            <!-- Area permainan TTS nyata -->
            <section
                :class="[
                    'tts-game-area space-y-4 rounded-[var(--radius-card)] border-[3px] border-cartoon-outline bg-card/85 p-3 shadow-[0_8px_0_var(--color-cartoon-outline)] backdrop-blur-xs transition sm:p-5',
                    !started
                        ? 'pointer-events-none blur-[2px] select-none'
                        : '',
                ]"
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

                <!-- Toast Pop Saat Kata Terisi Penuh -->
                <div
                    v-if="wordCompletedNotice"
                    role="status"
                    class="flex items-center gap-2 rounded-2xl border-2 border-cartoon-outline bg-status-done-bg px-4 py-2.5 text-xs font-extrabold text-status-done-text shadow-[0_3px_0_var(--color-cartoon-outline)] sm:text-sm"
                    data-test="tts-word-filled-toast"
                >
                    <CartoonIcon name="sparkles" size-class="size-4 shrink-0" />
                    <span>{{ wordCompletedNotice }}</span>
                </div>

                <div
                    class="tts-game-hud space-y-3 rounded-2xl border-2 border-cartoon-outline bg-bg-soft p-3 shadow-[0_4px_0_var(--color-card-lip)] sm:p-4"
                    data-test="tts-game-hud"
                >
                    <div class="grid grid-cols-2 gap-2.5 sm:grid-cols-4">
                        <div
                            class="rounded-xl border-2 border-cartoon-outline bg-status-done-bg p-2.5 text-center shadow-[0_3px_0_var(--color-cartoon-outline)]"
                        >
                            <span
                                class="block text-[10px] font-extrabold tracking-wide text-status-done-text uppercase"
                            >
                                Kata Terisi
                            </span>
                            <strong
                                class="font-display text-lg font-extrabold text-status-done-text"
                            >
                                {{ filledWordsCount }}/{{
                                    boardData.words.length
                                }}
                            </strong>
                        </div>
                        <div
                            class="rounded-xl border-2 border-cartoon-outline bg-status-active-bg p-2.5 text-center shadow-[0_3px_0_var(--color-cartoon-outline)]"
                        >
                            <span
                                class="block text-[10px] font-extrabold tracking-wide text-status-active-text uppercase"
                            >
                                Kotak Huruf
                            </span>
                            <strong
                                class="font-display text-lg font-extrabold text-status-active-text"
                            >
                                {{ filledCellsCount }}/{{ totalCellsCount }}
                            </strong>
                        </div>
                        <div
                            class="rounded-xl border-2 border-cartoon-outline bg-warning-bg p-2.5 text-center shadow-[0_3px_0_var(--color-cartoon-outline)]"
                        >
                            <span
                                class="block text-[10px] font-extrabold tracking-wide text-warning-text uppercase"
                            >
                                Sisa Hint
                            </span>
                            <strong
                                class="font-display text-lg font-extrabold text-warning-text"
                            >
                                {{ hintsRemaining }}/{{ hintLimit }}
                            </strong>
                        </div>
                        <div
                            :class="[
                                'rounded-xl border-2 border-cartoon-outline p-2.5 text-center shadow-[0_3px_0_var(--color-cartoon-outline)]',
                                isTimerActive && countdown.isLowTime.value
                                    ? 'bg-warning-bg'
                                    : isCompleted && !isReplaying
                                      ? 'bg-status-done-bg'
                                      : 'bg-info-bg',
                            ]"
                        >
                            <span
                                :class="[
                                    'block text-[10px] font-extrabold tracking-wide uppercase',
                                    isTimerActive && countdown.isLowTime.value
                                        ? 'text-warning-text'
                                        : isCompleted && !isReplaying
                                          ? 'text-status-done-text'
                                          : 'text-info-text',
                                ]"
                            >
                                Sisa Waktu
                            </span>
                            <template v-if="isCompleted && !isReplaying">
                                <strong
                                    class="block font-display text-lg font-extrabold text-status-done-text"
                                >
                                    Selesai
                                </strong>
                                <span
                                    class="block text-[11px] font-bold text-status-done-text"
                                >
                                    Stage Clear!
                                </span>
                            </template>
                            <template v-else>
                                <strong
                                    :class="[
                                        'block font-display text-lg font-extrabold tabular-nums',
                                        isTimerActive &&
                                        countdown.isLowTime.value
                                            ? 'text-warning-text'
                                            : 'text-info-text',
                                    ]"
                                >
                                    {{ countdown.formattedTimer.value }}
                                </strong>
                                <span
                                    :class="[
                                        'block text-[11px] font-bold tabular-nums',
                                        isTimerActive &&
                                        countdown.isLowTime.value
                                            ? 'text-warning-text'
                                            : 'text-info-text',
                                    ]"
                                >
                                    {{ countdown.formattedVerboseTimer.value }}
                                </span>
                            </template>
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

                        <!-- Legenda Gaya Kotak Game -->
                        <div
                            class="flex flex-wrap items-center justify-center gap-x-4 gap-y-1.5 rounded-2xl border border-cartoon-outline/25 bg-bg-soft px-3 py-2 text-[11px] font-semibold text-text-secondary"
                            aria-hidden="true"
                        >
                            <span class="inline-flex items-center gap-1.5">
                                <span
                                    class="size-3.5 rounded border border-cell-active-ring bg-cell-active-bg"
                                />
                                Kotak aktif
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <span
                                    class="size-3.5 rounded border border-info-border bg-cell-word-highlight"
                                />
                                Kata dipilih
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <span
                                    class="size-3.5 rounded border border-dashed border-warning-border bg-warning-bg"
                                />
                                Klu awal
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <span
                                    class="size-3.5 rounded border border-dotted border-cell-hint-border bg-cell-hint-bg"
                                />
                                Bantuan Hint
                            </span>
                        </div>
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
            class="sehati-card flex flex-wrap items-center justify-between gap-3 bg-info-bg/35 p-4 sm:p-5"
        >
            <div class="flex items-center gap-3">
                <span
                    class="flex size-11 shrink-0 items-center justify-center rounded-2xl border-2 border-cartoon-outline bg-card shadow-[0_3px_0_var(--color-cartoon-outline)]"
                    aria-hidden="true"
                >
                    <CartoonIcon name="gamepad" size-class="size-6" />
                </span>
                <div class="space-y-0.5">
                    <h2
                        id="extra-modes-heading"
                        class="font-display text-sm font-extrabold text-foreground sm:text-base"
                    >
                        Arena Mini-Game &amp; TTS 20 Soal
                    </h2>
                    <p class="text-xs text-text-muted">
                        Coba mode Crossword 20 soal, Mitos vs Fakta, Cocokkan
                        Kartu, dan Perisai Sehat di Pusat Game.
                    </p>
                </div>
            </div>
            <Link
                :href="gameIndex()"
                class="inline-flex min-h-[44px] items-center gap-1.5 rounded-xl border-2 border-cartoon-outline bg-warning-bg px-4 py-2 text-xs font-extrabold text-warning-text shadow-[0_3px_0_var(--color-cartoon-outline)] transition hover:-translate-y-0.5"
            >
                <span>Buka Pusat Game</span>
                <ArrowRight class="size-4" aria-hidden="true" />
            </Link>
        </section>
    </div>
</template>
