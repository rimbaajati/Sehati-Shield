<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import AdminPageHeader from '@/components/admin/AdminPageHeader.vue';
import StatusBadge from '@/components/admin/StatusBadge.vue';
import CartoonIcon from '@/components/CartoonIcon.vue';
import { Input } from '@/components/ui/input';
import type { JourneyStatus } from '@/types/journey';

const props = defineProps<{
    participant: {
        id: number;
        username: string;
        nickname: string;
        kelas: string | null;
        terdaftar: string | null;
        consent: string | null;
    };
    journey: JourneyStatus;
    assessments: {
        pre: {
            status: string;
            total: number | null;
            rata: number | null;
            waktu: string | null;
        } | null;
        post: {
            status: string;
            total: number | null;
            rata: number | null;
            waktu: string | null;
        } | null;
    };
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

const formatNumber = (value: number | null): string =>
    value === null ? '-' : new Intl.NumberFormat('id-ID').format(value);

const resetOpen = ref(false);
const passwordForm = useForm({
    password: '',
    password_confirmation: '',
});

const submitPassword = () => {
    passwordForm.post(
        `/guru/peserta/${props.participant.id}/reset-kata-sandi`,
        {
            preserveScroll: true,
            onSuccess: () => {
                passwordForm.reset();
                resetOpen.value = false;
            },
        },
    );
};
</script>

<template>
    <div class="space-y-4">
        <AdminPageHeader
            :title="participant.username"
            icon="user"
            :description="`${participant.kelas ?? 'Tanpa kelas'} · Terdaftar ${participant.terdaftar ?? '-'} · Consent ${participant.consent ?? 'belum'}`"
        >
            <template #titleSuffix>
                <span class="text-sm font-normal text-muted-foreground">
                    ({{ participant.nickname }})
                </span>
            </template>
            <template #actions>
                <Link
                    href="/guru/peserta"
                    class="inline-flex min-h-[44px] items-center rounded-xl border border-border bg-secondary px-4 text-xs font-bold text-foreground transition hover:bg-muted"
                >
                    ← Kembali ke daftar
                </Link>
            </template>
        </AdminPageHeader>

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
            <h2 class="text-sm font-bold text-foreground">
                Self-Efficacy (skor agregat)
            </h2>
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
                        </tr>
                    </tbody>
                </table>
            </div>
            <p class="text-xs text-muted-foreground">
                Guru hanya melihat skor agregat, bukan jawaban per butir.
            </p>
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
            <h2 class="text-sm font-bold text-foreground">Tindakan Guru</h2>
            <p class="text-xs text-muted-foreground">
                Guru tidak dapat mengubah progres atau skor peserta. Hanya
                membantu reset kata sandi bila peserta lupa.
            </p>

            <div>
                <button
                    type="button"
                    class="inline-flex min-h-[44px] items-center gap-2 rounded-xl border border-border bg-secondary px-4 text-sm font-semibold"
                    data-test="guru-open-reset-password"
                    @click="resetOpen = true"
                >
                    <CartoonIcon name="lock" size-class="size-4" />
                    <span>Reset Kata Sandi</span>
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
                    data-test="guru-reset-password-input"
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
                    data-test="guru-reset-password-confirmation"
                />
                <div class="flex gap-2">
                    <button
                        type="submit"
                        class="sehati-btn-primary rounded-xl px-4 text-sm"
                        :disabled="passwordForm.processing"
                        data-test="guru-submit-reset-password"
                    >
                        Simpan
                    </button>
                    <button
                        type="button"
                        class="min-h-[44px] rounded-xl border border-border px-4 text-sm"
                        @click="resetOpen = false"
                    >
                        Batal
                    </button>
                </div>
            </form>
        </section>
    </div>
</template>
