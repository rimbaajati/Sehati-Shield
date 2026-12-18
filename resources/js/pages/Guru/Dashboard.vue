<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import { Check, Copy } from '@lucide/vue';
import { ref } from 'vue';
import AdminPageHeader from '@/components/admin/AdminPageHeader.vue';
import StatCard from '@/components/admin/StatCard.vue';
import StatusBadge from '@/components/admin/StatusBadge.vue';
import { Input } from '@/components/ui/input';
import type {
    AdminClassReport,
    AdminFunnelItem,
    AdminModuleReport,
    AdminOverview,
    AdminSelfEfficacy,
} from '@/types/admin';

const props = defineProps<{
    classes: {
        id: number;
        name: string;
        class_code: string;
        jumlah_peserta: number;
    }[];
    scopeClassIds: number[];
    overview: AdminOverview;
    funnel: AdminFunnelItem[];
    selfEfficacy: AdminSelfEfficacy;
    perClass: AdminClassReport[];
    perModule: AdminModuleReport[];
    crossword: { selesai: number; rata_hint: number; pernah_ungkap: number };
    filters: { from: string | null; to: string | null };
}>();

const fromDate = ref(props.filters.from ?? '');
const toDate = ref(props.filters.to ?? '');
const copiedClassId = ref<number | null>(null);

const applyDateFilter = () => {
    router.get(
        '/guru',
        {
            from: fromDate.value || undefined,
            to: toDate.value || undefined,
        },
        { preserveState: true, preserveScroll: true, replace: true },
    );
};

const resetDateFilter = () => {
    fromDate.value = '';
    toDate.value = '';
    applyDateFilter();
};

const copyClassCode = async (id: number, code: string) => {
    if (typeof navigator !== 'undefined' && navigator.clipboard) {
        try {
            await navigator.clipboard.writeText(code);
        } catch {
            // Abaikan bila izin clipboard ditolak browser.
        }
    }

    copiedClassId.value = id;
    window.setTimeout(() => {
        if (copiedClassId.value === id) {
            copiedClassId.value = null;
        }
    }, 2000);
};

const formatNumber = (value: number | null): string =>
    value === null ? '-' : new Intl.NumberFormat('id-ID').format(value);

const formatDecimal = (value: number | null): string =>
    value === null
        ? '-'
        : new Intl.NumberFormat('id-ID', { maximumFractionDigits: 2 }).format(
              value,
          );
</script>

