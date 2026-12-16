<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { BarChart3, BookOpen, Grid2x2, Home } from '@lucide/vue';
import { computed } from 'vue';

export type BottomNavTab = 'beranda' | 'belajar' | 'tts' | 'hasil';

const props = withDefaults(
    defineProps<{
        activeTab?: BottomNavTab;
        currentPath?: string;
    }>(),
    {
        activeTab: undefined,
        currentPath: '',
    },
);

const tabs: Array<{
    key: BottomNavTab;
    label: string;
    href: string;
    icon: typeof Home;
}> = [
    { key: 'beranda', label: 'Beranda', href: '/beranda', icon: Home },
    { key: 'belajar', label: 'Belajar', href: '/belajar', icon: BookOpen },
    { key: 'tts', label: 'TTS', href: '/tts', icon: Grid2x2 },
    { key: 'hasil', label: 'Hasil', href: '/hasil', icon: BarChart3 },
];

const resolvedTab = computed<BottomNavTab>(() => {
    if (props.activeTab) {
        return props.activeTab;
    }

    const path =
        props.currentPath ||
        (typeof window !== 'undefined' ? window.location.pathname : '/beranda');

    if (path.startsWith('/belajar')) {
        return 'belajar';
    }
    if (path.startsWith('/tts')) {
        return 'tts';
    }
    if (path.startsWith('/hasil')) {
        return 'hasil';
    }

    return 'beranda';
});
</script>

<template>
    <nav
        aria-label="Navigasi utama"
        class="fixed inset-x-0 bottom-0 z-40 border-t border-border bg-card/95 pb-[env(safe-area-inset-bottom)] shadow-[var(--shadow-card)] backdrop-blur-sm"
    >
        <div
            class="mx-auto grid w-full max-w-3xl grid-cols-4 gap-1 px-2 py-1.5"
        >
            <Link
                v-for="tab in tabs"
                :key="tab.key"
                :href="tab.href"
                :aria-current="resolvedTab === tab.key ? 'page' : undefined"
                :class="[
                    'relative flex min-h-[44px] min-w-[44px] flex-col items-center justify-center gap-0.5 rounded-xl px-2 py-1.5 text-xs transition',
                    resolvedTab === tab.key
                        ? 'bg-status-active-bg font-bold text-status-active-text ring-1 ring-status-active-border'
                        : 'font-medium text-text-muted hover:bg-secondary hover:text-foreground',
                ]"
                :data-test="`bottom-nav-${tab.key}`"
            >
                <span
                    v-if="resolvedTab === tab.key"
                    class="absolute top-0.5 h-1 w-8 rounded-full bg-primary"
                    aria-hidden="true"
                />
                <component
                    :is="tab.icon"
                    class="size-5 shrink-0"
                    aria-hidden="true"
                />
                <span>{{ tab.label }}</span>
            </Link>
        </div>
    </nav>
</template>
