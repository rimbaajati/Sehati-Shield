<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import ContentTabsNav from '@/components/admin/ContentTabsNav.vue';
import CrudActionButtons from '@/components/admin/CrudActionButtons.vue';
import EmptyState from '@/components/admin/EmptyState.vue';
import StatusBadge from '@/components/admin/StatusBadge.vue';
import { Input } from '@/components/ui/input';

const props = defineProps<{
    modules: {
        id: number;
        module_number: number;
        title: string;
        description: string | null;
        estimated_minutes: number;
        jumlah_kartu: number;
        jumlah_soal: number;
        placeholder: boolean;
    }[];
}>();

const nextModuleNumber = computed(() => {
    if (props.modules.length === 0) return 1;
    return Math.max(...props.modules.map((m) => m.module_number)) + 1;
});

const showCreate = ref(false);
const editingId = ref<number | null>(null);
const deleteTarget = ref<number | null>(null);

const createForm = useForm({
    module_number: nextModuleNumber.value,
    title: '',
    description: '',
    estimated_minutes: 5,
});

const editForm = useForm({
    module_number: 1,
    title: '',
    description: '',
    estimated_minutes: 5,
});

const deleteForm = useForm<{ deletion?: string }>({});

const openCreate = () => {
    createForm.module_number = nextModuleNumber.value;
    createForm.title = '';
    createForm.description = '';
    createForm.estimated_minutes = 5;
    createForm.clearErrors();
    showCreate.value = !showCreate.value;
};

const submitCreate = () => {
    createForm.post('/admin/konten/modul', {
        preserveScroll: true,
        onSuccess: () => {
            showCreate.value = false;
            createForm.reset();
        },
    });
};

const startEdit = (module: (typeof props.modules)[number]) => {
    editingId.value = module.id;
    deleteTarget.value = null;
    editForm.module_number = module.module_number;
    editForm.title = module.title;
    editForm.description = module.description ?? '';
    editForm.estimated_minutes = module.estimated_minutes;
    editForm.clearErrors();
};

const submitEdit = (id: number) => {
    editForm.patch(`/admin/konten/modul/${id}`, {
        preserveScroll: true,
        onSuccess: () => {
            editingId.value = null;
        },
    });
};

