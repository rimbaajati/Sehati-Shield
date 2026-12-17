<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import AdminPageHeader from '@/components/admin/AdminPageHeader.vue';
import ContentTabsNav from '@/components/admin/ContentTabsNav.vue';
import CrudActionButtons from '@/components/admin/CrudActionButtons.vue';
import StatusBadge from '@/components/admin/StatusBadge.vue';
import { Input } from '@/components/ui/input';

const props = defineProps<{
    modules: {
        id: number;
        module_number: number;
        title: string;
        questions: {
            id: number;
            question_number: number;
            question: string;
            options: string[];
            correct_index: number;
            explanation: string;
        }[];
    }[];
}>();

const createForModule = ref<number | null>(null);
const editingId = ref<number | null>(null);
const deleteTarget = ref<number | null>(null);

const createForm = useForm({
    question_number: 1,
    question: '',
    options: ['', '', '', ''],
    correct_index: 0,
    explanation: '',
});

const editForm = useForm({
    question_number: 1,
    question: '',
    options: ['', '', '', ''],
    correct_index: 0,
    explanation: '',
});

const deleteForm = useForm({});

const openCreate = (module: (typeof props.modules)[number]) => {
    if (createForModule.value === module.id) {
        createForModule.value = null;
        return;
    }

    const nextNum =
        module.questions.length === 0
            ? 1
            : Math.max(...module.questions.map((q) => q.question_number)) + 1;
    createForModule.value = module.id;
    createForm.question_number = nextNum;
    createForm.question = '';
    createForm.options = ['', '', '', ''];
    createForm.correct_index = 0;
    createForm.explanation = '';
    createForm.clearErrors();
};

const submitCreate = (moduleId: number) => {
    createForm.post(`/admin/konten/modul/${moduleId}/kuis`, {
        preserveScroll: true,
        onSuccess: () => {
            createForModule.value = null;
            createForm.reset();
        },
    });
};

const startEdit = (
    question: (typeof props.modules)[number]['questions'][number],
) => {
    editingId.value = question.id;
    deleteTarget.value = null;
    editForm.question_number = question.question_number;
    editForm.question = question.question;
    editForm.options = [...question.options];
    editForm.correct_index = question.correct_index;
    editForm.explanation = question.explanation;
    editForm.clearErrors();
};

const submitEdit = (id: number) => {
    editForm.patch(`/admin/konten/kuis/${id}`, {
        preserveScroll: true,
        onSuccess: () => {
            editingId.value = null;
        },
    });
};

const submitDelete = (id: number) => {
    deleteForm.delete(`/admin/konten/kuis/${id}`, {
        preserveScroll: true,
        onSuccess: () => {
            deleteTarget.value = null;
        },
    });
};
</script>

