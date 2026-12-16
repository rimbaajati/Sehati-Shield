<script setup lang="ts">
import { ArrowDown, ArrowRight, ChevronLeft, ChevronRight } from '@lucide/vue';
import type { CrosswordWordSpec } from '@/types/crossword';

defineProps<{
    activeWord: CrosswordWordSpec | null;
}>();

const emit = defineEmits<{
    prev: [];
    next: [];
}>();
</script>

<template>
    <section
        aria-label="Petunjuk aktif"
        class="sehati-card p-3.5 sm:p-4"
        data-test="tts-clue-bar"
    >
        <div
            v-if="activeWord"
            class="flex items-center justify-between gap-2.5"
        >
            <button
                type="button"
                aria-label="Petunjuk sebelumnya"
                class="inline-flex min-h-[44px] min-w-[44px] shrink-0 items-center justify-center rounded-xl border border-border bg-secondary text-foreground transition hover:bg-muted"
                data-test="tts-prev-clue-btn"
                @click="emit('prev')"
            >
                <ChevronLeft class="size-5" aria-hidden="true" />
            </button>

            <div class="min-w-0 flex-1 space-y-1 text-center sm:text-left">
                <div
                    class="flex flex-wrap items-center justify-center gap-1.5 sm:justify-start"
                >
                    <span
                        :class="[
                            'inline-flex items-center gap-1 rounded-full border px-2.5 py-0.5 text-xs font-semibold',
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
                    <span class="text-xs font-medium text-text-muted">
                        ({{ activeWord.length }} huruf)
                    </span>
                </div>
                <p
                    class="text-sm leading-snug font-medium text-foreground"
                    data-test="tts-active-clue-text"
                >
                    {{ activeWord.clue }}
                </p>
            </div>

            <button
                type="button"
                aria-label="Petunjuk berikutnya"
                class="inline-flex min-h-[44px] min-w-[44px] shrink-0 items-center justify-center rounded-xl border border-border bg-secondary text-foreground transition hover:bg-muted"
                data-test="tts-next-clue-btn"
                @click="emit('next')"
            >
                <ChevronRight class="size-5" aria-hidden="true" />
            </button>
        </div>
    </section>
</template>
