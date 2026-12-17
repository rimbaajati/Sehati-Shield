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

const downloadUrl = (key: string): string => {
    const params = new URLSearchParams();

    if (from.value) params.set('from', from.value);
    if (to.value) params.set('to', to.value);
    if (classId.value) params.set('class_id', classId.value);

    const query = params.toString();

    return `/admin/ekspor/${key}${query ? '?' + query : ''}`;
};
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
