import { http } from '@inertiajs/vue3';
import { computed, onMounted, onUnmounted, ref } from 'vue';
import { parseHttpJson } from '@/lib/utils';
import type { AutosaveStatus } from '@/types/assessment';

export type ModulePositionPayload = {
    card_number: number;
};

export type ModulePositionResponse = {
    saved?: boolean;
    last_card?: number;
    furthest_card?: number;
    can_start_quiz?: boolean;
};

export type ModulePositionTransport = (
    payload: ModulePositionPayload,
) => Promise<ModulePositionResponse>;

export type UseModulePositionAutosaveOptions = {
    positionUrl: string;
    initialLastCard: number;
    initialFurthestCard: number;
    initialCanStartQuiz: boolean;
    transport?: ModulePositionTransport;
    backoffDelaysMs?: number[];
};

const DEFAULT_BACKOFF_MS = [1500, 3000, 6000, 12000];

export function useModulePositionAutosave(
    options: UseModulePositionAutosaveOptions,
) {
    const lastSavedCard = ref<number>(options.initialLastCard);
    const furthestCard = ref<number>(options.initialFurthestCard);
    const canStartQuiz = ref<boolean>(options.initialCanStartQuiz);
    const pendingCard = ref<number | null>(null);
    const inFlightCard = ref<number | null>(null);
    const saveStatus = ref<AutosaveStatus>('idle');
    const errorMessage = ref<string | null>(null);
    const retryAttempt = ref(0);

    let retryTimer: ReturnType<typeof setTimeout> | null = null;
    let isFlushing = false;
    let isDisposed = false;

    const backoffDelays = options.backoffDelaysMs ?? DEFAULT_BACKOFF_MS;

    const transport: ModulePositionTransport =
        options.transport ??
        (async (payload: ModulePositionPayload) => {
            const response = await http.getClient().request({
                url: options.positionUrl,
                method: 'put',
                data: payload,
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            return parseHttpJson<ModulePositionResponse>(response);
        });

    const hasUnsavedChanges = computed(
        () => inFlightCard.value !== null || pendingCard.value !== null,
    );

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
            while (!isDisposed && pendingCard.value !== null) {
                const targetCard = pendingCard.value;
                inFlightCard.value = targetCard;
                saveStatus.value = 'saving';
                errorMessage.value = null;

                try {
                    const data = (await transport({
                        card_number: targetCard,
                    })) as ModulePositionResponse | undefined;

                    if (pendingCard.value === targetCard) {
                        pendingCard.value = null;
                    }

                    lastSavedCard.value = data?.last_card ?? targetCard;
                    furthestCard.value = Math.max(
                        furthestCard.value,
                        data?.furthest_card ?? targetCard,
                    );
                    if (typeof data?.can_start_quiz === 'boolean') {
                        canStartQuiz.value = data.can_start_quiz;
                    }

                    retryAttempt.value = 0;
                    inFlightCard.value = null;

                    if (pendingCard.value === null) {
                        saveStatus.value = 'saved';
                    }
                } catch {
                    inFlightCard.value = null;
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

    const savePosition = (cardNumber: number): void => {
        clearRetryTimer();
        pendingCard.value = cardNumber;
        retryAttempt.value = 0;
        errorMessage.value = null;
        saveStatus.value = 'saving';

        void flushPending();
    };

    const retryNow = (): void => {
        clearRetryTimer();
        if (pendingCard.value !== null) {
            void flushPending();
        }
    };

    const handleOnline = () => {
        if (pendingCard.value !== null) {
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
        lastSavedCard,
        furthestCard,
        canStartQuiz,
        saveStatus,
        hasUnsavedChanges,
        errorMessage,
        savePosition,
        retryNow,
    };
}
