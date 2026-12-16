<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import StatusBadge from '@/components/admin/StatusBadge.vue';

defineProps<{
    module: {
        id: number;
        module_number: number;
        title: string;
        description: string | null;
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
</script>

<template>
    <div class="space-y-4">
        <div>
            <Link
                href="/admin/konten/modul"
                class="text-xs font-semibold text-primary underline underline-offset-4"
            >
                ← Kembali ke daftar modul
            </Link>
            <h1 class="text-xl font-bold text-foreground">
                Modul {{ module.module_number }} · {{ module.title }}
            </h1>
            <p class="text-sm text-muted-foreground">
                {{ module.description }}
            </p>
        </div>

        <section class="space-y-3">
            <h2 class="text-sm font-bold text-foreground">Kartu Materi</h2>
            <article
                v-for="card in cards"
                :key="card.id"
                class="sehati-card space-y-2 p-5"
            >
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
                <ul class="list-inside list-disc text-xs text-muted-foreground">
                    <li v-for="(point, index) in card.key_points" :key="index">
                        {{ point }}
                    </li>
                </ul>
            </article>
        </section>

        <section class="space-y-3">
            <h2 class="text-sm font-bold text-foreground">Soal Kuis</h2>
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
                <div class="flex items-start justify-between gap-2">
                    <h3 class="text-sm font-bold">
                        Soal {{ question.question_number }}
                    </h3>
                    <StatusBadge
                        :tone="question.placeholder ? 'warning' : 'done'"
                        :label="question.placeholder ? 'Placeholder' : 'Siap'"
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
            </article>
        </section>
    </div>
</template>
