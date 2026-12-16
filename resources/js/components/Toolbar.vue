<script setup lang="ts">
import {
    AlertTriangle,
    CheckCheck,
    CheckCircle2,
    CloudOff,
    Eye,
    Lightbulb,
    Loader2,
    RotateCcw,
} from '@lucide/vue';
import { ref } from 'vue';
import type { AutosaveStatus } from '@/types/assessment';

const props = defineProps<{
    saveStatus: AutosaveStatus;
    saveErrorMessage: string | null;
    canRunServerActions: boolean;
    hintsRemaining: number;
    hintLimit: number;
    revealed: boolean;
    completed: boolean;
    hasSelectedCell: boolean;
    actionBusy: boolean;
}>();

const emit = defineEmits<{
    check: [];
    hint: [];
    reveal: [];
    reset: [];
    retrySave: [];
}>();

const pendingConfirm = ref<'reveal' | 'reset' | null>(null);

const openRevealConfirm = () => {
    pendingConfirm.value = 'reveal';
};

const openResetConfirm = () => {
    pendingConfirm.value = 'reset';
};

const cancelConfirm = () => {
    pendingConfirm.value = null;
};

const confirmAction = () => {
    const action = pendingConfirm.value;
    pendingConfirm.value = null;
    if (action === 'reveal') {
        emit('reveal');
    } else if (action === 'reset') {
        emit('reset');
    }
};
</script>

