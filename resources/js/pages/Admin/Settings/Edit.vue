<script setup lang="ts">
import { router, useForm } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import AdminPageHeader from '@/components/admin/AdminPageHeader.vue';
import StatusBadge from '@/components/admin/StatusBadge.vue';
import { Input } from '@/components/ui/input';
import type { AdminPage } from '@/types/admin';

const props = defineProps<{
    settings: {
        modules_sequential: boolean;
        tts_hint_limit: number;
        tts_passing_percent: number;
        tts_module_duration_seconds: number;
        posttest_min_days: number;
        posttest_open_at: string;
    };
    instrumentVersion: string;
    logs: AdminPage<{
        id: number;
        waktu: string | null;
        aktor: string;
        aksi: string;
        subjek: string | null;
        konteks: Record<string, unknown> | null;
        ip: string | null;
    }>;
    logActions: string[];
    logFilters: { action: string | null; q: string | null };
}>();

type Tab = 'pengaturan' | 'log';

const tab = ref<Tab>('pengaturan');

const form = useForm({
    modules_sequential: props.settings.modules_sequential,
    tts_hint_limit: props.settings.tts_hint_limit,
    tts_passing_percent: props.settings.tts_passing_percent,
    tts_module_duration_seconds:
        props.settings.tts_module_duration_seconds ?? 180,
    posttest_min_days: props.settings.posttest_min_days ?? 0,
    posttest_open_at: props.settings.posttest_open_at ?? '',
});

const submit = () => {
    form.put('/admin/pengaturan', { preserveScroll: true });
};

// ---- Tab Log Aktivitas ----
const logSearch = ref(props.logFilters.q ?? '');
const logAction = ref(props.logFilters.action ?? '');
let timer: ReturnType<typeof setTimeout> | null = null;

const applyLogFilters = () => {
    router.get(
        '/admin/pengaturan',
        {
            log_q: logSearch.value || undefined,
            log_action: logAction.value || undefined,
        },
        {
            preserveState: true,
            preserveScroll: true,
            replace: true,
            onSuccess: () => {
                tab.value = 'log';
            },
        },
    );
};

watch(logSearch, () => {
    if (timer) clearTimeout(timer);
    timer = setTimeout(applyLogFilters, 300);
});

watch(logAction, applyLogFilters);

const formatContext = (context: Record<string, unknown> | null): string =>
    context ? JSON.stringify(context) : '-';
</script>

