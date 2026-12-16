<script setup lang="ts">
import { Check } from '@lucide/vue';
import { computed } from 'vue';
import type { QuizQuestionPublic } from '@/types/module';

const props = withDefaults(
    defineProps<{
        question: QuizQuestionPublic;
        modelValue?: number;
        disabled?: boolean;
    }>(),
    {
        modelValue: undefined,
        disabled: false,
    },
);

const emit = defineEmits<{
    (e: 'update:modelValue', value: number): void;
}>();

const legendId = computed(() => `quiz-legend-${props.question.id}`);
const radioGroupName = computed(() => `quiz-question-${props.question.id}`);

const optionLetters = ['A', 'B', 'C', 'D', 'E', 'F'];

const onSelect = (index: number) => {
    if (!props.disabled) {
        emit('update:modelValue', index);
    }
};
</script>

<template>
    <fieldset class="space-y-4">
        <legend
            :id="legendId"
            class="text-base leading-relaxed font-semibold text-foreground sm:text-lg"
        >
            {{ question.question }}
        </legend>

        <div
            role="radiogroup"
            :aria-labelledby="legendId"
            class="flex flex-col gap-2.5"
        >
            <label
                v-for="(optionText, index) in question.options"
                :key="index"
                :for="`${radioGroupName}-${index}`"
                :class="[
                    'flex min-h-[48px] w-full items-center justify-between gap-3 rounded-xl border px-3.5 py-3 text-sm transition focus-within:ring-2 focus-within:ring-ring focus-within:ring-offset-2',
                    modelValue === index
                        ? 'border-status-active-border bg-status-active-bg font-semibold text-status-active-text shadow-xs'
                        : 'border-border bg-card text-foreground hover:bg-secondary/70',
                    disabled
                        ? 'cursor-not-allowed opacity-60'
                        : 'cursor-pointer',
                ]"
                :data-test="`choice-option-${index}`"
            >
                <span class="flex min-w-0 items-center gap-3">
                    <input
                        :id="`${radioGroupName}-${index}`"
                        type="radio"
                        :name="radioGroupName"
                        :value="index"
                        :checked="modelValue === index"
                        :disabled="disabled"
                        class="sr-only"
                        @change="onSelect(index)"
                    />

                    <span
                        :class="[
                            'flex size-8 shrink-0 items-center justify-center rounded-lg border text-xs font-bold',
                            modelValue === index
                                ? 'border-primary bg-primary text-primary-foreground'
                                : 'border-border bg-secondary text-secondary-foreground',
                        ]"
                        aria-hidden="true"
                    >
                        {{ optionLetters[index] ?? index + 1 }}
                    </span>

                    <span class="leading-snug">{{ optionText }}</span>
                </span>

                <span
                    v-if="modelValue === index"
                    class="inline-flex shrink-0 items-center gap-1 rounded-full border border-status-active-border bg-card px-2.5 py-0.5 text-xs font-semibold text-status-active-text"
                    data-test="choice-selected-badge"
                >
                    <Check class="size-3.5" aria-hidden="true" />
                    <span>Dipilih</span>
                </span>
            </label>
        </div>
    </fieldset>
</template>
