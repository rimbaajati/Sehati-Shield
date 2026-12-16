<script setup lang="ts">
import { ArrowDown, ArrowRight, Play } from '@lucide/vue';
import { computed } from 'vue';
import type { CrosswordWordSpec } from '@/types/crossword';

const props = defineProps<{
    words: CrosswordWordSpec[];
    activeWordId: number | null;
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
</script>

<template>
    <section
        aria-label="Daftar petunjuk TTS"
        class="grid gap-4 md:grid-cols-2"
        data-test="tts-clue-list"
    >
        <div
            class="sehati-card border-l-4 border-l-clue-across-border p-4 sm:p-5"
        >
            <h2
                class="mb-3 flex items-center gap-2 text-sm font-bold tracking-wide text-clue-across-text uppercase"
            >
                <ArrowRight class="size-4" aria-hidden="true" />
                <span>Mendatar</span>
            </h2>
            <ul class="space-y-1.5">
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
                class="mb-3 flex items-center gap-2 text-sm font-bold tracking-wide text-clue-down-text uppercase"
            >
                <ArrowDown class="size-4" aria-hidden="true" />
                <span>Menurun</span>
            </h2>
            <ul class="space-y-1.5">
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
