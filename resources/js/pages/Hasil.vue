<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import CartoonIcon from '@/components/CartoonIcon.vue';
import ProgressBar from '@/components/ProgressBar.vue';
import { beranda } from '@/routes';
import { crossword } from '@/routes/game';
import type { JourneyStatus } from '@/types/journey';

type AssessmentScoreBlock = {
    totalScore: number;
    averageScore: number;
    category: 'tinggi' | 'rendah';
    submittedAt: string | null;
};

const props = defineProps<{
    journeyStatus: JourneyStatus;
    selfEfficacySummary?: {
        threshold: number;
        pre: AssessmentScoreBlock | null;
        post: AssessmentScoreBlock | null;
        delta: number | null;
    };
    ttsSummary?: {
        moduleScore: number;
        moduleTotal: number;
        fullPuzzleScore: number;
        fullPuzzleTotal: number;
        fullPuzzleCompleted: boolean;
    };
}>();

const categoryLabel = (category: 'tinggi' | 'rendah'): string =>
    category === 'tinggi' ? 'Tinggi (≥ 72,9)' : 'Rendah (< 72,9)';
</script>

<template>
    <Head title="Hasil Belajar" />

    <div class="space-y-5">
        <header class="sehati-card space-y-4 p-5 sm:p-6">
            <div class="flex items-center gap-2.5">
                <CartoonIcon name="chart" size-class="size-6" />
                <h1 class="text-xl font-bold text-foreground">
                    Ringkasan Hasil
                </h1>
            </div>

            <ProgressBar
                :value="journeyStatus.progressPercent"
                label="Kemajuan Keseluruhan"
            />
        </header>

        <section
            v-if="selfEfficacySummary"
            aria-label="Ringkasan Self-Efficacy"
            class="sehati-card space-y-4 p-5 sm:p-6"
            data-test="hasil-self-efficacy"
        >
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="text-base font-bold text-foreground">
                    Skor Self-Efficacy (Skala 23–115)
                </h2>
                <span
                    v-if="selfEfficacySummary.delta !== null"
                    :class="[
                        'rounded-full border px-3 py-0.5 text-xs font-bold',
                        selfEfficacySummary.delta >= 0
                            ? 'border-status-done-border bg-status-done-bg text-status-done-text'
                            : 'border-warning-border bg-warning-bg text-warning-text',
                    ]"
                >
                    Perubahan:
                    {{
                        selfEfficacySummary.delta >= 0
                            ? `+${selfEfficacySummary.delta}`
                            : selfEfficacySummary.delta
                    }}
                    poin
                </span>
            </div>

            <div class="grid gap-3 sm:grid-cols-2">
                <div
                    class="rounded-2xl border border-border bg-secondary/60 p-4"
                >
                    <p class="text-xs font-semibold text-muted-foreground">
                        Pretest (Hari ke-1)
                    </p>
                    <template v-if="selfEfficacySummary.pre">
                        <p class="mt-1 text-2xl font-extrabold text-foreground">
                            {{ selfEfficacySummary.pre.totalScore }}
                            <span
                                class="text-xs font-medium text-muted-foreground"
                            >
                                / 115
                            </span>
                        </p>
                        <span
                            :class="[
                                'mt-2 inline-block rounded-full border px-2.5 py-0.5 text-xs font-semibold',
                                selfEfficacySummary.pre.category === 'tinggi'
                                    ? 'border-status-done-border bg-status-done-bg text-status-done-text'
                                    : 'border-warning-border bg-warning-bg text-warning-text',
                            ]"
                        >
                            {{
                                categoryLabel(selfEfficacySummary.pre.category)
                            }}
                        </span>
                    </template>
                    <p v-else class="mt-1 text-sm text-muted-foreground">
                        Belum dikerjakan
                    </p>
                </div>

                <div
                    class="rounded-2xl border border-border bg-secondary/60 p-4"
                >
                    <p class="text-xs font-semibold text-muted-foreground">
                        Posttest (Hari ke-7)
                    </p>
                    <template v-if="selfEfficacySummary.post">
                        <p class="mt-1 text-2xl font-extrabold text-foreground">
                            {{ selfEfficacySummary.post.totalScore }}
                            <span
                                class="text-xs font-medium text-muted-foreground"
                            >
                                / 115
                            </span>
                        </p>
                        <span
                            :class="[
                                'mt-2 inline-block rounded-full border px-2.5 py-0.5 text-xs font-semibold',
                                selfEfficacySummary.post.category === 'tinggi'
                                    ? 'border-status-done-border bg-status-done-bg text-status-done-text'
                                    : 'border-warning-border bg-warning-bg text-warning-text',
                            ]"
                        >
                            {{
                                categoryLabel(selfEfficacySummary.post.category)
                            }}
                        </span>
                    </template>
                    <p v-else class="mt-1 text-sm text-muted-foreground">
                        Menunggu penyelesaian belajar &amp; jadwal posttest
                    </p>
                </div>
            </div>
        </section>

        <section
            v-if="ttsSummary"
            aria-label="Rekap Skor TTS"
            class="sehati-card flex flex-wrap items-center justify-between gap-3 p-5 sm:p-6"
        >
            <div class="space-y-1">
                <h2 class="text-base font-bold text-foreground">
                    Skor Crossword Puzzle (20 Kata)
                </h2>
                <p class="text-xs text-muted-foreground">
                    Kuis TTS Modul:
                    <strong>
                        {{ ttsSummary.moduleScore }}/{{
                            ttsSummary.moduleTotal
                        }}
                    </strong>
                    poin · Papan Lengkap 20 Soal:
                    <strong>
                        {{ ttsSummary.fullPuzzleScore }}/{{
                            ttsSummary.fullPuzzleTotal
                        }}
                    </strong>
                    poin
                </p>
            </div>
            <Link
                :href="crossword()"
                class="inline-flex min-h-[44px] items-center justify-center rounded-xl border-2 border-cartoon-outline bg-card px-4 py-2 text-xs font-bold text-foreground shadow-[0_3px_0_var(--color-card-lip)] transition hover:bg-secondary"
            >
                Buka TTS 20 Soal
            </Link>
        </section>

        <section class="sehati-card space-y-4 p-5 sm:p-6">
            <div
                v-if="!journeyStatus.posttestTerkirim"
                class="flex items-start gap-3 rounded-xl border border-info-border bg-info-bg p-4 text-sm text-info-text"
            >
                <CartoonIcon name="lock" size-class="size-5" class="mt-0.5" />
                <div class="space-y-1">
                    <p class="font-semibold">
                        Hasil lengkap muncul setelah posttest selesai.
                    </p>
                    <p class="text-xs leading-relaxed">
                        Selesaikan seluruh langkah perjalananmu di Beranda untuk
                        melihat perbandingan pretest dan posttest.
                    </p>
                </div>
            </div>

            <div
                v-else
                class="flex items-start gap-3 rounded-xl border border-status-done-border bg-status-done-bg p-4 text-sm text-status-done-text"
            >
                <CartoonIcon name="check" size-class="size-5" class="mt-0.5" />
                <div class="space-y-1">
                    <p class="font-semibold">
                        Semua langkah perjalanan belajarmu sudah selesai!
                    </p>
                    <p class="text-xs leading-relaxed">
                        Perbandingan skor pretest, posttest, dan kuis TTS sudah
                        tercatat.
                    </p>
                </div>
            </div>

            <ul class="space-y-2 text-sm">
                <li
                    v-for="step in journeyStatus.steps"
                    :key="step.key"
                    class="flex items-center justify-between gap-3 rounded-xl border border-border bg-secondary/50 px-3.5 py-2.5"
                >
                    <span class="font-medium text-foreground">
                        {{ step.label }}
                    </span>
                    <span
                        :class="[
                            'rounded-full border px-2.5 py-0.5 text-xs font-semibold',
                            step.status === 'selesai'
                                ? 'border-status-done-border bg-status-done-bg text-status-done-text'
                                : step.status === 'berjalan'
                                  ? 'border-status-active-border bg-status-active-bg text-status-active-text'
                                  : 'border-status-locked-border bg-card text-status-locked-text',
                        ]"
                    >
                        {{ step.progressText }}
                    </span>
                </li>
            </ul>

            <div>
                <Link
                    :href="beranda()"
                    class="inline-flex min-h-[44px] items-center justify-center rounded-xl border border-border bg-secondary px-4 py-2 text-sm font-semibold text-secondary-foreground transition hover:bg-muted"
                >
                    Kembali ke Beranda
                </Link>
            </div>
        </section>
    </div>
</template>
