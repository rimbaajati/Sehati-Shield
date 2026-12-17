<script setup lang="ts">
import { ArrowDown, ArrowRight, CheckCircle2, Play } from '@lucide/vue';
import { computed } from 'vue';
import { toCellKey } from '@/composables/useCrossword';
import type { CrosswordEntriesMap, CrosswordWordSpec } from '@/types/crossword';

const props = defineProps<{
    words: CrosswordWordSpec[];
    activeWordId: number | null;
    entries?: CrosswordEntriesMap;
    stackOnDesktop?: boolean;
}>();

const emit = defineEmits<{
    selectWord: [word: CrosswordWordSpec];
}>();

const acrossWords = computed(() =>
    props.words.filter((word) => word.direction === 'mendatar'),
);

const downWords = computed(() =>
    props.words.filter((word) => word.direction === 'menurun'),
);

const wordFilledCount = (word: CrosswordWordSpec): number => {
    const entries = props.entries;
    if (!entries) {
        return 0;
    }

    let filled = 0;
    for (let i = 0; i < word.length; i++) {
        const row = word.direction === 'menurun' ? word.row + i : word.row;
        const col = word.direction === 'mendatar' ? word.col + i : word.col;
        if (entries[toCellKey(row, col)]) {
            filled += 1;
        }
    }

    return filled;
};

const isWordFilled = (word: CrosswordWordSpec): boolean =>
    word.length > 0 && wordFilledCount(word) >= word.length;
</script>

