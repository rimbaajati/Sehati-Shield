<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ArrowRight, Lock } from '@lucide/vue';
import { ref } from 'vue';
import CartoonIcon from '@/components/CartoonIcon.vue';
import type { JourneyStep } from '@/types/journey';

const props = defineProps<{
    step: JourneyStep;
    stepNumber: number;
    imageUrl?: string;
    imageAlt?: string;
}>();

const showLockedReason = ref(false);

const toggleLockedReason = () => {
    if (props.step.status === 'terkunci') {
        showLockedReason.value = !showLockedReason.value;
    }
};
</script>

<template>
    <article
        :class="[
            'flex h-full min-w-0 flex-col justify-between gap-3 rounded-[var(--radius-card)] border-2 p-3.5 transition',
            step.status === 'selesai'
                ? 'border-status-done-border bg-status-done-bg/85 shadow-[var(--shadow-card)]'
                : step.status === 'berjalan'
                  ? 'border-cartoon-outline bg-card shadow-[var(--shadow-card)]'
                  : 'border-status-locked-border bg-status-locked-bg/90',
        ]"
        :data-test="`journey-card-${step.key}`"
    >
        <div
            :class="[
                imageUrl
                    ? 'flex items-center gap-3 sm:flex-col sm:items-stretch sm:gap-3'
                    : 'space-y-3',
            ]"
        >
            <div
                v-if="imageUrl"
                class="relative h-20 w-24 shrink-0 overflow-hidden rounded-xl border-2 border-cartoon-outline bg-secondary sm:aspect-[16/10] sm:h-auto sm:w-full sm:rounded-2xl"
            >
                <img
                    :src="imageUrl"
                    :alt="imageAlt ?? step.label"
                    loading="lazy"
                    class="size-full object-cover"
                    :class="
                        step.status === 'terkunci'
                            ? 'opacity-70 grayscale-[35%]'
                            : ''
                    "
                />
            </div>

            <div class="min-w-0 flex-1 space-y-1.5">
                <div class="flex items-center justify-between gap-2">
                    <div
                        :class="[
                            'flex size-8 shrink-0 items-center justify-center rounded-xl border-2 text-xs font-bold sm:size-9 sm:text-sm',
                            step.status === 'selesai'
                                ? 'border-status-done-border bg-card text-status-done-text'
                                : step.status === 'berjalan'
                                  ? 'border-status-active-border bg-status-active-bg text-status-active-text'
                                  : 'border-status-locked-border bg-card text-status-locked-text',
                        ]"
                        aria-hidden="true"
                    >
                        <CartoonIcon
                            v-if="step.status === 'selesai'"
                            name="check"
                            size-class="size-5"
                        />
                        <CartoonIcon
                            v-else-if="step.status === 'terkunci'"
                            name="lock"
                            size-class="size-4"
                        />
                        <span v-else>{{ stepNumber }}</span>
                    </div>

                    <span
                        :class="[
                            'inline-flex items-center rounded-full border px-2.5 py-0.5 text-[11px] font-bold sm:text-xs',
                            step.status === 'selesai'
                                ? 'border-status-done-border bg-card text-status-done-text'
                                : step.status === 'berjalan'
                                  ? 'border-status-active-border bg-status-active-bg text-status-active-text'
                                  : 'border-status-locked-border bg-card text-status-locked-text',
                        ]"
                    >
                        {{
                            step.status === 'selesai'
                                ? 'Selesai'
                                : step.status === 'berjalan'
                                  ? 'Berjalan'
                                  : 'Terkunci'
                        }}
                    </span>
                </div>

                <div class="space-y-0.5">
                    <h3
                        class="text-sm leading-snug font-extrabold text-foreground sm:text-base"
                    >
                        {{ step.label }}
                    </h3>
                    <p class="text-xs leading-relaxed text-text-muted">
                        {{ step.progressText }}
                    </p>
                </div>
            </div>
        </div>

        <div class="space-y-2 pt-0.5">
            <Link
                v-if="step.status === 'berjalan'"
                :href="step.href"
                class="sehati-btn-primary inline-flex min-h-[44px] w-full items-center justify-center gap-1.5 rounded-xl px-4 py-2 text-sm font-semibold"
                :data-test="`journey-action-${step.key}`"
            >
                <span>Lanjut</span>
                <ArrowRight class="size-4" aria-hidden="true" />
            </Link>

            <Link
                v-else-if="step.status === 'selesai'"
                :href="step.href"
                class="inline-flex min-h-[44px] w-full items-center justify-center gap-1.5 rounded-xl border-2 border-status-done-border bg-card px-3.5 py-2 text-xs font-bold text-status-done-text shadow-[0_3px_0_var(--color-status-done-border)] transition hover:bg-status-done-bg active:translate-y-0.5"
                :data-test="`journey-action-${step.key}`"
            >
                <span>Lihat</span>
            </Link>

            <button
                v-else
                type="button"
                @click="toggleLockedReason"
                :aria-expanded="showLockedReason"
                :aria-controls="`locked-reason-${step.key}`"
                class="inline-flex min-h-[44px] w-full min-w-[44px] items-center justify-center gap-1.5 rounded-xl border-2 border-status-locked-border bg-card px-3.5 py-2 text-xs font-bold text-status-locked-text transition hover:bg-secondary"
                :data-test="`journey-locked-btn-${step.key}`"
            >
                <Lock class="size-4" aria-hidden="true" />
                <span>Terkunci</span>
            </button>

            <p
                v-if="
                    step.status === 'terkunci' &&
                    showLockedReason &&
                    step.lockedReason
                "
                :id="`locked-reason-${step.key}`"
                role="status"
                aria-live="polite"
                class="rounded-xl border border-status-locked-border bg-card px-3 py-2 text-xs leading-relaxed text-text-secondary"
                :data-test="`journey-locked-reason-${step.key}`"
            >
                {{ step.lockedReason }}
            </p>
        </div>
    </article>
</template>
