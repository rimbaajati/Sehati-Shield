import { http } from '@inertiajs/vue3';
import { computed, onMounted, onUnmounted, reactive, ref } from 'vue';
import { parseHttpJson } from '@/lib/utils';
import type { AutosaveStatus } from '@/types/assessment';
import type { CrosswordEntriesMap, CrosswordFactItem } from '@/types/crossword';

export type CrosswordAutosavePayload = {
    entries: Record<string, string | null>;
};

export type CrosswordAutosaveResponse = {
    saved?: boolean;
    entries?: CrosswordEntriesMap | [];
    selesai?: boolean;
    completed?: boolean;
    revealed?: boolean;
    hintsRemaining?: number;
    allFilled?: boolean;
    passed?: boolean;
    timedOut?: boolean;
    correctWords?: number;
    totalWords?: number;
    percent?: number;
    passingPercent?: number;
    correctCells?: string[];
    incorrectCells?: string[];
    facts?: CrosswordFactItem[];
};

export type CrosswordAutosaveTransport = (
    payload: CrosswordAutosavePayload,
) => Promise<CrosswordAutosaveResponse>;

export type UseCrosswordAutosaveOptions = {
    fillUrl: string;
    initialHasEntries?: boolean;
    transport?: CrosswordAutosaveTransport;
    debounceMs?: number;
    backoffDelaysMs?: number[];
    onSaved?: (response: CrosswordAutosaveResponse) => void;
};

const DEFAULT_DEBOUNCE_MS = 280;
const DEFAULT_BACKOFF_MS = [1500, 3000, 6000, 12000];

export function useCrosswordAutosave(options: UseCrosswordAutosaveOptions) {
    const pendingEntries = reactive<Record<string, string | null>>({});
    const inFlightEntries = reactive<Record<string, string | null>>({});
    const saveStatus = ref<AutosaveStatus>(
        options.initialHasEntries ? 'saved' : 'idle',
    );
    const errorMessage = ref<string | null>(null);
    const retryAttempt = ref(0);

    let debounceTimer: ReturnType<typeof setTimeout> | null = null;
    let retryTimer: ReturnType<typeof setTimeout> | null = null;
    let isFlushing = false;
    let isDisposed = false;

    const debounceMs = options.debounceMs ?? DEFAULT_DEBOUNCE_MS;
    const backoffDelays = options.backoffDelaysMs ?? DEFAULT_BACKOFF_MS;

    const transport: CrosswordAutosaveTransport =
        options.transport ??
        (async (payload: CrosswordAutosavePayload) => {
            const response = await http.getClient().request({
                url: options.fillUrl,
                method: 'put',
                data: payload,
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            return parseHttpJson<CrosswordAutosaveResponse>(response);
        });

    const hasUnsavedChanges = computed(
        () =>
            Object.keys(pendingEntries).length > 0 ||
            Object.keys(inFlightEntries).length > 0,
    );

    const canRunServerActions = computed(
        () => !hasUnsavedChanges.value && saveStatus.value !== 'error',
    );

    const clearDebounceTimer = () => {
        if (debounceTimer !== null) {
            clearTimeout(debounceTimer);
            debounceTimer = null;
        }
    };

    const clearRetryTimer = () => {
        if (retryTimer !== null) {
            clearTimeout(retryTimer);
            retryTimer = null;
        }
    };

    const scheduleRetry = () => {
        if (isDisposed) {
            return;
        }

        clearRetryTimer();
        const delayIndex = Math.min(
            retryAttempt.value,
            backoffDelays.length - 1,
        );
        const delay = backoffDelays[delayIndex] ?? 1500;
        retryAttempt.value += 1;

        retryTimer = setTimeout(() => {
            void flushPending();
        }, delay);
    };

    const flushPending = async (): Promise<boolean> => {
        clearDebounceTimer();

        if (isFlushing || isDisposed) {
            return false;
        }

        if (Object.keys(pendingEntries).length === 0) {
            return true;
        }

        isFlushing = true;

        try {
            while (!isDisposed && Object.keys(pendingEntries).length > 0) {
                const batch: Record<string, string | null> = {};
                for (const [key, val] of Object.entries(pendingEntries)) {
                    batch[key] = val;
                    inFlightEntries[key] = val;
                    delete pendingEntries[key];
                }

                saveStatus.value = 'saving';
                errorMessage.value = null;

                try {
                    const response = await transport({ entries: batch });

                    for (const key of Object.keys(inFlightEntries)) {
                        delete inFlightEntries[key];
                    }

                    retryAttempt.value = 0;

                    if (Object.keys(pendingEntries).length === 0) {
                        saveStatus.value = 'saved';
                    }

                    options.onSaved?.(response ?? {});
                } catch {
                    for (const [key, val] of Object.entries(batch)) {
                        if (!(key in pendingEntries)) {
                            pendingEntries[key] = val;
                        }
                        delete inFlightEntries[key];
                    }

                    saveStatus.value = 'error';
                    errorMessage.value =
                        'Belum tersimpan, mencoba lagi otomatis saat koneksi kembali.';
                    scheduleRetry();
                    return false;
                }
            }

            return true;
        } finally {
            isFlushing = false;
        }
    };

    const queueChange = (cellKey: string, value: string | null): void => {
        clearRetryTimer();
        clearDebounceTimer();
        pendingEntries[cellKey] = value;
        retryAttempt.value = 0;
        errorMessage.value = null;
        saveStatus.value = 'saving';

        if (debounceMs <= 0) {
            void flushPending();
            return;
        }

        debounceTimer = setTimeout(() => {
            void flushPending();
        }, debounceMs);
    };

    const retryNow = (): void => {
        clearRetryTimer();
        void flushPending();
    };

    const clearQueue = (): void => {
        clearDebounceTimer();
        clearRetryTimer();
        for (const key of Object.keys(pendingEntries)) {
            delete pendingEntries[key];
        }
        for (const key of Object.keys(inFlightEntries)) {
            delete inFlightEntries[key];
        }
        retryAttempt.value = 0;
        errorMessage.value = null;
        saveStatus.value = 'idle';
    };

    const handleOnline = () => {
        if (Object.keys(pendingEntries).length > 0) {
            retryNow();
        }
    };

    onMounted(() => {
        if (typeof window !== 'undefined') {
            window.addEventListener('online', handleOnline);
        }
    });

    onUnmounted(() => {
        isDisposed = true;
        clearDebounceTimer();
        clearRetryTimer();
        if (typeof window !== 'undefined') {
            window.removeEventListener('online', handleOnline);
        }
    });

    return {
        saveStatus,
        errorMessage,
        hasUnsavedChanges,
        canRunServerActions,
        queueChange,
        flushPending,
        retryNow,
        clearQueue,
    };
}
