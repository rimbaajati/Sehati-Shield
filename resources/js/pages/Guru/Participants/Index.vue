<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import DataTable from '@/components/admin/DataTable.vue';
import Pagination from '@/components/admin/Pagination.vue';
import StatusBadge from '@/components/admin/StatusBadge.vue';
import { Input } from '@/components/ui/input';
import type { AdminPage } from '@/types/admin';

type Row = {
    id: number;
    username: string;
    nickname: string;
    kelas: string | null;
    terdaftar: string | null;
    consent: boolean;
    progres: number;
    pretest: boolean;
    modul_selesai: number;
    tts: boolean;
    posttest: boolean;
};

const props = defineProps<{
    participants: AdminPage<Row>;
    classes: { id: number; name: string }[];
    filters: { q: string | null; class_id: number | null };
}>();

const search = ref(props.filters.q ?? '');
const classId = ref(
    props.filters.class_id ? String(props.filters.class_id) : '',
);
let timer: ReturnType<typeof setTimeout> | null = null;

const apply = () => {
    router.get(
        '/guru/peserta',
        { q: search.value || undefined, class_id: classId.value || undefined },
        { preserveState: true, preserveScroll: true, replace: true },
    );
};

watch(search, () => {
    if (timer) clearTimeout(timer);
    timer = setTimeout(apply, 300);
});
watch(classId, apply);

const headers = [
    'Username',
    'Kelas',
    'Terdaftar',
    'Consent',
    'Progres',
    'Langkah',
];
</script>

<template>
    <div class="space-y-4">
        <header class="space-y-1">
            <h1 class="text-xl font-bold text-foreground">
                Peserta Kelas Saya
            </h1>
            <p class="text-sm text-muted-foreground">
                Hanya peserta di kelas yang Anda ajar. Guru tidak melihat
                jawaban per butir.
            </p>
        </header>

        <form
            class="sehati-card flex flex-wrap items-end gap-3 p-4"
            @submit.prevent="apply"
        >
            <label
                class="flex min-w-[200px] flex-1 flex-col gap-1 text-xs font-semibold"
            >
                Cari username / nama panggilan
                <Input
                    v-model="search"
                    type="search"
                    data-test="guru-participant-search"
                />
            </label>
            <label class="flex flex-col gap-1 text-xs font-semibold">
                Kelas
                <select
                    v-model="classId"
                    class="min-h-11 rounded-md border border-input bg-card px-3 text-sm"
                    data-test="guru-participant-class"
                >
                    <option value="">Semua kelas saya</option>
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

        <DataTable
            :headers="headers"
            :row-count="participants.data.length"
            empty-title="Belum ada peserta"
            empty-description="Peserta yang mendaftar dengan kode kelas Anda akan muncul di sini."
        >
            <tr
                v-for="row in participants.data"
                :key="row.id"
                class="border-t border-border align-top"
                :data-test="`guru-participant-${row.id}`"
            >
                <td class="px-3.5 py-2.5">
                    <Link
                        :href="`/guru/peserta/${row.id}`"
                        class="font-semibold text-primary underline underline-offset-4"
                    >
                        {{ row.username }}
                    </Link>
                    <p class="text-xs text-muted-foreground">
                        {{ row.nickname }}
                    </p>
                </td>
                <td class="px-3.5 py-2.5 text-sm">{{ row.kelas ?? '—' }}</td>
                <td class="px-3.5 py-2.5 text-sm">
                    {{ row.terdaftar ?? '—' }}
                </td>
                <td class="px-3.5 py-2.5">
                    <StatusBadge
                        :tone="row.consent ? 'done' : 'warning'"
                        :label="row.consent ? 'Tercatat' : 'Belum'"
                    />
                </td>
                <td class="px-3.5 py-2.5 text-sm font-semibold">
                    {{ row.progres }}%
                </td>
                <td class="px-3.5 py-2.5">
                    <div class="flex flex-wrap gap-1">
                        <StatusBadge
                            :tone="row.pretest ? 'done' : 'locked'"
                            label="Pre"
                        />
                        <StatusBadge
                            :tone="row.modul_selesai >= 5 ? 'done' : 'locked'"
                            :label="`M${row.modul_selesai}/5`"
                        />
                        <StatusBadge
                            :tone="row.tts ? 'done' : 'locked'"
                            label="TTS"
                        />
                        <StatusBadge
                            :tone="row.posttest ? 'done' : 'locked'"
                            label="Post"
                        />
                    </div>
                </td>
            </tr>

            <template #cards>
                <Link
                    v-for="row in participants.data"
                    :key="row.id"
                    :href="`/guru/peserta/${row.id}`"
                    class="block space-y-1.5 px-4 py-3 hover:bg-secondary/50"
                >
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-semibold text-primary">{{
                            row.username
                        }}</span>
                        <span class="text-xs text-muted-foreground"
                            >{{ row.progres }}%</span
                        >
                    </div>
                    <p class="text-xs text-muted-foreground">
                        {{ row.nickname }} · {{ row.kelas ?? 'Tanpa kelas' }}
                    </p>
                </Link>
            </template>

            <template #pagination>
                <Pagination
                    :links="participants.links"
                    :total="participants.total"
                    :from="participants.from"
                    :to="participants.to"
                />
            </template>
        </DataTable>
    </div>
</template>
