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
            'flex h-full flex-col justify-between gap-3.5 rounded-[var(--radius-card)] border-2 p-4 transition',
            step.status === 'selesai'
                ? 'border-status-done-border bg-status-done-bg/85 shadow-[var(--shadow-card)]'
                : step.status === 'berjalan'
                  ? 'border-cartoon-outline bg-card shadow-[var(--shadow-card)]'
                  : 'border-status-locked-border bg-status-locked-bg/90',
        ]"
        :data-test="`journey-card-${step.key}`"
    >
        <div class="space-y-3">
            <div class="flex items-center justify-between gap-2">
                <div
                    :class="[
                        'flex size-10 shrink-0 items-center justify-center rounded-xl border-2 text-sm font-bold',
                        step.status === 'selesai'
                            ? 'border-status-done-border bg-card text-status-done-text'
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
                        class="size-4"
                    />
                    <span v-else>{{ stepNumber }}</span>
                </div>

                <span
                    :class="[
                        'inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-bold',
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

            <div class="space-y-1">
                <h3 class="text-base leading-snug font-bold text-foreground">
                    {{ step.label }}
                </h3>
                <p class="text-xs leading-relaxed text-text-muted">
                    {{ step.progressText }}
                </p>
            </div>
        </div>

        <div class="space-y-2 pt-1">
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
