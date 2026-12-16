<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, CheckCircle2, Grid2x2, Lock } from '@lucide/vue';
import { beranda } from '@/routes';

defineProps<{
    locked: boolean;
    lockedReason: string | null;
    completed: boolean;
}>();
</script>

<template>
    <Head title="Teka-Teki Silang (TTS)" />

    <div class="space-y-5">
        <header class="sehati-card space-y-2 p-5 sm:p-6">
            <div class="flex items-center gap-2.5">
                <Grid2x2 class="size-5 text-primary" aria-hidden="true" />
                <h1 class="text-xl font-bold text-foreground">
                    Teka-Teki Silang (TTS)
                </h1>
            </div>
            <p class="text-sm leading-relaxed text-text-secondary">
                Isi seluruh kata mendatar dan menurun berdasarkan petunjuk untuk
                mengulang materi pencegahan kanker serviks.
            </p>
        </header>

        <section
            v-if="locked"
            class="sehati-card space-y-4 border-status-locked-border bg-status-locked-bg/80 p-6 text-center"
            data-test="tts-locked-state"
        >
            <div
                class="mx-auto flex size-12 items-center justify-center rounded-2xl border border-status-locked-border bg-card text-status-locked-text"
                aria-hidden="true"
            >
                <Lock class="size-6" />
            </div>
            <div class="space-y-1.5">
                <h2 class="text-base font-semibold text-foreground">
                    TTS Belum Terbuka
                </h2>
                <p class="text-sm leading-relaxed text-text-secondary">
                    {{ lockedReason }}
                </p>
            </div>
            <div class="pt-1">
                <Link
                    :href="beranda()"
                    class="sehati-btn-primary inline-flex min-h-[44px] items-center justify-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold"
                >
                    <ArrowLeft class="size-4" aria-hidden="true" />
                    <span>Kembali ke Beranda</span>
                </Link>
            </div>
        </section>

        <section
            v-else
            class="sehati-card space-y-4 p-5 sm:p-6"
            data-test="tts-unlocked-state"
        >
            <div
                v-if="completed"
                class="inline-flex items-center gap-1.5 rounded-full border border-status-done-border bg-status-done-bg px-3 py-1 text-xs font-semibold text-status-done-text"
            >
                <CheckCircle2 class="size-3.5" aria-hidden="true" />
                <span>TTS Selesai</span>
            </div>

            <div class="space-y-2 text-sm leading-relaxed text-text-secondary">
                <h2 class="text-base font-semibold text-foreground">
                    Ringkasan Cara Bermain
                </h2>
                <ul class="list-disc space-y-1 pl-5">
                    <li>
                        Ketuk kotak di papan atau pilih petunjuk
                        mendatar/menurun.
                    </li>
                    <li>
                        Ketik satu huruf per kotak; tombol Periksa menandai
                        jawabanmu.
                    </li>
                    <li>
                        Selesaikan semua kata tanpa memakai Tampilkan Jawaban
                        untuk membuka Posttest.
                    </li>
                </ul>
            </div>

            <div
                class="rounded-xl border border-info-border bg-info-bg p-4 text-sm text-info-text"
            >
                Papan permainan TTS interaktif dan penyusunan grid dikerjakan
                pada tahap berikutnya.
            </div>
        </section>

        <section aria-labelledby="extra-modes-heading" class="space-y-3">
            <h2
                id="extra-modes-heading"
                class="text-base font-bold text-foreground"
            >
                Mode tambahan
            </h2>

            <div class="grid gap-3 sm:grid-cols-2">
                <article
                    aria-disabled="true"
                    class="rounded-[var(--radius-card)] border border-status-locked-border bg-status-locked-bg/80 p-4 opacity-90"
                >
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="text-sm font-semibold text-foreground">
                            Sambung &amp; Susun Huruf
                        </h3>
                        <span
                            class="rounded-full border border-status-locked-border bg-card px-2.5 py-0.5 text-xs font-semibold text-status-locked-text"
                        >
                            Segera hadir
                        </span>
                    </div>
                    <p class="mt-2 text-xs leading-relaxed text-text-muted">
                        Mode latihan kata tambahan (Fase 2).
                    </p>
                </article>

                <article
                    aria-disabled="true"
                    class="rounded-[var(--radius-card)] border border-status-locked-border bg-status-locked-bg/80 p-4 opacity-90"
                >
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="text-sm font-semibold text-foreground">
                            Tebak Kata Rahasia
                        </h3>
                        <span
                            class="rounded-full border border-status-locked-border bg-card px-2.5 py-0.5 text-xs font-semibold text-status-locked-text"
                        >
                            Segera hadir
                        </span>
                    </div>
                    <p class="mt-2 text-xs leading-relaxed text-text-muted">
                        Tebak kata bertema kesehatan dalam 6 percobaan (Fase 2).
                    </p>
                </article>
            </div>
        </section>
    </div>
</template>
