<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import ContentTabsNav from '@/components/admin/ContentTabsNav.vue';
import CrudActionButtons from '@/components/admin/CrudActionButtons.vue';
import StatusBadge from '@/components/admin/StatusBadge.vue';
import { Input } from '@/components/ui/input';

const props = defineProps<{
    words: {
        id: number;
        module_number: number;
        number: number;
        direction: 'mendatar' | 'menurun';
        answer: string;
        clue: string;
        row: number | null;
        col: number | null;
        placeholder: boolean;
    }[];
    facts: { id: number; urutan: number; teks: string; placeholder: boolean }[];
    layout: {
        rows: number;
        cols: number;
        terpasang: number;
        total: number;
        valid: boolean;
    };
}>();

// --- Words CRUD ---
const showCreateWord = ref(false);
const editingWordId = ref<number | null>(null);
const deleteWordTarget = ref<number | null>(null);

const createWordForm = useForm({
    module_number: 1,
    direction: 'mendatar' as 'mendatar' | 'menurun',
    answer: '',
    row: 0,
    col: 0,
    clue: '',
});

const editWordForm = useForm({
    module_number: 1,
    direction: 'mendatar' as 'mendatar' | 'menurun',
    answer: '',
    row: 0,
    col: 0,
    clue: '',
});

const deleteWordForm = useForm<{ answer?: string }>({});

const submitCreateWord = () => {
    createWordForm.post('/admin/konten/tts/kata', {
        preserveScroll: true,
        onSuccess: () => {
            showCreateWord.value = false;
            createWordForm.reset();
        },
    });
};

const startEditWord = (word: (typeof props.words)[number]) => {
    editingWordId.value = word.id;
    deleteWordTarget.value = null;
    editWordForm.module_number = word.module_number;
    editWordForm.direction = word.direction;
    editWordForm.answer = word.answer;
    editWordForm.row = word.row ?? 0;
    editWordForm.col = word.col ?? 0;
    editWordForm.clue = word.clue;
    editWordForm.clearErrors();
};

const submitEditWord = (id: number) => {
    editWordForm.patch(`/admin/konten/tts/kata/${id}`, {
        preserveScroll: true,
        onSuccess: () => {
            editingWordId.value = null;
        },
    });
};

const submitDeleteWord = (id: number) => {
    deleteWordForm.delete(`/admin/konten/tts/kata/${id}`, {
        preserveScroll: true,
        onSuccess: () => {
            deleteWordTarget.value = null;
        },
    });
};

// --- Facts CRUD ---
const nextFactOrder = computed(() =>
    props.facts.length === 0
        ? 1
        : Math.max(...props.facts.map((f) => f.urutan)) + 1,
);

const showCreateFact = ref(false);
const editingFactId = ref<number | null>(null);
const deleteFactTarget = ref<number | null>(null);

const createFactForm = useForm({
    urutan: 1,
    teks: '',
});

const editFactForm = useForm({
    urutan: 1,
    teks: '',
});

const deleteFactForm = useForm({});

const toggleCreateFact = () => {
    createFactForm.urutan = nextFactOrder.value;
    createFactForm.teks = '';
    createFactForm.clearErrors();
    showCreateFact.value = !showCreateFact.value;
};

const submitCreateFact = () => {
    createFactForm.post('/admin/konten/tts/fakta', {
        preserveScroll: true,
        onSuccess: () => {
            showCreateFact.value = false;
            createFactForm.reset();
        },
    });
};

const startEditFact = (fact: (typeof props.facts)[number]) => {
    editingFactId.value = fact.id;
    deleteFactTarget.value = null;
    editFactForm.urutan = fact.urutan;
    editFactForm.teks = fact.teks;
    editFactForm.clearErrors();
};

const submitEditFact = (id: number) => {
    editFactForm.patch(`/admin/konten/tts/fakta/${id}`, {
        preserveScroll: true,
        onSuccess: () => {
            editingFactId.value = null;
        },
    });
};

const submitDeleteFact = (id: number) => {
    deleteFactForm.delete(`/admin/konten/tts/fakta/${id}`, {
        preserveScroll: true,
        onSuccess: () => {
            deleteFactTarget.value = null;
        },
    });
};
</script>

