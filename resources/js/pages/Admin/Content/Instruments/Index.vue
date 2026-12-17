<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import ContentTabsNav from '@/components/admin/ContentTabsNav.vue';
import CrudActionButtons from '@/components/admin/CrudActionButtons.vue';
import StatusBadge from '@/components/admin/StatusBadge.vue';
import { Input } from '@/components/ui/input';

const props = defineProps<{
    items: {
        id: number;
        item_number: number;
        statement: string;
        is_reverse: boolean;
        scale_min: number;
        scale_max: number;
        placeholder: boolean;
    }[];
    scale: { min: number; max: number; labels: string[] };
    instrumentVersion: string;
    hasResponses?: boolean;
    threshold: number;
}>();

const nextItemNumber = computed(() =>
    props.items.length === 0
        ? 1
        : Math.max(...props.items.map((i) => i.item_number)) + 1,
);

const showCreate = ref(false);
const editingId = ref<number | null>(null);
const deleteTarget = ref<number | null>(null);

const versionForm = useForm({
    instrument_version: props.instrumentVersion,
});

const createForm = useForm({
    item_number: 1,
    statement: '',
    is_reverse: false,
});

const editForm = useForm({
    item_number: 1,
    statement: '',
    is_reverse: false,
});

const deleteForm = useForm<{ deletion?: string }>({});

const submitVersion = () => {
    versionForm.patch('/admin/konten/instrumen/versi', {
        preserveScroll: true,
    });
};

const openCreate = () => {
    createForm.item_number = nextItemNumber.value;
    createForm.statement = '';
    createForm.is_reverse = false;
    createForm.clearErrors();
    showCreate.value = !showCreate.value;
};

const submitCreate = () => {
    createForm.post('/admin/konten/instrumen', {
        preserveScroll: true,
        onSuccess: () => {
            showCreate.value = false;
            createForm.reset();
        },
    });
};

const startEdit = (item: (typeof props.items)[number]) => {
    editingId.value = item.id;
    deleteTarget.value = null;
    editForm.item_number = item.item_number;
    editForm.statement = item.statement;
    editForm.is_reverse = item.is_reverse;
    editForm.clearErrors();
};

const submitEdit = (id: number) => {
    editForm.patch(`/admin/konten/instrumen/${id}`, {
        preserveScroll: true,
        onSuccess: () => {
            editingId.value = null;
        },
    });
};

const submitDelete = (id: number) => {
    deleteForm.delete(`/admin/konten/instrumen/${id}`, {
        preserveScroll: true,
        onSuccess: () => {
            deleteTarget.value = null;
        },
    });
};
</script>

