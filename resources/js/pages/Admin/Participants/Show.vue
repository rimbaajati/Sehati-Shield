<script setup lang="ts">
import { Link, router, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import AdminPageHeader from '@/components/admin/AdminPageHeader.vue';
import StatusBadge from '@/components/admin/StatusBadge.vue';
import CartoonIcon from '@/components/CartoonIcon.vue';
import { Input } from '@/components/ui/input';
import type { JourneyStatus } from '@/types/journey';

const props = defineProps<{
    participant: {
        id: number;
        kode: string;
        username: string;
        nickname: string;
        kelas: string | null;
        riwayat_vaksinasi_hpv: string | null;
        terdaftar: string | null;
        consent: {
            text_version: string;
            parental_consent_status: string;
            consented_at: string | null;
        } | null;
    };
    journey: JourneyStatus;
    assessments: {
        pre: {
            status: string;
            total: number | null;
            rata: number | null;
            waktu: string | null;
            versi_instrumen: string;
        } | null;
        post: {
            status: string;
            total: number | null;
            rata: number | null;
            waktu: string | null;
            versi_instrumen: string;
        } | null;
    };
    questionnaireAnswers?: {
        item_number: number;
        statement: string;
        is_reverse: boolean;
        pre_value: number | null;
        pre_label: string | null;
        pre_score: number | null;
        post_value: number | null;
        post_label: string | null;
        post_score: number | null;
    }[];
    quizRows: {
        modul: number;
        percobaan: number;
        skor_pertama: number;
        total_soal: number;
        skor_terbaik: number;
    }[];
    crossword: {
        selesai: boolean;
        hint: number;
        revealed: boolean;
        waktu: string | null;
    };
}>();

const passwordForm = useForm({ password: '', password_confirmation: '' });
const resetOpen = ref(false);

const deleteOpen = ref(false);
const deleteForm = useForm({ username: '', reason: '' });

const submitPassword = () => {
    passwordForm.post(
        `/admin/peserta/${props.participant.id}/reset-kata-sandi`,
        {
            preserveScroll: true,
            onSuccess: () => {
                passwordForm.reset();
                resetOpen.value = false;
            },
        },
    );
};

const submitDelete = () => {
    deleteForm.delete(`/admin/peserta/${props.participant.id}`, {
        preserveScroll: true,
        onFinish: () => deleteForm.reset(),
    });
};

const formatNumber = (value: number | null): string =>
    value === null ? '-' : new Intl.NumberFormat('id-ID').format(value);

const answerRows = computed(() => props.questionnaireAnswers ?? []);

const hasAnyQuestionnaireAnswer = computed(() =>
    answerRows.value.some(
        (row) => row.pre_value !== null || row.post_value !== null,
    ),
);

const preAnsweredCount = computed(
    () => answerRows.value.filter((row) => row.pre_value !== null).length,
);

const postAnsweredCount = computed(
    () => answerRows.value.filter((row) => row.post_value !== null).length,
);

const formatAnswerText = (
    value: number | null,
    label: string | null,
): string => {
    if (value === null) {
        return 'Belum dijawab';
    }

    return label ? `${value} · ${label}` : `Skala ${value}`;
};
</script>

<template>
    <div class="space-y-5">
        <div>
            <Link
                href="/admin/peserta"
                class="inline-flex min-h-[44px] items-center gap-2 rounded-xl border-2 border-cartoon-outline bg-card px-3.5 text-sm font-bold text-foreground shadow-[0_3px_0_var(--color-card-lip)] transition hover:bg-secondary"
            >
                ← Kembali ke daftar peserta
            </Link>
        </div>

        <AdminPageHeader
            :title="participant.username"
            :head-title="`Detail Peserta · ${participant.username}`"
            icon="user"
            description="Ringkasan perjalanan belajar, skor asesmen, dan pengelolaan akun peserta."
        >
            <template #titleSuffix>
                <span class="font-mono text-sm text-muted-foreground">
                    ({{ participant.kode }})
                </span>
            </template>
            <template #actions>
                <StatusBadge
                    :tone="participant.consent ? 'done' : 'warning'"
                    :label="
                        participant.consent
                            ? 'Consent tercatat'
                            : 'Belum consent'
                    "
                />
            </template>
        </AdminPageHeader>

        <section
            class="sehati-card grid gap-3 p-5 sm:grid-cols-2 lg:grid-cols-5"
        >
            <div>
                <p class="text-xs text-muted-foreground">Nama panggilan</p>
                <p class="text-sm font-semibold">{{ participant.nickname }}</p>
            </div>
            <div>
                <p class="text-xs text-muted-foreground">Kelas</p>
                <p class="text-sm font-semibold">
                    {{ participant.kelas ?? '-' }}
                </p>
            </div>
            <div>
                <p class="text-xs text-muted-foreground">
                    Riwayat Vaksinasi HPV
                </p>
                <p class="text-sm font-semibold">
                    {{
                        participant.riwayat_vaksinasi_hpv === 'pernah'
                            ? 'Pernah'
                            : participant.riwayat_vaksinasi_hpv ===
                                'belum_pernah'
                              ? 'Belum pernah'
                              : '-'
                    }}
                </p>
            </div>
            <div>
                <p class="text-xs text-muted-foreground">Terdaftar</p>
                <p class="text-sm font-semibold">
                    {{ participant.terdaftar ?? '-' }}
                </p>
            </div>
            <div>
                <p class="text-xs text-muted-foreground">
                    Versi teks persetujuan
                </p>
                <p class="text-sm font-semibold">
                    {{ participant.consent?.text_version ?? '-' }}
                </p>
            </div>
        </section>

        <section class="sehati-card space-y-3 p-5">
            <h2 class="text-sm font-bold text-foreground">
                Perjalanan Belajar ({{ journey.progressPercent }}%)
            </h2>
            <ul class="space-y-2 text-sm">
                <li
                    v-for="step in journey.steps"
                    :key="step.key"
                    class="flex items-center justify-between gap-3 rounded-xl border border-border bg-secondary/40 px-3.5 py-2.5"
                >
                    <span class="font-medium">{{ step.label }}</span>
                    <StatusBadge
                        :tone="
                            step.status === 'selesai'
                                ? 'done'
                                : step.status === 'berjalan'
                                  ? 'active'
                                  : 'locked'
                        "
                        :label="step.progressText"
                    />
                </li>
            </ul>
        </section>

        <section class="sehati-card space-y-3 p-5">
            <h2 class="text-sm font-bold text-foreground">Self-Efficacy</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-secondary/60">
                        <tr>
                            <th
                                scope="col"
                                class="px-3 py-2 text-xs font-bold uppercase"
                            >
                                Asesmen
                            </th>
                            <th
                                scope="col"
                                class="px-3 py-2 text-xs font-bold uppercase"
                            >
                                Status
                            </th>
                            <th
                                scope="col"
                                class="px-3 py-2 text-xs font-bold uppercase"
                            >
                                Total
                            </th>
                            <th
                                scope="col"
                                class="px-3 py-2 text-xs font-bold uppercase"
                            >
                                Rata-rata
                            </th>
                            <th
                                scope="col"
                                class="px-3 py-2 text-xs font-bold uppercase"
                            >
                                Dikirim
                            </th>
                            <th
                                scope="col"
                                class="px-3 py-2 text-xs font-bold uppercase"
                            >
                                Versi
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="row in [
                                {
                                    key: 'pre',
                                    label: 'Pretest',
                                    data: assessments.pre,
                                },
                                {
                                    key: 'post',
                                    label: 'Posttest',
                                    data: assessments.post,
                                },
                            ]"
                            :key="row.key"
                            class="border-t border-border"
                        >
                            <td class="px-3 py-2 font-semibold">
                                {{ row.label }}
                            </td>
                            <td class="px-3 py-2">
                                {{ row.data?.status ?? 'belum' }}
                            </td>
                            <td class="px-3 py-2">
                                {{ formatNumber(row.data?.total ?? null) }}
                            </td>
                            <td class="px-3 py-2">
                                {{ row.data?.rata ?? '-' }}
                            </td>
                            <td class="px-3 py-2 text-xs">
                                {{ row.data?.waktu ?? '-' }}
                            </td>
                            <td class="px-3 py-2 text-xs">
                                {{ row.data?.versi_instrumen ?? '-' }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section
            class="sehati-card space-y-3 p-5"
            data-test="participant-questionnaire-answers"
        >
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="text-sm font-bold text-foreground">
                        Jawaban Kuesioner Self-Efficacy
                    </h2>
                    <p class="text-xs text-muted-foreground">
                        Rincian pilihan skala (1–5) per pernyataan untuk pretest
                        dan posttest.
                    </p>
                </div>

                <div
                    v-if="answerRows.length > 0"
                    class="flex flex-wrap items-center gap-1.5"
                >
                    <StatusBadge
                        :tone="preAnsweredCount > 0 ? 'done' : 'locked'"
                        :label="`Pretest: ${preAnsweredCount}/${answerRows.length}`"
                    />
                    <StatusBadge
                        :tone="postAnsweredCount > 0 ? 'done' : 'locked'"
                        :label="`Posttest: ${postAnsweredCount}/${answerRows.length}`"
                    />
                </div>
            </div>

            <p
                v-if="answerRows.length === 0 || !hasAnyQuestionnaireAnswer"
                class="text-sm text-muted-foreground"
            >
                Peserta belum memiliki jawaban kuesioner.
            </p>

            <div v-else class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-secondary/60">
                        <tr>
                            <th
                                scope="col"
                                class="w-12 px-3 py-2 text-xs font-bold uppercase"
                            >
                                No
                            </th>
                            <th
                                scope="col"
                                class="min-w-[220px] px-3 py-2 text-xs font-bold uppercase"
                            >
                                Pernyataan
                            </th>
                            <th
                                scope="col"
                                class="min-w-[155px] px-3 py-2 text-xs font-bold uppercase"
                            >
                                Jawaban Pretest
                            </th>
                            <th
                                scope="col"
                                class="min-w-[155px] px-3 py-2 text-xs font-bold uppercase"
                            >
                                Jawaban Posttest
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="item in answerRows"
                            :key="item.item_number"
                            class="border-t border-border align-top"
                            :data-test="`questionnaire-row-${item.item_number}`"
                        >
                            <td class="px-3 py-2.5 font-mono text-xs font-bold">
                                {{ item.item_number }}
                            </td>
                            <td class="px-3 py-2.5 text-sm leading-relaxed">
                                <p class="text-foreground">
                                    {{ item.statement }}
                                </p>
                                <span
                                    v-if="item.is_reverse"
                                    class="mt-1 inline-block rounded-full border border-warning-border bg-warning-bg px-2 py-0.5 text-[11px] font-semibold text-warning-text"
                                >
                                    Skor terbalik
                                </span>
                            </td>
                            <td class="px-3 py-2.5">
                                <StatusBadge
                                    :tone="
                                        item.pre_value !== null
                                            ? 'info'
                                            : 'locked'
                                    "
                                    :label="
                                        formatAnswerText(
                                            item.pre_value,
                                            item.pre_label,
                                        )
                                    "
                                />
                                <p
                                    v-if="
                                        item.is_reverse &&
                                        item.pre_score !== null
                                    "
                                    class="mt-1 text-[11px] text-muted-foreground"
                                >
                                    Skor hitung: {{ item.pre_score }}
                                </p>
                            </td>
                            <td class="px-3 py-2.5">
                                <StatusBadge
                                    :tone="
                                        item.post_value !== null
                                            ? 'done'
                                            : 'locked'
                                    "
                                    :label="
                                        formatAnswerText(
                                            item.post_value,
                                            item.post_label,
                                        )
                                    "
                                />
                                <p
                                    v-if="
                                        item.is_reverse &&
                                        item.post_score !== null
                                    "
                                    class="mt-1 text-[11px] text-muted-foreground"
                                >
                                    Skor hitung: {{ item.post_score }}
                                </p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="sehati-card space-y-3 p-5">
            <h2 class="text-sm font-bold text-foreground">Kuis per Modul</h2>
            <p
                v-if="quizRows.length === 0"
                class="text-sm text-muted-foreground"
            >
                Belum ada percobaan kuis.
            </p>
            <table v-else class="w-full text-left text-sm">
                <thead class="bg-secondary/60">
                    <tr>
                        <th
                            scope="col"
                            class="px-3 py-2 text-xs font-bold uppercase"
                        >
                            Modul
                        </th>
                        <th
                            scope="col"
                            class="px-3 py-2 text-xs font-bold uppercase"
                        >
                            Percobaan
                        </th>
                        <th
                            scope="col"
                            class="px-3 py-2 text-xs font-bold uppercase"
                        >
                            Skor Pertama
                        </th>
                        <th
                            scope="col"
                            class="px-3 py-2 text-xs font-bold uppercase"
                        >
                            Skor Terbaik
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr
                        v-for="row in quizRows"
                        :key="row.modul"
                        class="border-t border-border"
                    >
                        <td class="px-3 py-2 font-semibold">
                            Modul {{ row.modul }}
                        </td>
                        <td class="px-3 py-2">{{ row.percobaan }}×</td>
                        <td class="px-3 py-2">
                            {{ row.skor_pertama }}/{{ row.total_soal }}
                        </td>
                        <td class="px-3 py-2">
                            {{ row.skor_terbaik }}/{{ row.total_soal }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </section>

        <section class="sehati-card space-y-2 p-5">
            <h2 class="text-sm font-bold text-foreground">Teka-Teki Silang</h2>
            <div class="flex flex-wrap gap-2">
                <StatusBadge
                    :tone="crossword.selesai ? 'done' : 'locked'"
                    :label="crossword.selesai ? 'Selesai' : 'Belum selesai'"
                />
                <StatusBadge tone="info" :label="`Hint: ${crossword.hint}`" />
                <StatusBadge
                    v-if="crossword.revealed"
                    tone="warning"
                    label="Pernah Tampilkan Jawaban"
                />
            </div>
            <p class="text-xs text-muted-foreground">
                Waktu selesai: {{ crossword.waktu ?? '-' }}
            </p>
        </section>

        <section class="sehati-card space-y-3 p-5">
            <h2 class="text-sm font-bold text-foreground">Tindakan Admin</h2>
            <p class="text-xs text-muted-foreground">
                Admin tidak dapat mengubah progres atau skor peserta. Hanya kata
                sandi dan penghapusan atas permintaan.
            </p>

            <div class="flex flex-wrap gap-2">
                <button
                    type="button"
                    class="inline-flex min-h-[44px] items-center gap-2 rounded-xl border border-border bg-secondary px-4 text-sm font-semibold"
                    data-test="open-reset-password"
                    @click="resetOpen = true"
                >
                    <CartoonIcon name="lock" size-class="size-4" />
                    Reset Kata Sandi
                </button>
                <button
                    type="button"
                    class="inline-flex min-h-[44px] items-center gap-2 rounded-xl border border-danger-border bg-danger-bg px-4 text-sm font-semibold text-danger-text"
                    data-test="open-delete-participant"
                    @click="deleteOpen = true"
                >
                    Hapus Akun
                </button>
            </div>

            <form
                v-if="resetOpen"
                class="space-y-2 rounded-xl border border-border p-3"
                @submit.prevent="submitPassword"
            >
                <p class="text-sm font-semibold">
                    Kata sandi baru untuk {{ participant.username }}
                </p>
                <Input
                    v-model="passwordForm.password"
                    type="password"
                    placeholder="Minimal 8 karakter"
                    autocomplete="new-password"
                />
                <p
                    v-if="passwordForm.errors.password"
                    class="text-xs text-danger-text"
                >
                    {{ passwordForm.errors.password }}
                </p>
                <Input
                    v-model="passwordForm.password_confirmation"
                    type="password"
                    placeholder="Ulangi kata sandi"
                    autocomplete="new-password"
                />
                <div class="flex gap-2">
                    <button
                        type="submit"
                        class="sehati-btn-primary rounded-xl px-4 text-sm"
                        :disabled="passwordForm.processing"
                    >
                        Simpan
                    </button>
                    <button
                        type="button"
                        class="rounded-xl border border-border px-4 text-sm"
                        @click="resetOpen = false"
                    >
                        Batal
                    </button>
                </div>
            </form>

            <form
                v-if="deleteOpen"
                class="space-y-2 rounded-xl border border-danger-border bg-danger-bg/40 p-3"
                @submit.prevent="submitDelete"
            >
                <p class="text-sm font-semibold text-danger-text">
                    Ketik ulang
                    <span class="font-mono">{{ participant.username }}</span>
                    untuk menghapus akun dan seluruh datanya.
                </p>
                <Input
                    v-model="deleteForm.username"
                    placeholder="username"
                    data-test="delete-confirm-input"
                />
                <Input
                    v-model="deleteForm.reason"
                    placeholder="Alasan (opsional)"
                />
                <div class="flex gap-2">
                    <button
                        type="submit"
                        class="inline-flex min-h-[44px] items-center rounded-xl border border-danger-border bg-card px-4 text-sm font-semibold text-danger-text disabled:opacity-50"
                        :disabled="
                            deleteForm.username !== participant.username ||
                            deleteForm.processing
                        "
                        data-test="confirm-delete-participant"
                    >
                        Hapus permanen
                    </button>
                    <button
                        type="button"
                        class="rounded-xl border border-border px-4 text-sm"
                        @click="deleteOpen = false"
                    >
                        Batal
                    </button>
                </div>
            </form>
        </section>
    </div>
</template>