<template>
    <div class="space-y-4">
        <header class="flex flex-wrap items-start justify-between gap-3">
            <div class="space-y-1">
                <h1 class="text-xl font-bold text-foreground">
                    Konten — Teka-Teki Silang
                </h1>
                <p class="text-sm text-muted-foreground">
                    Setiap perubahan kata otomatis divalidasi oleh
                    <span class="font-mono">CrosswordLayout</span> agar
                    persilangan huruf tetap cocok.
                </p>
            </div>
            <button
                type="button"
                class="sehati-btn-primary rounded-xl px-4 text-xs"
                @click="showCreateWord = !showCreateWord"
            >
                {{ showCreateWord ? 'Tutup Form' : '+ Tambah Kata TTS' }}
            </button>
        </header>

        <ContentTabsNav active="tts" />

        <p
            v-if="deleteWordForm.errors.answer"
            class="rounded-xl border border-danger-border bg-danger-bg px-4 py-3 text-sm font-medium text-danger-text"
            role="alert"
        >
            {{ deleteWordForm.errors.answer }}
        </p>

        <section class="sehati-card flex flex-wrap gap-2 p-5">
            <StatusBadge
                tone="info"
                :label="`Grid ${layout.rows}×${layout.cols}`"
            />
            <StatusBadge
                tone="info"
                :label="`${layout.terpasang} dari ${layout.total} kata terpasang`"
            />
            <StatusBadge
                :tone="layout.valid ? 'done' : 'warning'"
                :label="layout.valid ? 'Layout valid' : 'Layout perlu ditinjau'"
            />
        </section>

        <form
            v-if="showCreateWord"
            class="sehati-card space-y-3 p-5"
            @submit.prevent="submitCreateWord"
        >
            <h2 class="text-sm font-bold">Tambah Kata TTS Baru</h2>
            <div class="grid gap-3 sm:grid-cols-5">
                <label class="grid gap-1 text-xs font-semibold">
                    Modul (1–5)
                    <Input
                        v-model.number="createWordForm.module_number"
                        type="number"
                        min="1"
                        max="5"
                        required
                    />
                </label>
                <label class="grid gap-1 text-xs font-semibold">
                    Arah
                    <select
                        v-model="createWordForm.direction"
                        class="h-10 rounded-xl border border-input bg-background px-3 text-sm"
                    >
                        <option value="mendatar">mendatar</option>
                        <option value="menurun">menurun</option>
                    </select>
                </label>
                <label class="grid gap-1 text-xs font-semibold">
                    Jawaban (A–Z)
                    <Input
                        v-model="createWordForm.answer"
                        placeholder="VAKSIN"
                        required
                    />
                </label>
                <label class="grid gap-1 text-xs font-semibold">
                    Baris (0–17)
                    <Input
                        v-model.number="createWordForm.row"
                        type="number"
                        min="0"
                        max="17"
                        required
                    />
                </label>
                <label class="grid gap-1 text-xs font-semibold">
                    Kolom (0–14)
                    <Input
                        v-model.number="createWordForm.col"
                        type="number"
                        min="0"
                        max="14"
                        required
                    />
                </label>
            </div>
            <label class="grid gap-1 text-xs font-semibold">
                Petunjuk (Clue)
                <Input v-model="createWordForm.clue" required />
            </label>
            <p
                v-if="
                    createWordForm.errors.answer || createWordForm.errors.clue
                "
                class="text-xs text-destructive"
            >
                {{ createWordForm.errors.answer || createWordForm.errors.clue }}
            </p>
            <div class="flex gap-2">
                <button
                    type="submit"
                    class="sehati-btn-primary rounded-xl px-4 text-xs"
                    :disabled="createWordForm.processing"
                >
                    Simpan Kata
                </button>
                <button
                    type="button"
                    class="min-h-[44px] rounded-xl border border-border px-3 text-xs font-semibold"
                    @click="showCreateWord = false"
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
                            class="px-3 py-2 text-xs font-bold uppercase"
                        >
                            Modul
                        </th>
                        <th
                            scope="col"
                            class="px-3 py-2 text-xs font-bold uppercase"
                        >
                            No
                        </th>
                        <th
                            scope="col"
                            class="px-3 py-2 text-xs font-bold uppercase"
                        >
                            Arah
                        </th>
                        <th
                            scope="col"
                            class="px-3 py-2 text-xs font-bold uppercase"
                        >
                            Jawaban
                        </th>
                        <th
                            scope="col"
                            class="px-3 py-2 text-xs font-bold uppercase"
                        >
                            Posisi
                        </th>
                        <th
                            scope="col"
                            class="px-3 py-2 text-xs font-bold uppercase"
                        >
                            Petunjuk
                        </th>
                        <th
                            scope="col"
                            class="px-3 py-2 text-xs font-bold uppercase"
                        >
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr
                        v-for="word in words"
                        :key="word.id"
                        class="border-t border-border align-top"
                    >
                        <template v-if="editingWordId === word.id">
                            <td colspan="7" class="p-4">
                                <form
                                    class="space-y-3"
                                    @submit.prevent="submitEditWord(word.id)"
                                >
                                    <div class="grid gap-3 sm:grid-cols-5">
                                        <label
                                            class="grid gap-1 text-xs font-semibold"
                                        >
                                            Modul
                                            <Input
                                                v-model.number="
                                                    editWordForm.module_number
                                                "
                                                type="number"
                                                min="1"
                                                max="5"
                                                required
                                            />
                                        </label>
                                        <label
                                            class="grid gap-1 text-xs font-semibold"
                                        >
                                            Arah
                                            <select
                                                v-model="editWordForm.direction"
                                                class="h-10 rounded-xl border border-input bg-background px-3 text-sm"
                                            >
                                                <option value="mendatar">
                                                    mendatar
                                                </option>
                                                <option value="menurun">
                                                    menurun
                                                </option>
                                            </select>
                                        </label>
                                        <label
                                            class="grid gap-1 text-xs font-semibold"
                                        >
                                            Jawaban
                                            <Input
                                                v-model="editWordForm.answer"
                                                required
                                            />
                                        </label>
                                        <label
                                            class="grid gap-1 text-xs font-semibold"
                                        >
                                            Baris
                                            <Input
                                                v-model.number="
                                                    editWordForm.row
                                                "
                                                type="number"
                                                min="0"
                                                max="17"
                                                required
                                            />
                                        </label>
                                        <label
                                            class="grid gap-1 text-xs font-semibold"
                                        >
                                            Kolom
                                            <Input
                                                v-model.number="
                                                    editWordForm.col
                                                "
                                                type="number"
                                                min="0"
                                                max="14"
                                                required
                                            />
                                        </label>
                                    </div>
                                    <label
                                        class="grid gap-1 text-xs font-semibold"
                                    >
                                        Petunjuk
                                        <Input
                                            v-model="editWordForm.clue"
                                            required
                                        />
                                    </label>
                                    <p
                                        v-if="editWordForm.errors.answer"
                                        class="text-xs text-destructive"
                                    >
                                        {{ editWordForm.errors.answer }}
                                    </p>
                                    <div class="flex gap-2">
                                        <button
                                            type="submit"
                                            class="sehati-btn-primary rounded-xl px-4 text-xs"
                                            :disabled="editWordForm.processing"
                                        >
                                            Simpan
                                        </button>
                                        <button
                                            type="button"
                                            class="min-h-[40px] rounded-xl border border-border px-3 text-xs font-semibold"
                                            @click="editingWordId = null"
                                        >
                                            Batal
                                        </button>
                                    </div>
                                </form>
                            </td>
                        </template>
                        <template v-else>
                            <td class="px-3 py-2 font-mono text-xs">
                                M{{ word.module_number }}
                            </td>
                            <td class="px-3 py-2 font-mono text-xs">
                                {{ word.number }}
                            </td>
                            <td class="px-3 py-2 text-xs">
                                {{ word.direction }}
                            </td>
                            <td class="px-3 py-2 font-mono font-semibold">
                                {{ word.answer }}
                            </td>
                            <td class="px-3 py-2 text-xs whitespace-nowrap">
                                {{
                                    word.row !== null
                                        ? `${word.row}, ${word.col}`
                                        : 'belum'
                                }}
                            </td>
                            <td class="px-3 py-2 text-xs">{{ word.clue }}</td>
                            <td class="px-3 py-2">
                                <CrudActionButtons
                                    :confirming-delete="
                                        deleteWordTarget === word.id
                                    "
                                    :edit-label="`Edit kata ${word.answer}`"
                                    :delete-label="`Hapus kata ${word.answer}`"
                                    @edit="startEditWord(word)"
                                    @request-delete="deleteWordTarget = word.id"
                                    @confirm-delete="submitDeleteWord(word.id)"
                                    @cancel-delete="deleteWordTarget = null"
                                />
                            </td>
                        </template>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- KARTU FAKTA EDUKATIF -->
        <section class="sehati-card space-y-3 p-5">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="text-sm font-bold">Kartu Fakta Edukatif</h2>
                <button
                    type="button"
                    class="sehati-btn-primary rounded-xl px-3 text-xs"
                    @click="toggleCreateFact"
                >
                    {{ showCreateFact ? 'Tutup Form' : '+ Tambah Fakta' }}
                </button>
            </div>

            <form
                v-if="showCreateFact"
                class="space-y-2.5 rounded-xl border border-border bg-secondary/30 p-4"
                @submit.prevent="submitCreateFact"
            >
                <div class="grid gap-3 sm:grid-cols-4">
                    <label class="grid gap-1 text-xs font-semibold">
                        Urutan
                        <Input
                            v-model.number="createFactForm.urutan"
                            type="number"
                            min="1"
                            max="100"
                            required
                        />
                    </label>
                    <label
                        class="grid gap-1 text-xs font-semibold sm:col-span-3"
                    >
                        Teks Fakta
                        <Input v-model="createFactForm.teks" required />
                    </label>
                </div>
                <p
                    v-if="
                        createFactForm.errors.urutan ||
                        createFactForm.errors.teks
                    "
                    class="text-xs text-destructive"
                >
                    {{
                        createFactForm.errors.urutan ||
                        createFactForm.errors.teks
                    }}
                </p>
                <button
                    type="submit"
                    class="sehati-btn-primary rounded-xl px-4 text-xs"
                    :disabled="createFactForm.processing"
                >
                    Simpan Fakta
                </button>
            </form>

            <ul class="space-y-2 text-sm">
                <li
                    v-for="fact in facts"
                    :key="fact.id"
                    class="rounded-xl border border-border p-3"
                >
                    <form
                        v-if="editingFactId === fact.id"
                        class="space-y-2"
                        @submit.prevent="submitEditFact(fact.id)"
                    >
                        <div class="grid gap-2 sm:grid-cols-4">
                            <Input
                                v-model.number="editFactForm.urutan"
                                type="number"
                                min="1"
                                max="100"
                                required
                            />
                            <Input
                                v-model="editFactForm.teks"
                                class="sm:col-span-3"
                                required
                            />
                        </div>
                        <div class="flex gap-2">
                            <button
                                type="submit"
                                class="sehati-btn-primary rounded-xl px-3 text-xs"
                                :disabled="editFactForm.processing"
                            >
                                Simpan
                            </button>
                            <button
                                type="button"
                                class="min-h-[38px] rounded-xl border border-border px-3 text-xs font-semibold"
                                @click="editingFactId = null"
                            >
                                Batal
                            </button>
                        </div>
                    </form>
                    <div
                        v-else
                        class="flex flex-wrap items-center justify-between gap-2"
                    >
                        <div class="flex min-w-0 flex-1 items-start gap-2">
                            <span
                                class="font-mono text-xs text-muted-foreground"
                                >#{{ fact.urutan }}</span
                            >
                            <span>{{ fact.teks }}</span>
                        </div>
                        <CrudActionButtons
                            :confirming-delete="deleteFactTarget === fact.id"
                            :edit-label="`Edit fakta ${fact.urutan}`"
                            :delete-label="`Hapus fakta ${fact.urutan}`"
                            @edit="startEditFact(fact)"
                            @request-delete="deleteFactTarget = fact.id"
                            @confirm-delete="submitDeleteFact(fact.id)"
                            @cancel-delete="deleteFactTarget = null"
                        />
                    </div>
                </li>
                <li
                    v-if="facts.length === 0"
                    class="text-xs text-muted-foreground"
                >
                    Belum ada kartu fakta.
                </li>
            </ul>
        </section>
    </div>
</template>
