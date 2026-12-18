<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, ArrowRight, Lock } from '@lucide/vue';
import CartoonIcon from '@/components/CartoonIcon.vue';
import { index as gameIndex } from '@/routes/game';
import type { ModuleJourneyItem } from '@/types/journey';

defineProps<{
    modules: ModuleJourneyItem[];
    passingPercent: number;
}>();

const statusLabel: Record<ModuleJourneyItem['status'], string> = {
    selesai: 'Selesai',
    berjalan: 'Siap dimainkan',
    terkunci: 'Terkunci',
};
</script>

<template>
    <Head title="Kuis TTS per Modul" />

    <!-- Latar belakang ilustrasi crossword dengan overlay lembut senada tema -->
    <div class="pointer-events-none fixed inset-0 z-0" aria-hidden="true">
        <div class="absolute inset-0 bg-background" />
        <div
            class="absolute inset-0 bg-cover bg-center"
            style="background-image: url('/storage/images/crossword.jpeg')"
        />
        <div class="absolute inset-0 bg-background/80 backdrop-blur-[1px]" />
    </div>

    <div class="relative z-10 space-y-5">
        <div>
            <Link
                :href="gameIndex()"
                class="inline-flex min-h-[44px] items-center gap-2 rounded-xl border-2 border-cartoon-outline bg-card px-3.5 text-sm font-bold text-foreground shadow-[0_3px_0_var(--color-card-lip)] transition hover:bg-secondary"
                data-test="tts-back-to-game"
            >
                <ArrowLeft class="size-4" aria-hidden="true" />
                <span>Kembali ke Pusat Game</span>
            </Link>
        </div>

        <header class="sehati-card space-y-2 p-5 sm:p-6">
            <div class="flex items-center gap-2.5">
                <CartoonIcon name="puzzle" size-class="size-6" />
                <h1 class="text-xl font-bold text-foreground">
                    Kuis TTS per Modul
                </h1>
            </div>
            <p class="text-sm leading-relaxed text-text-secondary">
                Setiap modul ditutup dengan kuis teka-teki silang. Selesaikan
                minimal
                <strong>{{ passingPercent }}% kata benar</strong> agar modul
                dinyatakan selesai dan modul berikutnya terbuka.
            </p>
        </header>

        <section class="space-y-3" aria-label="Daftar kuis TTS modul">
            <article
                v-for="module in modules"
                :key="module.number"
                class="sehati-card flex flex-wrap items-center justify-between gap-3 p-4"
                :data-test="`tts-module-${module.number}`"
            >
                <div class="min-w-0 space-y-1">
                    <p class="text-xs font-semibold text-primary">
                        Modul {{ module.number }}
                    </p>
                    <h2 class="truncate text-sm font-bold text-foreground">
                        {{ module.title }}
                    </h2>
                    <p class="text-xs text-muted-foreground">
                        {{ module.jumlahSoal }} soal TTS · terbaik
                        {{ module.skorTerbaik ?? '-' }}/{{ module.jumlahSoal }}
                    </p>
                </div>

                <div class="flex items-center gap-2">
                    <span
                        :class="[
                            'rounded-full border px-2.5 py-0.5 text-xs font-semibold',
                            module.status === 'selesai'
                                ? 'border-status-done-border bg-status-done-bg text-status-done-text'
                                : module.status === 'berjalan'
                                  ? 'border-status-active-border bg-status-active-bg text-status-active-text'
                                  : 'border-status-locked-border bg-status-locked-bg text-status-locked-text',
                        ]"
                    >
                        {{ statusLabel[module.status] }}
                    </span>

                    <Link
                        v-if="module.status !== 'terkunci'"
                        :href="`/tts/${module.number}`"
                        class="sehati-btn-primary inline-flex min-h-[44px] items-center gap-1.5 rounded-xl px-4 text-sm font-semibold"
                        :data-test="`tts-module-open-${module.number}`"
                    >
                        <span>Mainkan</span>
                        <ArrowRight class="size-4" aria-hidden="true" />
                    </Link>
                    <span
                        v-else
                        class="inline-flex min-h-[44px] items-center gap-1.5 rounded-xl border border-status-locked-border bg-card px-4 text-xs font-semibold text-status-locked-text"
                    >
                        <Lock class="size-4" aria-hidden="true" />
                        <span>Terkunci</span>
                    </span>
                </div>
            </article>
        </section>
    </div>
</template>
