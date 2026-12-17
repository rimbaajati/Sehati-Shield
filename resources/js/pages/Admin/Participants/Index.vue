<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import AdminPageHeader from '@/components/admin/AdminPageHeader.vue';
import DataTable from '@/components/admin/DataTable.vue';
import Pagination from '@/components/admin/Pagination.vue';
import StatusBadge from '@/components/admin/StatusBadge.vue';
import CartoonIcon from '@/components/CartoonIcon.vue';
import { Input } from '@/components/ui/input';
import type {
    AdminFilters,
    AdminPage,
    AdminParticipantRow,
} from '@/types/admin';

const props = defineProps<{
    participants: AdminPage<AdminParticipantRow>;
    classes: { id: number; name: string }[];
    filters: AdminFilters;
}>();

const search = ref(props.filters.q ?? '');
const classId = ref<string>(
    props.filters.class_id ? String(props.filters.class_id) : '',
);
const sort = ref(props.filters.sort ?? 'terbaru');

let timer: ReturnType<typeof setTimeout> | null = null;

const apply = () => {
    router.get(
        '/admin/peserta',
        {
            q: search.value || undefined,
            class_id: classId.value || undefined,
            sort: sort.value,
        },
        { preserveState: true, preserveScroll: true, replace: true },
    );
};

watch(search, () => {
    if (timer) clearTimeout(timer);
    timer = setTimeout(apply, 300);
});

watch([classId, sort], apply);

const headers = [
    'No',
    'Kode',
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
        <AdminPageHeader
            title="Peserta"
            icon="user"
            description="Gunakan username untuk membantu reset kata sandi. Kode anonim dipakai di seluruh berkas ekspor."
        />

        <form
            class="sehati-card flex flex-wrap items-end gap-3 p-4"
            @submit.prevent="apply"
        >
            <label
                class="flex min-w-[200px] flex-1 flex-col gap-1 text-xs font-semibold text-foreground"
            >
                Cari username / nama panggilan
                <Input
                    v-model="search"
                    type="search"
                    placeholder="mis. nadia"
                    data-test="participant-search"
                />
            </label>

            <label
                class="flex flex-col gap-1 text-xs font-semibold text-foreground"
            >
                Kelas
                <select
                    v-model="classId"
                    class="min-h-11 rounded-md border border-input bg-card px-3 text-sm"
                    data-test="participant-class"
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

            <label
                class="flex flex-col gap-1 text-xs font-semibold text-foreground"
            >
                Urutkan
                <select
                    v-model="sort"
                    class="min-h-11 rounded-md border border-input bg-card px-3 text-sm"
                >
                    <option value="terbaru">Terbaru</option>
                    <option value="progres">Progres tertinggi</option>
                </select>
            </label>
        </form>

        <DataTable
            :headers="headers"
            :row-count="participants.data.length"
            empty-title="Belum ada peserta"
            empty-description="Peserta yang mendaftar akan muncul di sini."
        >
            <tr
                v-for="row in participants.data"
                :key="row.id"
                class="border-t border-border align-top"
                :data-test="`participant-row-${row.id}`"
            >
                <td
                    class="px-3.5 py-2.5 text-center font-mono text-xs font-bold text-muted-foreground"
                >
                    {{
                        (participants.from ?? 1) +
                        participants.data.indexOf(row)
                    }}
                </td>
                <td class="px-3.5 py-2.5 font-mono text-xs">{{ row.kode }}</td>
                <td class="px-3.5 py-2.5">
                    <Link
                        :href="`/admin/peserta/${row.id}`"
                        class="font-semibold text-primary transition hover:opacity-80"
                    >
                        {{ row.username }}
                    </Link>
                    <p class="text-xs text-muted-foreground">
                        {{ row.nickname }}
                    </p>
                </td>
                <td class="px-3.5 py-2.5 text-sm">{{ row.kelas ?? '-' }}</td>
                <td class="px-3.5 py-2.5 text-sm">
                    {{ row.terdaftar ?? '-' }}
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
                    :href="`/admin/peserta/${row.id}`"
                    class="block space-y-1.5 px-4 py-3 hover:bg-secondary/50"
                >
                    <div class="flex items-center justify-between gap-2">
                        <span class="flex items-center gap-2">
                            <span
                                class="inline-flex size-6 items-center justify-center rounded-full border border-cartoon-outline bg-secondary text-[11px] font-bold text-muted-foreground"
                            >
                                {{
                                    (participants.from ?? 1) +
                                    participants.data.indexOf(row)
                                }}
                            </span>
                            <span class="font-semibold text-primary">{{
                                row.username
                            }}</span>
                        </span>
                        <span class="text-xs text-muted-foreground">{{
                            row.kode
                        }}</span>
                    </div>
                    <p class="text-xs text-muted-foreground">
                        {{ row.nickname }} · {{ row.kelas ?? 'Tanpa kelas' }} ·
                        {{ row.progres }}%
                    </p>
                    <div class="flex flex-wrap gap-1">
                        <StatusBadge
                            :tone="row.consent ? 'done' : 'warning'"
                            :label="row.consent ? 'Consent' : 'Belum consent'"
                        />
                        <StatusBadge
                            :tone="row.posttest ? 'done' : 'locked'"
                            label="Posttest"
                        />
                    </div>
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

        <p
            v-if="participants.data.length === 0"
            class="text-xs text-muted-foreground"
        >
            <CartoonIcon name="compass" size-class="size-4" class="inline" />
            Coba hapus filter atau ubah kata kunci pencarian.
        </p>
    </div>
</template>
