<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import StatCard from '@/components/admin/StatCard.vue';
import StatusBadge from '@/components/admin/StatusBadge.vue';
import CartoonIcon from '@/components/CartoonIcon.vue';
import type {
    AdminClassReport,
    AdminFunnelItem,
    AdminModuleReport,
    AdminOverview,
    AdminSelfEfficacy,
} from '@/types/admin';

defineProps<{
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

const formatNumber = (value: number | null): string =>
    value === null ? '—' : new Intl.NumberFormat('id-ID').format(value);

const formatDecimal = (value: number | null): string =>
    value === null
        ? '—'
        : new Intl.NumberFormat('id-ID', { maximumFractionDigits: 2 }).format(
              value,
          );
</script>

<template>
    <div class="space-y-5">
        <header class="sehati-card space-y-2 p-5">
            <div class="flex items-center gap-2.5">
                <CartoonIcon name="chart" size-class="size-6" />
                <h1 class="text-xl font-bold text-foreground">Dasbor Kelas</h1>
            </div>
            <p class="text-sm text-muted-foreground">
                Ringkasan {{ classes.length }} kelas yang Anda ajar. Data
                peserta di luar kelas Anda tidak ditampilkan.
            </p>
        </header>

        <div
            v-if="classes.length === 0"
            class="rounded-xl border border-warning-border bg-warning-bg p-4 text-sm text-warning-text"
            data-test="guru-no-class"
        >
            Anda belum ditetapkan sebagai guru pemilik kelas mana pun. Hubungi
            admin untuk penetapan kelas.
        </div>

        <template v-else>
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
                        class="text-xs font-semibold text-primary underline underline-offset-4"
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
                                    {{
                                        classes.find(
                                            (c) => c.id === row.class_id,
                                        )?.class_code ?? '—'
                                    }}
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
