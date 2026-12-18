<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import {
    AlertCircle,
    ArrowLeft,
    ArrowRight,
    CheckCircle2,
    ClipboardList,
    RefreshCw,
} from '@lucide/vue';
import { computed, ref } from 'vue';
import LikertItem from '@/components/LikertItem.vue';
import ProgressBar from '@/components/ProgressBar.vue';
import { Button } from '@/components/ui/button';
import { Spinner } from '@/components/ui/spinner';
import { useAssessmentAutosave } from '@/composables/useAssessmentAutosave';
import { beranda } from '@/routes';
import {
    answer as posttestAnswer,
    submit as posttestSubmit,
} from '@/routes/posttest';
import {
    answer as pretestAnswer,
    submit as pretestSubmit,
} from '@/routes/pretest';
import type {
    AssessmentAnswersMap,
    AssessmentItemData,
    AssessmentKind,
    AssessmentScale,
} from '@/types/assessment';

const props = defineProps<{
    kind: AssessmentKind;
    items: AssessmentItemData[];
    scale: AssessmentScale;
    answers: AssessmentAnswersMap;
    status: string;
    firstUnansweredIndex: number;
}>();

type ScreenMode = 'intro' | 'question' | 'review' | 'confirm';

const isPosttest = computed(() => props.kind === 'posttest');
const pageTitle = computed(() =>
    isPosttest.value ? 'Posttest Self-Efficacy' : 'Pretest Self-Efficacy',
);

const answerUrl = computed(() =>
    isPosttest.value ? posttestAnswer.url() : pretestAnswer.url(),
);
const submitUrl = computed(() =>
    isPosttest.value ? posttestSubmit.url() : pretestSubmit.url(),
);

const autosave = useAssessmentAutosave({
    answerUrl: answerUrl.value,
    initialAnswers: props.answers,
});

const hasSavedAnswers = Object.keys(props.answers).length > 0;
const initialScreen: ScreenMode = !hasSavedAnswers
    ? 'intro'
    : props.firstUnansweredIndex >= props.items.length
      ? 'review'
      : 'question';

const screen = ref<ScreenMode>(initialScreen);
const currentIndex = ref<number>(
    props.firstUnansweredIndex < props.items.length
        ? props.firstUnansweredIndex
        : Math.max(0, props.items.length - 1),
);
const submitting = ref(false);
const submitError = ref<string | null>(null);

const currentItem = computed(() => props.items[currentIndex.value]);
const isLastItem = computed(() => currentIndex.value >= props.items.length - 1);

const unansweredItems = computed(() =>
    props.items.filter(
        (item) => autosave.answers[item.item_number] === undefined,
    ),
);

const allAnswered = computed(
    () =>
        props.items.length > 0 &&
        autosave.answeredCount.value === props.items.length,
);

const currentItemAnswered = computed(() => {
    const item = currentItem.value;
    if (!item) {
        return false;
    }

    return autosave.answers[item.item_number] !== undefined;
});

const questionProgressPercent = computed(() => {
    if (props.items.length === 0) {
        return 0;
    }

    return Math.round(((currentIndex.value + 1) / props.items.length) * 100);
});

const startOrResume = () => {
    if (props.items.length === 0) {
        return;
    }

    if (props.firstUnansweredIndex >= props.items.length && hasSavedAnswers) {
        screen.value = 'review';
        return;
    }

    currentIndex.value =
        props.firstUnansweredIndex < props.items.length
            ? props.firstUnansweredIndex
            : 0;
    screen.value = 'question';
};

const goPrevious = () => {
    if (currentIndex.value > 0) {
        currentIndex.value -= 1;
    }
};

const goNext = () => {
    if (!currentItemAnswered.value || autosave.hasUnsavedChanges.value) {
        return;
    }

    if (isLastItem.value) {
        screen.value = 'review';
        return;
    }

    currentIndex.value += 1;
};

const jumpToItem = (index: number) => {
    currentIndex.value = index;
    screen.value = 'question';
};

const handleSelectValue = (value: number) => {
    const item = currentItem.value;
    if (!item) {
        return;
    }

    autosave.selectAnswer(item.item_number, value);
};

const openConfirm = () => {
    if (!allAnswered.value || autosave.hasUnsavedChanges.value) {
        return;
    }

    submitError.value = null;
    screen.value = 'confirm';
};

const submitFinal = () => {
    if (
        submitting.value ||
        !allAnswered.value ||
        autosave.hasUnsavedChanges.value
    ) {
        return;
    }

    submitting.value = true;
    submitError.value = null;

    router.post(
        submitUrl.value,
        {},
        {
            onError: (errors) => {
                submitError.value =
                    errors.answers ||
                    'Pengiriman belum berhasil. Periksa kembali jawabanmu.';
            },
            onFinish: () => {
                submitting.value = false;
            },
        },
    );
};
</script>