<template>
    <div class="space-y-4">
        <AdminPageHeader title="Konten — Kuis" icon="sparkles">
            <template #description>
                Tambah, ubah, atau hapus soal kuis tiap modul. Peserta tidak
                pernah menerima
                <span class="font-mono">correct_index</span> maupun penjelasan
                sebelum menjawab.
            </template>
        </AdminPageHeader>

        <ContentTabsNav active="kuis" />

        <section
            v-for="module in modules"
            :key="module.id"
            class="sehati-card space-y-3 p-5"
        >
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <h2 class="text-sm font-bold">
                        Modul {{ module.module_number }} · {{ module.title }}
                    </h2>
                    <StatusBadge
                        :tone="
                            module.questions.length >= 3 ? 'done' : 'warning'
                        "
                        :label="`${module.questions.length} soal`"
                    />
                </div>
                <button
                    type="button"
                    class="sehati-btn-primary rounded-xl px-3 text-xs"
                    @click="openCreate(module)"
                >
                    {{
                        createForModule === module.id
                            ? 'Tutup Form'
                            : '+ Tambah Soal'
                    }}
                </button>
            </div>

            <form
                v-if="createForModule === module.id"
                class="space-y-3 rounded-xl border border-border bg-secondary/30 p-4"
                @submit.prevent="submitCreate(module.id)"
            >
                <div class="grid gap-3 sm:grid-cols-4">
                    <label class="grid gap-1 text-xs font-semibold">
                        No. Soal
                        <Input
                            v-model.number="createForm.question_number"
                            type="number"
                            min="1"
                            max="50"
                            required
                        />
                    </label>
                    <label
                        class="grid gap-1 text-xs font-semibold sm:col-span-3"
                    >
                        Pertanyaan
                        <Input v-model="createForm.question" required />
                    </label>
                </div>
                <div class="grid gap-2 sm:grid-cols-2">
                    <label
                        v-for="idx in 4"
                        :key="idx"
                        class="grid gap-1 text-xs font-semibold"
                    >
                        Pilihan {{ String.fromCharCode(64 + idx) }}
                        <Input v-model="createForm.options[idx - 1]" required />
                    </label>
                </div>
                <div class="grid gap-3 sm:grid-cols-4">
                    <label class="grid gap-1 text-xs font-semibold">
                        Jawaban Benar
                        <select
                            v-model.number="createForm.correct_index"
                            class="h-10 rounded-xl border border-input bg-background px-3 text-sm"
                        >
                            <option :value="0">Pilihan A</option>
                            <option :value="1">Pilihan B</option>
                            <option :value="2">Pilihan C</option>
                            <option :value="3">Pilihan D</option>
                        </select>
                    </label>
                    <label
                        class="grid gap-1 text-xs font-semibold sm:col-span-3"
                    >
                        Penjelasan
                        <Input v-model="createForm.explanation" required />
                    </label>
                </div>
                <p
                    v-if="
                        createForm.errors.question_number ||
                        createForm.errors.question
                    "
                    class="text-xs text-destructive"
                >
                    {{
                        createForm.errors.question_number ||
                        createForm.errors.question
                    }}
                </p>
                <div class="flex gap-2">
                    <button
                        type="submit"
                        class="sehati-btn-primary rounded-xl px-4 text-xs"
                        :disabled="createForm.processing"
                    >
                        Simpan Soal
                    </button>
                    <button
                        type="button"
                        class="min-h-[44px] rounded-xl border border-border px-3 text-xs font-semibold"
                        @click="createForModule = null"
                    >
                        Batal
                    </button>
                </div>
            </form>

            <p
                v-if="module.questions.length === 0"
                class="text-xs text-muted-foreground"
            >
                Belum ada soal.
            </p>

            <article
                v-for="question in module.questions"
                :key="question.id"
                class="space-y-2 rounded-xl border border-border p-3.5"
            >
                <form
                    v-if="editingId === question.id"
                    class="space-y-3"
                    @submit.prevent="submitEdit(question.id)"
                >
                    <div class="grid gap-3 sm:grid-cols-4">
                        <label class="grid gap-1 text-xs font-semibold">
                            No. Soal
                            <Input
                                v-model.number="editForm.question_number"
                                type="number"
                                min="1"
                                max="50"
                                required
                            />
                        </label>
                        <label
                            class="grid gap-1 text-xs font-semibold sm:col-span-3"
                        >
                            Pertanyaan
                            <Input v-model="editForm.question" required />
                        </label>
                    </div>
                    <div class="grid gap-2 sm:grid-cols-2">
                        <label
                            v-for="(_, idx) in editForm.options"
                            :key="idx"
                            class="grid gap-1 text-xs font-semibold"
                        >
                            Pilihan {{ String.fromCharCode(65 + idx) }}
                            <Input v-model="editForm.options[idx]" required />
                        </label>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-4">
                        <label class="grid gap-1 text-xs font-semibold">
                            Jawaban Benar
                            <select
                                v-model.number="editForm.correct_index"
                                class="h-10 rounded-xl border border-input bg-background px-3 text-sm"
                            >
                                <option
                                    v-for="(_, idx) in editForm.options"
                                    :key="idx"
                                    :value="idx"
                                >
                                    Pilihan {{ String.fromCharCode(65 + idx) }}
                                </option>
                            </select>
                        </label>
                        <label
                            class="grid gap-1 text-xs font-semibold sm:col-span-3"
                        >
                            Penjelasan
                            <Input v-model="editForm.explanation" required />
                        </label>
                    </div>
                    <div class="flex gap-2">
                        <button
                            type="submit"
                            class="sehati-btn-primary rounded-xl px-4 text-xs"
                            :disabled="editForm.processing"
                        >
                            Simpan Perubahan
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

                <template v-else>
                    <p class="text-sm font-semibold">
                        {{ question.question_number }}. {{ question.question }}
                    </p>
                    <ol class="space-y-1 text-xs">
                        <li
                            v-for="(option, index) in question.options"
                            :key="index"
                            :class="[
                                'rounded-lg border px-2.5 py-1.5',
                                index === question.correct_index
                                    ? 'border-status-done-border bg-status-done-bg font-semibold text-status-done-text'
                                    : 'border-border',
                            ]"
                        >
                            {{ String.fromCharCode(65 + index) }}. {{ option }}
                        </li>
                    </ol>
                    <p class="text-xs text-muted-foreground">
                        {{ question.explanation }}
                    </p>
                    <div class="flex flex-wrap gap-2 pt-1">
                        <CrudActionButtons
                            :confirming-delete="deleteTarget === question.id"
                            :edit-label="`Edit Soal ${question.question_number}`"
                            :delete-label="`Hapus Soal ${question.question_number}`"
                            @edit="startEdit(question)"
                            @request-delete="deleteTarget = question.id"
                            @confirm-delete="submitDelete(question.id)"
                            @cancel-delete="deleteTarget = null"
                        />
                    </div>
                </template>
            </article>
        </section>
    </div>
</template>