const submitDelete = (id: number) => {
    deleteForm.delete(`/admin/konten/modul/${id}`, {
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
                    Konten — Modul &amp; Kartu
                </h1>
                <p class="text-sm text-muted-foreground">
                    Kelola daftar modul belajar, kartu materi, dan soal kuis
                    masing-masing modul.
                </p>
            </div>
            <button
                type="button"
                class="sehati-btn-primary rounded-xl px-4 text-xs"
                @click="openCreate"
                data-test="toggle-create-module"
            >
                {{ showCreate ? 'Tutup Form' : '+ Tambah Modul' }}
            </button>
        </header>

        <ContentTabsNav active="modul" />

        <p
            v-if="deleteForm.errors.deletion"
            class="rounded-xl border border-danger-border bg-danger-bg px-4 py-3 text-sm font-medium text-danger-text"
            role="alert"
        >
            {{ deleteForm.errors.deletion }}
        </p>

        <form
            v-if="showCreate"
            class="sehati-card space-y-3 p-5"
            @submit.prevent="submitCreate"
            data-test="create-module-form"
        >
            <h2 class="text-sm font-bold">Tambah Modul Baru</h2>
            <div class="grid gap-3 sm:grid-cols-4">
                <label class="grid gap-1 text-xs font-semibold">
                    Nomor Modul
                    <Input
                        v-model.number="createForm.module_number"
                        type="number"
                        min="1"
                        max="50"
                        required
                    />
                    <span
                        v-if="createForm.errors.module_number"
                        class="text-destructive"
                    >
                        {{ createForm.errors.module_number }}
                    </span>
                </label>
                <label class="grid gap-1 text-xs font-semibold sm:col-span-2">
                    Judul Modul
                    <Input v-model="createForm.title" required />
                    <span
                        v-if="createForm.errors.title"
                        class="text-destructive"
                    >
                        {{ createForm.errors.title }}
                    </span>
                </label>
                <label class="grid gap-1 text-xs font-semibold">
                    Estimasi (menit)
                    <Input
                        v-model.number="createForm.estimated_minutes"
                        type="number"
                        min="1"
                        max="120"
                        required
                    />
                </label>
            </div>
            <label class="grid gap-1 text-xs font-semibold">
                Ringkasan Modul
                <textarea
                    v-model="createForm.description"
                    rows="2"
                    class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm"
                />
            </label>
            <div class="flex gap-2">
                <button
                    type="submit"
                    class="sehati-btn-primary rounded-xl px-4 text-xs"
                    :disabled="createForm.processing"
                >
                    Simpan Modul
                </button>
                <button
                    type="button"
                    class="min-h-[44px] rounded-xl border border-border px-4 text-xs font-semibold"
                    @click="showCreate = false"
                >
                    Batal
                </button>
            </div>
        </form>

        <EmptyState
            v-if="modules.length === 0"
            title="Belum ada modul"
            description="Tambahkan modul pertama atau jalankan seeder konten."
        />

        <div v-else class="grid gap-3 md:grid-cols-2">
            <article
                v-for="module in modules"
                :key="module.id"
                class="sehati-card space-y-3 p-5"
                :data-test="`module-${module.module_number}`"
            >
                <template v-if="editingId === module.id">
                    <form
                        class="space-y-2.5"
                        @submit.prevent="submitEdit(module.id)"
                    >
                        <div class="grid grid-cols-3 gap-2">
                            <label class="grid gap-1 text-xs font-semibold">
                                No
                                <Input
                                    v-model.number="editForm.module_number"
                                    type="number"
                                    min="1"
                                    max="50"
                                    required
                                />
                            </label>
                            <label
                                class="col-span-2 grid gap-1 text-xs font-semibold"
                            >
                                Estimasi (menit)
                                <Input
                                    v-model.number="editForm.estimated_minutes"
                                    type="number"
                                    min="1"
                                    max="120"
                                    required
                                />
                            </label>
                        </div>
                        <label class="grid gap-1 text-xs font-semibold">
                            Judul
                            <Input v-model="editForm.title" required />
                        </label>
                        <label class="grid gap-1 text-xs font-semibold">
                            Deskripsi
                            <textarea
                                v-model="editForm.description"
                                rows="2"
                                class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm"
                            />
                        </label>
                        <p
                            v-if="
                                editForm.errors.module_number ||
                                editForm.errors.title
                            "
                            class="text-xs text-destructive"
                        >
                            {{
                                editForm.errors.module_number ||
                                editForm.errors.title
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
                                class="min-h-[44px] rounded-xl border border-border px-3 text-xs font-semibold"
                                @click="editingId = null"
                            >
                                Batal
                            </button>
                        </div>
                    </form>
                </template>

                <template v-else>
                    <div class="flex items-start justify-between gap-2">
                        <h2 class="text-sm font-bold text-foreground">
                            Modul {{ module.module_number }} ·
                            {{ module.title }}
                        </h2>
                        <StatusBadge
                            :tone="module.placeholder ? 'warning' : 'done'"
                            :label="module.placeholder ? 'Placeholder' : 'Siap'"
                        />
                    </div>
                    <p class="text-xs text-muted-foreground">
                        {{ module.description }}
                    </p>
                    <div class="flex flex-wrap gap-2 text-xs">
                        <StatusBadge
                            tone="info"
                            :label="`${module.jumlah_kartu} kartu`"
                        />
                        <StatusBadge
                            tone="info"
                            :label="`${module.jumlah_soal} soal`"
                        />
                        <StatusBadge
                            tone="info"
                            :label="`${module.estimated_minutes} menit`"
                        />
                    </div>
                    <div class="flex flex-wrap items-center gap-2 pt-1">
                        <Link
                            :href="`/admin/konten/modul/${module.id}`"
                            class="inline-flex min-h-[40px] items-center rounded-xl border border-primary/30 bg-primary/10 px-3 text-xs font-bold text-primary transition hover:bg-primary/15"
                        >
                            Kelola Kartu &amp; Kuis
                        </Link>
                        <CrudActionButtons
                            :confirming-delete="deleteTarget === module.id"
                            :edit-label="`Edit Modul ${module.module_number}`"
                            :delete-label="`Hapus Modul ${module.module_number}`"
                            :edit-test-id="`edit-module-${module.id}`"
                            @edit="startEdit(module)"
                            @request-delete="deleteTarget = module.id"
                            @confirm-delete="submitDelete(module.id)"
                            @cancel-delete="deleteTarget = null"
                        />
                    </div>
                </template>
            </article>
        </div>
    </div>
</template>
