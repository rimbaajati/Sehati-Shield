<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import AdminPageHeader from '@/components/admin/AdminPageHeader.vue';
import CrudActionButtons from '@/components/admin/CrudActionButtons.vue';
import StatCard from '@/components/admin/StatCard.vue';
import StatusBadge from '@/components/admin/StatusBadge.vue';
import { Input } from '@/components/ui/input';

type MiniGameType = 'myth_fact' | 'memory_match' | 'healthy_shield';
type GameTab = 'pengaturan' | 'tts' | MiniGameType;

type MiniGameItemRow = {
    id: number;
    game_type: MiniGameType;
    sort_order: number;
    prompt: string;
    answer_bool: boolean | null;
    secondary_text: string;
    category: string | null;
    is_active: boolean;
};

type MiniStatsRow = {
    completedUsers: number;
    totalPlays: number;
};

const props = defineProps<{
    overview: {
        ttsModuleCompletions: number;
        ttsFullCompletions: number;
        ttsWordsTotal: number;
        ttsFactsTotal: number;
        miniStats: Record<MiniGameType, MiniStatsRow>;
    };
    ttsModules: {
        moduleNumber: number;
        wordCount: number;
        valid: boolean;
    }[];
    settings: {
        tts_module_duration_seconds: number;
        tts_full_duration_seconds: number;
        tts_hint_limit: number;
        tts_passing_percent: number;
        game_crossword_full_enabled: boolean;
        game_myth_fact_enabled: boolean;
        game_memory_match_enabled: boolean;
        game_healthy_shield_enabled: boolean;
    };
    items: Record<MiniGameType, MiniGameItemRow[]>;
}>();

const activeTab = ref<GameTab>('pengaturan');

const tabs: { key: GameTab; label: string }[] = [
    { key: 'pengaturan', label: 'Aturan & Status' },
    { key: 'tts', label: 'Teka-Teki Silang' },
    { key: 'myth_fact', label: 'Mitos vs Fakta' },
    { key: 'memory_match', label: 'Cocokkan Kartu' },
    { key: 'healthy_shield', label: 'Perisai Sehat' },
];

// --- Pengaturan Aturan & Status Game ---
const settingsForm = useForm({
    tts_module_duration_seconds: props.settings.tts_module_duration_seconds,
    tts_full_duration_seconds: props.settings.tts_full_duration_seconds,
    tts_hint_limit: props.settings.tts_hint_limit,
    tts_passing_percent: props.settings.tts_passing_percent,
    game_crossword_full_enabled: props.settings.game_crossword_full_enabled,
    game_myth_fact_enabled: props.settings.game_myth_fact_enabled,
    game_memory_match_enabled: props.settings.game_memory_match_enabled,
    game_healthy_shield_enabled: props.settings.game_healthy_shield_enabled,
});

const submitSettings = () => {
    settingsForm.put('/admin/game/pengaturan', { preserveScroll: true });
};

// --- Metadata Bersama untuk 3 Mini-Game CRUD ---
const miniGameMeta: Record<
    MiniGameType,
    {
        title: string;
        description: string;
        promptLabel: string;
        secondaryLabel: string;
        categoryLabel: string | null;
        boolLabel: string | null;
        trueLabel: string;
        falseLabel: string;
    }
