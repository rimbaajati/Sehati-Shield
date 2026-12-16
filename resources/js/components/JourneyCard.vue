<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ArrowRight, CheckCircle2, Lock } from '@lucide/vue';
import { ref } from 'vue';
import type { JourneyStep } from '@/types/journey';

const props = defineProps<{
    step: JourneyStep;
    stepNumber: number;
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
            'rounded-[var(--radius-card)] border-2 p-4 transition',
            step.status === 'selesai'
                ? 'border-status-done-border bg-status-done-bg/80 shadow-[var(--shadow-card)]'
                : step.status === 'berjalan'
                  ? 'border-cartoon-outline bg-card shadow-[var(--shadow-card)]'
                  : 'border-status-locked-border bg-status-locked-bg/90',
        ]"
        :data-test="`journey-card-${step.key}`"
    >
        <div class="flex items-start justify-between gap-3">
            <div class="flex min-w-0 items-start gap-3">
                <div
                    :class="[
                        'flex size-11 shrink-0 items-center justify-center rounded-xl border-2 text-sm font-bold',
                        step.status === 'selesai'
                            ? 'border-status-done-border bg-status-done-bg text-status-done-text'
                            : step.status === 'berjalan'
                              ? 'border-status-active-border bg-status-active-bg text-status-active-text'
                              : 'border-status-locked-border bg-card text-status-locked-text',
                    ]"
                    aria-hidden="true"
                >
                    <CheckCircle2
                        v-if="step.status === 'selesai'"
                        class="size-5"
                    />
                    <Lock
                        v-else-if="step.status === 'terkunci'"
                        class="size-5"
                    />
                    <span v-else>{{ stepNumber }}</span>
                </div>

                <div class="min-w-0 space-y-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <span
                            :class="[
                                'inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold',
                                step.status === 'selesai'
                                    ? 'border-status-done-border bg-status-done-bg text-status-done-text'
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
                        <span class="text-xs text-text-muted">
                            {{ step.progressText }}
                        </span>
                    </div>

                    <h3 class="text-base font-semibold text-foreground">
                        {{ step.label }}
                    </h3>
                </div>
            </div>

            <div class="shrink-0">
                <Link
                    v-if="step.status === 'berjalan'"
                    :href="step.href"
                    class="sehati-btn-primary inline-flex min-h-[44px] items-center gap-1.5 rounded-xl px-4 py-2 text-sm font-semibold"
                    :data-test="`journey-action-${step.key}`"
                >
                    <span>Lanjut</span>
                    <ArrowRight class="size-4" aria-hidden="true" />
                </Link>

                <Link
                    v-else-if="step.status === 'selesai'"
                    :href="step.href"
                    class="inline-flex min-h-[44px] items-center gap-1.5 rounded-xl border border-status-done-border bg-card px-3.5 py-2 text-xs font-semibold text-status-done-text transition hover:bg-status-done-bg"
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
                    class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center gap-1.5 rounded-xl border border-status-locked-border bg-card px-3.5 py-2 text-xs font-semibold text-status-locked-text transition hover:bg-secondary"
                    :data-test="`journey-locked-btn-${step.key}`"
                >
                    <Lock class="size-4" aria-hidden="true" />
                    <span>Terkunci</span>
                </button>
            </div>
        </div>

        <p
            v-if="
                step.status === 'terkunci' &&
                showLockedReason &&
                step.lockedReason
            "
            :id="`locked-reason-${step.key}`"
            role="status"
            aria-live="polite"
            class="mt-3 rounded-xl border border-status-locked-border bg-card px-3.5 py-2.5 text-xs leading-relaxed text-text-secondary"
            :data-test="`journey-locked-reason-${step.key}`"
        >
            {{ step.lockedReason }}
        </p>
    </article>
</template>