<template>
    <Head :title="pageTitle" />

    <div class="space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <Link
                :href="beranda()"
                class="inline-flex min-h-[44px] items-center gap-2 rounded-xl border border-border bg-card px-3.5 text-sm font-medium text-foreground transition hover:bg-secondary"
                data-test="save-and-back-beranda"
            >
                <ArrowLeft class="size-4" aria-hidden="true" />
                <span>Simpan dan kembali ke Beranda</span>
            </Link>
        </div>

        <section
            v-if="autosave.saveStatus.value === 'error'"
            role="alert"
            class="flex flex-wrap items-center justify-between gap-3 rounded-[var(--radius-card)] border border-warning-border bg-warning-bg p-4 text-sm text-warning-text"
            data-test="autosave-error-banner"
        >
            <div class="flex items-start gap-2.5">
                <AlertCircle
                    class="mt-0.5 size-5 shrink-0"
                    aria-hidden="true"
                />
                <div>
                    <p class="font-semibold">Belum tersimpan, mencoba lagi</p>
                    <p class="text-xs leading-relaxed">
                        Koneksi sempat terganggu. Jawabanmu masih ada di layar
                        ini dan menunggu disimpan ke server.
                    </p>
                </div>
            </div>

            <Button
                type="button"
                variant="outline"
                class="min-h-[44px] rounded-xl text-xs font-semibold"
                @click="autosave.retryNow()"
                data-test="autosave-retry-button"
            >
                <RefreshCw class="size-4" aria-hidden="true" />
                <span>Coba lagi</span>
            </Button>
        </section>

        <!-- Keadaan Kosong Bila Butir Belum Diisi -->
        <section
            v-if="items.length === 0"
            class="sehati-card space-y-4 p-5 sm:p-6"
            data-test="assessment-empty"
        >
            <div class="flex items-start gap-3">
                <AlertCircle
                    class="mt-0.5 size-6 shrink-0 text-warning-text"
                    aria-hidden="true"
                />
                <div class="space-y-1">
                    <h1 class="text-xl font-bold text-foreground">
                        Kuesioner {{ pageTitle }} Belum Tersedia
                    </h1>
                    <p class="text-sm leading-relaxed text-text-secondary">
                        Belum ada butir pernyataan kuesioner di server. Hubungi
                        admin atau guru untuk mengisi konten terlebih dahulu
                        (<span class="font-mono">ContentSeeder</span>).
                    </p>
                </div>
            </div>
        </section>

        <!-- Layar Pembuka -->
        <section
            v-else-if="screen === 'intro'"
            class="sehati-card space-y-5 p-5 sm:p-6"
            data-test="assessment-intro"
        >
            <div class="flex items-start gap-3">
                <ClipboardList
                    class="mt-0.5 size-6 shrink-0 text-primary"
                    aria-hidden="true"
                />
                <div class="space-y-1">
                    <span
                        class="inline-block rounded-full border border-status-active-border bg-status-active-bg px-2.5 py-0.5 text-xs font-bold text-status-active-text"
                    >
                        {{
                            isPosttest
                                ? 'Pengukuran Posttest (Hari ke-7)'
                                : 'Pengukuran Pretest (Hari ke-1)'
                        }}
                    </span>
                    <h1 class="text-xl font-bold text-foreground">
                        {{ pageTitle }}
                    </h1>
                    <p class="text-sm text-text-muted">
                        {{ items.length }} pernyataan (Lismidiati et al., 2022)
                        · Skala {{ scale.min }} sampai {{ scale.max }}
                    </p>
                </div>
            </div>

            <div class="space-y-3 text-sm leading-relaxed text-text-secondary">
                <p v-if="!isPosttest">
                    Pretest ini <strong>bukan ujian</strong> dan tidak ada
                    jawaban benar atau salah. Pilih jawaban yang paling sesuai
                    dengan pendapat dan keyakinanmu saat ini sebelum mulai
                    belajar.
                </p>
                <p v-else>
                    Posttest ini <strong>bukan ujian</strong> dan tidak ada
                    jawaban benar atau salah. Pilih jawaban yang paling sesuai
                    dengan keyakinan yang kamu rasakan sekarang setelah
                    menyelesaikan 6 modul dan TTS.
                </p>
                <div
                    class="space-y-1 rounded-xl border border-info-border bg-info-bg p-3.5 text-xs text-info-text"
                >
                    <p class="font-bold">Petunjuk Pengisian:</p>
                    <p>
                        Pilih salah satu pilihan yang paling sesuai dengan
                        pendapatmu pada setiap pernyataan. Keterangan:
                        <strong>STS</strong> = Sangat Tidak Setuju,
                        <strong>TS</strong> = Tidak Setuju,
                        <strong>RR</strong> = Ragu-ragu, <strong>S</strong> =
                        Setuju, <strong>SS</strong> = Sangat Setuju.
                    </p>
                </div>
            </div>

            <Button
                type="button"
                class="sehati-btn-primary w-full rounded-xl text-sm font-semibold"
                @click="startOrResume"
                data-test="assessment-start-button"
            >
                <span>{{ hasSavedAnswers ? 'Lanjutkan' : 'Mulai' }}</span>
                <ArrowRight class="size-4" aria-hidden="true" />
            </Button>
        </section>

        <!-- Layar Satu Butir Per Layar -->
        <section
            v-else-if="screen === 'question' && currentItem"
            class="sehati-card space-y-5 p-5 sm:p-6"
            data-test="assessment-question-screen"
        >
            <div class="space-y-3">
                <div class="flex items-center justify-between gap-2">
                    <h1 class="text-sm font-bold text-primary">
                        {{ pageTitle }}
                    </h1>
                    <span
                        class="text-xs font-semibold text-text-muted"
                        data-test="question-counter"
                    >
                        Butir {{ currentIndex + 1 }} dari {{ items.length }}
                    </span>
                </div>

                <ProgressBar
                    :value="questionProgressPercent"
                    :label="`Butir ${currentIndex + 1} dari ${items.length}`"
                />
            </div>

            <LikertItem
                :item="currentItem"
                :scale="scale"
                :model-value="autosave.answers[currentItem.item_number]"
                :save-status="autosave.saveStatus.value"
                :error-message="autosave.errorMessage.value"
                @update:model-value="handleSelectValue"
            />

            <div
                class="flex flex-col-reverse gap-2.5 border-t border-border pt-4 sm:flex-row sm:items-center sm:justify-between"
            >
                <Button
                    type="button"
                    variant="secondary"
                    class="min-h-[44px] rounded-xl text-sm font-semibold"
                    :disabled="currentIndex === 0"
                    @click="goPrevious"
                    data-test="assessment-prev-button"
                >
                    <ArrowLeft class="size-4" aria-hidden="true" />
                    <span>Sebelumnya</span>
                </Button>

                <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                    <Button
                        v-if="allAnswered && !isLastItem"
                        type="button"
                        variant="outline"
                        class="min-h-[44px] rounded-xl text-xs font-semibold"
                        :disabled="autosave.hasUnsavedChanges.value"
                        @click="screen = 'review'"
                        data-test="assessment-to-review-button"
                    >
                        <span>Ke Layar Tinjau</span>
                    </Button>

                    <Button
                        type="button"
                        class="sehati-btn-primary rounded-xl px-5 text-sm font-semibold"
                        :disabled="
                            !currentItemAnswered ||
                            autosave.hasUnsavedChanges.value
                        "
                        @click="goNext"
                        data-test="assessment-next-button"
                    >
                        <span>
                            {{ isLastItem ? 'Tinjau Jawaban' : 'Berikutnya' }}
                        </span>
                        <ArrowRight class="size-4" aria-hidden="true" />
                    </Button>
                </div>
            </div>
        </section>

        <!-- Layar Tinjau -->
        <section
            v-else-if="screen === 'review'"
            class="sehati-card space-y-5 p-5 sm:p-6"
            data-test="assessment-review-screen"
        >
            <div class="space-y-1.5">
                <h1 class="text-xl font-bold text-foreground">
                    Tinjau Jawaban {{ isPosttest ? 'Posttest' : 'Pretest' }}
                </h1>
                <p class="text-sm text-text-secondary">
                    Terjawab
                    <strong>{{ autosave.answeredCount.value }}</strong> dari
                    <strong>{{ items.length }}</strong> butir.
                </p>
            </div>

            <div
                v-if="unansweredItems.length > 0"
                class="space-y-2 rounded-xl border border-warning-border bg-warning-bg p-4 text-sm text-warning-text"
                data-test="unanswered-list"
            >
                <p class="font-semibold">
                    Masih ada {{ unansweredItems.length }} butir yang belum
                    dijawab:
                </p>
                <div class="flex flex-wrap gap-2">
                    <button
                        v-for="item in unansweredItems"
                        :key="item.item_number"
                        type="button"
                        @click="jumpToItem(item.order - 1)"
                        class="min-h-[44px] rounded-xl border border-warning-border bg-card px-3 text-xs font-semibold text-foreground transition hover:bg-secondary"
                    >
                        Isi Butir {{ item.order }}
                    </button>
                </div>
            </div>

            <ul class="space-y-2.5">
                <li
                    v-for="(item, idx) in items"
                    :key="item.item_number"
                    class="flex items-center justify-between gap-3 rounded-xl border border-border bg-secondary/40 px-3.5 py-3 text-sm"
                >
                    <div class="min-w-0 space-y-0.5">
                        <p class="font-semibold text-foreground">
                            Butir {{ item.order }}
                        </p>
                        <p class="truncate text-xs text-text-muted">
                            {{ item.statement }}
                        </p>
                    </div>

                    <div class="flex shrink-0 items-center gap-2">
                        <span
                            v-if="
                                autosave.answers[item.item_number] !== undefined
                            "
                            class="inline-flex items-center gap-1 rounded-full border border-status-done-border bg-status-done-bg px-2.5 py-0.5 text-xs font-semibold text-status-done-text"
                        >
                            <CheckCircle2 class="size-3.5" aria-hidden="true" />
                            <span
                                >Skala
                                {{ autosave.answers[item.item_number] }}</span
                            >
                        </span>
                        <span
                            v-else
                            class="rounded-full border border-status-locked-border bg-card px-2.5 py-0.5 text-xs font-semibold text-status-locked-text"
                        >
                            Kosong
                        </span>

                        <button
                            type="button"
                            @click="jumpToItem(idx)"
                            class="min-h-[44px] rounded-xl border border-border bg-card px-3 text-xs font-semibold text-primary transition hover:bg-secondary"
                            :data-test="`review-edit-${item.order}`"
                        >
                            {{
                                autosave.answers[item.item_number] !== undefined
                                    ? 'Ubah'
                                    : 'Jawab'
                            }}
                        </button>
                    </div>
                </li>
            </ul>

            <div class="flex flex-col gap-2.5 sm:flex-row sm:justify-between">
                <Button
                    type="button"
                    variant="secondary"
                    class="min-h-[44px] rounded-xl text-sm font-semibold"
                    @click="jumpToItem(Math.max(0, items.length - 1))"
                >
                    <ArrowLeft class="size-4" aria-hidden="true" />
                    <span>Kembali ke Butir Terakhir</span>
                </Button>

                <Button
                    type="button"
                    class="sehati-btn-primary rounded-xl px-6 text-sm font-semibold"
                    :disabled="!allAnswered || autosave.hasUnsavedChanges.value"
                    @click="openConfirm"
                    data-test="assessment-open-confirm-button"
                >
                    <span>Kirim Jawaban</span>
                    <ArrowRight class="size-4" aria-hidden="true" />
                </Button>
            </div>
        </section>

        <!-- Konfirmasi Pengiriman di Dalam Halaman -->
        <section
            v-else-if="screen === 'confirm'"
            class="sehati-card space-y-5 p-5 sm:p-6"
            data-test="assessment-confirm-screen"
        >
            <div class="space-y-2">
                <h1 class="text-xl font-bold text-foreground">
                    Konfirmasi Pengiriman
                </h1>
                <p class="text-sm leading-relaxed text-text-secondary">
                    Kamu sudah menjawab semua
                    <strong>{{ items.length }}</strong> butir pernyataan.
                    Setelah dikirim, jawaban tidak dapat diubah lagi.
                </p>
            </div>

            <div
                v-if="submitError"
                role="alert"
                class="rounded-xl border border-danger-border bg-danger-bg p-3.5 text-sm font-medium text-danger-text"
            >
                {{ submitError }}
            </div>

            <div
                class="flex flex-col-reverse gap-2.5 sm:flex-row sm:justify-between"
            >
                <Button
                    type="button"
                    variant="secondary"
                    class="min-h-[44px] rounded-xl text-sm font-semibold"
                    :disabled="submitting"
                    @click="screen = 'review'"
                    data-test="assessment-cancel-confirm-button"
                >
                    <ArrowLeft class="size-4" aria-hidden="true" />
                    <span>Periksa Lagi</span>
                </Button>

                <Button
                    type="button"
                    class="sehati-btn-primary rounded-xl px-6 text-sm font-semibold"
                    :disabled="
                        submitting ||
                        !allAnswered ||
                        autosave.hasUnsavedChanges.value
                    "
                    @click="submitFinal"
                    data-test="assessment-final-submit-button"
                >
                    <Spinner v-if="submitting" />
                    <span>Ya, Kirim Sekarang</span>
                </Button>
            </div>
        </section>
    </div>
</template>