> = {
    myth_fact: {
        title: 'Bank Pernyataan: Mitos vs Fakta',
        description:
            'Kelola kartu pernyataan benar (Fakta) dan salah (Mitos) beserta penjelasannya.',
        promptLabel: 'Pernyataan',
        secondaryLabel: 'Penjelasan Jawaban',
        categoryLabel: 'Kategori',
        boolLabel: 'Kunci Jawaban',
        trueLabel: 'Fakta',
        falseLabel: 'Mitos',
    },
    memory_match: {
        title: 'Bank Pasangan: Cocokkan Kartu',
        description:
            'Kelola pasangan istilah kesehatan dan maknanya untuk permainan daya ingat.',
        promptLabel: 'Istilah',
        secondaryLabel: 'Arti / Penjelasan Singkat',
        categoryLabel: 'Kode Pasangan (opsional)',
        boolLabel: null,
        trueLabel: '',
        falseLabel: '',
    },
    healthy_shield: {
        title: 'Bank Kartu: Perisai Sehat',
        description:
            'Kelola kebiasaan harian yang termasuk Perisai Sehat atau Faktor Risiko.',
        promptLabel: 'Kebiasaan Harian',
        secondaryLabel: 'Penjelasan Jawaban',
        categoryLabel: null,
        boolLabel: 'Kategori Jawaban',
        trueLabel: 'Perisai Sehat',
        falseLabel: 'Faktor Risiko',
    },
};

const activeMiniGame = computed<MiniGameType | null>(() =>
    activeTab.value === 'myth_fact' ||
    activeTab.value === 'memory_match' ||
    activeTab.value === 'healthy_shield'
        ? activeTab.value
        : null,
);

const activeMeta = computed(() =>
    activeMiniGame.value ? miniGameMeta[activeMiniGame.value] : null,
);

const activeItems = computed<MiniGameItemRow[]>(() =>
    activeMiniGame.value ? props.items[activeMiniGame.value] : [],
);

const activeCountOf = (type: MiniGameType): number =>
    props.items[type].filter((item) => item.is_active).length;

// --- Form Tambah / Edit / Hapus Mini-Game Item ---
const showCreateForm = ref(false);
const editingItemId = ref<number | null>(null);
const deleteTargetId = ref<number | null>(null);

const createForm = useForm({
    game_type: 'myth_fact' as MiniGameType,
    sort_order: 1,
    prompt: '',
    answer_bool: true as boolean | null,
    secondary_text: '',
    category: '',
    is_active: true,
});

const editForm = useForm({
    game_type: 'myth_fact' as MiniGameType,
    sort_order: 1,
    prompt: '',
    answer_bool: true as boolean | null,
    secondary_text: '',
    category: '',
    is_active: true,
});

const deleteForm = useForm({});

const selectTab = (tabKey: GameTab) => {
    activeTab.value = tabKey;
    showCreateForm.value = false;
    editingItemId.value = null;
    deleteTargetId.value = null;
};

const openCreateForm = () => {
    if (!activeMiniGame.value) return;
    if (showCreateForm.value) {
        showCreateForm.value = false;
        return;
    }

    const type = activeMiniGame.value;
    const maxSort = props.items[type].reduce(
        (max, row) => Math.max(max, row.sort_order),
        0,
    );

    editingItemId.value = null;
    deleteTargetId.value = null;
    createForm.game_type = type;
    createForm.sort_order = maxSort + 1;
    createForm.prompt = '';
    createForm.answer_bool = type === 'memory_match' ? null : true;
    createForm.secondary_text = '';
    createForm.category = '';
    createForm.is_active = true;
    createForm.clearErrors();
    showCreateForm.value = true;
};

const submitCreate = () => {
    createForm.post('/admin/game/item', {
        preserveScroll: true,
        onSuccess: () => {
            showCreateForm.value = false;
            createForm.reset();
        },
    });
};

const startEdit = (item: MiniGameItemRow) => {
    showCreateForm.value = false;
    deleteTargetId.value = null;
    editingItemId.value = item.id;
    editForm.game_type = item.game_type;
    editForm.sort_order = item.sort_order;
    editForm.prompt = item.prompt;
    editForm.answer_bool =
        item.game_type === 'memory_match' ? null : Boolean(item.answer_bool);
    editForm.secondary_text = item.secondary_text;
    editForm.category = item.category ?? '';
    editForm.is_active = item.is_active;
    editForm.clearErrors();
};

