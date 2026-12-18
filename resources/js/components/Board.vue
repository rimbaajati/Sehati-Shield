<script setup lang="ts">
import { computed, nextTick, ref } from 'vue';
import Cell from '@/components/Cell.vue';
import type {
    ArrowDirectionKey,
    CellWordMembership,
} from '@/composables/useCrossword';
import { toCellKey } from '@/composables/useCrossword';
import type {
    CrosswordCellFeedback,
    CrosswordCellSpec,
    CrosswordEntriesMap,
    CrosswordGridSpec,
} from '@/types/crossword';

const props = defineProps<{
    grid: CrosswordGridSpec;
    entries: CrosswordEntriesMap;
    starterClues?: CrosswordEntriesMap;
    selectedCell: string | null;
    activeWordCellSet: Set<string>;
    checkMarks: Record<string, CrosswordCellFeedback>;
    hintCells: Record<string, boolean>;
    revealed: boolean;
    wordsByCell: Record<string, CellWordMembership>;
    isAtFirstWord: boolean;
    isAtLastWord: boolean;
}>();

const emit = defineEmits<{
    selectCell: [cellKey: string];
    typeLetter: [letter: string];
    backspace: [];
    arrow: [key: ArrowDirectionKey];
    toggleDirection: [];
    moveWord: [delta: 1 | -1];
}>();

const mobileInputRef = ref<HTMLInputElement | null>(null);
const cellRefs = ref<Record<string, InstanceType<typeof Cell> | null>>({});

const activeCellsMap = computed<Record<string, CrosswordCellSpec>>(() => {
    const map: Record<string, CrosswordCellSpec> = {};
    for (const cell of props.grid.cells) {
        map[cell.key] = cell;
    }
    return map;
});

const rows = computed(() => {
    const matrix: (CrosswordCellSpec | null)[][] = [];
    for (let r = 0; r < props.grid.rows; r++) {
        const rowItems: (CrosswordCellSpec | null)[] = [];
        for (let c = 0; c < props.grid.cols; c++) {
            rowItems.push(activeCellsMap.value[toCellKey(r, c)] ?? null);
        }
        matrix.push(rowItems);
    }
    return matrix;
});

const registerCellRef = (cellKey: string, el: unknown) => {
    cellRefs.value[cellKey] = (el as InstanceType<typeof Cell> | null) ?? null;
};

const resetSentinelInput = () => {
    if (mobileInputRef.value) {
        mobileInputRef.value.value = ' ';
        const end = mobileInputRef.value.value.length;
        try {
            mobileInputRef.value.setSelectionRange(end, end);
        } catch {
            // Abaikan pada browser yang tidak mendukung setSelectionRange saat blur.
        }
    }
};

const focusMobileInput = async () => {
    await nextTick();
    resetSentinelInput();
    mobileInputRef.value?.focus({ preventScroll: true });
    if (props.selectedCell) {
        cellRefs.value[props.selectedCell]?.scrollIntoView();
    }
};

const focusActiveCellButton = async () => {
    await nextTick();
    if (props.selectedCell) {
        cellRefs.value[props.selectedCell]?.focusButton();
        cellRefs.value[props.selectedCell]?.scrollIntoView();
    }
};

const handleCellSelect = (cellKey: string) => {
    emit('selectCell', cellKey);
    void focusMobileInput();
};

const handleSharedKeydown = (event: KeyboardEvent, fromCellButton: boolean) => {
    if (event.metaKey || event.ctrlKey || event.altKey) {
        return;
    }

    if (
        event.key === 'ArrowUp' ||
        event.key === 'ArrowDown' ||
        event.key === 'ArrowLeft' ||
        event.key === 'ArrowRight'
    ) {
        event.preventDefault();
        emit('arrow', event.key);
        if (fromCellButton) {
            void focusActiveCellButton();
        } else {
            void focusMobileInput();
        }
        return;
    }

    if (event.key === 'Tab') {
        const movingBackward = event.shiftKey;
        const shouldExitGrid =
            (movingBackward && props.isAtFirstWord) ||
            (!movingBackward && props.isAtLastWord);

        if (!shouldExitGrid) {
            event.preventDefault();
            emit('moveWord', movingBackward ? -1 : 1);
            if (fromCellButton) {
                void focusActiveCellButton();
            } else {
                void focusMobileInput();
            }
        }
        return;
    }

    if (event.key === 'Enter' || event.key === ' ') {
        event.preventDefault();
        emit('toggleDirection');
        return;
    }

    if (event.key === 'Backspace') {
        event.preventDefault();
        emit('backspace');
        resetSentinelInput();
        if (fromCellButton) {
            void focusActiveCellButton();
        }
        return;
    }

    // Fallback keyboard fisik saat fokus berada langsung pada tombol sel grid.
    if (fromCellButton && /^[a-zA-Z]$/.test(event.key)) {
        event.preventDefault();
        emit('typeLetter', event.key);
        void focusActiveCellButton();
    }
};

