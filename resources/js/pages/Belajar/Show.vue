<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import {
    AlertCircle,
    ArrowLeft,
    ArrowRight,
    CheckCircle2,
    RefreshCw,
    RotateCcw,
} from '@lucide/vue';
import { computed, nextTick, ref, useTemplateRef } from 'vue';
import ProgressBar from '@/components/ProgressBar.vue';
import { Button } from '@/components/ui/button';
import {
    useModulePositionAutosave,
    type ModulePositionTransport,
} from '@/composables/useModulePositionAutosave';
import { index as belajarIndex, position } from '@/routes/belajar';
import type { ModuleReaderData } from '@/types/module';

const props = defineProps<{
    module: ModuleReaderData;
    positionTransport?: ModulePositionTransport;
}>();

const page = usePage();
const flashLockMessage = computed(() => page.props.flash?.journey_lock);

const totalCards = computed(() => props.module.cards.length);
const initialCard = props.module.isCompleted
    ? 1
    : Math.max(1, Math.min(totalCards.value || 1, props.module.lastCard));

const currentCardNumber = ref<number>(initialCard);
const cardTitleRef = useTemplateRef<HTMLHeadingElement>('cardTitleRef');

const positionUrl = position.url({ no: props.module.number });
// Kuis modul berupa TTS, jadi tombol kuis mengarah ke papan TTS modul ini.
const quizUrl = computed(() => `/tts/${props.module.number}`);

const autosave = useModulePositionAutosave({
    positionUrl,
    initialLastCard: props.module.lastCard,
    initialFurthestCard: props.module.furthestCard,
    initialCanStartQuiz: props.module.canStartQuiz,
    transport: props.positionTransport,
});

const currentCard = computed(() => {
    const idx = Math.max(
        0,
        Math.min(totalCards.value - 1, currentCardNumber.value - 1),
    );
    return props.module.cards[idx];
});

const isFirstCard = computed(() => currentCardNumber.value <= 1);
const isLastCard = computed(
    () => totalCards.value > 0 && currentCardNumber.value >= totalCards.value,
);

interface TextSegment {
    text: string;
    bold: boolean;
}

/**
 * Mengurai token `**kata**` menjadi fragmen teks aman tanpa `v-html`
 * agar kata kunci TTS dapat disorot jelas di kartu materi.
 */
function parseBoldSegments(input: string): TextSegment[] {
    return input
        .split(/(\*\*[^*]+\*\*)/g)
        .filter((part) => part.length > 0)
        .map((part) => {
            if (
                part.startsWith('**') &&
                part.endsWith('**') &&
                part.length > 4
            ) {
                return { text: part.slice(2, -2), bold: true };
            }
            return { text: part, bold: false };
        });
}

const progressPercent = computed(() => {
    if (totalCards.value === 0) {
        return 0;
    }
    return Math.round((currentCardNumber.value / totalCards.value) * 100);
});

const liveAnnouncement = ref('');

const canProceedQuiz = computed(
    () =>
        !autosave.hasUnsavedChanges.value &&
        (props.module.isCompleted || autosave.canStartQuiz.value),
);

const focusCardHeading = async (cardNo: number) => {
    await nextTick();
    cardTitleRef.value?.focus();
    const card = props.module.cards[cardNo - 1];
    liveAnnouncement.value = card
        ? `Kartu ${cardNo} dari ${totalCards.value}: ${card.title}`
        : `Kartu ${cardNo} dari ${totalCards.value}`;
};

const goPrevious = () => {
    if (isFirstCard.value) {
        return;
    }

    const nextNo = currentCardNumber.value - 1;
    currentCardNumber.value = nextNo;
    autosave.savePosition(nextNo);
    void focusCardHeading(nextNo);
};

const goNext = () => {
    if (isLastCard.value) {
        return;
    }

    const nextNo = currentCardNumber.value + 1;
    currentCardNumber.value = nextNo;
    autosave.savePosition(nextNo);
    void focusCardHeading(nextNo);
};

const startQuiz = () => {
    if (!canProceedQuiz.value) {
        return;
    }

    router.visit(quizUrl.value);
};
</script>

