<script setup lang="ts">
import { ref } from 'vue';
import AdminPageHeader from '@/components/admin/AdminPageHeader.vue';

defineProps<{
    types: {
        key: string;
        label: string;
        description: string;
        headers: string[];
    }[];
    classes: { id: number; name: string }[];
}>();

const from = ref('');
const to = ref('');
const classId = ref('');

const buildExportUrl = (path: string): string => {
    const params = new URLSearchParams();

    if (from.value) params.set('from', from.value);
    if (to.value) params.set('to', to.value);
    if (classId.value) params.set('class_id', classId.value);

    const query = params.toString();

    return `${path}${query ? '?' + query : ''}`;
};

const downloadUrl = (key: string): string =>
    buildExportUrl(`/admin/ekspor/${key}`);

const wordDownloadUrl = (): string => buildExportUrl('/admin/ekspor-word');
</script>

<template>
    <div class="space-y-4">
        <AdminPageHeader title="Ekspor Data" icon="award">
            <template #description>
                Semua berkas memakai kode peserta anonim (<span
                    class="font-mono"
                    >P-0001</span
                >). Username, nama panggilan, nama kelas, dan kode kelas tidak
                pernah disertakan. Setiap unduhan tercatat di Log Aktivitas.
            </template>
        </AdminPageHeader>

        <form
            class="sehati-card flex flex-wrap items-end gap-3 p-4"
            @submit.prevent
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
            <p class="text-xs text-muted-foreground">
                Filter berlaku untuk unduhan berikutnya.
            </p>
        </form>

        <section
            class="sehati-card flex flex-wrap items-center justify-between gap-4 border-2 border-cartoon-outline bg-info-bg/40 p-5"
            data-test="export-word-card"
        >
            <div class="max-w-2xl space-y-1">
                <h2 class="text-base font-bold text-foreground">
                    Laporan Ringkasan Penelitian (Word / .docx)
                </h2>
                <p class="text-xs leading-relaxed text-muted-foreground">
                    Dokumen Microsoft Word siap cetak berisi ringkasan
                    kepesertaan, funnel, perbandingan Pretest vs Posttest
                    Self-Efficacy, rekap modul &amp; TTS, rekap kelas, serta
                    lampiran data responden anonim (<span class="font-mono"
                        >P-0001</span
                    >).
                </p>
            </div>
            <a
                :href="wordDownloadUrl()"
                class="sehati-btn-primary inline-flex min-h-[44px] shrink-0 items-center rounded-xl px-5 text-sm font-semibold"
                data-test="export-word-report"
            >
                Unduh Laporan Word (.docx)
            </a>
        </section>

        <div class="grid gap-3 md:grid-cols-2">
            <article
                v-for="type in types"
                :key="type.key"
                class="sehati-card flex flex-col gap-2 p-5"
                :data-test="`export-${type.key}`"
            >
                <h2 class="text-sm font-bold text-foreground">
                    {{ type.label }}
                </h2>
                <p class="text-xs leading-relaxed text-muted-foreground">
                    {{ type.description }}
                </p>
                <p
                    class="font-mono text-[11px] break-all text-muted-foreground"
                >
                    {{ type.headers.join(', ') }}
                </p>
                <a
                    :href="downloadUrl(type.key)"
                    class="sehati-btn-primary mt-auto inline-flex items-center justify-center rounded-xl px-4 text-sm"
                >
                    Unduh CSV
                </a>
            </article>
        </div>
    </div>
</template>