const handleBeforeInput = (event: InputEvent) => {
    if (event.inputType === 'deleteContentBackward') {
        if (event.cancelable) {
            event.preventDefault();
        }
        emit('backspace');
        resetSentinelInput();
        return;
    }

    if (
        (event.inputType === 'insertText' ||
            event.inputType === 'insertCompositionText') &&
        event.data
    ) {
        const letters = event.data.match(/[a-zA-Z]/g);
        if (letters && letters.length > 0) {
            if (event.cancelable) {
                event.preventDefault();
            }
            emit('typeLetter', letters[letters.length - 1]);
            resetSentinelInput();
        }
    }
};

const handleMobileInput = (event: Event) => {
    const input = event.target as HTMLInputElement;
    const raw = input.value;

    // Jika karakter sentinel ' ' ikut terhapus oleh IME Android tanpa beforeinput cancelable:
    if (raw === '') {
        emit('backspace');
        resetSentinelInput();
        return;
    }

    const letters = raw.match(/[a-zA-Z]/g);
    if (letters && letters.length > 0) {
        emit('typeLetter', letters[letters.length - 1]);
    }

    resetSentinelInput();
};

defineExpose({
    focusMobileInput,
    focusActiveCellButton,
});
</script>

<template>
    <div
        :class="[
            'relative mx-auto w-full',
            grid.cols > 11 ? 'max-w-[580px]' : 'max-w-[440px]',
        ]"
    >
        <!-- Input tersembunyi secara visual (bukan display:none) untuk papan ketik ponsel Android/iOS -->
        <input
            ref="mobileInputRef"
            type="text"
            inputmode="text"
            autocapitalize="characters"
            autocomplete="off"
            autocorrect="off"
            spellcheck="false"
            aria-label="Input huruf Teka-Teki Silang"
            tabindex="-1"
            value=" "
            class="pointer-events-none absolute top-0 left-0 size-px opacity-0"
            data-test="tts-mobile-input"
            @beforeinput="handleBeforeInput"
            @input="handleMobileInput"
            @keydown="handleSharedKeydown($event, false)"
        />

        <div class="w-full overflow-x-auto pb-1.5">
            <div
                role="grid"
                aria-label="Papan Teka-Teki Silang"
                :aria-rowcount="grid.rows"
                :aria-colcount="grid.cols"
                class="grid w-full gap-[3px] rounded-[var(--radius-card)] border-2 border-cartoon-outline bg-bg-muted p-2.5 shadow-[0_6px_0_var(--color-card-lip)] sm:gap-1 sm:p-3.5"
                :style="{
                    minWidth:
                        grid.cols > 11 ? `${grid.cols * 31}px` : undefined,
                }"
                data-test="tts-board"
            >
                <div
                    v-for="(rowCells, rowIndex) in rows"
                    :key="`row-${rowIndex}`"
                    role="row"
                    :aria-rowindex="rowIndex + 1"
                    class="grid gap-[3px] sm:gap-1"
                    :style="{
                        gridTemplateColumns: `repeat(${grid.cols}, minmax(0, 1fr))`,
                    }"
                >
                    <template
                        v-for="(cell, colIndex) in rowCells"
                        :key="`cell-${rowIndex}-${colIndex}`"
                    >
                        <Cell
                            v-if="cell !== null"
                            :ref="(el) => registerCellRef(cell.key, el)"
                            :cell="cell"
                            :letter="entries[cell.key] ?? ''"
                            :starter-clue="starterClues?.[cell.key] ?? ''"
                            :is-selected="selectedCell === cell.key"
                            :is-in-active-word="activeWordCellSet.has(cell.key)"
                            :feedback="checkMarks[cell.key]"
                            :is-hint="Boolean(hintCells[cell.key])"
                            :is-revealed="revealed"
                            :across-word="wordsByCell[cell.key]?.mendatar"
                            :down-word="wordsByCell[cell.key]?.menurun"
                            @select="handleCellSelect"
                            @cell-keydown="handleSharedKeydown($event, true)"
                        />
                        <div
                            v-else
                            aria-hidden="true"
                            class="aspect-square w-full min-w-[28px] rounded-lg border border-cell-block-border bg-cell-block-bg"
                            :data-test="`tts-block-${rowIndex},${colIndex}`"
                        />
                    </template>
                </div>
            </div>
        </div>
    </div>
</template>
