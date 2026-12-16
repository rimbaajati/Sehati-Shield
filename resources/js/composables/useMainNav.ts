import { BarChart3, BookOpen, Grid2x2, Home } from '@lucide/vue';
import type { Component } from 'vue';

export type MainNavTabKey = 'beranda' | 'belajar' | 'tts' | 'hasil';

export type MainNavTabItem = {
    key: MainNavTabKey;
    label: string;
    href: string;
    icon: Component;
};

export const MAIN_NAV_TABS: MainNavTabItem[] = [
    { key: 'beranda', label: 'Beranda', href: '/beranda', icon: Home },
    { key: 'belajar', label: 'Belajar', href: '/belajar', icon: BookOpen },
    { key: 'tts', label: 'TTS', href: '/tts', icon: Grid2x2 },
    { key: 'hasil', label: 'Hasil', href: '/hasil', icon: BarChart3 },
];

export function resolveMainNavTab(
    activeTab?: MainNavTabKey,
    currentPath?: string,
): MainNavTabKey {
    if (activeTab) {
        return activeTab;
    }

    const path =
        currentPath ||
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
}
