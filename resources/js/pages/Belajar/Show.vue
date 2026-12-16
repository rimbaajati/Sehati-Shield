<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, BookOpen } from '@lucide/vue';
import { index as belajarIndex } from '@/routes/belajar';
import type { ModuleJourneyItem } from '@/types/journey';

defineProps<{
    module: ModuleJourneyItem;
}>();
</script>

<template>
    <Head :title="`Modul ${module.number}`" />

    <div class="space-y-5">
        <div>
            <Link
                :href="belajarIndex()"
                class="inline-flex min-h-[44px] items-center gap-2 rounded-xl border border-border bg-card px-3.5 text-sm font-medium text-foreground transition hover:bg-secondary"
            >
                <ArrowLeft class="size-4" aria-hidden="true" />
                <span>Kembali ke Daftar Modul</span>
            </Link>
        </div>

        <section class="sehati-card space-y-4 p-5 sm:p-6">
            <div class="flex items-start gap-3">
                <BookOpen
                    class="mt-0.5 size-6 shrink-0 text-primary"
                    aria-hidden="true"
                />
                <div class="space-y-1">
                    <p class="text-xs font-semibold text-primary">
                        Modul {{ module.number }} dari 5
                    </p>
                    <h1 class="text-xl font-bold text-foreground">
                        {{ module.title }}
                    </h1>
                </div>
            </div>

            <div
                class="rounded-xl border border-info-border bg-info-bg p-4 text-sm leading-relaxed text-info-text"
            >
                Isi modul dikerjakan pada tahap berikutnya (kartu materi
                bertahap dan kuis singkat per modul).
            </div>
        </section>
    </div>
</template>
