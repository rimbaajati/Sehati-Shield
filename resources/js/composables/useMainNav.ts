import type { CartoonIconName } from '@/components/CartoonIcon.vue';
import { beranda } from '@/routes';
import { index as belajarIndex } from '@/routes/belajar';
import { show as showHasil } from '@/routes/hasil';
import { index as ttsIndex } from '@/routes/tts';
import type { JourneySummary } from '@/types/journey';

export type MainNavTabKey = 'beranda' | 'belajar' | 'tts' | 'hasil';

export type MainNavTabItem = {
    key: MainNavTabKey;
    label: string;
    href: string;
    icon: CartoonIconName;
};

export const MAIN_NAV_TABS: MainNavTabItem[] = [
    { key: 'beranda', label: 'Beranda', href: beranda.url(), icon: 'home' },
    {
        key: 'belajar',
        label: 'Belajar',
        href: belajarIndex.url(),
        icon: 'book',
    },
    { key: 'tts', label: 'TTS', href: ttsIndex.url(), icon: 'puzzle' },
    { key: 'hasil', label: 'Hasil', href: showHasil.url(), icon: 'chart' },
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

    // Kuis TTS melekat pada tiap modul, jadi tab TTS hanya terkunci sebelum pretest.
    if (tabKey === 'tts') {
        return !journeySummary.pretestTerkirim;
    }

    return false;
}
