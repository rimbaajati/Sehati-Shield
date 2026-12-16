<script setup lang="ts">
import { Check, Eye, Sparkles, X } from '@lucide/vue';
import { computed, ref } from 'vue';
import type {
    CrosswordCellFeedback,
    CrosswordCellSpec,
    CrosswordWordSpec,
} from '@/types/crossword';

const props = defineProps<{
    cell: CrosswordCellSpec;
    letter: string;
    isSelected: boolean;
    isInActiveWord: boolean;
    feedback?: CrosswordCellFeedback;
    isHint?: boolean;
    isRevealed?: boolean;
    acrossWord?: CrosswordWordSpec;
    downWord?: CrosswordWordSpec;
}>();

const emit = defineEmits<{
    select: [cellKey: string];
    cellKeydown: [event: KeyboardEvent, cellKey: string];
}>();

const buttonRef = ref<HTMLButtonElement | null>(null);

const ariaLabel = computed(() => {
    const parts: string[] = [
        `Baris ${props.cell.row + 1}, Kolom ${props.cell.col + 1}`,
    ];

    if (props.cell.number !== null) {
        const dirs: string[] = [];
        if (props.acrossWord?.number === props.cell.number) {
            dirs.push('mendatar');
        }
        if (props.downWord?.number === props.cell.number) {
            dirs.push('menurun');
        }
        if (dirs.length > 0) {
            parts.push(`Nomor ${props.cell.number} ${dirs.join(' dan ')}`);
        } else {
            parts.push(`Nomor ${props.cell.number}`);
        }
    }

    parts.push(props.letter ? `isi ${props.letter}` : 'kosong');

    if (props.feedback === 'correct') {
        parts.push('benar');
    } else if (props.feedback === 'wrong') {
        parts.push('perlu diperbaiki');
    } else if (props.isHint) {
        parts.push('dari hint');
    } else if (props.isRevealed) {
        parts.push('jawaban ditampilkan');
    }

    return parts.join(', ');
});

const cellStateClasses = computed(() => {
    if (props.isSelected) {
        return 'bg-cell-active-bg border-2 border-cell-active-ring ring-2 ring-cell-active-ring ring-inset text-cell-text z-10';
    }

    if (props.feedback === 'correct') {
        return 'bg-cell-correct-bg border-2 border-cell-correct-border text-cell-correct-text';
    }

    if (props.feedback === 'wrong') {
        return 'bg-cell-wrong-bg border-2 border-dashed border-cell-wrong-border text-cell-wrong-text';
    }

    if (props.isRevealed) {
        return 'bg-cell-revealed-bg border border-cell-revealed-border text-cell-revealed-text';
    }

    if (props.isHint) {
        return 'bg-cell-hint-bg border-2 border-dotted border-cell-hint-border text-cell-hint-text';
    }

    if (props.isInActiveWord) {
        return 'bg-cell-word-highlight border border-cell-active-ring/60 text-cell-text';
    }

    return 'bg-cell-bg border border-cell-border text-cell-text';
});

const focusButton = () => {
    buttonRef.value?.focus();
};

const scrollIntoView = () => {
    buttonRef.value?.scrollIntoView({
        block: 'nearest',
        inline: 'nearest',
    });
};

defineExpose({
    focusButton,
    scrollIntoView,
});
</script>

<template>
    <button
        ref="buttonRef"
        type="button"
        role="gridcell"
        :tabindex="isSelected ? 0 : -1"
        :aria-label="ariaLabel"
        :aria-selected="isSelected ? 'true' : 'false'"
        :data-cell-key="cell.key"
        :data-test="`tts-cell-${cell.key}`"
        :class="[
            'relative flex aspect-square w-full min-w-[28px] items-center justify-center rounded-md transition select-none focus:outline-none',
            cellStateClasses,
        ]"
        @click="emit('select', cell.key)"
        @keydown="emit('cellKeydown', $event, cell.key)"
    >
        <span
            v-if="cell.number !== null"
            aria-hidden="true"
            class="pointer-events-none absolute top-0.5 left-0.5 text-[9px] leading-none font-bold text-text-secondary sm:text-[10px]"
            data-test="tts-cell-number"
        >
            {{ cell.number }}
        </span>

        <span
            aria-hidden="true"
            class="pointer-events-none text-sm leading-none font-bold uppercase sm:text-base"
            data-test="tts-cell-letter"
        >
            {{ letter }}
        </span>

        <span
            v-if="feedback === 'correct'"
            aria-hidden="true"
            class="pointer-events-none absolute right-0.5 bottom-0.5 text-cell-correct-text"
            data-test="tts-cell-correct-icon"
        >
            <Check class="size-2.5 stroke-[3] sm:size-3" />
        </span>

        <span
            v-else-if="feedback === 'wrong'"
            aria-hidden="true"
            class="pointer-events-none absolute right-0.5 bottom-0.5 text-cell-wrong-text"
            data-test="tts-cell-wrong-icon"
        >
            <X class="size-2.5 stroke-[3] sm:size-3" />
        </span>

        <span
            v-else-if="isHint"
            aria-hidden="true"
            class="pointer-events-none absolute right-0.5 bottom-0.5 text-cell-hint-text"
            data-test="tts-cell-hint-icon"
        >
            <Sparkles class="size-2.5 sm:size-3" />
        </span>

        <span
            v-else-if="isRevealed"
            aria-hidden="true"
            class="pointer-events-none absolute right-0.5 bottom-0.5 text-cell-revealed-text"
            data-test="tts-cell-revealed-icon"
        >
            <Eye class="size-2.5 sm:size-3" />
        </span>
    </button>
</template>
