import { BarChart3, BookOpen, Grid2x2, Home } from '@lucide/vue';
import type { Component } from 'vue';
import { beranda } from '@/routes';
import { index as belajarIndex } from '@/routes/belajar';
import { show as showHasil } from '@/routes/hasil';
import { show as showTts } from '@/routes/tts';
import type { JourneySummary } from '@/types/journey';

export type MainNavTabKey = 'beranda' | 'belajar' | 'tts' | 'hasil';

export type MainNavTabItem = {
    key: MainNavTabKey;
    label: string;
    href: string;
    icon: Component;
};

export const MAIN_NAV_TABS: MainNavTabItem[] = [
    { key: 'beranda', label: 'Beranda', href: beranda.url(), icon: Home },
    {
        key: 'belajar',
        label: 'Belajar',
        href: belajarIndex.url(),
        icon: BookOpen,
    },
    { key: 'tts', label: 'TTS', href: showTts.url(), icon: Grid2x2 },
    { key: 'hasil', label: 'Hasil', href: showHasil.url(), icon: BarChart3 },
];

export const MAIN_NAV_COMPONENTS = [
    'Beranda',
    'Belajar',
    'Tts',
    'Hasil',
] as const;

export function normalizeNavPath(rawPath: string): string {
    const withoutQuery = rawPath.split('?')[0]?.split('#')[0] ?? '/';
    const trimmed = withoutQuery.replace(/\/+$/, '');
    return trimmed === '' ? '/' : trimmed;
}

export function resolveMainNavTabFromComponent(
    componentName?: string | null,
): MainNavTabKey | null {
    switch (componentName) {
        case 'Beranda':
            return 'beranda';
        case 'Belajar':
            return 'belajar';
        case 'Tts':
            return 'tts';
        case 'Hasil':
            return 'hasil';
        default:
            return null;
    }
}

export function resolveMainNavTab(
    activeTab?: MainNavTabKey,
    currentPath?: string,
): MainNavTabKey {
    if (activeTab) {
        return activeTab;
    }

    const rawPath =
        currentPath ||
        (typeof window !== 'undefined' ? window.location.pathname : '/beranda');
    const path = normalizeNavPath(rawPath);

    if (path === '/belajar' || path.startsWith('/belajar/')) {
        return 'belajar';
    }
    if (path === '/tts' || path.startsWith('/tts/')) {
        return 'tts';
    }
    if (path === '/hasil' || path.startsWith('/hasil/')) {
        return 'hasil';
    }

    return 'beranda';
}

export function isMainNavTabLocked(
    tabKey: MainNavTabKey,
    journeySummary?: JourneySummary | null,
): boolean {
    if (!journeySummary) {
        return false;
    }

    if (tabKey === 'belajar') {
        return !journeySummary.pretestTerkirim;
    }

    if (tabKey === 'tts') {
        return !journeySummary.semuaModulSelesai;
    }

    return false;
}
