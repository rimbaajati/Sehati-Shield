<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import StatusBadge from '@/components/admin/StatusBadge.vue';
import type { JourneyStatus } from '@/types/journey';

defineProps<{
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
    value === null ? '—' : new Intl.NumberFormat('id-ID').format(value);
</script>

<template>
    <div class="space-y-4">
        <div>
            <Link
                href="/guru/peserta"
                class="text-xs font-semibold text-primary underline underline-offset-4"
            >
                ← Kembali ke daftar peserta
            </Link>
            <h1 class="text-xl font-bold text-foreground">
                {{ participant.username }}
                <span class="text-sm font-normal text-muted-foreground"
                    >({{ participant.nickname }})</span
                >
            </h1>
            <p class="text-xs text-muted-foreground">
                {{ participant.kelas ?? 'Tanpa kelas' }} · Terdaftar
                {{ participant.terdaftar ?? '—' }} · Consent
                {{ participant.consent ?? 'belum' }}
            </p>
        </div>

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
                                {{ row.data?.rata ?? '—' }}
                            </td>
                            <td class="px-3 py-2 text-xs">
                                {{ row.data?.waktu ?? '—' }}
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
                Waktu selesai: {{ crossword.waktu ?? '—' }}
            </p>
        </section>
    </div>
</template>
