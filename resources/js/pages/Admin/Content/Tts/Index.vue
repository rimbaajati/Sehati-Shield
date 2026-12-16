<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import StatusBadge from '@/components/admin/StatusBadge.vue';

defineProps<{
    words: {
        id: number;
        number: number;
        direction: string;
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
</script>

<template>
    <div class="space-y-4">
        <header class="space-y-1">
            <h1 class="text-xl font-bold text-foreground">
                Konten — Teka-Teki Silang
            </h1>
            <p class="text-sm text-muted-foreground">
                Setiap huruf persilangan harus cocok pada kedua kata; susunan
                divalidasi otomatis oleh
                <span class="font-mono">CrosswordLayout</span>.
            </p>
        </header>

        <nav class="flex flex-wrap gap-2 text-xs font-semibold">
            <Link
                href="/admin/konten/modul"
                class="rounded-lg border border-border bg-card px-3 py-2"
                >Modul</Link
            >
            <Link
                href="/admin/konten/kuis"
                class="rounded-lg border border-border bg-card px-3 py-2"
                >Kuis</Link
            >
            <Link
                href="/admin/konten/instrumen"
                class="rounded-lg border border-border bg-card px-3 py-2"
                >Instrumen</Link
            >
            <Link
                href="/admin/konten/tts"
                class="rounded-lg border-2 border-cartoon-outline bg-primary px-3 py-2 text-primary-foreground"
                >TTS</Link
            >
        </nav>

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

        <div class="sehati-card overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-secondary/60">
                    <tr>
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
                            Status
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr
                        v-for="word in words"
                        :key="word.id"
                        class="border-t border-border"
                    >
                        <td class="px-3 py-2 font-mono text-xs">
                            {{ word.number }}
                        </td>
                        <td class="px-3 py-2 text-xs">{{ word.direction }}</td>
                        <td class="px-3 py-2 font-mono font-semibold">
                            {{ word.answer }}
                        </td>
                        <td class="px-3 py-2 text-xs">
                            {{
                                word.row !== null
                                    ? `baris ${word.row}, kolom ${word.col}`
                                    : 'belum'
                            }}
                        </td>
                        <td class="px-3 py-2 text-xs">{{ word.clue }}</td>
                        <td class="px-3 py-2">
                            <StatusBadge
                                :tone="word.placeholder ? 'warning' : 'done'"
                                :label="word.placeholder ? 'Tinjau' : 'Final'"
                            />
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <section class="sehati-card space-y-2 p-5">
            <h2 class="text-sm font-bold">Kartu Fakta Edukatif</h2>
            <ul class="space-y-1.5 text-sm">
                <li
                    v-for="fact in facts"
                    :key="fact.id"
                    class="flex items-start gap-2"
                >
                    <span class="font-mono text-xs text-muted-foreground">{{
                        fact.urutan
                    }}</span>
                    <span>{{ fact.teks }}</span>
                    <StatusBadge
                        class="ml-auto"
                        :tone="fact.placeholder ? 'warning' : 'done'"
                        :label="fact.placeholder ? 'Tinjau' : 'Final'"
                    />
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
