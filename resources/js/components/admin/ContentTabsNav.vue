<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

defineProps<{
    active: 'modul' | 'kuis' | 'instrumen' | 'tts';
}>();

const tabs: {
    key: 'modul' | 'kuis' | 'instrumen' | 'tts';
    label: string;
    href: string;
}[] = [
    { key: 'modul', label: 'Modul & Kartu', href: '/admin/konten/modul' },
    { key: 'kuis', label: 'Soal Kuis', href: '/admin/konten/kuis' },
    { key: 'instrumen', label: 'Kuesioner', href: '/admin/konten/instrumen' },
    { key: 'tts', label: 'Teka-Teki Silang', href: '/admin/konten/tts' },
];
</script>

<template>
    <nav
        aria-label="Sub-navigasi konten admin"
        class="flex flex-wrap gap-2 text-xs font-semibold"
    >
        <Link
            v-for="tab in tabs"
            :key="tab.key"
            :href="tab.href"
            :aria-current="active === tab.key ? 'page' : undefined"
            :class="[
                'inline-flex min-h-[40px] items-center rounded-xl border-2 px-3.5 py-2 transition',
                active === tab.key
                    ? 'border-cartoon-outline bg-primary font-bold text-primary-foreground shadow-[0_2px_0_var(--color-cartoon-outline)]'
                    : 'border-border bg-card text-foreground hover:bg-secondary',
            ]"
        >
            {{ tab.label }}
        </Link>
    </nav>
</template>
