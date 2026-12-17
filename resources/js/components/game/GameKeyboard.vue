<script setup lang="ts">
import { ArrowLeftRight, Delete } from '@lucide/vue';

defineProps<{
    disabled?: boolean;
    activeDirection?: 'mendatar' | 'menurun';
}>();

const emit = defineEmits<{
    letter: [char: string];
    backspace: [];
    toggleDirection: [];
}>();

const rows = [
    ['Q', 'W', 'E', 'R', 'T', 'Y', 'U', 'I', 'O', 'P'],
    ['A', 'S', 'D', 'F', 'G', 'H', 'J', 'K', 'L'],
    ['Z', 'X', 'C', 'V', 'B', 'N', 'M'],
];
</script>

<template>
    <div
        class="sehati-card space-y-1.5 bg-bg-muted/85 p-2 sm:p-3"
        role="group"
        aria-label="Papan ketik layar teka-teki silang"
        data-test="tts-game-keyboard"
    >
        <div
            v-for="(row, rowIdx) in rows"
            :key="`kb-row-${rowIdx}`"
            class="flex items-center justify-center gap-1 sm:gap-1.5"
        >
            <button
                v-if="rowIdx === 2"
                type="button"
                :disabled="disabled"
                :aria-label="`Ganti arah ke ${activeDirection === 'mendatar' ? 'menurun' : 'mendatar'}`"
                class="inline-flex min-h-[42px] min-w-[44px] items-center justify-center gap-1 rounded-xl border-2 border-cartoon-outline bg-info-bg px-2 text-xs font-bold text-info-text shadow-[0_3px_0_var(--color-info-border)] transition hover:opacity-90 active:translate-y-0.5 disabled:cursor-not-allowed disabled:opacity-50 sm:px-3"
                data-test="tts-kb-direction"
                @click="emit('toggleDirection')"
            >
                <ArrowLeftRight class="size-4" aria-hidden="true" />
                <span class="hidden sm:inline">Arah</span>
            </button>

            <button
                v-for="keyChar in row"
                :key="keyChar"
                type="button"
                :disabled="disabled"
                :aria-label="`Ketik huruf ${keyChar}`"
                :data-test="`tts-kb-key-${keyChar}`"
                class="inline-flex min-h-[42px] min-w-[28px] flex-1 items-center justify-center rounded-xl border-2 border-cartoon-outline bg-card font-display text-sm font-bold text-foreground shadow-[0_3px_0_var(--color-card-lip)] transition hover:bg-secondary active:translate-y-0.5 disabled:cursor-not-allowed disabled:opacity-50 sm:max-w-[42px] sm:text-base"
                @click="emit('letter', keyChar)"
            >
                {{ keyChar }}
            </button>

            <button
                v-if="rowIdx === 2"
                type="button"
                :disabled="disabled"
                aria-label="Hapus huruf"
                class="inline-flex min-h-[42px] min-w-[46px] items-center justify-center gap-1 rounded-xl border-2 border-cartoon-outline bg-danger-bg px-2.5 text-xs font-bold text-danger-text shadow-[0_3px_0_var(--color-danger-border)] transition hover:opacity-90 active:translate-y-0.5 disabled:cursor-not-allowed disabled:opacity-50 sm:px-3"
                data-test="tts-kb-backspace"
                @click="emit('backspace')"
            >
                <Delete class="size-4" aria-hidden="true" />
                <span class="sr-only">Hapus</span>
            </button>
        </div>
    </div>
</template>