<template>
    <div class="space-y-4">
        <AdminPageHeader
            title="Pengaturan"
            icon="shield"
            description="Pengaturan pembelajaran dan jejak audit panel admin ada di satu tempat."
        />

        <div
            class="flex flex-wrap gap-2"
            role="tablist"
            aria-label="Tab pengaturan admin"
        >
            <button
                type="button"
                role="tab"
                :aria-selected="tab === 'pengaturan'"
                :class="[
                    'rounded-xl border-2 px-4 py-2 text-sm font-semibold transition',
                    tab === 'pengaturan'
                        ? 'border-cartoon-outline bg-primary text-primary-foreground'
                        : 'border-border bg-card text-foreground',
                ]"
                data-test="settings-tab-pengaturan"
                @click="tab = 'pengaturan'"
            >
                Pengaturan Pembelajaran
            </button>
            <button
                type="button"
                role="tab"
                :aria-selected="tab === 'log'"
                :class="[
                    'rounded-xl border-2 px-4 py-2 text-sm font-semibold transition',
                    tab === 'log'
                        ? 'border-cartoon-outline bg-primary text-primary-foreground'
                        : 'border-border bg-card text-foreground',
                ]"
                data-test="settings-tab-log"
                @click="tab = 'log'"
            >
                Log Aktivitas
            </button>
        </div>

        <div v-show="tab === 'pengaturan'" role="tabpanel">
            <form class="sehati-card space-y-4 p-5" @submit.prevent="submit">
                <label class="flex items-start gap-3">
                    <input
                        v-model="form.modules_sequential"
                        type="checkbox"
                        class="mt-1 size-5 rounded border-input"
                        data-test="setting-sequential"
                    />
                    <span class="space-y-0.5">
                        <span
                            class="block text-sm font-semibold text-foreground"
                        >
                            Modul dibuka berurutan
                        </span>
                        <span class="block text-xs text-muted-foreground">
                            Jika dimatikan, peserta dapat membuka modul mana pun
                            setelah pretest selesai (PRD bagian 6: keputusan ini
                            dapat dilonggarkan lewat pengaturan).
                        </span>
                    </span>
                </label>

                <label class="block space-y-1">
                    <span class="block text-sm font-semibold text-foreground"
                        >Batas hint TTS</span
                    >
                    <input
                        v-model.number="form.tts_hint_limit"
                        type="number"
                        min="0"
                        max="20"
                        class="min-h-11 w-32 rounded-md border border-input bg-card px-3 text-sm"
                        data-test="setting-hint-limit"
                    />
                    <span class="block text-xs text-muted-foreground">
                        Jumlah huruf yang boleh diungkap lewat tombol Hint
                        sebelum papan diulang.
                    </span>
                    <span
                        v-if="form.errors.tts_hint_limit"
                        class="block text-xs text-danger-text"
                    >
                        {{ form.errors.tts_hint_limit }}
                    </span>
                </label>

                <label class="block space-y-1">
                    <span class="block text-sm font-semibold text-foreground">
                        Ambang lulus kuis TTS (%)
                    </span>
                    <input
                        v-model.number="form.tts_passing_percent"
                        type="number"
                        min="1"
                        max="100"
                        class="min-h-11 w-32 rounded-md border border-input bg-card px-3 text-sm"
                        data-test="setting-passing-percent"
                    />
                    <span class="block text-xs text-muted-foreground">
                        Persentase kata benar yang membuat modul dinyatakan
                        selesai lewat kuis TTS. Bawaan 80%.
                    </span>
                    <span
                        v-if="form.errors.tts_passing_percent"
                        class="block text-xs text-danger-text"
                    >
                        {{ form.errors.tts_passing_percent }}
                    </span>
                </label>

                <label class="block space-y-1">
                    <span class="block text-sm font-semibold text-foreground">
                        Durasi kuis TTS per modul (detik)
                    </span>
                    <input
                        v-model.number="form.tts_module_duration_seconds"
                        type="number"
                        min="30"
                        max="3600"
                        class="min-h-11 w-32 rounded-md border border-input bg-card px-3 text-sm"
                        data-test="setting-tts-duration"
                    />
                    <span class="block text-xs text-muted-foreground">
                        Batas hitung mundur setiap kuis TTS modul dalam detik.
                        Bawaan 180 detik (3 menit); saat habis jawaban otomatis
                        dikirim dan diperiksa.
                    </span>
                    <span
                        v-if="form.errors.tts_module_duration_seconds"
                        class="block text-xs text-danger-text"
                    >
                        {{ form.errors.tts_module_duration_seconds }}
                    </span>
                </label>

                <div
                    class="space-y-3 rounded-xl border border-border bg-secondary/40 p-4"
                >
                    <p class="text-sm font-bold text-foreground">
                        Jadwal Pembukaan Posttest
                    </p>

                    <label class="block space-y-1">
                        <span
                            class="block text-sm font-semibold text-foreground"
                        >
                            Jeda hari setelah Pretest (hari)
                        </span>
                        <input
                            v-model.number="form.posttest_min_days"
                            type="number"
                            min="0"
                            max="30"
                            class="min-h-11 w-32 rounded-md border border-input bg-card px-3 text-sm"
                            data-test="setting-posttest-min-days"
                        />
                        <span class="block text-xs text-muted-foreground">
                            Isi <strong>0</strong> agar Posttest langsung
                            terbuka setelah 5 modul selesai, atau isi
                            <strong>6</strong> / <strong>7</strong> untuk jadwal
                            hari ke-7 setelah Pretest.
                        </span>
                        <span
                            v-if="form.errors.posttest_min_days"
                            class="block text-xs text-danger-text"
                        >
                            {{ form.errors.posttest_min_days }}
                        </span>
                    </label>

                    <label class="block space-y-1">
                        <span
                            class="block text-sm font-semibold text-foreground"
                        >
                            Tanggal &amp; jam buka serentak (opsional)
                        </span>
                        <div class="flex flex-wrap items-center gap-2">
                            <input
                                v-model="form.posttest_open_at"
                                type="datetime-local"
                                class="min-h-11 rounded-md border border-input bg-card px-3 text-sm"
                                data-test="setting-posttest-open-at"
                            />
                            <button
                                v-if="form.posttest_open_at"
                                type="button"
                                class="min-h-11 rounded-xl border border-border bg-card px-3 text-xs font-semibold text-foreground hover:bg-secondary"
                                @click="form.posttest_open_at = ''"
                            >
                                Kosongkan tanggal
                            </button>
                        </div>
                        <span class="block text-xs text-muted-foreground">
                            Bila diisi, semua peserta baru bisa membuka Posttest
                            mulai tanggal dan jam ini.
                        </span>
                        <span
                            v-if="form.errors.posttest_open_at"
                            class="block text-xs text-danger-text"
                        >
                            {{ form.errors.posttest_open_at }}
                        </span>
                    </label>
                </div>

                <div
                    class="rounded-xl border border-border bg-secondary/40 p-3 text-xs"
                >
                    <p class="font-semibold text-foreground">
                        Versi instrumen aktif
                    </p>
                    <p class="mt-1">
                        <StatusBadge tone="info" :label="instrumentVersion" />
                    </p>
                    <p class="mt-1 text-muted-foreground">
                        Mengubah butir instrumen wajib menaikkan versi ini agar
                        skor historis tidak tercampur. Dikelola lewat
                        konfigurasi dan seeder, bukan dari panel.
                    </p>
                </div>

                <button
                    type="submit"
                    class="sehati-btn-primary rounded-xl px-5 text-sm"
                    :disabled="form.processing"
                >
                    Simpan Pengaturan
                </button>
            </form>
        </div>

        <div v-show="tab === 'log'" role="tabpanel" class="space-y-3">
            <div class="sehati-card space-y-1 p-4">
                <p class="text-sm font-semibold text-foreground">
                    Log Aktivitas
                </p>
                <p class="text-xs text-muted-foreground">
                    Jejak audit hanya-baca. Entri tidak dapat diubah atau
                    dihapus dari panel admin.
                </p>
            </div>

            <form
                class="sehati-card flex flex-wrap items-end gap-3 p-4"
                @submit.prevent
            >
                <label
                    class="flex min-w-[200px] flex-1 flex-col gap-1 text-xs font-semibold"
                >
                    Cari aktor
                    <Input
                        v-model="logSearch"
                        type="search"
                        data-test="log-search"
                    />
                </label>
                <label class="flex flex-col gap-1 text-xs font-semibold">
                    Aksi
                    <select
                        v-model="logAction"
                        class="min-h-11 rounded-md border border-input bg-card px-3 text-sm"
                        data-test="log-action"
                    >
                        <option value="">Semua aksi</option>
                        <option v-for="a in logActions" :key="a" :value="a">
                            {{ a }}
                        </option>
                    </select>
                </label>
            </form>

            <div class="sehati-card overflow-hidden">
                <div
                    v-if="logs.data.length === 0"
                    class="px-4 py-8 text-center text-sm text-muted-foreground"
                    data-test="log-empty"
                >
                    Belum ada aktivitas tercatat.
                </div>

                <div v-else class="overflow-x-auto">
                    <table class="hidden w-full text-left text-sm md:table">
                        <thead class="bg-secondary/60">
                            <tr>
                                <th
                                    scope="col"
                                    class="px-3.5 py-2.5 text-xs font-bold uppercase"
                                >
                                    Waktu
                                </th>
                                <th
                                    scope="col"
                                    class="px-3.5 py-2.5 text-xs font-bold uppercase"
                                >
                                    Aktor
                                </th>
                                <th
                                    scope="col"
                                    class="px-3.5 py-2.5 text-xs font-bold uppercase"
                                >
                                    Aksi
                                </th>
                                <th
                                    scope="col"
                                    class="px-3.5 py-2.5 text-xs font-bold uppercase"
                                >
                                    Subjek
                                </th>
                                <th
                                    scope="col"
                                    class="px-3.5 py-2.5 text-xs font-bold uppercase"
                                >
                                    Konteks
                                </th>
                                <th
                                    scope="col"
                                    class="px-3.5 py-2.5 text-xs font-bold uppercase"
                                >
                                    IP
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="row in logs.data"
                                :key="row.id"
                                class="border-t border-border align-top"
                                :data-test="`log-row-${row.id}`"
                            >
                                <td
                                    class="px-3.5 py-2.5 text-xs whitespace-nowrap"
                                >
                                    {{ row.waktu ?? '-' }}
                                </td>
                                <td class="px-3.5 py-2.5 font-semibold">
                                    {{ row.aktor }}
                                </td>
                                <td class="px-3.5 py-2.5 font-mono text-xs">
                                    {{ row.aksi }}
                                </td>
                                <td class="px-3.5 py-2.5 text-xs">
                                    {{ row.subjek ?? '-' }}
                                </td>
                                <td
                                    class="px-3.5 py-2.5 font-mono text-[11px] break-all text-muted-foreground"
                                >
                                    {{ formatContext(row.konteks) }}
                                </td>
                                <td class="px-3.5 py-2.5 text-xs">
                                    {{ row.ip ?? '-' }}
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="divide-y divide-border md:hidden">
                        <div
                            v-for="row in logs.data"
                            :key="row.id"
                            class="space-y-1 px-4 py-3"
                        >
                            <div class="flex justify-between gap-2">
                                <span class="font-mono text-xs font-semibold">{{
                                    row.aksi
                                }}</span>
                                <span class="text-xs text-muted-foreground">{{
                                    row.waktu
                                }}</span>
                            </div>
                            <p class="text-xs text-muted-foreground">
                                {{ row.aktor }} · {{ row.subjek ?? '-' }}
                            </p>
                        </div>
                    </div>
                </div>

                <div
                    class="border-t border-border bg-secondary/40 px-3.5 py-3 text-xs"
                >
                    <div
                        class="flex flex-wrap items-center justify-between gap-2"
                    >
                        <p class="text-muted-foreground">
                            Total {{ logs.total }} entri
                        </p>
                        <nav
                            class="flex flex-wrap items-center gap-1"
                            aria-label="Navigasi log"
                        >
                            <template
                                v-for="(link, index) in logs.links"
                                :key="index"
                            >
                                <a
                                    v-if="link.url"
                                    :href="link.url"
                                    :class="[
                                        'inline-flex min-h-[36px] min-w-[36px] items-center justify-center rounded-lg border px-2 font-semibold',
                                        link.active
                                            ? 'border-cartoon-outline bg-primary text-primary-foreground'
                                            : 'border-border bg-card text-foreground hover:bg-secondary',
                                    ]"
                                    v-html="link.label"
                                />
                                <span
                                    v-else
                                    class="inline-flex min-h-[36px] min-w-[36px] items-center justify-center rounded-lg border border-border bg-muted px-2 text-muted-foreground"
                                    v-html="link.label"
                                />
                            </template>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
