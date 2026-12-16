<script setup lang="ts">
import { Head, Link, http } from '@inertiajs/vue3';
import {
    AlertCircle,
    ArrowRight,
    ArrowLeft,
    Play,
    RotateCcw,
} from '@lucide/vue';
import { computed, nextTick, ref, watch } from 'vue';
import Board from '@/components/Board.vue';
import CartoonIcon from '@/components/CartoonIcon.vue';
import ClueBar from '@/components/ClueBar.vue';
import ClueList from '@/components/ClueList.vue';
import Toolbar from '@/components/Toolbar.vue';
import type { ArrowDirectionKey } from '@/composables/useCrossword';
import { useCrossword } from '@/composables/useCrossword';
import { useCrosswordAutosave } from '@/composables/useCrosswordAutosave';
import { beranda } from '@/routes';
import { show as posttestShow } from '@/routes/posttest';
import {
    check as ttsCheckRoute,
    fill as ttsFillRoute,
    hint as ttsHintRoute,
    reset as ttsResetRoute,
    reveal as ttsRevealRoute,
} from '@/routes/tts';
import type {
    CrosswordBoardData,
    CrosswordEntriesMap,
    CrosswordFactItem,
    CrosswordWordSpec,
} from '@/types/crossword';

const props = defineProps<{
    locked: boolean;
    lockedReason: string | null;
    completed: boolean;
    board: CrosswordBoardData | null;
}>();

const boardData = props.board;

const started = ref<boolean>(props.completed);
const isCompleted = ref<boolean>(props.completed);
const boardSolvedNow = ref<boolean>(props.completed);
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
        if (payload.facts && payload.facts.length > 0) {
            facts.value = payload.facts;
        }
        liveAnnouncement.value =
            'Selamat! Kamu menyelesaikan Teka-Teki Silang SEHATI. Langkah Posttest kini terbuka.';
        void focusCompletionCard();
    }
};

const autosave = boardData
    ? useCrosswordAutosave({
          fillUrl: ttsFillRoute.url(),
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
        }>(ttsCheckRoute.url());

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
        }>(ttsHintRoute.url(), { cell: targetCell });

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
        }>(ttsRevealRoute.url());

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
        }>(ttsResetRoute.url());

        crossword.replaceAllEntries([], false);
        hintsRemaining.value = data?.hintsRemaining ?? hintLimit.value;
        hintLimit.value = data?.hintLimit ?? hintLimit.value;
        boardSolvedNow.value = false;

        if (asPlayAgain && isCompleted.value) {
            isReplaying.value = true;
            started.value = true;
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
    <Head title="Teka-Teki Silang (TTS)" />

    <div class="space-y-5">
        <header class="sehati-card space-y-2 p-5 sm:p-6">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center gap-2.5">
                    <CartoonIcon name="puzzle" size-class="size-6" />
                    <h1 class="text-xl font-bold text-foreground">
                        Teka-Teki Silang (TTS)
                    </h1>
                </div>
                <span
                    v-if="!locked && isCompleted"
                    class="inline-flex items-center gap-1.5 rounded-full border border-status-done-border bg-status-done-bg px-3 py-1 text-xs font-semibold text-status-done-text"
                    data-test="tts-completed-badge"
                >
                    <CartoonIcon name="check" size-class="size-4" />
                    <span>TTS Selesai</span>
                </span>
            </div>
            <p class="text-sm leading-relaxed text-text-secondary">
                Isi seluruh kata mendatar dan menurun berdasarkan petunjuk untuk
                mengulang materi pencegahan kanker serviks.
            </p>
        </header>

        <section
            v-if="locked"
            class="sehati-card space-y-4 border-status-locked-border bg-status-locked-bg/80 p-6 text-center"
            data-test="tts-locked-state"
        >
            <div
                class="mx-auto flex size-12 items-center justify-center rounded-2xl border border-status-locked-border bg-card text-status-locked-text"
                aria-hidden="true"
            >
                <CartoonIcon name="lock" size-class="size-7" />
            </div>
            <div class="space-y-1.5">
                <h2 class="text-base font-semibold text-foreground">
                    TTS Belum Terbuka
                </h2>
                <p class="text-sm leading-relaxed text-text-secondary">
                    {{ lockedReason }}
                </p>
            </div>
            <div class="pt-1">
                <Link
                    :href="beranda()"
                    class="sehati-btn-primary inline-flex min-h-[44px] items-center justify-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold"
                >
                    <ArrowLeft class="size-4" aria-hidden="true" />
                    <span>Kembali ke Beranda</span>
                </Link>
            </div>
        </section>

        <template v-else-if="boardData && crossword && autosave">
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
                        Cara Bermain Singkat
                    </h2>
                    <ul class="list-disc space-y-1.5 pl-5">
                        <li>
                            Ketuk kotak huruf di papan atau pilih petunjuk
                            mendatar dan menurun, lalu ketik satu huruf kapital
                            per kotak.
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
                        <li>
                            Selesaikan seluruh papan sendiri tanpa memakai
                            <strong>Tampilkan Jawaban</strong> untuk membuka
                            Posttest.
                        </li>
                    </ul>
                </div>

                <div class="pt-1">
                    <button
                        type="button"
                        class="sehati-btn-primary inline-flex min-h-[44px] items-center justify-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold"
                        data-test="tts-start-btn"
                        @click="startOrResumeGame"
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
                                Hebat! Teka-Teki Silang Selesai
                            </h2>
                            <p class="text-sm leading-relaxed text-foreground">
                                Kamu sudah mengisi seluruh
                                <strong>
                                    {{ boardData.words.length }} dari
                                    {{ boardData.words.length }} kata
                                </strong>
                                dengan tepat. Langkah <strong>Posttest</strong>
                                kini terbuka untuk melanjutkan perjalanan
                                belajarmu.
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
                            :href="posttestShow()"
                            class="sehati-btn-primary inline-flex min-h-[44px] items-center justify-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold"
                            data-test="tts-next-posttest-link"
                        >
                            <span>Lanjut ke Posttest</span>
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

        <section aria-labelledby="extra-modes-heading" class="space-y-3">
            <h2
                id="extra-modes-heading"
                class="text-base font-bold text-foreground"
            >
                Mode tambahan
            </h2>

            <div class="grid gap-3 sm:grid-cols-2">
                <article
                    aria-disabled="true"
                    class="rounded-[var(--radius-card)] border border-status-locked-border bg-status-locked-bg/80 p-4 opacity-90"
                >
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="text-sm font-semibold text-foreground">
                            Sambung &amp; Susun Huruf
                        </h3>
                        <span
                            class="rounded-full border border-status-locked-border bg-card px-2.5 py-0.5 text-xs font-semibold text-status-locked-text"
                        >
                            Segera hadir
                        </span>
                    </div>
                    <p class="mt-2 text-xs leading-relaxed text-text-muted">
                        Mode latihan kata tambahan (Fase 2).
                    </p>
                </article>

                <article
                    aria-disabled="true"
                    class="rounded-[var(--radius-card)] border border-status-locked-border bg-status-locked-bg/80 p-4 opacity-90"
                >
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="text-sm font-semibold text-foreground">
                            Tebak Kata Rahasia
                        </h3>
                        <span
                            class="rounded-full border border-status-locked-border bg-card px-2.5 py-0.5 text-xs font-semibold text-status-locked-text"
                        >
                            Segera hadir
                        </span>
                    </div>
                    <p class="mt-2 text-xs leading-relaxed text-text-muted">
                        Tebak kata bertema kesehatan dalam 6 percobaan (Fase 2).
                    </p>
                </article>
            </div>
        </section>
    </div>
</template>
