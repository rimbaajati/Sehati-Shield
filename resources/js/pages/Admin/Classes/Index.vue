<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import EmptyState from '@/components/admin/EmptyState.vue';
import { Input } from '@/components/ui/input';

const props = defineProps<{
    classes: {
        id: number;
        name: string;
        class_code: string;
        teacher: string | null;
        teacher_id: number | null;
        jumlah_peserta: number;
    }[];
    teachers: { id: number; username: string; name: string }[];
}>();

const editing = ref<number | null>(null);

const createForm = useForm({
    name: '',
    class_code: '',
    teacher_id: '' as string | number,
});
const editForm = useForm({
    name: '',
    class_code: '',
    teacher_id: '' as string | number,
});
const deleteTarget = ref<number | null>(null);

const submitCreate = () => {
    createForm.post('/admin/kelas', {
        preserveScroll: true,
        onSuccess: () => createForm.reset(),
    });
};

const startEdit = (row: (typeof props.classes)[number]) => {
    editing.value = row.id;
    editForm.name = row.name;
    editForm.class_code = row.class_code;
    editForm.teacher_id = row.teacher_id ?? '';
    editForm.clearErrors();
};

const submitEdit = (id: number) => {
    editForm.patch(`/admin/kelas/${id}`, {
        preserveScroll: true,
        onSuccess: () => {
            editing.value = null;
            editForm.reset();
        },
    });
};

const confirmDelete = (id: number) => {
    deleteTarget.value = id;
};

const destroy = (id: number) => {
    editForm.delete(`/admin/kelas/${id}`, {
        preserveScroll: true,
        onSuccess: () => {
            deleteTarget.value = null;
        },
    });
};
</script>

<template>
    <div class="space-y-4">
        <header class="space-y-1">
            <h1 class="text-xl font-bold text-foreground">Kelas</h1>
            <p class="text-sm text-muted-foreground">
                Menghapus kelas tidak menghapus akun peserta — kelas peserta
                menjadi kosong.
            </p>
        </header>

        <EmptyState
            v-if="classes.length === 0"
            title="Belum ada kelas"
            description="Buat kelas pertama agar peserta dapat mendaftar memakai kode kelas."
        />

        <div v-else class="sehati-card overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-secondary/60">
                    <tr>
                        <th
                            scope="col"
                            class="px-4 py-2 text-xs font-bold uppercase"
                        >
                            Nama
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
                            Guru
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
                    >
                        <template v-if="editing === row.id">
                            <td class="px-4 py-2" colspan="3">
                                <div class="flex flex-wrap gap-2">
                                    <Input
                                        v-model="editForm.name"
                                        placeholder="Nama kelas"
                                        class="max-w-[220px]"
                                    />
                                    <Input
                                        v-model="editForm.class_code"
                                        placeholder="Kode"
                                        class="max-w-[140px]"
                                    />
                                    <select
                                        v-model="editForm.teacher_id"
                                        class="min-h-11 rounded-md border border-input bg-card px-3 text-sm"
                                    >
                                        <option value="">Pilih guru</option>
                                        <option
                                            v-for="t in teachers"
                                            :key="t.id"
                                            :value="t.id"
                                        >
                                            {{ t.username }}
                                        </option>
                                    </select>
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
                                        class="rounded-lg border border-border px-3 text-xs"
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
                            <td class="px-4 py-2 font-mono text-xs">
                                {{ row.class_code }}
                            </td>
                            <td class="px-4 py-2">{{ row.teacher ?? '—' }}</td>
                            <td class="px-4 py-2">{{ row.jumlah_peserta }}</td>
                            <td class="px-4 py-2 text-right">
                                <div class="flex justify-end gap-2">
                                    <button
                                        type="button"
                                        class="rounded-lg border border-border px-3 text-xs"
                                        @click="startEdit(row)"
                                    >
                                        Ubah
                                    </button>
                                    <button
                                        v-if="deleteTarget !== row.id"
                                        type="button"
                                        class="rounded-lg border border-danger-border bg-danger-bg px-3 text-xs font-semibold text-danger-text"
                                        @click="confirmDelete(row.id)"
                                    >
                                        Hapus
                                    </button>
                                    <button
                                        v-else
                                        type="button"
                                        class="rounded-lg border border-danger-border bg-card px-3 text-xs font-semibold text-danger-text"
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
            v-if="
                editForm.errors.name ||
                editForm.errors.class_code ||
                editForm.errors.teacher_id
            "
            class="text-xs text-danger-text"
        >
            {{
                editForm.errors.name ||
                editForm.errors.class_code ||
                editForm.errors.teacher_id
            }}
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
                        placeholder="mis. Kelas VIII-B"
                    />
                </label>
                <label class="flex flex-col gap-1 text-xs font-semibold">
                    Kode kelas
                    <Input
                        v-model="createForm.class_code"
                        placeholder="mis. SEHATI02"
                        class="uppercase"
                    />
                </label>
                <label class="flex flex-col gap-1 text-xs font-semibold">
                    Guru pemilik
                    <select
                        v-model="createForm.teacher_id"
                        class="min-h-11 rounded-md border border-input bg-card px-3 text-sm"
                    >
                        <option value="">Pilih guru</option>
                        <option v-for="t in teachers" :key="t.id" :value="t.id">
                            {{ t.username }}
                        </option>
                    </select>
                </label>
                <button
                    type="submit"
                    class="sehati-btn-primary rounded-xl px-4 text-sm"
                    :disabled="createForm.processing"
                >
                    Simpan
                </button>
            </form>
            <p
                v-if="
                    createForm.errors.name ||
                    createForm.errors.class_code ||
                    createForm.errors.teacher_id
                "
                class="text-xs text-danger-text"
            >
                {{
                    createForm.errors.name ||
                    createForm.errors.class_code ||
                    createForm.errors.teacher_id
                }}
            </p>
            <p v-if="teachers.length === 0" class="text-xs text-warning-text">
                Belum ada akun guru. Buat akun guru melalui seeder atau command
                sebelum menambah kelas.
            </p>
        </section>
    </div>
</template>
