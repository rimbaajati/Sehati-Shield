<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, ClipboardCheck } from '@lucide/vue';
import { beranda } from '@/routes';

defineProps<{
    title: string;
}>();
</script>

<template>
    <Head :title="title" />

    <div class="space-y-5">
        <div>
            <Link
                :href="beranda()"
                class="inline-flex min-h-[44px] items-center gap-2 rounded-xl border border-border bg-card px-3.5 text-sm font-medium text-foreground transition hover:bg-secondary"
            >
                <ArrowLeft class="size-4" aria-hidden="true" />
                <span>Kembali ke Beranda</span>
            </Link>
        </div>

        <section class="sehati-card space-y-4 p-5 sm:p-6">
            <div class="flex items-center gap-2.5">
                <ClipboardCheck
                    class="size-6 text-primary"
                    aria-hidden="true"
                />
                <h1 class="text-xl font-bold text-foreground">{{ title }}</h1>
            </div>

            <p class="text-sm leading-relaxed text-text-secondary">
                Posttest mengukur keyakinanmu setelah menempuh modul dan TTS.
                Tidak ada nilai lulus atau gagal.
            </p>

            <div
                class="rounded-xl border border-info-border bg-info-bg p-4 text-sm leading-relaxed text-info-text"
            >
                Kerangka halaman posttest: formulir butir skala Likert dan
                penghitungan perbandingan skor dikerjakan pada tahap berikutnya.
            </div>
        </section>
    </div>
</template>
