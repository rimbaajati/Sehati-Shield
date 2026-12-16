<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Lock } from '@lucide/vue';
import { computed } from 'vue';
import {
    isMainNavTabLocked,
    MAIN_NAV_TABS,
    resolveMainNavTab,
    type MainNavTabKey,
} from '@/composables/useMainNav';
import type { JourneySummary } from '@/types/journey';

const props = withDefaults(
    defineProps<{
        activeTab?: MainNavTabKey;
        currentPath?: string;
        journeySummary?: JourneySummary | null;
    }>(),
    {
        activeTab: undefined,
        currentPath: '',
        journeySummary: null,
    },
);

const resolvedTab = computed<MainNavTabKey>(() =>
    resolveMainNavTab(props.activeTab, props.currentPath),
);
</script>

<template>
    <nav
        aria-label="Navigasi utama desktop"
        class="hidden border-b-2 border-cartoon-outline bg-card/95 backdrop-blur-sm md:block"
        data-test="desktop-nav"
    >
        <div
            class="mx-auto flex w-full max-w-5xl items-center gap-2 px-4 py-2 sm:px-6"
        >
            <Link
                v-for="tab in MAIN_NAV_TABS"
                :key="tab.key"
                :href="tab.href"
                :aria-current="resolvedTab === tab.key ? 'page' : undefined"
                :class="[
                    'relative inline-flex min-h-[44px] items-center justify-center gap-2 rounded-xl px-4 py-2 text-sm transition',
                    resolvedTab === tab.key
                        ? 'border-2 border-cartoon-outline bg-status-active-bg font-bold text-status-active-text shadow-[0_3px_0_var(--color-card-lip)]'
                        : 'font-semibold text-text-muted hover:bg-secondary hover:text-foreground',
                ]"
                :data-test="`desktop-nav-${tab.key}`"
            >
                <component
                    :is="tab.icon"
                    class="size-4 shrink-0"
                    aria-hidden="true"
                />
                <span>{{ tab.label }}</span>
                <Lock
                    v-if="isMainNavTabLocked(tab.key, journeySummary)"
                    class="size-3.5 shrink-0 text-status-locked-text"
                    aria-hidden="true"
                    :data-test="`desktop-nav-lock-${tab.key}`"
                />
                <span
                    v-if="isMainNavTabLocked(tab.key, journeySummary)"
                    class="sr-only"
                >
                    (terkunci)
                </span>
                <span
                    v-if="resolvedTab === tab.key"
                    class="absolute inset-x-3 bottom-0.5 h-0.5 rounded-full bg-primary"
                    aria-hidden="true"
                />
            </Link>
        </div>
    </nav>
</template>
