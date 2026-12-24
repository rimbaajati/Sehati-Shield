<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { Check, Copy } from '@lucide/vue';
import { ref } from 'vue';
import AdminPageHeader from '@/components/admin/AdminPageHeader.vue';
import EmptyState from '@/components/admin/EmptyState.vue';
import { Input } from '@/components/ui/input';

type GuruClassRow = {
    id: number;
    name: string;
    class_code: string;
    jumlah_peserta: number;
};

defineProps<{
    classes: GuruClassRow[];
}>();

const editing = ref<number | null>(null);
const deleteTarget = ref<number | null>(null);
const copiedId = ref<number | null>(null);

const createForm = useForm({
    name: '',
    class_code: '',
});

const editForm = useForm({
    name: '',
    class_code: '',
});

const copyCode = async (row: GuruClassRow) => {
    if (typeof navigator !== 'undefined' && navigator.clipboard) {
        try {
            await navigator.clipboard.writeText(row.class_code);
        } catch {
            // Abaikan bila izin clipboard ditolak browser.
        }
    }

    copiedId.value = row.id;
    window.setTimeout(() => {
        if (copiedId.value === row.id) {
            copiedId.value = null;
        }
    }, 2000);
};

const submitCreate = () => {
    createForm.post('/guru/kelas', {
        preserveScroll: true,
        onSuccess: () => createForm.reset(),
    });
};

const startEdit = (row: GuruClassRow) => {
    editing.value = row.id;
    editForm.name = row.name;
    editForm.class_code = row.class_code;
    editForm.clearErrors();
};

const submitEdit = (id: number) => {
    editForm.patch(`/guru/kelas/${id}`, {
        preserveScroll: true,
        onSuccess: () => {
            editing.value = null;
            editForm.reset();
        },
    });
};

const destroy = (id: number) => {
    editForm.delete(`/guru/kelas/${id}`, {
        preserveScroll: true,
        onSuccess: () => {
            deleteTarget.value = null;
        },
    });
};
</script>

