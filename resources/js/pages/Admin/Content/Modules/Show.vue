<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import CrudActionButtons from '@/components/admin/CrudActionButtons.vue';
import StatusBadge from '@/components/admin/StatusBadge.vue';
import CartoonIcon from '@/components/CartoonIcon.vue';
import { Input } from '@/components/ui/input';

const props = defineProps<{
    module: {
        id: number;
        module_number: number;
        title: string;
        description: string | null;
        estimated_minutes: number;
    };
    cards: {
        id: number;
        card_number: number;
        title: string;
        body: string;
        key_points: string[];
        placeholder: boolean;
    }[];
    questions: {
        id: number;
        question_number: number;
        question: string;
        options: string[];
        correct_index: number;
        explanation: string;
        placeholder: boolean;
    }[];
}>();

const editingModule = ref(false);
const moduleForm = useForm({
    module_number: props.module.module_number,
    title: props.module.title,
    description: props.module.description ?? '',
    estimated_minutes: props.module.estimated_minutes,
});

const submitModule = () => {
    moduleForm.patch(`/admin/konten/modul/${props.module.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            editingModule.value = false;
        },
    });
};

// --- Kartu Materi CRUD ---
const nextCardNumber = computed(() =>
    props.cards.length === 0
        ? 1
        : Math.max(...props.cards.map((c) => c.card_number)) + 1,
);

const showCreateCard = ref(false);
const editingCardId = ref<number | null>(null);
const deleteCardTarget = ref<number | null>(null);

const createCardForm = useForm({
    card_number: 1,
    title: '',
    body: '',
    key_points: '',
});

const editCardForm = useForm({
    card_number: 1,
    title: '',
    body: '',
    key_points: '',
});

const deleteCardForm = useForm({});

const toggleCreateCard = () => {
    createCardForm.card_number = nextCardNumber.value;
    createCardForm.title = '';
    createCardForm.body = '';
    createCardForm.key_points = '';
    createCardForm.clearErrors();
    showCreateCard.value = !showCreateCard.value;
};

const submitCreateCard = () => {
    createCardForm.post(`/admin/konten/modul/${props.module.id}/kartu`, {
        preserveScroll: true,
        onSuccess: () => {
            showCreateCard.value = false;
            createCardForm.reset();
        },
    });
};

const startEditCard = (card: (typeof props.cards)[number]) => {
    editingCardId.value = card.id;
    deleteCardTarget.value = null;
    editCardForm.card_number = card.card_number;
    editCardForm.title = card.title;
    editCardForm.body = card.body;
    editCardForm.key_points = (card.key_points ?? []).join('\n');
    editCardForm.clearErrors();
};

const submitEditCard = (id: number) => {
    editCardForm.patch(`/admin/konten/kartu/${id}`, {
        preserveScroll: true,
        onSuccess: () => {
            editingCardId.value = null;
        },
    });
};

const submitDeleteCard = (id: number) => {
    deleteCardForm.delete(`/admin/konten/kartu/${id}`, {
        preserveScroll: true,
        onSuccess: () => {
            deleteCardTarget.value = null;
        },
    });
};

// --- Soal Kuis CRUD ---
const nextQuestionNumber = computed(() =>
    props.questions.length === 0
        ? 1
        : Math.max(...props.questions.map((q) => q.question_number)) + 1,
);

const showCreateQuestion = ref(false);
const editingQuestionId = ref<number | null>(null);
const deleteQuestionTarget = ref<number | null>(null);

const createQuestionForm = useForm({
    question_number: 1,
    question: '',
    options: ['', '', '', ''],
    correct_index: 0,
    explanation: '',
});

const editQuestionForm = useForm({
    question_number: 1,
    question: '',
    options: ['', '', '', ''],
    correct_index: 0,
    explanation: '',
});

const deleteQuestionForm = useForm({});

const toggleCreateQuestion = () => {
    createQuestionForm.question_number = nextQuestionNumber.value;
    createQuestionForm.question = '';
    createQuestionForm.options = ['', '', '', ''];
    createQuestionForm.correct_index = 0;
    createQuestionForm.explanation = '';
    createQuestionForm.clearErrors();
    showCreateQuestion.value = !showCreateQuestion.value;
};

const submitCreateQuestion = () => {
    createQuestionForm.post(`/admin/konten/modul/${props.module.id}/kuis`, {
        preserveScroll: true,
        onSuccess: () => {
            showCreateQuestion.value = false;
            createQuestionForm.reset();
        },
    });
};

const startEditQuestion = (q: (typeof props.questions)[number]) => {
    editingQuestionId.value = q.id;
    deleteQuestionTarget.value = null;
    editQuestionForm.question_number = q.question_number;
    editQuestionForm.question = q.question;
    editQuestionForm.options = [...q.options];
    editQuestionForm.correct_index = q.correct_index;
    editQuestionForm.explanation = q.explanation;
    editQuestionForm.clearErrors();
};

const submitEditQuestion = (id: number) => {
    editQuestionForm.patch(`/admin/konten/kuis/${id}`, {
        preserveScroll: true,
        onSuccess: () => {
            editingQuestionId.value = null;
        },
    });
};

const submitDeleteQuestion = (id: number) => {
    deleteQuestionForm.delete(`/admin/konten/kuis/${id}`, {
        preserveScroll: true,
        onSuccess: () => {
            deleteQuestionTarget.value = null;
        },
    });
};
</script>

<template>
    <Head :title="`Modul ${module.module_number} · ${module.title}`" />

    <div class="space-y-6">
        <div class="space-y-3">
            <Link
                href="/admin/konten/modul"
                class="inline-flex min-h-[44px] items-center gap-2 rounded-xl border-2 border-cartoon-outline bg-card px-3.5 text-sm font-bold text-foreground shadow-[0_3px_0_var(--color-card-lip)] transition hover:bg-secondary"
            >
                ← Kembali ke daftar modul
            </Link>

            <header
                class="sehati-card p-5 sm:p-6"
                data-test="admin-page-header"
            >
                <div
                    v-if="!editingModule"
                    class="flex flex-wrap items-start justify-between gap-3"
                >
                    <div class="min-w-0 space-y-1.5">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <CartoonIcon
                                name="book"
                                size-class="size-6 shrink-0"
                            />
                            <h1 class="text-xl font-bold text-foreground">
                                Modul {{ module.module_number }} ·
                                {{ module.title }}
                            </h1>
                        </div>
                        <p class="text-sm leading-relaxed text-text-secondary">
                            {{ module.description }}
                        </p>
                    </div>
                    <button
                        type="button"
                        class="min-h-[44px] rounded-xl border border-border px-3.5 text-xs font-semibold hover:bg-secondary"
                        @click="editingModule = true"
                    >
                        Edit Info Modul
                    </button>
                </div>

                <form v-else class="space-y-3" @submit.prevent="submitModule">
                    <div class="grid gap-3 sm:grid-cols-4">
                        <label class="grid gap-1 text-xs font-semibold">
                            Nomor Modul
                            <Input
                                v-model.number="moduleForm.module_number"
                                type="number"
                                min="1"
                                max="50"
                                required
                            />
                        </label>
                        <label
                            class="grid gap-1 text-xs font-semibold sm:col-span-2"
                        >
                            Judul Modul
                            <Input v-model="moduleForm.title" required />
                        </label>
                        <label class="grid gap-1 text-xs font-semibold">
                            Estimasi (menit)
                            <Input
                                v-model.number="moduleForm.estimated_minutes"
                                type="number"
                                min="1"
                                max="120"
                                required
                            />
                        </label>
                    </div>
                    <label class="grid gap-1 text-xs font-semibold">
                        Ringkasan
                        <textarea
                            v-model="moduleForm.description"
                            rows="2"
                            class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm"
                        />
                    </label>
                    <div class="flex gap-2">
                        <button
                            type="submit"
                            class="sehati-btn-primary rounded-xl px-4 text-xs"
                            :disabled="moduleForm.processing"
                        >
                            Simpan Info Modul
                        </button>
                        <button
                            type="button"
                            class="min-h-[44px] rounded-xl border border-border px-3 text-xs font-semibold"
                            @click="editingModule = false"
                        >
                            Batal
                        </button>
                    </div>
                </form>
            </header>
        </div>

        <!-- KARTU MATERI -->
        <section class="space-y-3">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="text-base font-bold text-foreground">
                    Kartu Materi ({{ cards.length }})
                </h2>
                <button
                    type="button"
                    class="sehati-btn-primary rounded-xl px-4 text-xs"
                    @click="toggleCreateCard"
                    data-test="toggle-create-card"
                >
                    {{ showCreateCard ? 'Tutup Form' : '+ Tambah Kartu' }}
                </button>
            </div>

            <form
                v-if="showCreateCard"
                class="sehati-card space-y-3 p-5"
                @submit.prevent="submitCreateCard"
                data-test="create-card-form"
            >
                <div class="grid gap-3 sm:grid-cols-4">
                    <label class="grid gap-1 text-xs font-semibold">
                        No. Kartu
                        <Input
                            v-model.number="createCardForm.card_number"
                            type="number"
                            min="1"
                            max="50"
                            required
                        />
                        <span
                            v-if="createCardForm.errors.card_number"
                            class="text-destructive"
                        >
                            {{ createCardForm.errors.card_number }}
                        </span>
                    </label>
                    <label
                        class="grid gap-1 text-xs font-semibold sm:col-span-3"
                    >
                        Judul Kartu
                        <Input v-model="createCardForm.title" required />
                    </label>
                </div>
                <label class="grid gap-1 text-xs font-semibold">
                    Isi Materi
                    <textarea
                        v-model="createCardForm.body"
                        rows="3"
                        required
                        class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm"
                    />
                </label>
                <label class="grid gap-1 text-xs font-semibold">
                    Poin Kunci (satu poin per baris)
                    <textarea
                        v-model="createCardForm.key_points"
                        rows="2"
                        placeholder="Poin penting 1&#10;Poin penting 2"
                        class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm"
                    />
                </label>
                <div class="flex gap-2">
                    <button
                        type="submit"
                        class="sehati-btn-primary rounded-xl px-4 text-xs"
                        :disabled="createCardForm.processing"
                    >
                        Simpan Kartu
                    </button>
                    <button
                        type="button"
                        class="min-h-[44px] rounded-xl border border-border px-3 text-xs font-semibold"
                        @click="showCreateCard = false"
                    >
                        Batal
                    </button>
                </div>
            </form>

            <article
                v-for="card in cards"
                :key="card.id"
                class="sehati-card space-y-2 p-5"
            >
                <form
                    v-if="editingCardId === card.id"
                    class="space-y-3"
                    @submit.prevent="submitEditCard(card.id)"
                >
                    <div class="grid gap-3 sm:grid-cols-4">
                        <label class="grid gap-1 text-xs font-semibold">
                            No. Kartu
                            <Input
                                v-model.number="editCardForm.card_number"
                                type="number"
                                min="1"
                                max="50"
                                required
                            />
                        </label>
                        <label
                            class="grid gap-1 text-xs font-semibold sm:col-span-3"
                        >
                            Judul Kartu
                            <Input v-model="editCardForm.title" required />
                        </label>
                    </div>
                    <label class="grid gap-1 text-xs font-semibold">
                        Isi Materi
                        <textarea
                            v-model="editCardForm.body"
                            rows="3"
                            required
                            class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm"
                        />
                    </label>
                    <label class="grid gap-1 text-xs font-semibold">
                        Poin Kunci (satu poin per baris)
                        <textarea
                            v-model="editCardForm.key_points"
                            rows="2"
                            class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm"
                        />
                    </label>
                    <p
                        v-if="
                            editCardForm.errors.card_number ||
                            editCardForm.errors.title ||
                            editCardForm.errors.body
                        "
                        class="text-xs text-destructive"
                    >
                        {{
                            editCardForm.errors.card_number ||
                            editCardForm.errors.title ||
                            editCardForm.errors.body
                        }}
                    </p>
                    <div class="flex gap-2">
                        <button
                            type="submit"
                            class="sehati-btn-primary rounded-xl px-4 text-xs"
                            :disabled="editCardForm.processing"
                        >
                            Simpan Perubahan
                        </button>
                        <button
                            type="button"
                            class="min-h-[44px] rounded-xl border border-border px-3 text-xs font-semibold"
                            @click="editingCardId = null"
                        >
                            Batal
                        </button>
                    </div>
                </form>

                <template v-else>
                    <div class="flex items-start justify-between gap-2">
                        <h3 class="text-sm font-bold">
                            Kartu {{ card.card_number }} · {{ card.title }}
                        </h3>
                        <StatusBadge
                            :tone="card.placeholder ? 'warning' : 'done'"
                            :label="card.placeholder ? 'Placeholder' : 'Siap'"
                        />
                    </div>
                    <p class="text-sm leading-relaxed">{{ card.body }}</p>
                    <ul
                        class="list-inside list-disc text-xs text-muted-foreground"
                    >
                        <li
                            v-for="(point, index) in card.key_points"
                            :key="index"
                        >
                            {{ point }}
                        </li>
                    </ul>
                    <div class="flex flex-wrap gap-2 pt-1">
                        <CrudActionButtons
                            :confirming-delete="deleteCardTarget === card.id"
                            :edit-label="`Edit Kartu ${card.card_number}`"
                            :delete-label="`Hapus Kartu ${card.card_number}`"
                            @edit="startEditCard(card)"
                            @request-delete="deleteCardTarget = card.id"
                            @confirm-delete="submitDeleteCard(card.id)"
                            @cancel-delete="deleteCardTarget = null"
                        />
                    </div>
                </template>
            </article>
        </section>

        <!-- SOAL KUIS -->
        <section class="space-y-3">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="text-base font-bold text-foreground">
                    Soal Kuis ({{ questions.length }})
                </h2>
                <button
                    type="button"
                    class="sehati-btn-primary rounded-xl px-4 text-xs"
                    @click="toggleCreateQuestion"
                    data-test="toggle-create-question"
                >
                    {{ showCreateQuestion ? 'Tutup Form' : '+ Tambah Soal' }}
                </button>
            </div>

            <form
                v-if="showCreateQuestion"
                class="sehati-card space-y-3 p-5"
                @submit.prevent="submitCreateQuestion"
                data-test="create-question-form"
            >
                <div class="grid gap-3 sm:grid-cols-4">
                    <label class="grid gap-1 text-xs font-semibold">
                        No. Soal
                        <Input
                            v-model.number="createQuestionForm.question_number"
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
                        <Input v-model="createQuestionForm.question" required />
                    </label>
                </div>
                <div class="grid gap-2 sm:grid-cols-2">
                    <label
                        v-for="idx in 4"
                        :key="idx"
                        class="grid gap-1 text-xs font-semibold"
                    >
                        Pilihan {{ String.fromCharCode(64 + idx) }}
                        <Input
                            v-model="createQuestionForm.options[idx - 1]"
                            required
                        />
                    </label>
                </div>
                <div class="grid gap-3 sm:grid-cols-4">
                    <label class="grid gap-1 text-xs font-semibold">
                        Jawaban Benar
                        <select
                            v-model.number="createQuestionForm.correct_index"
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
                        Penjelasan Jawaban
                        <Input
                            v-model="createQuestionForm.explanation"
                            required
                        />
                    </label>
                </div>
                <div class="flex gap-2">
                    <button
                        type="submit"
                        class="sehati-btn-primary rounded-xl px-4 text-xs"
                        :disabled="createQuestionForm.processing"
                    >
                        Simpan Soal
                    </button>
                    <button
                        type="button"
                        class="min-h-[44px] rounded-xl border border-border px-3 text-xs font-semibold"
                        @click="showCreateQuestion = false"
                    >
                        Batal
                    </button>
                </div>
            </form>

            <p
                v-if="questions.length === 0"
                class="text-sm text-muted-foreground"
            >
                Belum ada soal kuis untuk modul ini.
            </p>
            <article
                v-for="question in questions"
                :key="question.id"
                class="sehati-card space-y-2 p-5"
            >
                <form
                    v-if="editingQuestionId === question.id"
                    class="space-y-3"
                    @submit.prevent="submitEditQuestion(question.id)"
                >
                    <div class="grid gap-3 sm:grid-cols-4">
                        <label class="grid gap-1 text-xs font-semibold">
                            No. Soal
                            <Input
                                v-model.number="
                                    editQuestionForm.question_number
                                "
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
                            <Input
                                v-model="editQuestionForm.question"
                                required
                            />
                        </label>
                    </div>
                    <div class="grid gap-2 sm:grid-cols-2">
                        <label
                            v-for="(_, idx) in editQuestionForm.options"
                            :key="idx"
                            class="grid gap-1 text-xs font-semibold"
                        >
                            Pilihan {{ String.fromCharCode(65 + idx) }}
                            <Input
                                v-model="editQuestionForm.options[idx]"
                                required
                            />
                        </label>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-4">
                        <label class="grid gap-1 text-xs font-semibold">
                            Jawaban Benar
                            <select
                                v-model.number="editQuestionForm.correct_index"
                                class="h-10 rounded-xl border border-input bg-background px-3 text-sm"
                            >
                                <option
                                    v-for="(_, idx) in editQuestionForm.options"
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
                            Penjelasan Jawaban
                            <Input
                                v-model="editQuestionForm.explanation"
                                required
                            />
                        </label>
                    </div>
                    <div class="flex gap-2">
                        <button
                            type="submit"
                            class="sehati-btn-primary rounded-xl px-4 text-xs"
                            :disabled="editQuestionForm.processing"
                        >
                            Simpan Perubahan
                        </button>
                        <button
                            type="button"
                            class="min-h-[44px] rounded-xl border border-border px-3 text-xs font-semibold"
                            @click="editingQuestionId = null"
                        >
                            Batal
                        </button>
                    </div>
                </form>

                <template v-else>
                    <div class="flex items-start justify-between gap-2">
                        <h3 class="text-sm font-bold">
                            Soal {{ question.question_number }}
                        </h3>
                        <StatusBadge
                            :tone="question.placeholder ? 'warning' : 'done'"
                            :label="
                                question.placeholder ? 'Placeholder' : 'Siap'
                            "
                        />
                    </div>
                    <p class="text-sm">{{ question.question }}</p>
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
                            <span v-if="index === question.correct_index">
                                ✓ kunci</span
                            >
                        </li>
                    </ol>
                    <p class="text-xs text-muted-foreground">
                        <span class="font-semibold">Penjelasan:</span>
                        {{ question.explanation }}
                    </p>
                    <div class="flex flex-wrap gap-2 pt-1">
                        <CrudActionButtons
                            :confirming-delete="
                                deleteQuestionTarget === question.id
                            "
                            :edit-label="`Edit Soal ${question.question_number}`"
                            :delete-label="`Hapus Soal ${question.question_number}`"
                            @edit="startEditQuestion(question)"
                            @request-delete="deleteQuestionTarget = question.id"
                            @confirm-delete="submitDeleteQuestion(question.id)"
                            @cancel-delete="deleteQuestionTarget = null"
                        />
                    </div>
                </template>
            </article>
        </section>
    </div>
</template>
