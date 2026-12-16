<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import {
    MAIN_NAV_TABS,
    resolveMainNavTab,
    type MainNavTabKey,
} from '@/composables/useMainNav';

export type BottomNavTab = MainNavTabKey;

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

const resolvedTab = computed<BottomNavTab>(() =>
    resolveMainNavTab(props.activeTab, props.currentPath),
);
</script>

<template>
    <nav
        aria-label="Navigasi utama"
        class="fixed inset-x-0 bottom-0 z-40 border-t-2 border-cartoon-outline bg-card/95 pb-[env(safe-area-inset-bottom)] shadow-[var(--shadow-card)] backdrop-blur-sm md:hidden"
        data-test="bottom-nav"
    >
        <div
            class="mx-auto grid w-full max-w-4xl grid-cols-4 gap-1 px-2 py-1.5"
        >
            <Link
                v-for="tab in MAIN_NAV_TABS"
                :key="tab.key"
                :href="tab.href"
                :aria-current="resolvedTab === tab.key ? 'page' : undefined"
                :class="[
                    'relative flex min-h-[44px] min-w-[44px] flex-col items-center justify-center gap-0.5 rounded-xl px-2 py-1.5 text-xs transition',
                    resolvedTab === tab.key
                        ? 'border-2 border-cartoon-outline bg-status-active-bg font-bold text-status-active-text shadow-[var(--shadow-card)]'
                        : 'font-semibold text-text-muted hover:bg-secondary hover:text-foreground',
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
