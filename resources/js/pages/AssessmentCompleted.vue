<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowRight, CheckCircle2 } from '@lucide/vue';
import { computed } from 'vue';
import { beranda } from '@/routes';
import { show as hasilShow } from '@/routes/hasil';
import type { AssessmentKind } from '@/types/assessment';

const props = defineProps<{
    kind: AssessmentKind;
}>();

const isPosttest = computed(() => props.kind === 'posttest');
</script>

<template>
    <Head :title="isPosttest ? 'Posttest Selesai' : 'Pretest Selesai'" />

    <section
        class="sehati-card space-y-5 p-6 text-center"
        data-test="assessment-completed-screen"
    >
        <div
            class="mx-auto flex size-14 items-center justify-center rounded-2xl border border-status-done-border bg-status-done-bg text-status-done-text"
            aria-hidden="true"
        >
            <CheckCircle2 class="size-7" />
        </div>

        <div class="space-y-2">
            <h1 class="text-xl font-bold text-foreground">
                {{
                    isPosttest
                        ? 'Terima kasih sudah menyelesaikan posttest!'
                        : 'Terima kasih sudah mengisi pretest!'
                }}
            </h1>
            <p class="text-sm leading-relaxed text-text-secondary">
                {{
                    isPosttest
                        ? 'Jawabanmu sudah tersimpan dengan aman. Kamu sekarang dapat melihat ringkasan perjalanan belajarmu di halaman Hasil.'
                        : 'Jawabanmu sudah tersimpan dengan aman. Sekarang kamu siap memulai Modul 1 dari halaman Beranda.'
                }}
            </p>
        </div>

        <div class="pt-1">
            <Link
                :href="isPosttest ? hasilShow() : beranda()"
                class="sehati-btn-primary inline-flex min-h-[44px] w-full items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-semibold sm:w-auto"
                data-test="assessment-completed-cta"
            >
                <span>
                    {{
                        isPosttest ? 'Buka Halaman Hasil' : 'Kembali ke Beranda'
                    }}
                </span>
                <ArrowRight class="size-4" aria-hidden="true" />
            </Link>
        </div>
    </section>
</template>
