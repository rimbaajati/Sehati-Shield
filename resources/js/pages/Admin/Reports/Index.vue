<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import StatCard from '@/components/admin/StatCard.vue';
import type {
    AdminClassReport,
    AdminModuleReport,
    AdminSelfEfficacy,
} from '@/types/admin';

const props = defineProps<{
    perClass: AdminClassReport[];
    perModule: AdminModuleReport[];
    selfEfficacy: AdminSelfEfficacy;
    efficacy: {
        pretest: { rendah: number; tinggi: number };
        posttest: { rendah: number; tinggi: number };
    };
    crossword: { selesai: number; rata_hint: number; pernah_ungkap: number };
    classes: { id: number; name: string }[];
    filters: {
        from: string | null;
        to: string | null;
        class_id: number | null;
    };
}>();

const tab = ref<'kelas' | 'modul'>('kelas');
const from = ref(props.filters.from ?? '');
const to = ref(props.filters.to ?? '');
const classId = ref(
    props.filters.class_id ? String(props.filters.class_id) : '',
);

const apply = () => {
    router.get(
        '/admin/rekap',
        {
            from: from.value || undefined,
            to: to.value || undefined,
            class_id: classId.value || undefined,
        },
        { preserveState: true, preserveScroll: true, replace: true },
    );
};

watch([from, to, classId], apply);

const formatDecimal = (value: number | null): string =>
    value === null
        ? '—'
        : new Intl.NumberFormat('id-ID', { maximumFractionDigits: 2 }).format(
              value,
          );
</script>

<template>
    <div class="space-y-4">
        <header class="space-y-1">
            <h1 class="text-xl font-bold text-foreground">
                Rekap &amp; Statistik
            </h1>
            <p class="text-sm text-muted-foreground">
                Seluruh angka agregat. Unduh CSV dari halaman Ekspor untuk
                analisis lanjutan.
            </p>
        </header>

        <form
            class="sehati-card flex flex-wrap items-end gap-3 p-4"
            @submit.prevent="apply"
        >
            <label class="flex flex-col gap-1 text-xs font-semibold">
                Dari tanggal
                <input
                    v-model="from"
                    type="date"
                    class="min-h-11 rounded-md border border-input bg-card px-3 text-sm"
                />
            </label>
            <label class="flex flex-col gap-1 text-xs font-semibold">
                Sampai tanggal
                <input
                    v-model="to"
                    type="date"
                    class="min-h-11 rounded-md border border-input bg-card px-3 text-sm"
                />
            </label>
            <label class="flex flex-col gap-1 text-xs font-semibold">
                Kelas
                <select
                    v-model="classId"
                    class="min-h-11 rounded-md border border-input bg-card px-3 text-sm"
                >
                    <option value="">Semua kelas</option>
                    <option
                        v-for="c in classes"
                        :key="c.id"
                        :value="String(c.id)"
                    >
                        {{ c.name }}
                    </option>
                </select>
            </label>
        </form>

        <section class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <StatCard
                label="Pretest Rata-rata"
                :value="formatDecimal(selfEfficacy.pretestRata)"
                icon="book"
            />
            <StatCard
                label="Posttest Rata-rata"
                :value="formatDecimal(selfEfficacy.posttestRata)"
                icon="award"
            />
            <StatCard
                label="Selisih Rata-rata"
                :value="formatDecimal(selfEfficacy.selisihRata)"
                icon="chart"
            />
            <StatCard
                label="Pasangan Lengkap"
                :value="selfEfficacy.jumlahPasangan"
                icon="check"
            />
        </section>

        <div class="flex gap-2">
            <button
                type="button"
                :class="[
                    'rounded-xl border-2 px-4 py-2 text-sm font-semibold',
                    tab === 'kelas'
                        ? 'border-cartoon-outline bg-primary text-primary-foreground'
                        : 'border-border bg-card',
                ]"
                @click="tab = 'kelas'"
            >
                Per Kelas
            </button>
            <button
                type="button"
                :class="[
                    'rounded-xl border-2 px-4 py-2 text-sm font-semibold',
                    tab === 'modul'
                        ? 'border-cartoon-outline bg-primary text-primary-foreground'
                        : 'border-border bg-card',
                ]"
                @click="tab = 'modul'"
            >
                Per Modul
            </button>
        </div>

        <div v-if="tab === 'kelas'" class="sehati-card overflow-x-auto">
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
                            Peserta
                        </th>
                        <th
                            scope="col"
                            class="px-4 py-2 text-xs font-bold uppercase"
                        >
                            Consent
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
                        <th
                            scope="col"
                            class="px-4 py-2 text-xs font-bold uppercase"
                        >
                            Pre
                        </th>
                        <th
                            scope="col"
                            class="px-4 py-2 text-xs font-bold uppercase"
                        >
                            Post
                        </th>
                        <th
                            scope="col"
                            class="px-4 py-2 text-xs font-bold uppercase"
                        >
                            Selisih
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
                        <td class="px-4 py-2">{{ row.jumlah_peserta }}</td>
                        <td class="px-4 py-2">{{ row.consent }}</td>
                        <td class="px-4 py-2">{{ row.pretest }}</td>
                        <td class="px-4 py-2">{{ row.modul_selesai }}</td>
                        <td class="px-4 py-2">{{ row.tts }}</td>
                        <td class="px-4 py-2">{{ row.posttest }}</td>
                        <td class="px-4 py-2">
                            {{ formatDecimal(row.pretest_rata) }}
                        </td>
                        <td class="px-4 py-2">
                            {{ formatDecimal(row.posttest_rata) }}
                        </td>
                        <td class="px-4 py-2 font-semibold">
                            {{ formatDecimal(row.selisih_rata) }}
                        </td>
                    </tr>
                    <tr v-if="perClass.length === 0">
                        <td
                            colspan="10"
                            class="px-4 py-6 text-center text-sm text-muted-foreground"
                        >
                            Belum ada kelas untuk direkap.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div v-else class="sehati-card overflow-x-auto">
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
                        <td class="px-4 py-2">{{ row.selesai }}</td>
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

        <section class="grid gap-4 lg:grid-cols-2">
            <div class="sehati-card space-y-2 p-5">
                <h2 class="text-sm font-bold">
                    Distribusi Kategori (&lt; 72,9 rendah)
                </h2>
                <p class="text-sm">
                    Pretest: {{ efficacy.pretest.rendah }} rendah ·
                    {{ efficacy.pretest.tinggi }} tinggi
                </p>
                <p class="text-sm">
                    Posttest: {{ efficacy.posttest.rendah }} rendah ·
                    {{ efficacy.posttest.tinggi }} tinggi
                </p>
                <p class="text-xs text-muted-foreground">
                    Ambang ini hanya untuk analisis admin/peneliti dan tidak
                    pernah tampil di layar peserta.
                </p>
            </div>
            <div class="sehati-card space-y-2 p-5">
                <h2 class="text-sm font-bold">Teka-Teki Silang</h2>
                <p class="text-sm">Selesai: {{ crossword.selesai }}</p>
                <p class="text-sm">
                    Rata-rata hint: {{ formatDecimal(crossword.rata_hint) }}
                </p>
                <p class="text-sm">
                    Pernah Tampilkan Jawaban: {{ crossword.pernah_ungkap }}
                </p>
            </div>
        </section>
    </div>
</template>
