<script setup lang="ts">
import {
    ArrowDown,
    ArrowLeftRight,
    ArrowRight,
    ChevronLeft,
    ChevronRight,
} from '@lucide/vue';
import type { CrosswordWordSpec } from '@/types/crossword';

defineProps<{
    activeWord: CrosswordWordSpec | null;
    wordLetters?: string[];
    wordPlaceholders?: string[];
    canToggleDirection?: boolean;
}>();

const emit = defineEmits<{
    prev: [];
    next: [];
    toggleDirection: [];
}>();
</script>

<template>
    <section
        aria-label="Petunjuk aktif"
        class="sehati-card border-2 border-cartoon-outline bg-card p-3.5 sm:p-4"
        data-test="tts-clue-bar"
    >
        <div
            v-if="activeWord"
            class="flex items-center justify-between gap-2.5"
        >
            <button
                type="button"
                aria-label="Petunjuk sebelumnya"
                class="inline-flex min-h-[44px] min-w-[44px] shrink-0 items-center justify-center rounded-xl border-2 border-cartoon-outline bg-secondary text-foreground shadow-[0_3px_0_var(--color-card-lip)] transition hover:bg-muted active:translate-y-0.5"
                data-test="tts-prev-clue-btn"
                @click="emit('prev')"
            >
                <ChevronLeft class="size-5" aria-hidden="true" />
            </button>

            <div class="min-w-0 flex-1 space-y-2 text-center sm:text-left">
                <div
                    class="flex flex-wrap items-center justify-center gap-1.5 sm:justify-start"
                >
                    <span
                        :class="[
                            'inline-flex items-center gap-1 rounded-full border-2 px-2.5 py-0.5 text-xs font-bold',
                            activeWord.direction === 'mendatar'
                                ? 'border-clue-across-border bg-clue-across-bg text-clue-across-text'
                                : 'border-clue-down-border bg-clue-down-bg text-clue-down-text',
                        ]"
                    >
                        <ArrowRight
                            v-if="activeWord.direction === 'mendatar'"
                            class="size-3.5"
                            aria-hidden="true"
                        />
                        <ArrowDown v-else class="size-3.5" aria-hidden="true" />
                        <span>
                            {{ activeWord.number }}
                            {{
                                activeWord.direction === 'mendatar'
                                    ? 'Mendatar'
                                    : 'Menurun'
                            }}
                        </span>
                    </span>

                    <span class="text-xs font-semibold text-text-muted">
                        {{ activeWord.length }} huruf
                    </span>

                    <button
                        v-if="canToggleDirection"
                        type="button"
                        class="inline-flex min-h-[28px] items-center gap-1 rounded-full border border-border bg-secondary px-2 py-0.5 text-[11px] font-bold text-foreground transition hover:bg-muted"
                        aria-label="Tukar arah mendatar atau menurun"
                        data-test="tts-clue-toggle-direction"
                        @click="emit('toggleDirection')"
                    >
                        <ArrowLeftRight class="size-3" aria-hidden="true" />
                        <span>Tukar Arah</span>
                    </button>
                </div>

                <p
                    class="text-sm leading-snug font-semibold text-foreground"
                    data-test="tts-active-clue-text"
                >
                    {{ activeWord.clue }}
                </p>

                <div
                    v-if="wordLetters && wordLetters.length > 0"
                    class="flex flex-wrap items-center justify-center gap-1 sm:justify-start"
                    aria-hidden="true"
                >
                    <span
                        v-for="(char, idx) in wordLetters"
                        :key="`slot-${idx}`"
                        :class="[
                            'inline-flex size-6 items-center justify-center rounded-md border font-display text-xs font-bold uppercase',
                            char
                                ? 'border-status-done-border bg-status-done-bg text-status-done-text'
                                : wordPlaceholders?.[idx]
                                  ? 'border-dashed border-warning-border bg-warning-bg/70 text-warning-text/80 italic'
                                  : 'border-border bg-secondary/70 text-text-muted',
                        ]"
                        :data-test="
                            char
                                ? 'tts-clue-slot-filled'
                                : wordPlaceholders?.[idx]
                                  ? 'tts-clue-slot-placeholder'
                                  : 'tts-clue-slot-empty'
                        "
                    >
                        {{ char || wordPlaceholders?.[idx] || '·' }}
                    </span>
                </div>
            </div>

            <button
                type="button"
                aria-label="Petunjuk berikutnya"
                class="inline-flex min-h-[44px] min-w-[44px] shrink-0 items-center justify-center rounded-xl border-2 border-cartoon-outline bg-secondary text-foreground shadow-[0_3px_0_var(--color-card-lip)] transition hover:bg-muted active:translate-y-0.5"
                data-test="tts-next-clue-btn"
                @click="emit('next')"
            >
                <ChevronRight class="size-5" aria-hidden="true" />
            </button>
        </div>
    </section>
</template>
