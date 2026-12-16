<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import EmptyState from '@/components/admin/EmptyState.vue';
import StatusBadge from '@/components/admin/StatusBadge.vue';

defineProps<{
    modules: {
        id: number;
        module_number: number;
        title: string;
        description: string | null;
        jumlah_kartu: number;
        jumlah_soal: number;
        placeholder: boolean;
    }[];
}>();
</script>

<template>
    <div class="space-y-4">
        <header class="space-y-1">
            <h1 class="text-xl font-bold text-foreground">
                Konten — Modul &amp; Kartu
            </h1>
            <p class="text-sm text-muted-foreground">
                Tinjauan hanya-baca. Pengeditan konten dijadwalkan pada Fase B.
            </p>
        </header>

        <nav class="flex flex-wrap gap-2 text-xs font-semibold">
            <Link
                href="/admin/konten/modul"
                class="rounded-lg border-2 border-cartoon-outline bg-primary px-3 py-2 text-primary-foreground"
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
                class="rounded-lg border border-border bg-card px-3 py-2"
                >TTS</Link
            >
        </nav>

        <EmptyState
            v-if="modules.length === 0"
            title="Belum ada modul"
            description="Jalankan seeder konten terlebih dahulu."
        />

        <div v-else class="grid gap-3 md:grid-cols-2">
            <article
                v-for="module in modules"
                :key="module.id"
                class="sehati-card space-y-2 p-5"
                :data-test="`module-${module.module_number}`"
            >
                <div class="flex items-start justify-between gap-2">
                    <h2 class="text-sm font-bold text-foreground">
                        Modul {{ module.module_number }} · {{ module.title }}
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
                </div>
                <Link
                    :href="`/admin/konten/modul/${module.id}`"
                    class="inline-flex min-h-[44px] items-center text-sm font-semibold text-primary underline underline-offset-4"
                >
                    Lihat isi modul
                </Link>
            </article>
        </div>
    </div>
</template>