const submitEdit = (id: number) => {
    editForm.patch(`/admin/game/item/${id}`, {
        preserveScroll: true,
        onSuccess: () => {
            editingItemId.value = null;
        },
    });
};

const submitDelete = (id: number) => {
    deleteForm.delete(`/admin/game/item/${id}`, {
        preserveScroll: true,
        onFinish: () => {
            deleteTargetId.value = null;
        },
    });
};
</script>

<template>
    <div class="space-y-5">
        <AdminPageHeader
            title="Kelola Game"
            description="Atur waktu bermain, ambang lulus, status aktif arena game, serta kelola bank soal setiap mini-game edukasi."
            icon="gamepad"
        >
            <template #actions>
                <Link
                    href="/admin/konten/tts"
                    class="inline-flex min-h-[44px] items-center rounded-xl border-2 border-cartoon-outline bg-card px-4 py-2 text-xs font-extrabold text-foreground shadow-[0_3px_0_var(--color-cartoon-outline)] transition hover:bg-secondary"
                    data-test="admin-game-open-tts-editor"
                >
                    Editor Kata &amp; Fakta TTS
                </Link>
            </template>
        </AdminPageHeader>

        <!-- Ringkasan Statistik Agregat Game -->
        <section
            aria-label="Ringkasan statistik game"
            class="grid grid-cols-2 gap-3 lg:grid-cols-4"
        >
            <StatCard
                label="Teka-Teki Silang"
                :value="`${overview.ttsWordsTotal} Kata`"
                :hint="`${overview.ttsFactsTotal} fakta · ${overview.ttsModuleCompletions} modul tamat`"
                icon="puzzle"
            />
            <StatCard
                label="Mitos vs Fakta"
                :value="`${activeCountOf('myth_fact')}/${items.myth_fact.length}`"
                :hint="`${overview.miniStats.myth_fact?.totalPlays ?? 0}× dimainkan · ${overview.miniStats.myth_fact?.completedUsers ?? 0} peserta`"
                icon="sparkles"
            />
            <StatCard
                label="Cocokkan Kartu"
                :value="`${activeCountOf('memory_match')}/${items.memory_match.length}`"
                :hint="`${overview.miniStats.memory_match?.totalPlays ?? 0}× dimainkan · ${overview.miniStats.memory_match?.completedUsers ?? 0} peserta`"
                icon="compass"
            />
            <StatCard
                label="Perisai Sehat"
                :value="`${activeCountOf('healthy_shield')}/${items.healthy_shield.length}`"
                :hint="`${overview.miniStats.healthy_shield?.totalPlays ?? 0}× dimainkan · ${overview.miniStats.healthy_shield?.completedUsers ?? 0} peserta`"
                icon="shield"
            />
        </section>

        <!-- Sub-Tab Manajemen Game -->
        <div
            role="tablist"
            aria-label="Kategori pengelolaan game"
            class="flex flex-wrap gap-2"
        >
            <button
                v-for="t in tabs"
                :key="t.key"
                type="button"
                role="tab"
                :aria-selected="activeTab === t.key"
                :class="[
                    'min-h-[42px] rounded-xl border-2 px-4 py-2 text-xs font-extrabold transition sm:text-sm',
                    activeTab === t.key
                        ? 'border-cartoon-outline bg-primary text-primary-foreground shadow-[0_3px_0_var(--color-cartoon-outline)]'
                        : 'border-border bg-card text-foreground hover:bg-secondary',
                ]"
                :data-test="`admin-game-tab-${t.key}`"
                @click="selectTab(t.key)"
            >
                {{ t.label }}
            </button>
        </div>

        <!-- TAB 1: ATURAN & STATUS GAME -->
        <section
            v-if="activeTab === 'pengaturan'"
            role="tabpanel"
            class="sehati-card space-y-5 p-5"
            data-test="admin-game-panel-pengaturan"
        >
            <form class="space-y-5" @submit.prevent="submitSettings">
                <div class="space-y-1">
                    <h2 class="text-base font-bold text-foreground">
                        Aturan Waktu &amp; Kelulusan TTS
                    </h2>
                    <p class="text-xs text-muted-foreground">
                        Berlaku langsung untuk kuis TTS di setiap modul belajar
                        dan tantangan Crossword 20 Soal.
                    </p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <label class="block space-y-1">
                        <span class="block text-sm font-semibold">
                            Durasi kuis TTS per modul (detik)
                        </span>
                        <Input
                            v-model.number="
                                settingsForm.tts_module_duration_seconds
                            "
                            type="number"
                            min="30"
                            max="3600"
                            class="w-40"
                            data-test="game-setting-module-duration"
                        />
                        <span class="block text-xs text-muted-foreground">
                            Bawaan 180 detik (3 menit). Otomatis kirim saat
                            00:00.
                        </span>
                        <span
                            v-if="
                                settingsForm.errors.tts_module_duration_seconds
                            "
                            class="block text-xs text-destructive"
                        >
                            {{
                                settingsForm.errors.tts_module_duration_seconds
                            }}
                        </span>
                    </label>

                    <label class="block space-y-1">
                        <span class="block text-sm font-semibold">
                            Durasi Crossword 20 Soal (detik)
                        </span>
                        <Input
                            v-model.number="
                                settingsForm.tts_full_duration_seconds
                            "
                            type="number"
                            min="60"
                            max="3600"
                            class="w-40"
                            data-test="game-setting-full-duration"
                        />
                        <span class="block text-xs text-muted-foreground">
                            Bawaan 600 detik (10 menit) di Pusat Game.
                        </span>
                        <span
                            v-if="settingsForm.errors.tts_full_duration_seconds"
                            class="block text-xs text-destructive"
                        >
                            {{ settingsForm.errors.tts_full_duration_seconds }}
                        </span>
                    </label>

                    <label class="block space-y-1">
                        <span class="block text-sm font-semibold">
                            Batas Hint TTS per percobaan
                        </span>
                        <Input
                            v-model.number="settingsForm.tts_hint_limit"
                            type="number"
                            min="0"
                            max="20"
                            class="w-40"
                            data-test="game-setting-hint-limit"
                        />
                        <span
                            v-if="settingsForm.errors.tts_hint_limit"
                            class="block text-xs text-destructive"
                        >
                            {{ settingsForm.errors.tts_hint_limit }}
                        </span>
                    </label>

                    <label class="block space-y-1">
                        <span class="block text-sm font-semibold">
                            Ambang lulus kuis TTS (%)
                        </span>
                        <Input
                            v-model.number="settingsForm.tts_passing_percent"
                            type="number"
                            min="1"
                            max="100"
                            class="w-40"
                            data-test="game-setting-passing-percent"
                        />
                        <span
                            v-if="settingsForm.errors.tts_passing_percent"
                            class="block text-xs text-destructive"
                        >
                            {{ settingsForm.errors.tts_passing_percent }}
                        </span>
                    </label>
                </div>

                <div class="space-y-3 border-t border-border pt-4">
                    <div>
                        <h3 class="text-sm font-bold text-foreground">
                            Aktifkan Arena di Pusat Game Peserta
                        </h3>
                        <p class="text-xs text-muted-foreground">
                            Jika dinonaktifkan, peserta tidak dapat membuka
                            arena tersebut dari menu Game.
                        </p>
                    </div>

                    <div class="grid gap-3 sm:grid-cols-2">
                        <label
                            class="flex items-start gap-3 rounded-xl border border-border bg-bg-soft p-3"
                        >
                            <input
                                v-model="
                                    settingsForm.game_crossword_full_enabled
                                "
                                type="checkbox"
                                class="mt-0.5 size-5 rounded border-input"
                                data-test="game-toggle-crossword_full"
                            />
                            <span class="text-sm font-semibold">
                                Crossword Puzzle (20 Soal)
                            </span>
                        </label>

                        <label
                            class="flex items-start gap-3 rounded-xl border border-border bg-bg-soft p-3"
                        >
                            <input
                                v-model="settingsForm.game_myth_fact_enabled"
                                type="checkbox"
                                class="mt-0.5 size-5 rounded border-input"
                                data-test="game-toggle-myth_fact"
                            />
                            <span class="text-sm font-semibold">
                                Mitos vs Fakta
                            </span>
                        </label>

                        <label
                            class="flex items-start gap-3 rounded-xl border border-border bg-bg-soft p-3"
                        >
                            <input
                                v-model="settingsForm.game_memory_match_enabled"
                                type="checkbox"
                                class="mt-0.5 size-5 rounded border-input"
                                data-test="game-toggle-memory_match"
                            />
                            <span class="text-sm font-semibold">
                                Cocokkan Kartu
                            </span>
                        </label>

                        <label
                            class="flex items-start gap-3 rounded-xl border border-border bg-bg-soft p-3"
                        >
                            <input
                                v-model="
                                    settingsForm.game_healthy_shield_enabled
                                "
                                type="checkbox"
                                class="mt-0.5 size-5 rounded border-input"
                                data-test="game-toggle-healthy_shield"
                            />
                            <span class="text-sm font-semibold">
                                Perisai Sehat
                            </span>
                        </label>
                    </div>
                </div>

                <div class="pt-1">
                    <button
                        type="submit"
                        class="sehati-btn-primary px-6 text-sm"
                        :disabled="settingsForm.processing"
                        data-test="game-settings-save"
                    >
                        {{
                            settingsForm.processing
                                ? 'Menyimpan...'
                                : 'Simpan Pengaturan Game'
                        }}
                    </button>
                </div>
            </form>
        </section>

        <!-- TAB 2: RINGKASAN TEKA-TEKI SILANG (TTS) -->
        <section
            v-else-if="activeTab === 'tts'"
            role="tabpanel"
            class="sehati-card space-y-4 p-5"
            data-test="admin-game-panel-tts"
        >
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="space-y-1">
                    <h2 class="text-base font-bold text-foreground">
                        Kesiapan Papan TTS per Modul
                    </h2>
                    <p class="text-xs text-muted-foreground">
                        Tantangan Crossword 20 Soal otomatis menggabungkan kata
                        dari Modul 1–6 (sudah selesai:
                        {{ overview.ttsFullCompletions }} peserta).
                    </p>
                </div>
                <Link
                    href="/admin/konten/tts"
                    class="sehati-btn-primary inline-flex items-center px-4 text-xs font-extrabold"
                >
                    Kelola Kata, Koordinat &amp; Fakta TTS
                </Link>
            </div>

            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                <div
                    v-for="mod in ttsModules"
                    :key="mod.moduleNumber"
                    class="flex items-center justify-between rounded-xl border border-border bg-bg-soft p-3.5"
                >
                    <div>
                        <p class="text-sm font-bold text-foreground">
                            TTS Modul {{ mod.moduleNumber }}
                        </p>
                        <p class="text-xs text-muted-foreground">
                            {{ mod.wordCount }} kata terdaftar
                        </p>
                    </div>
                    <StatusBadge
                        :tone="mod.valid ? 'done' : 'warning'"
                        :label="mod.valid ? 'Layout valid' : 'Perlu cek'"
                    />
                </div>
            </div>
        </section>

        <!-- TAB 3–5: CRUD ITEM MINI-GAME -->
        <section
            v-else-if="activeMeta && activeMiniGame"
            role="tabpanel"
            class="sehati-card space-y-4 p-5"
            :data-test="`admin-game-panel-${activeMiniGame}`"
        >
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="space-y-0.5">
                    <h2 class="text-base font-bold text-foreground">
                        {{ activeMeta.title }}
                    </h2>
                    <p class="text-xs text-muted-foreground">
                        {{ activeMeta.description }}
                    </p>
                </div>
                <button
                    type="button"
                    class="sehati-btn-primary px-4 text-xs font-extrabold"
                    data-test="admin-game-add-item"
                    @click="openCreateForm"
                >
                    {{ showCreateForm ? 'Tutup Form' : '+ Tambah Item' }}
                </button>
            </div>

            <!-- Form Tambah Item Baru -->
            <form
                v-if="showCreateForm"
                class="space-y-3 rounded-xl border border-border bg-secondary/30 p-4"
                data-test="admin-game-create-form"
                @submit.prevent="submitCreate"
            >
                <div class="grid gap-3 sm:grid-cols-4">
                    <label class="grid gap-1 text-xs font-semibold">
                        Urutan
                        <Input
                            v-model.number="createForm.sort_order"
                            type="number"
                            min="1"
                            max="500"
                            required
                        />
                    </label>
                    <label
                        v-if="activeMeta.boolLabel"
                        class="grid gap-1 text-xs font-semibold sm:col-span-2"
                    >
                        {{ activeMeta.boolLabel }}
                        <select
                            v-model="createForm.answer_bool"
                            class="min-h-11 rounded-md border border-input bg-card px-3 text-sm"
                        >
                            <option :value="true">
                                {{ activeMeta.trueLabel }}
                            </option>
                            <option :value="false">
                                {{ activeMeta.falseLabel }}
                            </option>
                        </select>
                    </label>
                    <label
                        v-if="activeMeta.categoryLabel"
                        class="grid gap-1 text-xs font-semibold"
                    >
                        {{ activeMeta.categoryLabel }}
                        <Input v-model="createForm.category" />
                    </label>
                </div>

                <label class="grid gap-1 text-xs font-semibold">
                    {{ activeMeta.promptLabel }}
                    <Input
                        v-model="createForm.prompt"
                        required
                        data-test="create-item-prompt"
                    />
                </label>

                <label class="grid gap-1 text-xs font-semibold">
                    {{ activeMeta.secondaryLabel }}
                    <textarea
                        v-model="createForm.secondary_text"
                        rows="2"
                        required
                        class="w-full rounded-md border border-input bg-card px-3 py-2 text-sm"
                        data-test="create-item-secondary"
                    />
                </label>

                <label class="flex items-center gap-2 text-xs font-semibold">
                    <input
                        v-model="createForm.is_active"
                        type="checkbox"
                        class="size-4 rounded border-input"
                    />
                    Tampilkan ke peserta
                </label>

                <p
                    v-if="
                        createForm.errors.prompt ||
                        createForm.errors.secondary_text ||
                        createForm.errors.answer_bool
                    "
                    class="text-xs text-destructive"
                >
                    {{
                        createForm.errors.prompt ||
                        createForm.errors.secondary_text ||
                        createForm.errors.answer_bool
                    }}
                </p>

                <button
                    type="submit"
                    class="sehati-btn-primary px-5 text-xs font-extrabold"
                    :disabled="createForm.processing"
                    data-test="create-item-submit"
                >
                    Simpan Item
                </button>
            </form>

            <!-- Daftar Item -->
            <ul class="space-y-2.5 text-sm">
                <li
                    v-for="item in activeItems"
                    :key="item.id"
                    class="rounded-xl border border-border p-3.5"
                    :data-test="`admin-game-item-${item.id}`"
                >
                    <form
                        v-if="editingItemId === item.id"
                        class="space-y-3"
                        @submit.prevent="submitEdit(item.id)"
                    >
                        <div class="grid gap-3 sm:grid-cols-4">
                            <label class="grid gap-1 text-xs font-semibold">
                                Urutan
                                <Input
                                    v-model.number="editForm.sort_order"
                                    type="number"
                                    min="1"
                                    max="500"
                                    required
                                />
                            </label>
                            <label
                                v-if="activeMeta.boolLabel"
                                class="grid gap-1 text-xs font-semibold sm:col-span-2"
                            >
                                {{ activeMeta.boolLabel }}
                                <select
                                    v-model="editForm.answer_bool"
                                    class="min-h-11 rounded-md border border-input bg-card px-3 text-sm"
                                >
                                    <option :value="true">
                                        {{ activeMeta.trueLabel }}
                                    </option>
                                    <option :value="false">
                                        {{ activeMeta.falseLabel }}
                                    </option>
                                </select>
                            </label>
                            <label
                                v-if="activeMeta.categoryLabel"
                                class="grid gap-1 text-xs font-semibold"
                            >
                                {{ activeMeta.categoryLabel }}
                                <Input v-model="editForm.category" />
                            </label>
                        </div>

                        <label class="grid gap-1 text-xs font-semibold">
                            {{ activeMeta.promptLabel }}
                            <Input v-model="editForm.prompt" required />
                        </label>

                        <label class="grid gap-1 text-xs font-semibold">
                            {{ activeMeta.secondaryLabel }}
                            <textarea
                                v-model="editForm.secondary_text"
                                rows="2"
                                required
                                class="w-full rounded-md border border-input bg-card px-3 py-2 text-sm"
                            />
                        </label>

                        <label
                            class="flex items-center gap-2 text-xs font-semibold"
                        >
                            <input
                                v-model="editForm.is_active"
                                type="checkbox"
                                class="size-4 rounded border-input"
                            />
                            Aktif (tampil ke peserta)
                        </label>

                        <div class="flex gap-2">
                            <button
                                type="submit"
                                class="sehati-btn-primary px-4 text-xs font-extrabold"
                                :disabled="editForm.processing"
                                :data-test="`edit-item-save-${item.id}`"
                            >
                                Simpan
                            </button>
                            <button
                                type="button"
                                class="min-h-[40px] rounded-xl border border-border px-4 text-xs font-semibold"
                                @click="editingItemId = null"
                            >
                                Batal
                            </button>
                        </div>
                    </form>

                    <div
                        v-else
                        class="flex flex-wrap items-start justify-between gap-3"
                    >
                        <div class="min-w-0 flex-1 space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span
                                    class="font-mono text-xs text-muted-foreground"
                                >
                                    #{{ item.sort_order }}
                                </span>
                                <StatusBadge
                                    v-if="activeMeta.boolLabel"
                                    :tone="item.answer_bool ? 'done' : 'active'"
                                    :label="
                                        item.answer_bool
                                            ? activeMeta.trueLabel
                                            : activeMeta.falseLabel
                                    "
                                />
                                <span
                                    v-if="item.category"
                                    class="rounded-full bg-secondary px-2 py-0.5 text-[11px] font-semibold text-foreground"
                                >
                                    {{ item.category }}
                                </span>
                                <StatusBadge
                                    v-if="!item.is_active"
                                    tone="locked"
                                    label="Nonaktif"
                                />
                            </div>
                            <p class="font-semibold text-foreground">
                                {{ item.prompt }}
                            </p>
                            <p class="text-xs text-text-secondary">
                                {{ item.secondary_text }}
                            </p>
                        </div>

                        <CrudActionButtons
                            :confirming-delete="deleteTargetId === item.id"
                            :edit-label="`Edit item ${item.sort_order}`"
                            :delete-label="`Hapus item ${item.sort_order}`"
                            @edit="startEdit(item)"
                            @request-delete="deleteTargetId = item.id"
                            @confirm-delete="submitDelete(item.id)"
                            @cancel-delete="deleteTargetId = null"
                        />
                    </div>
                </li>
                <li
                    v-if="activeItems.length === 0"
                    class="text-xs text-muted-foreground"
                >
                    Belum ada item untuk mini-game ini.
                </li>
            </ul>
        </section>
    </div>
</template>
