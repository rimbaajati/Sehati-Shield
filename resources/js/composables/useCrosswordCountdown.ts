import { computed, onUnmounted, ref } from 'vue';

export type UseCrosswordCountdownOptions = {
    initialSeconds: number;
    onFiveSecondTick?: (secondsRemaining: number) => void;
    onTimeout: () => Promise<void> | void;
};

export function useCrosswordCountdown(options: UseCrosswordCountdownOptions) {
    const durationSeconds = ref(
        Math.max(1, Math.round(options.initialSeconds)),
    );
    const secondsLeft = ref(durationSeconds.value);
    const isRunning = ref(false);
    const isTimingOut = ref(false);
    let timerHandle: ReturnType<typeof setInterval> | null = null;

    const formattedTimer = computed(() => {
        const mins = Math.floor(secondsLeft.value / 60);
        const secs = secondsLeft.value % 60;
        return `${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
    });

    const formattedVerboseTimer = computed(() => {
        const mins = Math.floor(secondsLeft.value / 60);
        const secs = secondsLeft.value % 60;
        return `${mins} menit ${String(secs).padStart(2, '0')} detik`;
    });

    const isLowTime = computed(() => secondsLeft.value <= 30);

    const stop = () => {
        if (timerHandle !== null) {
            clearInterval(timerHandle);
            timerHandle = null;
        }
        isRunning.value = false;
    };

    const start = () => {
        if (
            timerHandle !== null ||
            isTimingOut.value ||
            secondsLeft.value <= 0
        ) {
            return;
        }

        isRunning.value = true;
        timerHandle = setInterval(() => {
            if (secondsLeft.value > 1) {
                secondsLeft.value -= 1;
                if (secondsLeft.value <= 5) {
                    options.onFiveSecondTick?.(secondsLeft.value);
                }
                return;
            }

            secondsLeft.value = 0;
            stop();
            isTimingOut.value = true;
            void Promise.resolve(options.onTimeout()).finally(() => {
                isTimingOut.value = false;
            });
        }, 1000);
    };

    const reset = (newDurationSeconds?: number) => {
        stop();
        if (typeof newDurationSeconds === 'number') {
            durationSeconds.value = Math.max(1, Math.round(newDurationSeconds));
        }
        secondsLeft.value = durationSeconds.value;
        isTimingOut.value = false;
    };

    onUnmounted(stop);

    return {
        durationSeconds,
        secondsLeft,
        formattedTimer,
        formattedVerboseTimer,
        isRunning,
        isLowTime,
        isTimingOut,
        start,
        stop,
        reset,
    };
}
