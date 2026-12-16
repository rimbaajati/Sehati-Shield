<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import StatusBadge from '@/components/admin/StatusBadge.vue';

defineProps<{
    modules: {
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
</script>

<template>
    <div class="space-y-4">
        <header class="space-y-1">
            <h1 class="text-xl font-bold text-foreground">Konten — Kuis</h1>
            <p class="text-sm text-muted-foreground">
                Admin dapat melihat kunci jawaban; peserta tidak pernah menerima
                <span class="font-mono">correct_index</span> maupun penjelasan
                sebelum menjawab.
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

        <section
            v-for="module in modules"
            :key="module.module_number"
            class="sehati-card space-y-3 p-5"
        >
            <div class="flex items-center justify-between gap-2">
                <h2 class="text-sm font-bold">
                    Modul {{ module.module_number }} · {{ module.title }}
                </h2>
                <StatusBadge
                    :tone="
                        module.questions.length >= 3 &&
                        module.questions.length <= 5
                            ? 'done'
                            : 'warning'
                    "
                    :label="`${module.questions.length} soal`"
                />
            </div>

            <p
                v-if="module.questions.length === 0"
                class="text-xs text-muted-foreground"
            >
                Belum ada soal.
            </p>

            <article
                v-for="question in module.questions"
                :key="question.id"
                class="space-y-1.5 rounded-xl border border-border p-3"
            >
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
            </article>
        </section>
    </div>
</template>
