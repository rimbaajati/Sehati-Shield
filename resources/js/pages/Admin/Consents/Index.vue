<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import DataTable from '@/components/admin/DataTable.vue';
import Pagination from '@/components/admin/Pagination.vue';
import StatusBadge from '@/components/admin/StatusBadge.vue';
import { Input } from '@/components/ui/input';
import type { AdminPage } from '@/types/admin';

const props = defineProps<{
    consents: AdminPage<{
        kode: string;
        username: string | null;
        nickname: string | null;
        kelas: string | null;
        text_version: string;
        parental_consent_status: string;
        consented_at: string | null;
    }>;
    perVersion: { text_version: string; jumlah: number }[];
    withoutConsent: number;
    filters: { status: string | null; q: string | null };
}>();

const search = ref(props.filters.q ?? '');
const status = ref(props.filters.status ?? '');
let timer: ReturnType<typeof setTimeout> | null = null;

const apply = () => {
    router.get(
        '/admin/persetujuan',
        {
            q: search.value || undefined,
            status: status.value || undefined,
        },
        { preserveState: true, preserveScroll: true, replace: true },
    );
};

watch(search, () => {
    if (timer) clearTimeout(timer);
    timer = setTimeout(apply, 300);
});
watch(status, apply);

const headers = [
    'Kode',
    'Username',
    'Kelas',
    'Versi Teks',
    'Status Wali',
    'Waktu',
];
</script>

<template>
    <div class="space-y-4">
        <header class="space-y-1">
            <h1 class="text-xl font-bold text-foreground">Persetujuan</h1>
            <p class="text-sm text-muted-foreground">
                Bukti persetujuan bersifat tetap. Admin tidak dapat menandai
                persetujuan atas nama peserta.
            </p>
        </header>

        <section class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            <div class="sehati-card p-4">
                <p
                    class="text-xs font-semibold text-muted-foreground uppercase"
                >
                    Belum menyetujui
                </p>
                <p class="font-display text-2xl font-bold">
                    {{ withoutConsent }}
                </p>
            </div>
            <div class="sehati-card p-4 sm:col-span-2">
                <p
                    class="text-xs font-semibold text-muted-foreground uppercase"
                >
                    Per versi teks
                </p>
                <ul class="mt-1 flex flex-wrap gap-2 text-xs">
                    <li v-for="v in perVersion" :key="v.text_version">
                        <StatusBadge
                            tone="info"
                            :label="`${v.text_version}: ${v.jumlah}`"
                        />
                    </li>
                    <li
                        v-if="perVersion.length === 0"
                        class="text-muted-foreground"
                    >
                        Belum ada persetujuan tercatat.
                    </li>
                </ul>
            </div>
        </section>

        <form
            class="sehati-card flex flex-wrap items-end gap-3 p-4"
            @submit.prevent="apply"
        >
            <label
                class="flex min-w-[200px] flex-1 flex-col gap-1 text-xs font-semibold"
            >
                Cari username
                <Input v-model="search" type="search" />
            </label>
            <label class="flex flex-col gap-1 text-xs font-semibold">
                Status persetujuan orang tua/wali
                <select
                    v-model="status"
                    class="min-h-11 rounded-md border border-input bg-card px-3 text-sm"
                >
                    <option value="">Semua</option>
                    <option value="tercatat">Tercatat</option>
                    <option value="belum_ditentukan">Belum ditentukan</option>
                </select>
            </label>
        </form>

        <DataTable
            :headers="headers"
            :row-count="consents.data.length"
            empty-title="Belum ada persetujuan"
        >
            <tr
                v-for="(row, index) in consents.data"
                :key="index"
                class="border-t border-border"
            >
                <td class="px-3.5 py-2.5 font-mono text-xs">{{ row.kode }}</td>
                <td class="px-3.5 py-2.5 font-semibold">
                    {{ row.username ?? '—' }}
                </td>
                <td class="px-3.5 py-2.5 text-sm">{{ row.kelas ?? '—' }}</td>
                <td class="px-3.5 py-2.5 font-mono text-xs">
                    {{ row.text_version }}
                </td>
                <td class="px-3.5 py-2.5">
                    <StatusBadge
                        :tone="
                            row.parental_consent_status === 'tercatat'
                                ? 'done'
                                : 'warning'
                        "
                        :label="row.parental_consent_status"
                    />
                </td>
                <td class="px-3.5 py-2.5 text-xs">
                    {{ row.consented_at ?? '—' }}
                </td>
            </tr>

            <template #cards>
                <div
                    v-for="(row, index) in consents.data"
                    :key="index"
                    class="space-y-1 px-4 py-3"
                >
                    <div class="flex justify-between gap-2">
                        <span class="font-semibold">{{ row.username }}</span>
                        <span class="font-mono text-xs text-muted-foreground">{{
                            row.kode
                        }}</span>
                    </div>
                    <p class="text-xs text-muted-foreground">
                        {{ row.text_version }} · {{ row.consented_at }}
                    </p>
                </div>
            </template>

            <template #pagination>
                <Pagination
                    :links="consents.links"
                    :total="consents.total"
                    :from="null"
                    :to="null"
                />
            </template>
        </DataTable>
    </div>
</template>