<template>
    <Head :title="`Modul ${module.number}: ${module.title}`" />

    <div class="space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <Link
                :href="belajarIndex()"
                class="inline-flex min-h-[44px] items-center gap-2 rounded-xl border border-border bg-card px-3.5 text-sm font-medium text-foreground transition hover:bg-secondary"
                data-test="back-to-modules"
            >
                <ArrowLeft class="size-4" aria-hidden="true" />
                <span>Kembali ke Daftar Modul</span>
            </Link>

            <span class="text-xs text-text-muted">
                Progres kartu tersimpan otomatis
            </span>
        </div>

        <div
            v-if="flashLockMessage"
            role="alert"
            class="flex items-start gap-2.5 rounded-[var(--radius-card)] border border-warning-border bg-warning-bg p-4 text-sm text-warning-text"
        >
            <AlertCircle class="mt-0.5 size-5 shrink-0" aria-hidden="true" />
            <p class="font-medium">{{ flashLockMessage }}</p>
        </div>

        <section
            v-if="module.isCompleted"
            class="flex flex-wrap items-center justify-between gap-3 rounded-[var(--radius-card)] border border-status-done-border bg-status-done-bg p-4"
            data-test="module-completed-banner"
        >
            <div class="flex items-start gap-2.5 text-status-done-text">
                <CheckCircle2
                    class="mt-0.5 size-5 shrink-0"
                    aria-hidden="true"
                />
                <div class="space-y-0.5 text-sm">
                    <p class="font-semibold">Modul ini sudah selesai</p>
                    <p class="text-xs">
                        Kamu sedang membaca ulang dari kartu 1.
                        <span v-if="module.bestQuizScore !== null">
                            Skor kuis TTS terbaik:
                            {{ module.bestQuizScore }} dari
                            {{ module.questionCount }} kata.
                        </span>
                    </p>
                </div>
            </div>

            <Link
                :href="quizUrl"
                class="inline-flex min-h-[44px] items-center gap-1.5 rounded-xl border border-status-done-border bg-card px-4 py-2 text-xs font-semibold text-status-done-text transition hover:bg-secondary"
                data-test="repeat-quiz-shortcut"
            >
                <RotateCcw class="size-4" aria-hidden="true" />
                <span>Ulangi kuis TTS</span>
            </Link>
        </section>

        <section
            v-if="autosave.saveStatus.value === 'error'"
            role="alert"
            class="flex flex-wrap items-center justify-between gap-3 rounded-[var(--radius-card)] border border-warning-border bg-warning-bg p-4 text-sm text-warning-text"
            data-test="position-error-banner"
        >
            <div class="flex items-start gap-2.5">
                <AlertCircle
                    class="mt-0.5 size-5 shrink-0"
                    aria-hidden="true"
                />
                <div>
                    <p class="font-semibold">Belum tersimpan, mencoba lagi</p>
                    <p class="text-xs">
                        Posisi kartu menunggu tersimpan ke server sebelum kuis
                        dapat dibuka.
                    </p>
                </div>
            </div>

            <Button
                type="button"
                variant="outline"
                class="min-h-[44px] rounded-xl text-xs font-semibold"
                @click="autosave.retryNow()"
                data-test="position-retry-button"
            >
                <RefreshCw class="size-4" aria-hidden="true" />
                <span>Coba lagi</span>
            </Button>
        </section>

        <section class="sehati-card space-y-5 p-5 sm:p-6">
            <div class="space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="space-y-0.5">
                        <p class="text-xs font-semibold text-primary">
                            Modul {{ module.number }} ·
                            {{ module.estimatedMinutes }} menit baca
                        </p>
                        <h1 class="text-lg font-bold text-foreground">
                            {{ module.title }}
                        </h1>
                    </div>

                    <span
                        class="text-xs font-semibold text-text-muted"
                        data-test="card-counter"
                    >
                        Kartu {{ currentCardNumber }} dari {{ totalCards }}
                    </span>
                </div>

                <ProgressBar
                    :value="progressPercent"
                    :label="`Kartu ${currentCardNumber} dari ${totalCards}`"
                />
            </div>

            <div
                aria-live="polite"
                class="sr-only"
                data-test="card-live-region"
            >
                {{ liveAnnouncement }}
            </div>

            <article
                v-if="currentCard"
                class="space-y-4 rounded-xl border border-border bg-secondary/40 p-4 sm:p-5"
                data-test="module-card-content"
            >
                <h2
                    ref="cardTitleRef"
                    tabindex="-1"
                    class="text-lg font-bold text-foreground outline-none focus-visible:ring-2 focus-visible:ring-ring"
                    data-test="module-card-title"
                >
                    {{ currentCard.title }}
                </h2>

                <p class="text-sm leading-relaxed text-text-secondary">
                    <template
                        v-for="(seg, sIdx) in parseBoldSegments(
                            currentCard.body,
                        )"
                        :key="sIdx"
                    >
                        <strong
                            v-if="seg.bold"
                            class="rounded bg-[#fef3c7] px-1 font-extrabold text-[#9a3412]"
                            >{{ seg.text }}</strong
                        >
                        <template v-else>{{ seg.text }}</template>
                    </template>
                </p>

                <div
                    v-if="currentCard.key_points.length > 0"
                    class="space-y-2 rounded-xl border border-info-border bg-info-bg p-3.5"
                >
                    <p class="text-xs font-semibold text-info-text">
                        Poin Kunci
                    </p>
                    <ul class="list-disc space-y-1 pl-5 text-sm text-info-text">
                        <li
                            v-for="(point, idx) in currentCard.key_points"
                            :key="idx"
                        >
                            <template
                                v-for="(seg, sIdx) in parseBoldSegments(point)"
                                :key="sIdx"
                            >
                                <strong
                                    v-if="seg.bold"
                                    class="rounded bg-[#fef3c7] px-1 font-extrabold text-[#9a3412]"
                                    >{{ seg.text }}</strong
                                >
                                <template v-else>{{ seg.text }}</template>
                            </template>
                        </li>
                    </ul>
                </div>
            </article>

            <div class="flex items-center justify-between text-xs font-medium">
                <span
                    v-if="autosave.saveStatus.value === 'saving'"
                    class="text-text-muted"
                    data-test="position-saving-status"
                >
                    Menyimpan...
                </span>
                <span
                    v-else-if="autosave.saveStatus.value === 'saved'"
                    class="text-status-done-text"
                    data-test="position-saved-status"
                >
                    Posisi tersimpan
                </span>
                <span
                    v-else-if="autosave.saveStatus.value === 'error'"
                    class="text-danger-text"
                >
                    Belum tersimpan
                </span>
                <span v-else class="text-text-muted">
                    {{ module.questionCount }} soal kuis TTS menanti di akhir
                    modul
                </span>
            </div>

            <div
                class="flex flex-col-reverse gap-2.5 border-t border-border pt-4 sm:flex-row sm:items-center sm:justify-between"
            >
                <Button
                    type="button"
                    variant="secondary"
                    class="min-h-[44px] rounded-xl text-sm font-semibold"
                    :disabled="isFirstCard"
                    @click="goPrevious"
                    data-test="card-prev-button"
                >
                    <ArrowLeft class="size-4" aria-hidden="true" />
                    <span>Sebelumnya</span>
                </Button>

                <Button
                    v-if="!isLastCard"
                    type="button"
                    class="sehati-btn-primary rounded-xl px-5 text-sm font-semibold"
                    @click="goNext"
                    data-test="card-next-button"
                >
                    <span>Berikutnya</span>
                    <ArrowRight class="size-4" aria-hidden="true" />
                </Button>

                <Button
                    v-else
                    type="button"
                    class="sehati-btn-primary rounded-xl px-5 text-sm font-semibold"
                    :disabled="!canProceedQuiz"
                    @click="startQuiz"
                    data-test="start-quiz-button"
                >
                    <span>
                        {{
                            autosave.hasUnsavedChanges.value
                                ? 'Menyimpan...'
                                : module.isCompleted
                                  ? 'Ulangi Kuis TTS'
                                  : 'Mulai Kuis TTS'
                        }}
                    </span>
                    <ArrowRight class="size-4" aria-hidden="true" />
                </Button>
            </div>
        </section>
    </div>
</template>