<template>
    <div class="space-y-4">
        <AdminPageHeader
            title="Kelas Saya"
            icon="home"
            description="Buat kelas baru dan bagikan kode kelas ke peserta. Menghapus kelas tidak menghapus akun peserta."
        />

        <EmptyState
            v-if="classes.length === 0"
            title="Belum ada kelas"
            description="Buat kelas pertama Anda di formulir di bawah agar peserta bisa mendaftar atau bergabung memakai kode kelas."
        />

        <div v-else class="sehati-card overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-secondary/60">
                    <tr>
                        <th
                            scope="col"
                            class="px-4 py-2 text-xs font-bold uppercase"
                        >
                            Nama Kelas
                        </th>
                        <th
                            scope="col"
                            class="px-4 py-2 text-xs font-bold uppercase"
                        >
                            Kode Kelas
                        </th>
                        <th
                            scope="col"
                            class="px-4 py-2 text-xs font-bold uppercase"
                        >
                            Peserta
                        </th>
                        <th
                            scope="col"
                            class="px-4 py-2 text-right text-xs font-bold uppercase"
                        >
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr
                        v-for="row in classes"
                        :key="row.id"
                        class="border-t border-border"
                        :data-test="`guru-class-row-${row.id}`"
                    >
                        <template v-if="editing === row.id">
                            <td class="px-4 py-2" colspan="2">
                                <div class="flex flex-wrap gap-2">
                                    <Input
                                        v-model="editForm.name"
                                        placeholder="Nama kelas"
                                        class="max-w-[220px]"
                                    />
                                    <Input
                                        v-model="editForm.class_code"
                                        placeholder="Kode kelas"
                                        class="max-w-[160px] uppercase"
                                    />
                                </div>
                            </td>
                            <td class="px-4 py-2">{{ row.jumlah_peserta }}</td>
                            <td class="px-4 py-2 text-right">
                                <div class="flex justify-end gap-2">
                                    <button
                                        type="button"
                                        class="sehati-btn-primary rounded-lg px-3 text-xs"
                                        @click="submitEdit(row.id)"
                                    >
                                        Simpan
                                    </button>
                                    <button
                                        type="button"
                                        class="min-h-[36px] rounded-lg border border-border px-3 text-xs"
                                        @click="editing = null"
                                    >
                                        Batal
                                    </button>
                                </div>
                            </td>
                        </template>
                        <template v-else>
                            <td class="px-4 py-2 font-semibold">
                                {{ row.name }}
                            </td>
                            <td class="px-4 py-2">
                                <div class="flex items-center gap-2">
                                    <span
                                        class="rounded-md bg-secondary px-2 py-0.5 font-mono text-xs font-bold"
                                    >
                                        {{ row.class_code }}
                                    </span>
                                    <button
                                        type="button"
                                        class="inline-flex min-h-[36px] items-center gap-1 rounded-lg border border-border bg-card px-2.5 text-xs font-semibold text-foreground transition hover:bg-secondary"
                                        :aria-label="`Salin kode ${row.class_code}`"
                                        :data-test="`copy-class-code-${row.id}`"
                                        @click="copyCode(row)"
                                    >
                                        <Check
                                            v-if="copiedId === row.id"
                                            class="size-3.5 text-status-done-text"
                                            aria-hidden="true"
                                        />
                                        <Copy
                                            v-else
                                            class="size-3.5"
                                            aria-hidden="true"
                                        />
                                        <span>{{
                                            copiedId === row.id
                                                ? 'Tersalin!'
                                                : 'Salin'
                                        }}</span>
                                    </button>
                                </div>
                            </td>
                            <td class="px-4 py-2">{{ row.jumlah_peserta }}</td>
                            <td class="px-4 py-2 text-right">
                                <div class="flex justify-end gap-2">
                                    <button
                                        type="button"
                                        class="min-h-[36px] rounded-lg border border-border px-3 text-xs font-semibold"
                                        @click="startEdit(row)"
                                    >
                                        Ubah
                                    </button>
                                    <button
                                        v-if="deleteTarget !== row.id"
                                        type="button"
                                        class="min-h-[36px] rounded-lg border border-danger-border bg-danger-bg px-3 text-xs font-semibold text-danger-text"
                                        @click="deleteTarget = row.id"
                                    >
                                        Hapus
                                    </button>
                                    <button
                                        v-else
                                        type="button"
                                        class="min-h-[36px] rounded-lg border border-danger-border bg-card px-3 text-xs font-semibold text-danger-text"
                                        @click="destroy(row.id)"
                                    >
                                        Yakin?
                                    </button>
                                </div>
                            </td>
                        </template>
                    </tr>
                </tbody>
            </table>
        </div>

        <p
            v-if="editForm.errors.name || editForm.errors.class_code"
            class="text-xs text-danger-text"
        >
            {{ editForm.errors.name || editForm.errors.class_code }}
        </p>

        <section class="sehati-card space-y-3 p-5">
            <h2 class="text-sm font-bold text-foreground">Buat Kelas Baru</h2>
            <form
                class="flex flex-wrap items-end gap-3"
                @submit.prevent="submitCreate"
            >
                <label class="flex flex-col gap-1 text-xs font-semibold">
                    Nama kelas
                    <Input
                        v-model="createForm.name"
                        placeholder="mis. Kelas VII-A"
                        data-test="guru-create-class-name"
                    />
                </label>
                <label class="flex flex-col gap-1 text-xs font-semibold">
                    Kode kelas (opsional)
                    <Input
                        v-model="createForm.class_code"
                        placeholder="mis. KELAS7A atau kosongkan"
                        class="uppercase"
                        data-test="guru-create-class-code"
                    />
                </label>
                <button
                    type="submit"
                    class="sehati-btn-primary rounded-xl px-4 text-sm"
                    :disabled="createForm.processing"
                    data-test="guru-create-class-submit"
                >
                    Buat Kelas
                </button>
            </form>
            <p
                v-if="createForm.errors.name || createForm.errors.class_code"
                class="text-xs text-danger-text"
            >
                {{ createForm.errors.name || createForm.errors.class_code }}
            </p>
        </section>
    </div>
</template>
