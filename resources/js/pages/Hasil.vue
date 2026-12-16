<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { BarChart3, CheckCircle2, Lock } from '@lucide/vue';
import ProgressBar from '@/components/ProgressBar.vue';
import { beranda } from '@/routes';
import type { JourneyStatus } from '@/types/journey';

defineProps<{
    journeyStatus: JourneyStatus;
}>();
</script>

<template>
    <Head title="Hasil Belajar" />

    <div class="space-y-5">
        <header class="sehati-card space-y-4 p-5 sm:p-6">
            <div class="flex items-center gap-2.5">
                <BarChart3 class="size-5 text-primary" aria-hidden="true" />
                <h1 class="text-xl font-bold text-foreground">
                    Ringkasan Hasil
                </h1>
            </div>

            <ProgressBar
                :value="journeyStatus.progressPercent"
                label="Kemajuan Keseluruhan"
            />
        </header>

        <section class="sehati-card space-y-4 p-5 sm:p-6">
            <div
                v-if="!journeyStatus.posttestTerkirim"
                class="flex items-start gap-3 rounded-xl border border-info-border bg-info-bg p-4 text-sm text-info-text"
            >
                <Lock class="mt-0.5 size-5 shrink-0" aria-hidden="true" />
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
                <CheckCircle2
                    class="mt-0.5 size-5 shrink-0"
                    aria-hidden="true"
                />
                <div class="space-y-1">
                    <p class="font-semibold">
                        Semua langkah perjalanan belajarmu sudah selesai!
                    </p>
                    <p class="text-xs leading-relaxed">
                        Grafik perbandingan skor pretest-posttest dan rincian
                        kuis akan ditampilkan pada tahap berikutnya.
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
