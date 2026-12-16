<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import StatusBadge from '@/components/admin/StatusBadge.vue';

defineProps<{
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
    threshold: number;
}>();
</script>

<template>
    <div class="space-y-4">
        <header class="space-y-1">
            <h1 class="text-xl font-bold text-foreground">
                Konten — Instrumen Self-Efficacy
            </h1>
            <p class="text-sm text-muted-foreground">
                Butir dipakai bersama oleh pretest dan posttest agar skor dapat
                dibandingkan.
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
                class="rounded-lg border-2 border-cartoon-outline bg-primary px-3 py-2 text-primary-foreground"
                >Kuis</Link
            >
            <Link
                href="/admin/konten/instrumen"
                class="rounded-lg border border-border bg-card px-3 py-2"
                >Instrumen</Link
            >
            <Link
                href="/admin/konten/tts"
                class="rounded-lg border border-border bg-card px-3 py-2"
                >TTS</Link
            >
        </nav>

        <section class="sehati-card space-y-2 p-5">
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
            <p class="text-xs text-muted-foreground">
                Mengubah butir wajib menaikkan versi instrumen agar skor
                historis tidak tercampur.
            </p>
        </section>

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
                    </tr>
                </thead>
                <tbody>
                    <tr
                        v-for="item in items"
                        :key="item.id"
                        class="border-t border-border"
                    >
                        <td class="px-4 py-2 font-mono text-xs">
                            {{ item.item_number }}
                        </td>
                        <td class="px-4 py-2">{{ item.statement }}</td>
                        <td class="px-4 py-2 text-xs">
                            {{
                                item.is_reverse
                                    ? 'Reverse (skor dibalik)'
                                    : 'Favorable'
                            }}
                        </td>
                        <td class="px-4 py-2">
                            <StatusBadge
                                :tone="item.placeholder ? 'warning' : 'done'"
                                :label="
                                    item.placeholder ? 'Placeholder' : 'Final'
                                "
                            />
                        </td>
                    </tr>
                    <tr v-if="items.length === 0">
                        <td
                            colspan="4"
                            class="px-4 py-6 text-center text-sm text-muted-foreground"
                        >
                            Belum ada butir instrumen. Jalankan seeder konten.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <p class="text-xs text-muted-foreground">
            <Link
                href="/admin/rekap"
                class="font-semibold text-primary underline underline-offset-4"
            >
                Lihat distribusi skor di halaman Rekap
            </Link>
        </p>
    </div>
</template>
