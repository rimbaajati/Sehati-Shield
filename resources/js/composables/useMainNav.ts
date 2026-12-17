import type { CartoonIconName } from '@/components/CartoonIcon.vue';
import { beranda } from '@/routes';
import { index as belajarIndex } from '@/routes/belajar';
import { index as gameIndex } from '@/routes/game';
import { show as showHasil } from '@/routes/hasil';
import type { JourneySummary } from '@/types/journey';

export type MainNavTabKey = 'beranda' | 'belajar' | 'game' | 'hasil';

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
    { key: 'game', label: 'Game', href: gameIndex.url(), icon: 'gamepad' },
    { key: 'hasil', label: 'Hasil', href: showHasil.url(), icon: 'chart' },
];

export const MAIN_NAV_COMPONENTS = [
    'Beranda',
    'Belajar',
    'Game',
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
    if (!componentName) {
        return null;
    }

    if (componentName === 'Beranda') {
        return 'beranda';
    }
    if (componentName === 'Belajar' || componentName.startsWith('Belajar/')) {
        return 'belajar';
    }
    if (
        componentName === 'Game' ||
        componentName.startsWith('Game/') ||
        componentName === 'Tts' ||
        componentName.startsWith('Tts/')
    ) {
        return 'game';
    }
    if (componentName === 'Hasil') {
        return 'hasil';
    }

    return null;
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
    if (
        path === '/game' ||
        path.startsWith('/game/') ||
        path === '/tts' ||
        path.startsWith('/tts/')
    ) {
        return 'game';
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

    return false;
}