<template>
    <div class="space-y-5">
        <AdminPageHeader
            title="Dasbor Kelas"
            icon="chart"
            :description="`Ringkasan ${classes.length} kelas yang Anda ajar. Data peserta di luar kelas Anda tidak ditampilkan.`"
        >
            <template #actions>
                <Link
                    href="/guru/kelas"
                    class="inline-flex min-h-[44px] items-center rounded-xl border border-border bg-secondary px-4 text-xs font-bold text-foreground transition hover:bg-muted"
                    data-test="guru-manage-classes-link"
                >
                    Kelola Kelas
                </Link>
            </template>
        </AdminPageHeader>

        <div
            v-if="classes.length === 0"
            class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-warning-border bg-warning-bg p-4 text-sm text-warning-text"
            data-test="guru-no-class"
        >
            <span>
                Anda belum memiliki kelas. Buat kelas baru terlebih dahulu atau
                minta admin menetapkan kelas Anda.
            </span>
            <Link
                href="/guru/kelas"
                class="sehati-btn-primary inline-flex min-h-[40px] items-center rounded-xl px-4 text-xs font-bold"
            >
                Buat Kelas
            </Link>
        </div>

        <template v-else>
            <form
                class="sehati-card flex flex-wrap items-end gap-3 p-4"
                data-test="guru-date-filter-form"
                @submit.prevent="applyDateFilter"
            >
                <label class="flex flex-col gap-1 text-xs font-semibold">
                    Dari tanggal
                    <Input
                        v-model="fromDate"
                        type="date"
                        class="w-[165px]"
                        data-test="guru-filter-from"
                    />
                </label>
                <label class="flex flex-col gap-1 text-xs font-semibold">
                    Sampai tanggal
                    <Input
                        v-model="toDate"
                        type="date"
                        class="w-[165px]"
                        data-test="guru-filter-to"
                    />
                </label>
                <button
                    type="submit"
                    class="sehati-btn-primary min-h-[44px] rounded-xl px-4 text-xs font-bold"
                    data-test="guru-filter-apply"
                >
                    Terapkan
                </button>
                <button
                    v-if="fromDate || toDate"
                    type="button"
                    class="min-h-[44px] rounded-xl border border-border px-4 text-xs font-semibold"
                    data-test="guru-filter-reset"
                    @click="resetDateFilter"
                >
                    Reset
                </button>
            </form>
            <section class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <StatCard
                    label="Total Peserta"
                    :value="formatNumber(overview.totalPeserta)"
                    icon="user"
                />
                <StatCard
                    label="Pretest Terkirim"
                    :value="formatNumber(overview.pretestTerkirim)"
                    icon="book"
                />
                <StatCard
                    label="Posttest Terkirim"
                    :value="formatNumber(overview.posttestTerkirim)"
                    icon="award"
                />
                <StatCard
                    label="Selesai Penuh"
                    :value="formatNumber(overview.pesertaSelesaiPenuh)"
                    icon="check"
                />
            </section>

            <section class="grid gap-4 lg:grid-cols-2">
                <div class="sehati-card space-y-3 p-5">
                    <h2 class="text-sm font-bold text-foreground">
                        Funnel Penyelesaian
                    </h2>
                    <ul class="space-y-2.5">
                        <li
                            v-for="item in funnel"
                            :key="item.key"
                            class="space-y-1"
                        >
                            <div
                                class="flex items-center justify-between gap-2 text-xs"
                            >
                                <span class="font-semibold text-foreground">{{
                                    item.label
                                }}</span>
                                <span class="text-muted-foreground">
                                    {{ formatNumber(item.jumlah) }} ·
                                    {{ item.persen }}%
                                </span>
                            </div>
                            <div
                                class="h-2.5 w-full overflow-hidden rounded-full bg-secondary"
                            >
                                <div
                                    class="sehati-progress-fill h-full rounded-full"
                                    :style="{
                                        width: `${Math.min(100, item.persen)}%`,
                                    }"
                                />
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="sehati-card space-y-3 p-5">
                    <h2 class="text-sm font-bold text-foreground">
                        Self-Efficacy Kelas
                    </h2>
                    <dl class="grid grid-cols-3 gap-2 text-center">
                        <div class="rounded-xl bg-secondary/60 p-3">
                            <dt class="text-xs text-muted-foreground">
                                Pretest
                            </dt>
                            <dd class="font-display text-xl font-bold">
                                {{ formatDecimal(selfEfficacy.pretestRata) }}
                            </dd>
                        </div>
                        <div class="rounded-xl bg-secondary/60 p-3">
                            <dt class="text-xs text-muted-foreground">
                                Posttest
                            </dt>
                            <dd class="font-display text-xl font-bold">
                                {{ formatDecimal(selfEfficacy.posttestRata) }}
                            </dd>
                        </div>
                        <div class="rounded-xl bg-info-bg p-3">
                            <dt class="text-xs text-info-text">Selisih</dt>
                            <dd
                                class="font-display text-xl font-bold text-info-text"
                            >
                                {{ formatDecimal(selfEfficacy.selisihRata) }}
                            </dd>
                        </div>
                    </dl>
                    <p class="text-xs text-muted-foreground">
                        Dari
                        {{ formatNumber(selfEfficacy.jumlahPasangan) }} peserta
                        yang mengirim pretest dan posttest.
                    </p>
                </div>
            </section>

            <section class="sehati-card overflow-hidden">
                <div
                    class="flex items-center justify-between gap-2 border-b border-border px-5 py-3"
                >
                    <h2 class="text-sm font-bold text-foreground">
                        Kelas Saya
                    </h2>
                    <Link
                        href="/guru/peserta"
                        class="text-xs font-semibold text-primary transition hover:opacity-80"
                    >
                        Lihat peserta
                    </Link>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-secondary/60">
                            <tr>
                                <th
                                    scope="col"
                                    class="px-4 py-2 text-xs font-bold uppercase"
                                >
                                    Kelas
                                </th>
                                <th
                                    scope="col"
                                    class="px-4 py-2 text-xs font-bold uppercase"
                                >
                                    Kode
                                </th>
                                <th
                                    scope="col"
                                    class="px-4 py-2 text-xs font-bold uppercase"
                                >
                                    Peserta
                                </th>
                                <th
                                    scope="col"
                                    class="px-4 py-2 text-xs font-bold uppercase"
                                >
                                    Pretest
                                </th>
                                <th
                                    scope="col"
                                    class="px-4 py-2 text-xs font-bold uppercase"
                                >
                                    Modul
                                </th>
                                <th
                                    scope="col"
                                    class="px-4 py-2 text-xs font-bold uppercase"
                                >
                                    TTS
                                </th>
                                <th
                                    scope="col"
                                    class="px-4 py-2 text-xs font-bold uppercase"
                                >
                                    Posttest
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="row in perClass"
                                :key="row.class_id"
                                class="border-t border-border"
                            >
                                <td class="px-4 py-2 font-semibold">
                                    {{ row.nama_kelas }}
                                </td>
                                <td class="px-4 py-2 font-mono text-xs">
                                    <div class="flex items-center gap-2">
                                        <span>
                                            {{
                                                classes.find(
                                                    (c) =>
                                                        c.id === row.class_id,
                                                )?.class_code ?? '-'
                                            }}
                                        </span>
                                        <button
                                            v-if="
                                                classes.find(
                                                    (c) =>
                                                        c.id === row.class_id,
                                                )?.class_code
                                            "
                                            type="button"
                                            class="inline-flex min-h-[32px] items-center gap-1 rounded-lg border border-border bg-card px-2 font-sans text-[11px] font-semibold text-foreground transition hover:bg-secondary"
                                            :data-test="`guru-dashboard-copy-${row.class_id}`"
                                            @click="
                                                copyClassCode(
                                                    row.class_id,
                                                    classes.find(
                                                        (c) =>
                                                            c.id ===
                                                            row.class_id,
                                                    )!.class_code,
                                                )
                                            "
                                        >
                                            <Check
                                                v-if="
                                                    copiedClassId ===
                                                    row.class_id
                                                "
                                                class="size-3 text-status-done-text"
                                                aria-hidden="true"
                                            />
                                            <Copy
                                                v-else
                                                class="size-3"
                                                aria-hidden="true"
                                            />
                                            <span>{{
                                                copiedClassId === row.class_id
                                                    ? 'Tersalin'
                                                    : 'Salin'
                                            }}</span>
                                        </button>
                                    </div>
                                </td>
                                <td class="px-4 py-2">
                                    {{ row.jumlah_peserta }}
                                </td>
                                <td class="px-4 py-2">{{ row.pretest }}</td>
                                <td class="px-4 py-2">
                                    {{ row.modul_selesai }}
                                </td>
                                <td class="px-4 py-2">{{ row.tts }}</td>
                                <td class="px-4 py-2">{{ row.posttest }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="sehati-card overflow-hidden">
                <h2
                    class="border-b border-border px-5 py-3 text-sm font-bold text-foreground"
                >
                    Rekap per Modul
                </h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-secondary/60">
                            <tr>
                                <th
                                    scope="col"
                                    class="px-4 py-2 text-xs font-bold uppercase"
                                >
                                    Modul
                                </th>
                                <th
                                    scope="col"
                                    class="px-4 py-2 text-xs font-bold uppercase"
                                >
                                    Selesai
                                </th>
                                <th
                                    scope="col"
                                    class="px-4 py-2 text-xs font-bold uppercase"
                                >
                                    Rata Percobaan Pertama
                                </th>
                                <th
                                    scope="col"
                                    class="px-4 py-2 text-xs font-bold uppercase"
                                >
                                    Rata Terbaik
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="row in perModule"
                                :key="row.modul"
                                class="border-t border-border"
                            >
                                <td class="px-4 py-2 font-semibold">
                                    Modul {{ row.modul }}
                                </td>
                                <td class="px-4 py-2">
                                    {{ formatNumber(row.selesai) }}
                                </td>
                                <td class="px-4 py-2">
                                    {{
                                        formatDecimal(
                                            row.rata_percobaan_pertama,
                                        )
                                    }}
                                </td>
                                <td class="px-4 py-2">
                                    {{ formatDecimal(row.rata_terbaik) }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="grid gap-4 lg:grid-cols-2">
                <div class="sehati-card space-y-3 p-5">
                    <h2 class="text-sm font-bold text-foreground">
                        Ekspor Data Kelas
                    </h2>
                    <p class="text-xs text-muted-foreground">
                        Berkas CSV memakai kode peserta anonim dan hanya memuat
                        peserta di kelas Anda.
                    </p>
                    <div class="flex flex-wrap gap-2">
                        <a
                            v-for="jenis in [
                                'peserta',
                                'kuis',
                                'tts',
                                'rekap-kelas',
                            ]"
                            :key="jenis"
                            :href="`/guru/ekspor/${jenis}`"
                            class="inline-flex min-h-[44px] items-center rounded-xl border border-border bg-secondary px-4 text-xs font-semibold"
                            :data-test="`guru-export-${jenis}`"
                        >
                            Unduh {{ jenis }}
                        </a>
                    </div>
                </div>

                <div class="sehati-card space-y-2 p-5">
                    <h2 class="text-sm font-bold text-foreground">
                        Teka-Teki Silang
                    </h2>
                    <ul class="space-y-1.5 text-sm">
                        <li class="flex justify-between gap-2">
                            <span class="text-muted-foreground"
                                >Peserta selesai</span
                            >
                            <span class="font-semibold">{{
                                formatNumber(crossword.selesai)
                            }}</span>
                        </li>
                        <li class="flex justify-between gap-2">
                            <span class="text-muted-foreground"
                                >Rata-rata hint</span
                            >
                            <span class="font-semibold">{{
                                formatDecimal(crossword.rata_hint)
                            }}</span>
                        </li>
                        <li class="flex items-center justify-between gap-2">
                            <span class="text-muted-foreground"
                                >Pernah Tampilkan Jawaban</span
                            >
                            <StatusBadge
                                tone="info"
                                :label="String(crossword.pernah_ungkap)"
                            />
                        </li>
                    </ul>
                </div>
            </section>
        </template>
    </div>
</template>
