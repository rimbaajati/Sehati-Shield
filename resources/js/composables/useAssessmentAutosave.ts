import { http } from '@inertiajs/vue3';
import { computed, onMounted, onUnmounted, reactive, ref } from 'vue';
import type { AssessmentAnswersMap, AutosaveStatus } from '@/types/assessment';

export type AutosavePayload = {
    item_number: number;
    value: number;
};

export type AutosaveTransport = (payload: AutosavePayload) => Promise<unknown>;

export type UseAssessmentAutosaveOptions = {
    answerUrl: string;
    initialAnswers: AssessmentAnswersMap;
    transport?: AutosaveTransport;
    backoffDelaysMs?: number[];
};

const DEFAULT_BACKOFF_MS = [1500, 3000, 6000, 12000];

export function useAssessmentAutosave(options: UseAssessmentAutosaveOptions) {
    const answers = reactive<AssessmentAnswersMap>({
        ...options.initialAnswers,
    });
    const pendingItems = reactive<Record<number, number>>({});
    const inFlightItem = ref<number | null>(null);
    const saveStatus = ref<AutosaveStatus>(
        Object.keys(options.initialAnswers).length > 0 ? 'saved' : 'idle',
    );
    const errorMessage = ref<string | null>(null);
    const retryAttempt = ref(0);

    let retryTimer: ReturnType<typeof setTimeout> | null = null;
    let isFlushing = false;
    let isDisposed = false;

    const backoffDelays = options.backoffDelaysMs ?? DEFAULT_BACKOFF_MS;

    const transport: AutosaveTransport =
        options.transport ??
        ((payload: AutosavePayload) =>
            http.getClient().request({
                url: options.answerUrl,
                method: 'put',
                data: payload,
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            }));

    const hasUnsavedChanges = computed(
        () =>
            inFlightItem.value !== null || Object.keys(pendingItems).length > 0,
    );

    const answeredCount = computed(() => Object.keys(answers).length);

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

    const flushPending = async (): Promise<void> => {
        if (isFlushing || isDisposed) {
            return;
        }

        isFlushing = true;

        try {
            while (!isDisposed) {
                const pendingKeys = Object.keys(pendingItems);
                if (pendingKeys.length === 0) {
                    break;
                }

                const itemNumber = Number(pendingKeys[0]);
                const valueToSend = pendingItems[itemNumber];

                inFlightItem.value = itemNumber;
                saveStatus.value = 'saving';
                errorMessage.value = null;

                try {
                    await transport({
                        item_number: itemNumber,
                        value: valueToSend,
                    });

                    // Hapus dari antrean hanya jika tidak ada nilai baru yang dipilih selama pengiriman.
                    if (pendingItems[itemNumber] === valueToSend) {
                        delete pendingItems[itemNumber];
                    }

                    retryAttempt.value = 0;
                    inFlightItem.value = null;

                    if (Object.keys(pendingItems).length === 0) {
                        saveStatus.value = 'saved';
                    }
                } catch {
                    inFlightItem.value = null;
                    saveStatus.value = 'error';
                    errorMessage.value =
                        'Belum tersimpan, mencoba lagi otomatis saat koneksi stabil.';
                    scheduleRetry();
                    break;
                }
            }
        } finally {
            isFlushing = false;
        }
    };

    const selectAnswer = (itemNumber: number, value: number): void => {
        clearRetryTimer();
        answers[itemNumber] = value;
        pendingItems[itemNumber] = value;
        retryAttempt.value = 0;
        errorMessage.value = null;
        saveStatus.value = 'saving';

        void flushPending();
    };

    const retryNow = (): void => {
        clearRetryTimer();
        if (Object.keys(pendingItems).length > 0) {
            void flushPending();
        }
    };

    const handleOnline = () => {
        if (hasUnsavedChanges.value) {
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
        clearRetryTimer();
        if (typeof window !== 'undefined') {
            window.removeEventListener('online', handleOnline);
        }
    });

    return {
        answers,
        saveStatus,
        hasUnsavedChanges,
        errorMessage,
        answeredCount,
        selectAnswer,
        retryNow,
    };
}
