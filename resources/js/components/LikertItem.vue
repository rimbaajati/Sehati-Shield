<script setup lang="ts">
import { Check } from '@lucide/vue';
import { computed } from 'vue';
import type {
    AssessmentItemData,
    AssessmentScale,
    AutosaveStatus,
} from '@/types/assessment';

const props = withDefaults(
    defineProps<{
        item: AssessmentItemData;
        scale: AssessmentScale;
        modelValue?: number;
        saveStatus?: AutosaveStatus;
        errorMessage?: string | null;
        disabled?: boolean;
    }>(),
    {
        modelValue: undefined,
        saveStatus: 'idle',
        errorMessage: null,
        disabled: false,
    },
);

const emit = defineEmits<{
    (e: 'update:modelValue', value: number): void;
}>();

const options = computed(() => {
    const list: Array<{ value: number; label: string }> = [];
    for (let v = props.scale.min; v <= props.scale.max; v += 1) {
        const labelIndex = v - props.scale.min;
        list.push({
            value: v,
            label: props.scale.labels[labelIndex] ?? `Skala ${v}`,
        });
    }
    return list;
});

const legendId = computed(() => `assessment-legend-${props.item.item_number}`);
const radioGroupName = computed(
    () => `assessment-item-${props.item.item_number}`,
);

const statusText = computed(() => {
    if (props.saveStatus === 'saving') {
        return 'Menyimpan jawaban...';
    }
    if (props.saveStatus === 'saved') {
        return 'Tersimpan';
    }
    if (props.saveStatus === 'error') {
        return props.errorMessage || 'Belum tersimpan, mencoba lagi';
    }
    return '';
});

const onSelect = (value: number) => {
    if (!props.disabled) {
        emit('update:modelValue', value);
    }
};
</script>

<template>
    <div class="space-y-4">
        <fieldset class="space-y-4">
            <legend
                :id="legendId"
                class="text-base leading-relaxed font-semibold text-foreground sm:text-lg"
            >
                {{ item.statement }}
            </legend>

            <div
                role="radiogroup"
                :aria-labelledby="legendId"
                class="flex flex-col gap-2.5"
            >
                <label
                    v-for="opt in options"
                    :key="opt.value"
                    :for="`${radioGroupName}-${opt.value}`"
                    :class="[
                        'flex min-h-[48px] w-full items-center justify-between gap-3 rounded-xl border px-3.5 py-3 text-sm transition focus-within:ring-2 focus-within:ring-ring focus-within:ring-offset-2',
                        modelValue === opt.value
                            ? 'border-status-active-border bg-status-active-bg font-semibold text-status-active-text shadow-xs'
                            : 'border-border bg-card text-foreground hover:bg-secondary/70',
                        disabled
                            ? 'cursor-not-allowed opacity-60'
                            : 'cursor-pointer',
                    ]"
                    :data-test="`likert-option-${opt.value}`"
                >
                    <span class="flex min-w-0 items-center gap-3">
                        <input
                            :id="`${radioGroupName}-${opt.value}`"
                            type="radio"
                            :name="radioGroupName"
                            :value="opt.value"
                            :checked="modelValue === opt.value"
                            :disabled="disabled"
                            class="sr-only"
                            @change="onSelect(opt.value)"
                        />

                        <span
                            :class="[
                                'flex size-8 shrink-0 items-center justify-center rounded-lg border text-xs font-bold',
                                modelValue === opt.value
                                    ? 'border-primary bg-primary text-primary-foreground'
                                    : 'border-border bg-secondary text-secondary-foreground',
                            ]"
                            aria-hidden="true"
                        >
                            {{ opt.value }}
                        </span>

                        <span class="leading-snug">{{ opt.label }}</span>
                    </span>

                    <span
                        v-if="modelValue === opt.value"
                        class="inline-flex shrink-0 items-center gap-1 rounded-full border border-status-active-border bg-card px-2.5 py-0.5 text-xs font-semibold text-status-active-text"
                        data-test="likert-selected-badge"
                    >
                        <Check class="size-3.5" aria-hidden="true" />
                        <span>Dipilih</span>
                    </span>
                </label>
            </div>
        </fieldset>

        <div
            aria-live="polite"
            class="min-h-[24px] text-xs font-medium"
            data-test="autosave-status"
        >
            <span v-if="saveStatus === 'saved'" class="text-status-done-text">
                {{ statusText }}
            </span>
            <span v-else-if="saveStatus === 'saving'" class="text-text-muted">
                {{ statusText }}
            </span>
            <span v-else-if="saveStatus === 'error'" class="text-danger-text">
                {{ statusText }}
            </span>
        </div>
    </div>
</template>
