<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import StatCard from '@/components/admin/StatCard.vue';
import StatusBadge from '@/components/admin/StatusBadge.vue';
import CartoonIcon from '@/components/CartoonIcon.vue';
import type {
    AdminFunnelItem,
    AdminModuleReport,
    AdminOverview,
    AdminSelfEfficacy,
} from '@/types/admin';

defineProps<{
    overview: AdminOverview;
    funnel: AdminFunnelItem[];
    selfEfficacy: AdminSelfEfficacy;
    perModule: AdminModuleReport[];
    crossword: { selesai: number; rata_hint: number; pernah_ungkap: number };
    efficacy: {
        pretest: { rendah: number; tinggi: number };
        posttest: { rendah: number; tinggi: number };
    };
    trend: { tanggal: string; jumlah: number }[];
    attention: {
        pending_reviews: number;
        konten_placeholder: number;
        kelas_tanpa_guru: number;
    };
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
                <h1 class="text-xl font-bold text-foreground">Dasbor Admin</h1>
            </div>
            <p class="text-sm text-muted-foreground">
                Ringkasan agregat seluruh peserta. Data pribadi tidak
                ditampilkan di sini — ekspor memakai kode anonim.
            </p>
        </header>

        <section
            class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4"
            aria-label="Ringkasan peserta"
        >
            <StatCard
                label="Total Peserta"
                :value="formatNumber(overview.totalPeserta)"
                icon="user"
                :hint="`${overview.pesertaBelumConsent} belum menyetujui`"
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
                <h2 class="text-sm font-bold text-foreground">Self-Efficacy</h2>
                <dl class="grid grid-cols-3 gap-2 text-center">
                    <div class="rounded-xl bg-secondary/60 p-3">
                        <dt class="text-xs text-muted-foreground">Pretest</dt>
                        <dd
                            class="font-display text-xl font-bold text-foreground"
                        >
                            {{ formatDecimal(selfEfficacy.pretestRata) }}
                        </dd>
                    </div>
                    <div class="rounded-xl bg-secondary/60 p-3">
                        <dt class="text-xs text-muted-foreground">Posttest</dt>
                        <dd
                            class="font-display text-xl font-bold text-foreground"
                        >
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
                    Dihitung dari
                    {{ formatNumber(selfEfficacy.jumlahPasangan) }} peserta yang
                    mengirim pretest dan posttest.
                </p>
                <div class="grid grid-cols-2 gap-2 text-xs">
                    <div class="rounded-lg border border-border p-2">
                        <p class="font-semibold text-foreground">
                            Pretest &lt; 72,9
                        </p>
                        <p class="text-muted-foreground">
                            {{ formatNumber(efficacy.pretest.rendah) }} rendah ·
                            {{ formatNumber(efficacy.pretest.tinggi) }} tinggi
                        </p>
                    </div>
                    <div class="rounded-lg border border-border p-2">
                        <p class="font-semibold text-foreground">
                            Posttest &lt; 72,9
                        </p>
                        <p class="text-muted-foreground">
                            {{ formatNumber(efficacy.posttest.rendah) }} rendah
                            ·
                            {{ formatNumber(efficacy.posttest.tinggi) }} tinggi
                        </p>
                    </div>
                </div>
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
                                {{ formatDecimal(row.rata_percobaan_pertama) }}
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
                            >Rata-rata hint terpakai</span
                        >
                        <span class="font-semibold">{{
                            formatDecimal(crossword.rata_hint)
                        }}</span>
                    </li>
                    <li class="flex justify-between gap-2">
                        <span class="text-muted-foreground"
                            >Pernah Tampilkan Jawaban</span
                        >
                        <span class="font-semibold">{{
                            formatNumber(crossword.pernah_ungkap)
                        }}</span>
                    </li>
                </ul>
            </div>

            <div class="sehati-card space-y-3 p-5">
                <h2 class="text-sm font-bold text-foreground">
                    Perlu Perhatian
                </h2>
                <ul class="space-y-2 text-sm">
                    <li class="flex items-center justify-between gap-2">
                        <span class="text-muted-foreground"
                            >Konten bertanda placeholder</span
                        >
                        <StatusBadge
                            :tone="
                                attention.konten_placeholder > 0
                                    ? 'warning'
                                    : 'done'
                            "
                            :label="String(attention.konten_placeholder)"
                        />
                    </li>
                    <li class="flex items-center justify-between gap-2">
                        <span class="text-muted-foreground"
                            >Kelas tanpa guru</span
                        >
                        <StatusBadge
                            :tone="
                                attention.kelas_tanpa_guru > 0
                                    ? 'warning'
                                    : 'done'
                            "
                            :label="String(attention.kelas_tanpa_guru)"
                        />
                    </li>
                    <li class="flex items-center justify-between gap-2">
                        <span class="text-muted-foreground"
                            >Peserta belum consent</span
                        >
                        <StatusBadge
                            :tone="
                                overview.pesertaBelumConsent > 0
                                    ? 'warning'
                                    : 'done'
                            "
                            :label="String(overview.pesertaBelumConsent)"
                        />
                    </li>
                </ul>
                <Link
                    href="/admin/ekspor"
                    class="inline-flex min-h-[44px] items-center gap-1.5 text-sm font-semibold text-primary underline underline-offset-4"
                >
                    Buka halaman ekspor
                </Link>
            </div>
        </section>

        <section class="sehati-card space-y-3 p-5">
            <h2 class="text-sm font-bold text-foreground">
                Pendaftaran 14 Hari Terakhir
            </h2>
            <div
                class="flex items-end gap-1 overflow-x-auto pb-1"
                role="img"
                aria-label="Grafik pendaftaran harian"
            >
                <div
                    v-for="point in trend"
                    :key="point.tanggal"
                    class="flex min-w-[18px] flex-1 flex-col items-center gap-1"
                    :title="`${point.tanggal}: ${point.jumlah} peserta`"
                >
                    <div
                        class="w-full rounded-t bg-brand-rose"
                        :style="{
                            height: `${Math.max(2, point.jumlah * 6)}px`,
                        }"
                    />
                    <span class="text-[10px] text-muted-foreground">
                        {{ point.tanggal.slice(8) }}
                    </span>
                </div>
            </div>
        </section>
    </div>
</template>
