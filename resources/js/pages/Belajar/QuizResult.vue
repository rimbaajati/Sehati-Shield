<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowLeft,
    ArrowRight,
    CheckCircle2,
    RotateCcw,
    XCircle,
} from '@lucide/vue';
import CartoonIcon from '@/components/CartoonIcon.vue';
import { Button } from '@/components/ui/button';
import {
    index as belajarIndex,
    quiz as quizShow,
    show as showModule,
} from '@/routes/belajar';
import { show as ttsShow } from '@/routes/tts';
import type { QuizResultData } from '@/types/module';

defineProps<QuizResultData>();
</script>

<template>
    <Head :title="`Hasil Kuis Modul ${moduleNumber}`" />

    <div class="space-y-5">
        <section class="sehati-card space-y-4 p-5 sm:p-6">
            <div class="flex items-start gap-3">
                <div
                    class="flex size-12 shrink-0 items-center justify-center rounded-2xl border-2 border-cartoon-outline bg-status-done-bg"
                    aria-hidden="true"
                >
                    <CartoonIcon name="award" size-class="size-7" />
                </div>

                <div class="space-y-1">
                    <p class="text-xs font-semibold text-primary">
                        Kuis Modul {{ moduleNumber }} selesai
                    </p>
                    <h1
                        class="text-xl font-bold text-foreground"
                        data-test="quiz-result-score"
                    >
                        Kamu menjawab benar {{ score }} dari
                        {{ totalQuestions }}
                    </h1>
                    <p class="text-sm text-text-secondary">
                        Terima kasih sudah menyelesaikan kuis {{ moduleTitle }}.
                        Skor terbaikmu:
                        <strong class="text-foreground"
                            >{{ bestScore }} dari {{ totalQuestions }}</strong
                        >
                        (percobaan ke-{{ attemptCount }}).
                    </p>
                </div>
            </div>

            <div
                v-if="moduleNumber === 5 && ttsUnlocked"
                class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-status-done-border bg-status-done-bg p-4"
                data-test="tts-unlocked-callout"
            >
                <div class="space-y-0.5 text-sm text-status-done-text">
                    <p class="font-semibold">
                        Kelima modul selesai! Teka-Teki Silang (TTS) kini
                        terbuka.
                    </p>
                    <p class="text-xs">
                        Yuk uji pemahamanmu lewat permainan TTS bertema
                        kesehatan.
                    </p>
                </div>

                <Link
                    :href="ttsShow()"
                    class="sehati-btn-primary inline-flex min-h-[44px] items-center gap-2 rounded-xl px-4 py-2 text-sm font-semibold"
                    data-test="go-to-tts-button"
                >
                    <CartoonIcon name="puzzle" size-class="size-4" />
                    <span>Buka TTS</span>
                </Link>
            </div>
        </section>

        <section aria-labelledby="review-answers-heading" class="space-y-3">
            <h2
                id="review-answers-heading"
                class="text-base font-bold text-foreground"
            >
                Pembahasan Soal
            </h2>

            <article
                v-for="item in questions"
                :key="item.id"
                :class="[
                    'sehati-card space-y-3 p-4 sm:p-5',
                    item.is_correct
                        ? 'border-status-done-border'
                        : 'border-warning-border',
                ]"
                :data-test="`result-question-${item.question_number}`"
            >
                <div class="flex flex-wrap items-start justify-between gap-2">
                    <p class="text-xs font-semibold text-text-muted">
                        Soal {{ item.question_number }}
                    </p>

                    <span
                        :class="[
                            'inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-xs font-semibold',
                            item.is_correct
                                ? 'border-status-done-border bg-status-done-bg text-status-done-text'
                                : 'border-warning-border bg-warning-bg text-warning-text',
                        ]"
                        :data-test="`result-badge-${item.question_number}`"
                    >
                        <CheckCircle2
                            v-if="item.is_correct"
                            class="size-3.5"
                            aria-hidden="true"
                        />
                        <XCircle v-else class="size-3.5" aria-hidden="true" />
                        <span>{{ item.is_correct ? 'Benar' : 'Salah' }}</span>
                    </span>
                </div>

                <h3
                    class="text-sm leading-relaxed font-semibold text-foreground"
                >
                    {{ item.question }}
                </h3>

                <dl class="space-y-1.5 text-xs leading-relaxed">
                    <div class="rounded-lg bg-secondary/60 px-3 py-2">
                        <dt class="font-semibold text-text-muted">
                            Jawabanmu:
                        </dt>
                        <dd class="text-foreground">
                            {{
                                item.user_answer_index !== null
                                    ? (item.options[item.user_answer_index] ??
                                      '-')
                                    : '-'
                            }}
                        </dd>
                    </div>

                    <div
                        class="rounded-lg border border-status-done-border bg-status-done-bg/60 px-3 py-2"
                    >
                        <dt class="font-semibold text-status-done-text">
                            Jawaban yang tepat:
                        </dt>
                        <dd class="text-foreground">
                            {{ item.options[item.correct_index] ?? '-' }}
                        </dd>
                    </div>
                </dl>

                <p class="text-xs leading-relaxed text-text-secondary">
                    <strong class="text-foreground">Penjelasan:</strong>
                    {{ item.explanation }}
                </p>
            </article>
        </section>

        <section
            class="rounded-xl border border-info-border bg-info-bg p-4 text-xs leading-relaxed text-info-text"
            data-test="educational-disclaimer"
        >
            [PLACEHOLDER: untuk ditinjau] Materi ini disiapkan untuk tujuan
            edukasi dan bukan pengganti saran tenaga kesehatan. Jika ada
            pertanyaan, tanyakan kepada guru, orang tua, atau tenaga kesehatan.
        </section>

        <div class="flex flex-col gap-2.5 sm:flex-row sm:flex-wrap">
            <Link
                v-if="nextModuleNumber !== null"
                :href="showModule({ no: nextModuleNumber })"
                class="sehati-btn-primary inline-flex min-h-[44px] items-center justify-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold"
                data-test="next-module-button"
            >
                <span>Modul Berikutnya (Modul {{ nextModuleNumber }})</span>
                <ArrowRight class="size-4" aria-hidden="true" />
            </Link>

            <Button
                as-child
                variant="outline"
                class="min-h-[44px] rounded-xl text-sm font-semibold"
            >
                <Link
                    :href="quizShow({ no: moduleNumber })"
                    data-test="retry-quiz-button"
                >
                    <RotateCcw class="size-4" aria-hidden="true" />
                    <span>Ulangi kuis</span>
                </Link>
            </Button>

            <Link
                :href="belajarIndex()"
                class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-xl border border-border bg-secondary px-4 py-2.5 text-sm font-semibold text-secondary-foreground transition hover:bg-muted"
                data-test="back-to-modules-button"
            >
                <ArrowLeft class="size-4" aria-hidden="true" />
                <span>Kembali ke daftar modul</span>
            </Link>
        </div>
    </div>
</template>