<template>
    <section
        aria-label="Alat bantu permainan TTS"
        class="sehati-card space-y-3 p-3.5 sm:p-4"
        data-test="tts-toolbar"
    >
        <div
            class="flex flex-wrap items-center justify-between gap-2 text-xs"
            aria-live="polite"
            data-test="tts-save-status"
        >
            <div class="flex items-center gap-1.5">
                <template v-if="saveStatus === 'saving'">
                    <Loader2
                        class="size-3.5 animate-spin text-status-active-text"
                        aria-hidden="true"
                    />
                    <span class="font-medium text-status-active-text">
                        Menyimpan isian...
                    </span>
                </template>
                <template v-else-if="saveStatus === 'error'">
                    <CloudOff
                        class="size-3.5 text-danger-text"
                        aria-hidden="true"
                    />
                    <span class="font-medium text-danger-text">
                        {{
                            saveErrorMessage ??
                            'Belum tersimpan, mencoba lagi otomatis'
                        }}
                    </span>
                </template>
                <template v-else-if="saveStatus === 'saved'">
                    <CheckCircle2
                        class="size-3.5 text-status-done-text"
                        aria-hidden="true"
                    />
                    <span class="font-medium text-status-done-text">
                        Tersimpan
                    </span>
                </template>
                <template v-else>
                    <span class="text-text-muted">
                        Isian otomatis tersimpan saat kamu mengetik.
                    </span>
                </template>
            </div>

            <button
                v-if="saveStatus === 'error'"
                type="button"
                class="inline-flex min-h-[44px] items-center justify-center rounded-xl border border-danger-border bg-danger-bg px-3 py-1.5 text-xs font-semibold text-danger-text transition hover:opacity-90"
                data-test="tts-retry-save-btn"
                @click="emit('retrySave')"
            >
                Coba lagi
            </button>
        </div>

        <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">
            <button
                type="button"
                :disabled="
                    !props.canRunServerActions ||
                    props.actionBusy ||
                    props.revealed
                "
                class="inline-flex min-h-[44px] items-center justify-center gap-1.5 rounded-xl border-2 border-cartoon-outline bg-card px-3 py-2 text-xs font-bold text-foreground shadow-[0_3px_0_var(--color-card-lip)] transition hover:bg-secondary active:translate-y-0.5 disabled:cursor-not-allowed disabled:opacity-50 sm:text-sm"
                data-test="tts-check-btn"
                @click="emit('check')"
            >
                <CheckCheck class="size-4 text-primary" aria-hidden="true" />
                <span>Periksa</span>
            </button>

            <button
                type="button"
                :disabled="
                    !props.canRunServerActions ||
                    props.actionBusy ||
                    props.revealed ||
                    props.hintsRemaining <= 0 ||
                    !props.hasSelectedCell
                "
                class="inline-flex min-h-[44px] items-center justify-center gap-1.5 rounded-xl border-2 border-cartoon-outline bg-warning-bg px-3 py-2 text-xs font-bold text-warning-text shadow-[0_3px_0_var(--color-warning-border)] transition hover:opacity-90 active:translate-y-0.5 disabled:cursor-not-allowed disabled:opacity-50 sm:text-sm"
                data-test="tts-hint-btn"
                @click="emit('hint')"
            >
                <Lightbulb class="size-4" aria-hidden="true" />
                <span>Hint ({{ hintsRemaining }}/{{ hintLimit }})</span>
            </button>

            <button
                type="button"
                :disabled="props.actionBusy || props.revealed"
                class="inline-flex min-h-[44px] items-center justify-center gap-1.5 rounded-xl border-2 border-cartoon-outline bg-info-bg px-3 py-2 text-xs font-bold text-info-text shadow-[0_3px_0_var(--color-info-border)] transition hover:opacity-90 active:translate-y-0.5 disabled:cursor-not-allowed disabled:opacity-50 sm:text-sm"
                data-test="tts-reveal-btn"
                @click="openRevealConfirm"
            >
                <Eye class="size-4" aria-hidden="true" />
                <span>Tampilkan Jawaban</span>
            </button>

            <button
                type="button"
                :disabled="props.actionBusy"
                class="inline-flex min-h-[44px] items-center justify-center gap-1.5 rounded-xl border-2 border-cartoon-outline bg-secondary px-3 py-2 text-xs font-bold text-foreground shadow-[0_3px_0_var(--color-card-lip)] transition hover:bg-muted active:translate-y-0.5 disabled:cursor-not-allowed disabled:opacity-50 sm:text-sm"
                data-test="tts-reset-btn"
                @click="openResetConfirm"
            >
                <RotateCcw class="size-4" aria-hidden="true" />
                <span>Ulangi</span>
            </button>
        </div>

        <div
            v-if="pendingConfirm !== null"
            role="region"
            aria-label="Konfirmasi tindakan TTS"
            class="space-y-3 rounded-xl border border-warning-border bg-warning-bg p-3.5 text-sm text-warning-text"
            data-test="tts-confirm-panel"
        >
            <div class="flex items-start gap-2">
                <AlertTriangle
                    class="mt-0.5 size-4 shrink-0"
                    aria-hidden="true"
                />
                <p v-if="pendingConfirm === 'reveal'" class="leading-relaxed">
                    TTS baru dihitung selesai setelah kamu mengosongkan papan
                    dan mengisinya sendiri. Yakin ingin menampilkan seluruh
                    jawaban?
                </p>
                <p v-else class="leading-relaxed">
                    Mengulang akan mengosongkan seluruh kotak papan dan mereset
                    isian serta jatah hint ke awal.
                    <span v-if="completed">
                        Status selesai TTS kamu tetap tersimpan.
                    </span>
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <button
                    type="button"
                    class="sehati-btn-primary inline-flex min-h-[44px] items-center justify-center rounded-xl px-4 py-2 text-xs font-semibold sm:text-sm"
                    data-test="tts-confirm-accept-btn"
                    @click="confirmAction"
                >
                    {{
                        pendingConfirm === 'reveal'
                            ? 'Ya, tampilkan jawaban'
                            : 'Ya, kosongkan papan'
                    }}
                </button>
                <button
                    type="button"
                    class="inline-flex min-h-[44px] items-center justify-center rounded-xl border border-border bg-card px-4 py-2 text-xs font-semibold text-foreground sm:text-sm"
                    data-test="tts-confirm-cancel-btn"
                    @click="cancelConfirm"
                >
                    Batal
                </button>
            </div>
        </div>
    </section>
</template>
