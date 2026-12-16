<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { ArrowLeft, ArrowRight, HelpCircle } from '@lucide/vue';
import { computed, reactive, ref } from 'vue';
import ChoiceQuestion from '@/components/ChoiceQuestion.vue';
import ProgressBar from '@/components/ProgressBar.vue';
import { Button } from '@/components/ui/button';
import { Spinner } from '@/components/ui/spinner';
import { show as showModule } from '@/routes/belajar';
import { submit as submitQuizRoute } from '@/routes/belajar/quiz';
import type { QuizQuestionPublic } from '@/types/module';

const props = defineProps<{
    moduleNumber: number;
    moduleTitle: string;
    isCompleted: boolean;
    questions: QuizQuestionPublic[];
}>();

const currentIndex = ref(0);
const answers = reactive<Record<number, number>>({});
const submitting = ref(false);
const submitError = ref<string | null>(null);

const currentQuestion = computed(() => props.questions[currentIndex.value]);
const isFirstQuestion = computed(() => currentIndex.value <= 0);
const isLastQuestion = computed(
    () => currentIndex.value >= props.questions.length - 1,
);

const answeredCount = computed(() => Object.keys(answers).length);
const allAnswered = computed(
    () =>
        props.questions.length > 0 &&
        props.questions.every((q) => answers[q.id] !== undefined),
);

const progressPercent = computed(() => {
    if (props.questions.length === 0) {
        return 0;
    }
    return Math.round(
        ((currentIndex.value + 1) / props.questions.length) * 100,
    );
});

const selectOption = (value: number) => {
    const q = currentQuestion.value;
    if (!q) {
        return;
    }

    answers[q.id] = value;
    submitError.value = null;
};

const goPrevious = () => {
    if (!isFirstQuestion.value) {
        currentIndex.value -= 1;
    }
};

const goNext = () => {
    const q = currentQuestion.value;
    if (!q || answers[q.id] === undefined || isLastQuestion.value) {
        return;
    }

    currentIndex.value += 1;
};

const submitQuiz = () => {
    if (submitting.value || !allAnswered.value) {
        return;
    }

    submitting.value = true;
    submitError.value = null;

    router.post(
        submitQuizRoute.url({ no: props.moduleNumber }),
        { answers: { ...answers } },
        {
            onError: (errors) => {
                submitError.value =
                    errors.answers ||
                    'Pengiriman kuis belum berhasil. Pastikan semua soal sudah dijawab.';
            },
            onFinish: () => {
                submitting.value = false;
            },
        },
    );
};
</script>

<template>
    <Head :title="`Kuis Modul ${moduleNumber}`" />

    <div class="space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <Link
                :href="showModule({ no: moduleNumber })"
                class="inline-flex min-h-[44px] items-center gap-2 rounded-xl border border-border bg-card px-3.5 text-sm font-medium text-foreground transition hover:bg-secondary"
                data-test="back-to-reader"
            >
                <ArrowLeft class="size-4" aria-hidden="true" />
                <span>Kembali ke Materi</span>
            </Link>

            <span class="text-xs text-text-muted">
                Terjawab {{ answeredCount }} dari {{ questions.length }}
            </span>
        </div>

        <section class="sehati-card space-y-5 p-5 sm:p-6">
            <div class="space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <HelpCircle
                            class="size-5 text-primary"
                            aria-hidden="true"
                        />
                        <div>
                            <p class="text-xs font-semibold text-primary">
                                Kuis Modul {{ moduleNumber }}
                            </p>
                            <h1 class="text-base font-bold text-foreground">
                                {{ moduleTitle }}
                            </h1>
                        </div>
                    </div>

                    <span
                        class="text-xs font-semibold text-text-muted"
                        data-test="quiz-counter"
                    >
                        Soal {{ currentIndex + 1 }} dari {{ questions.length }}
                    </span>
                </div>

                <ProgressBar
                    :value="progressPercent"
                    :label="`Soal ${currentIndex + 1} dari ${questions.length}`"
                />
            </div>

            <div
                v-if="submitError"
                role="alert"
                class="rounded-xl border border-danger-border bg-danger-bg p-3.5 text-sm font-medium text-danger-text"
            >
                {{ submitError }}
            </div>

            <ChoiceQuestion
                v-if="currentQuestion"
                :question="currentQuestion"
                :model-value="answers[currentQuestion.id]"
                @update:model-value="selectOption"
            />

            <div
                class="flex flex-col-reverse gap-2.5 border-t border-border pt-4 sm:flex-row sm:items-center sm:justify-between"
            >
                <Button
                    type="button"
                    variant="secondary"
                    class="min-h-[44px] rounded-xl text-sm font-semibold"
                    :disabled="isFirstQuestion || submitting"
                    @click="goPrevious"
                    data-test="quiz-prev-button"
                >
                    <ArrowLeft class="size-4" aria-hidden="true" />
                    <span>Sebelumnya</span>
                </Button>

                <Button
                    v-if="!isLastQuestion"
                    type="button"
                    class="sehati-btn-primary rounded-xl px-5 text-sm font-semibold"
                    :disabled="
                        !currentQuestion ||
                        answers[currentQuestion.id] === undefined
                    "
                    @click="goNext"
                    data-test="quiz-next-button"
                >
                    <span>Berikutnya</span>
                    <ArrowRight class="size-4" aria-hidden="true" />
                </Button>

                <Button
                    v-else
                    type="button"
                    class="sehati-btn-primary rounded-xl px-6 text-sm font-semibold"
                    :disabled="!allAnswered || submitting"
                    @click="submitQuiz"
                    data-test="quiz-submit-button"
                >
                    <Spinner v-if="submitting" />
                    <span>Kirim Jawaban</span>
                </Button>
            </div>
        </section>
    </div>
</template>
