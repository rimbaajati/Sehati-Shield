<script setup lang="ts">
import { computed } from 'vue';

const props = withDefaults(
    defineProps<{
        value: number;
        label?: string;
    }>(),
    {
        label: 'Progres Perjalanan Belajarmu',
    },
);

const clampedValue = computed(() =>
    Math.min(100, Math.max(0, Math.round(props.value))),
);
</script>

<template>
    <div class="space-y-2">
        <div
            class="flex items-center justify-between gap-2 text-xs font-semibold"
        >
            <span class="text-foreground">{{ label }}</span>
            <span class="text-primary" data-test="progress-percent">
                {{ clampedValue }}%
            </span>
        </div>

        <div
            role="progressbar"
            :aria-label="label"
            aria-valuemin="0"
            aria-valuemax="100"
            :aria-valuenow="clampedValue"
            :aria-valuetext="`${clampedValue}% selesai`"
            class="h-4 w-full overflow-hidden rounded-full border-2 border-cartoon-outline bg-secondary p-0.5"
        >
            <div
                class="sehati-progress-fill h-full rounded-full transition-all duration-300"
                :style="{ width: `${clampedValue}%` }"
            />
        </div>
    </div>
</template>