<template>
    <div class="space-y-4">
        <header class="flex flex-wrap items-start justify-between gap-3">
            <div class="space-y-1">
                <h1 class="text-xl font-bold text-foreground">
                    Konten — Kuesioner Self-Efficacy HPV
                </h1>
                <p class="text-sm text-muted-foreground">
                    Butir dipakai bersama oleh pretest dan posttest agar skor
                    dapat dibandingkan secara konsisten.
                </p>
            </div>
            <button
                type="button"
                class="sehati-btn-primary rounded-xl px-4 text-xs"
                @click="openCreate"
                data-test="toggle-create-item"
            >
                {{ showCreate ? 'Tutup Form' : '+ Tambah Butir' }}
            </button>
        </header>

        <ContentTabsNav active="instrumen" />

        <p
            v-if="deleteForm.errors.deletion"
            class="rounded-xl border border-danger-border bg-danger-bg px-4 py-3 text-sm font-medium text-danger-text"
            role="alert"
        >
            {{ deleteForm.errors.deletion }}
        </p>

        <section class="sehati-card space-y-3 p-5">
            <div class="flex flex-wrap gap-2">
                <StatusBadge
                    tone="info"
                    :label="`Versi: ${instrumentVersion}`"
                />
                <StatusBadge tone="info" :label="`${items.length} butir`" />
                <StatusBadge
                    tone="info"
                    :label="`Skala ${scale.min}–${scale.max}`"
                />
                <StatusBadge
                    tone="warning"
                    :label="`Ambang analisis: ${threshold}`"
                />
            </div>
            <p class="text-xs text-muted-foreground">
                Pilihan jawaban: {{ scale.labels.join(' · ') }}
            </p>
            <p
                v-if="hasResponses"
                class="rounded-xl border border-warning-border bg-warning-bg px-3 py-2 text-xs font-medium text-warning-text"
            >
                Sudah ada jawaban peserta pada instrumen ini. Bila mengubah isi
                pernyataan, naikkan versi instrumen di bawah agar data historis
                tidak tercampur.
            </p>

            <form
                class="flex flex-wrap items-end gap-2 pt-1"
                @submit.prevent="submitVersion"
            >
                <label class="grid gap-1 text-xs font-semibold">
                    Versi Instrumen Aktif
                    <Input
                        v-model="versionForm.instrument_version"
                        class="w-56"
                        required
                    />
                </label>
                <button
                    type="submit"
                    class="min-h-[40px] rounded-xl border border-border bg-secondary px-3 text-xs font-bold hover:bg-muted"
                    :disabled="versionForm.processing"
                >
                    Perbarui Versi
                </button>
                <span
                    v-if="versionForm.errors.instrument_version"
                    class="text-xs text-destructive"
                >
                    {{ versionForm.errors.instrument_version }}
                </span>
            </form>
        </section>

        <form
            v-if="showCreate"
            class="sehati-card space-y-3 p-5"
            @submit.prevent="submitCreate"
            data-test="create-item-form"
        >
            <h2 class="text-sm font-bold">Tambah Butir Kuesioner Baru</h2>
            <div class="grid gap-3 sm:grid-cols-4">
                <label class="grid gap-1 text-xs font-semibold">
                    Nomor Butir
                    <Input
                        v-model.number="createForm.item_number"
                        type="number"
                        min="1"
                        max="500"
                        required
                    />
                    <span
                        v-if="createForm.errors.item_number"
                        class="text-destructive"
                    >
                        {{ createForm.errors.item_number }}
                    </span>
                </label>
                <label class="grid gap-1 text-xs font-semibold sm:col-span-2">
                    Sifat Skor
                    <select
                        v-model="createForm.is_reverse"
                        class="h-10 rounded-xl border border-input bg-background px-3 text-sm"
                    >
                        <option :value="false">
                            Favorable (STS=1 .. SS=5)
                        </option>
                        <option :value="true">Reverse (skor dibalik)</option>
                    </select>
                </label>
            </div>
            <label class="grid gap-1 text-xs font-semibold">
                Teks Pernyataan
                <textarea
                    v-model="createForm.statement"
                    rows="2"
                    required
                    placeholder="Saya yakin mampu ..."
                    class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm"
                />
                <span
                    v-if="createForm.errors.statement"
                    class="text-destructive"
                >
                    {{ createForm.errors.statement }}
                </span>
            </label>
            <div class="flex gap-2">
                <button
                    type="submit"
                    class="sehati-btn-primary rounded-xl px-4 text-xs"
                    :disabled="createForm.processing"
                >
                    Simpan Butir
                </button>
                <button
                    type="button"
                    class="min-h-[44px] rounded-xl border border-border px-3 text-xs font-semibold"
                    @click="showCreate = false"
                >
                    Batal
                </button>
            </div>
        </form>

        <div class="sehati-card overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-secondary/60">
                    <tr>
                        <th
                            scope="col"
                            class="px-4 py-2 text-xs font-bold uppercase"
                        >
                            No
                        </th>
                        <th
                            scope="col"
                            class="px-4 py-2 text-xs font-bold uppercase"
                        >
                            Pernyataan
                        </th>
                        <th
                            scope="col"
                            class="px-4 py-2 text-xs font-bold uppercase"
                        >
                            Arah
                        </th>
                        <th
                            scope="col"
                            class="px-4 py-2 text-xs font-bold uppercase"
                        >
                            Status
                        </th>
                        <th
                            scope="col"
                            class="px-4 py-2 text-xs font-bold uppercase"
                        >
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr
                        v-for="item in items"
                        :key="item.id"
                        class="border-t border-border align-top"
                    >
                        <template v-if="editingId === item.id">
                            <td colspan="5" class="p-4">
                                <form
                                    class="space-y-3"
                                    @submit.prevent="submitEdit(item.id)"
                                >
                                    <div class="grid gap-3 sm:grid-cols-4">
                                        <label
                                            class="grid gap-1 text-xs font-semibold"
                                        >
                                            No. Butir
                                            <Input
                                                v-model.number="
                                                    editForm.item_number
                                                "
                                                type="number"
                                                min="1"
                                                max="500"
                                                required
                                            />
                                        </label>
                                        <label
                                            class="grid gap-1 text-xs font-semibold sm:col-span-2"
                                        >
                                            Sifat Skor
                                            <select
                                                v-model="editForm.is_reverse"
                                                class="h-10 rounded-xl border border-input bg-background px-3 text-sm"
                                            >
                                                <option :value="false">
                                                    Favorable (STS=1 .. SS=5)
                                                </option>
                                                <option :value="true">
                                                    Reverse (skor dibalik)
                                                </option>
                                            </select>
                                        </label>
                                    </div>
                                    <label
                                        class="grid gap-1 text-xs font-semibold"
                                    >
                                        Pernyataan
                                        <textarea
                                            v-model="editForm.statement"
                                            rows="2"
                                            required
                                            class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm"
                                        />
                                    </label>
                                    <p
                                        v-if="
                                            editForm.errors.item_number ||
                                            editForm.errors.statement
                                        "
                                        class="text-xs text-destructive"
                                    >
                                        {{
                                            editForm.errors.item_number ||
                                            editForm.errors.statement
                                        }}
                                    </p>
                                    <div class="flex gap-2">
                                        <button
                                            type="submit"
                                            class="sehati-btn-primary rounded-xl px-4 text-xs"
                                            :disabled="editForm.processing"
                                        >
                                            Simpan
                                        </button>
                                        <button
                                            type="button"
                                            class="min-h-[40px] rounded-xl border border-border px-3 text-xs font-semibold"
                                            @click="editingId = null"
                                        >
                                            Batal
                                        </button>
                                    </div>
                                </form>
                            </td>
                        </template>
                        <template v-else>
                            <td class="px-4 py-2.5 font-mono text-xs">
                                {{ item.item_number }}
                            </td>
                            <td class="px-4 py-2.5">{{ item.statement }}</td>
                            <td class="px-4 py-2.5 text-xs whitespace-nowrap">
                                {{
                                    item.is_reverse
                                        ? 'Reverse (skor dibalik)'
                                        : 'Favorable'
                                }}
                            </td>
                            <td class="px-4 py-2.5">
                                <StatusBadge
                                    :tone="
                                        item.placeholder ? 'warning' : 'done'
                                    "
                                    :label="
                                        item.placeholder
                                            ? 'Placeholder'
                                            : 'Final'
                                    "
                                />
                            </td>
                            <td class="px-4 py-2.5">
                                <CrudActionButtons
                                    :confirming-delete="
                                        deleteTarget === item.id
                                    "
                                    :edit-label="`Edit Butir ${item.item_number}`"
                                    :delete-label="`Hapus Butir ${item.item_number}`"
                                    :edit-test-id="`edit-item-${item.id}`"
                                    @edit="startEdit(item)"
                                    @request-delete="deleteTarget = item.id"
                                    @confirm-delete="submitDelete(item.id)"
                                    @cancel-delete="deleteTarget = null"
                                />
                            </td>
                        </template>
                    </tr>
                    <tr v-if="items.length === 0">
                        <td
                            colspan="5"
                            class="px-4 py-6 text-center text-sm text-muted-foreground"
                        >
                            Belum ada butir instrumen. Tambah butir baru atau
                            jalankan seeder konten.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <p class="text-xs text-muted-foreground">
            <Link
                href="/admin/rekap"
                class="font-semibold text-primary transition hover:opacity-80"
            >
                Lihat distribusi skor di halaman Rekap
            </Link>
        </p>
    </div>
</template>