<template>
    <section
        aria-label="Daftar petunjuk TTS"
        :class="[
            'grid gap-4',
            stackOnDesktop ? 'md:grid-cols-2 lg:grid-cols-1' : 'md:grid-cols-2',
        ]"
        data-test="tts-clue-list"
    >
        <div
            class="sehati-card border-l-4 border-l-clue-across-border p-4 sm:p-5"
        >
            <h2
                class="mb-3 flex items-center justify-between gap-2 text-sm font-bold tracking-wide text-clue-across-text uppercase"
            >
                <span class="inline-flex items-center gap-2">
                    <ArrowRight class="size-4" aria-hidden="true" />
                    <span>Mendatar</span>
                </span>
                <span
                    class="rounded-full border border-clue-across-border bg-clue-across-bg px-2 py-0.5 text-[11px] font-bold"
                >
                    {{ acrossWords.length }} kata
                </span>
            </h2>
            <ul
                :class="[
                    'space-y-1.5',
                    stackOnDesktop
                        ? 'lg:max-h-[250px] lg:overflow-y-auto lg:pr-1'
                        : '',
                ]"
            >
                <li v-for="word in acrossWords" :key="word.id">
                    <button
                        type="button"
                        :aria-current="
                            activeWordId === word.id ? 'true' : undefined
                        "
                        :data-test="`tts-clue-item-${word.id}`"
                        :class="[
                            'flex min-h-[44px] w-full items-start gap-2.5 rounded-xl border px-3 py-2 text-left text-sm transition',
                            activeWordId === word.id
                                ? 'border-clue-across-border bg-clue-across-bg font-semibold text-foreground ring-1 ring-cell-active-ring'
                                : isWordFilled(word)
                                  ? 'border-status-done-border/50 bg-status-done-bg/40 text-foreground hover:bg-status-done-bg/70'
                                  : 'border-transparent bg-background/60 text-text-secondary hover:border-border hover:bg-secondary/70',
                        ]"
                        @click="emit('selectWord', word)"
                    >
                        <span
                            class="mt-0.5 inline-flex size-6 shrink-0 items-center justify-center rounded-lg border border-clue-across-border bg-card text-xs font-bold text-clue-across-text"
                        >
                            {{ word.number }}
                        </span>
                        <span class="min-w-0 flex-1 leading-snug">
                            {{ word.clue }}
                            <span class="text-xs font-normal text-text-muted">
                                ({{ word.length }})
                            </span>
                        </span>
                        <span
                            v-if="entries"
                            :class="[
                                'mt-0.5 inline-flex shrink-0 items-center gap-1 rounded-full border px-2 py-0.5 text-[10px] font-bold',
                                isWordFilled(word)
                                    ? 'border-status-done-border bg-status-done-bg text-status-done-text'
                                    : 'border-border bg-card text-text-muted',
                            ]"
                        >
                            <CheckCircle2
                                v-if="isWordFilled(word)"
                                class="size-3"
                                aria-hidden="true"
                            />
                            <span>
                                {{ wordFilledCount(word) }}/{{ word.length }}
                            </span>
                        </span>
                        <Play
                            v-if="activeWordId === word.id"
                            class="mt-1 size-3.5 shrink-0 text-clue-across-text"
                            aria-hidden="true"
                        />
                    </button>
                </li>
            </ul>
        </div>

        <div
            class="sehati-card border-l-4 border-l-clue-down-border p-4 sm:p-5"
        >
            <h2
                class="mb-3 flex items-center justify-between gap-2 text-sm font-bold tracking-wide text-clue-down-text uppercase"
            >
                <span class="inline-flex items-center gap-2">
                    <ArrowDown class="size-4" aria-hidden="true" />
                    <span>Menurun</span>
                </span>
                <span
                    class="rounded-full border border-clue-down-border bg-clue-down-bg px-2 py-0.5 text-[11px] font-bold"
                >
                    {{ downWords.length }} kata
                </span>
            </h2>
            <ul
                :class="[
                    'space-y-1.5',
                    stackOnDesktop
                        ? 'lg:max-h-[250px] lg:overflow-y-auto lg:pr-1'
                        : '',
                ]"
            >
                <li v-for="word in downWords" :key="word.id">
                    <button
                        type="button"
                        :aria-current="
                            activeWordId === word.id ? 'true' : undefined
                        "
                        :data-test="`tts-clue-item-${word.id}`"
                        :class="[
                            'flex min-h-[44px] w-full items-start gap-2.5 rounded-xl border px-3 py-2 text-left text-sm transition',
                            activeWordId === word.id
                                ? 'border-clue-down-border bg-clue-down-bg font-semibold text-foreground ring-1 ring-cell-hint-border'
                                : isWordFilled(word)
                                  ? 'border-status-done-border/50 bg-status-done-bg/40 text-foreground hover:bg-status-done-bg/70'
                                  : 'border-transparent bg-background/60 text-text-secondary hover:border-border hover:bg-secondary/70',
                        ]"
                        @click="emit('selectWord', word)"
                    >
                        <span
                            class="mt-0.5 inline-flex size-6 shrink-0 items-center justify-center rounded-lg border border-clue-down-border bg-card text-xs font-bold text-clue-down-text"
                        >
                            {{ word.number }}
                        </span>
                        <span class="min-w-0 flex-1 leading-snug">
                            {{ word.clue }}
                            <span class="text-xs font-normal text-text-muted">
                                ({{ word.length }})
                            </span>
                        </span>
                        <span
                            v-if="entries"
                            :class="[
                                'mt-0.5 inline-flex shrink-0 items-center gap-1 rounded-full border px-2 py-0.5 text-[10px] font-bold',
                                isWordFilled(word)
                                    ? 'border-status-done-border bg-status-done-bg text-status-done-text'
                                    : 'border-border bg-card text-text-muted',
                            ]"
                        >
                            <CheckCircle2
                                v-if="isWordFilled(word)"
                                class="size-3"
                                aria-hidden="true"
                            />
                            <span>
                                {{ wordFilledCount(word) }}/{{ word.length }}
                            </span>
                        </span>
                        <Play
                            v-if="activeWordId === word.id"
                            class="mt-1 size-3.5 shrink-0 text-clue-down-text"
                            aria-hidden="true"
                        />
                    </button>
                </li>
            </ul>
        </div>
    </section>
</template>
