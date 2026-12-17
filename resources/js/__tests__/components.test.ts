// @vitest-environment happy-dom
import { mount } from '@vue/test-utils';
import { describe, expect, it } from 'vitest';
import AppLogo from '@/components/AppLogo.vue';
import BottomNav from '@/components/BottomNav.vue';
import CartoonIcon, {
    type CartoonIconName,
} from '@/components/CartoonIcon.vue';
import DesktopNav from '@/components/DesktopNav.vue';
import JourneyCard from '@/components/JourneyCard.vue';
import ProgressBar from '@/components/ProgressBar.vue';
import {
    isMainNavTabLocked,
    resolveMainNavTab,
    resolveMainNavTabFromComponent,
} from '@/composables/useMainNav';
import type { JourneyStep, JourneySummary } from '@/types/journey';

const LinkStub = {
    name: 'Link',
    props: ['href'],
    template: '<a :href="href" v-bind="$attrs"><slot /></a>',
};

describe('BottomNav', () => {
    it('renders 4 tabs with aria-label and marks the active tab via aria-current', () => {
        const wrapper = mount(BottomNav, {
            props: { currentPath: '/belajar' },
            global: { stubs: { Link: LinkStub } },
        });

        const nav = wrapper.find('nav');
        expect(nav.attributes('aria-label')).toBe('Navigasi utama');

        const berandaTab = wrapper.get('[data-test="bottom-nav-beranda"]');
        const belajarTab = wrapper.get('[data-test="bottom-nav-belajar"]');
        const gameTab = wrapper.get('[data-test="bottom-nav-game"]');
        const hasilTab = wrapper.get('[data-test="bottom-nav-hasil"]');

        expect(berandaTab.attributes('aria-current')).toBeUndefined();
        expect(belajarTab.attributes('aria-current')).toBe('page');
        expect(gameTab.attributes('aria-current')).toBeUndefined();
        expect(hasilTab.attributes('aria-current')).toBeUndefined();
        expect(wrapper.text()).toContain('Beranda');
        expect(wrapper.text()).toContain('Belajar');
        expect(wrapper.text()).toContain('Game');
        expect(wrapper.text()).toContain('Hasil');
    });

    it('supports explicit activeTab prop for Game and Hasil', () => {
        const wrapper = mount(BottomNav, {
            props: { activeTab: 'game' },
            global: { stubs: { Link: LinkStub } },
        });

        expect(
            wrapper
                .get('[data-test="bottom-nav-game"]')
                .attributes('aria-current'),
        ).toBe('page');
        expect(
            wrapper
                .get('[data-test="bottom-nav-hasil"]')
                .attributes('aria-current'),
        ).toBeUndefined();
    });

    it('restricts BottomNav to mobile viewports only with md:hidden', () => {
        const wrapper = mount(BottomNav, {
            props: { currentPath: '/beranda' },
            global: { stubs: { Link: LinkStub } },
        });

        expect(wrapper.get('nav').classes()).toContain('md:hidden');
    });
});

describe('DesktopNav', () => {
    it('renders 4 tabs only for tablet/desktop viewports and marks active tab via aria-current', () => {
        const wrapper = mount(DesktopNav, {
            props: { currentPath: '/game' },
            global: { stubs: { Link: LinkStub } },
        });

        const nav = wrapper.get('nav');
        expect(nav.attributes('aria-label')).toBe('Navigasi utama desktop');
        expect(nav.classes()).toContain('hidden');
        expect(nav.classes()).toContain('md:block');

        expect(
            wrapper
                .get('[data-test="desktop-nav-game"]')
                .attributes('aria-current'),
        ).toBe('page');
        expect(
            wrapper
                .get('[data-test="desktop-nav-beranda"]')
                .attributes('aria-current'),
        ).toBeUndefined();
        expect(wrapper.text()).toContain('Beranda');
        expect(wrapper.text()).toContain('Belajar');
        expect(wrapper.text()).toContain('Game');
        expect(wrapper.text()).toContain('Hasil');
    });

    it('updates active tab reactively when currentPath changes and shows locked badges from journeySummary', async () => {
        const lockedSummary: JourneySummary = {
            progressPercent: 0,
            pretestTerkirim: false,
            posttestTerkirim: false,
            semuaModulSelesai: false,
            crosswordSelesai: false,
        };

        const wrapper = mount(DesktopNav, {
            props: {
                currentPath: '/beranda?ref=1',
                journeySummary: lockedSummary,
            },
            global: { stubs: { Link: LinkStub } },
        });

        expect(
            wrapper
                .get('[data-test="desktop-nav-beranda"]')
                .attributes('aria-current'),
        ).toBe('page');
        expect(
            wrapper.find('[data-test="desktop-nav-lock-belajar"]').exists(),
        ).toBe(true);
        expect(
            wrapper.find('[data-test="desktop-nav-lock-game"]').exists(),
        ).toBe(false);

        await wrapper.setProps({ currentPath: '/hasil#ringkasan' });
        expect(
            wrapper
                .get('[data-test="desktop-nav-beranda"]')
                .attributes('aria-current'),
        ).toBeUndefined();
        expect(
            wrapper
                .get('[data-test="desktop-nav-hasil"]')
                .attributes('aria-current'),
        ).toBe('page');
    });

    it('renders nav bar with no active tab when activeTab is explicitly null', () => {
        const wrapper = mount(DesktopNav, {
            props: { activeTab: null, currentPath: '/profil' },
            global: { stubs: { Link: LinkStub } },
        });

        expect(wrapper.find('[data-test="desktop-nav"]').exists()).toBe(true);
        expect(wrapper.find('[aria-current="page"]').exists()).toBe(false);
    });
});

describe('useMainNav helpers', () => {
    it('resolves tab keys cleanly from URL paths, query strings, and component names', () => {
        expect(resolveMainNavTab(undefined, '/belajar?page=2')).toBe('belajar');
        expect(resolveMainNavTab(undefined, '/game/mitos-fakta')).toBe('game');
        expect(resolveMainNavTab(undefined, '/tts/#top')).toBe('game');
        expect(resolveMainNavTab(undefined, '/hasil/')).toBe('hasil');
        expect(resolveMainNavTab(undefined, '/belajaran-lain')).toBe('beranda');
        expect(resolveMainNavTabFromComponent('Game/Index')).toBe('game');
        expect(resolveMainNavTabFromComponent('Tts')).toBe('game');
        expect(resolveMainNavTabFromComponent('Tts/Show')).toBe('game');
        expect(resolveMainNavTabFromComponent('Belajar/Show')).toBe('belajar');
        expect(resolveMainNavTabFromComponent('Profile')).toBeNull();

        expect(
            isMainNavTabLocked('belajar', {
                progressPercent: 0,
                pretestTerkirim: false,
                posttestTerkirim: false,
                semuaModulSelesai: false,
                crosswordSelesai: false,
            }),
        ).toBe(true);
        expect(
            isMainNavTabLocked('game', {
                progressPercent: 0,
                pretestTerkirim: false,
                posttestTerkirim: false,
                semuaModulSelesai: false,
                crosswordSelesai: false,
            }),
        ).toBe(false);
    });
});

describe('ProgressBar', () => {
    it('renders accessible progressbar attributes and percentage label', () => {
        const wrapper = mount(ProgressBar, {
            props: {
                value: 45,
                label: 'Progres Belajarmu',
            },
        });

        const bar = wrapper.get('[role="progressbar"]');
        expect(bar.attributes('aria-label')).toBe('Progres Belajarmu');
        expect(bar.attributes('aria-valuemin')).toBe('0');
        expect(bar.attributes('aria-valuemax')).toBe('100');
        expect(bar.attributes('aria-valuenow')).toBe('45');
        expect(bar.attributes('aria-valuetext')).toBe('45% selesai');
        expect(wrapper.get('[data-test="progress-percent"]').text()).toBe(
            '45%',
        );
    });
});

describe('JourneyCard', () => {
    it('renders completed state with Lihat link', () => {
        const step: JourneyStep = {
            key: 'pretest',
            label: 'Pretest Self-Efficacy',
            status: 'selesai',
            lockedReason: null,
            href: '/pretest',
            progressText: 'Selesai dikerjakan',
        };

        const wrapper = mount(JourneyCard, {
            props: { step, stepNumber: 1 },
            global: { stubs: { Link: LinkStub } },
        });

        expect(wrapper.text()).toContain('Selesai');
        expect(
            wrapper.get('[data-test="journey-action-pretest"]').text(),
        ).toContain('Lihat');
    });

    it('renders active state with Lanjut link', () => {
        const step: JourneyStep = {
            key: 'modul',
            label: 'Belajar 5 Modul',
            status: 'berjalan',
            lockedReason: null,
            href: '/belajar',
            progressText: '2 dari 5 modul',
        };

        const wrapper = mount(JourneyCard, {
            props: { step, stepNumber: 2 },
            global: { stubs: { Link: LinkStub } },
        });

        expect(wrapper.text()).toContain('Berjalan');
        expect(wrapper.text()).toContain('2 dari 5 modul');
        const link = wrapper.get('[data-test="journey-action-modul"]');
        expect(link.text()).toContain('Lanjut');
        expect(link.attributes('href')).toBe('/belajar');
    });

    it('toggles locked reason inline when locked card button is clicked', async () => {
        const step: JourneyStep = {
            key: 'crossword',
            label: 'Teka-Teki Silang (TTS)',
            status: 'terkunci',
            lockedReason:
                'Selesaikan kelima modul belajar dulu untuk membuka TTS.',
            href: '/tts',
            progressText: 'Menunggu 5 modul',
        };

        const wrapper = mount(JourneyCard, {
            props: { step, stepNumber: 3 },
            global: { stubs: { Link: LinkStub } },
        });

        const button = wrapper.get(
            '[data-test="journey-locked-btn-crossword"]',
        );
        expect(button.attributes('aria-expanded')).toBe('false');
        expect(
            wrapper
                .find('[data-test="journey-locked-reason-crossword"]')
                .exists(),
        ).toBe(false);

        await button.trigger('click');

        expect(button.attributes('aria-expanded')).toBe('true');
        const reason = wrapper.get(
            '[data-test="journey-locked-reason-crossword"]',
        );
        expect(reason.text()).toContain(
            'Selesaikan kelima modul belajar dulu untuk membuka TTS.',
        );
    });
});

describe('CartoonIcon', () => {
    it('renders all cartoon SVG icon variants using theme CSS variables without literal colors', () => {
        const names: CartoonIconName[] = [
            'home',
            'book',
            'puzzle',
            'gamepad',
            'chart',
            'award',
            'lock',
            'check',
            'sparkles',
            'user',
            'shield',
            'compass',
        ];

        for (const name of names) {
            const wrapper = mount(CartoonIcon, {
                props: { name },
            });
            const svg = wrapper.get('svg');
            expect(svg.attributes('aria-hidden')).toBe('true');
            expect(svg.attributes('data-cartoon-icon')).toBe(name);
            expect(wrapper.html()).toContain('var(--color-cartoon-outline)');
        }
    });
});

describe('AppLogo', () => {
    it('renders mark and full SEHATI logos from storage images', () => {
        const mark = mount(AppLogo, {
            props: { variant: 'mark' },
        });
        expect(mark.get('img').attributes('src')).toBe(
            '/storage/images/sehati-logo-mark.png',
        );
        expect(mark.get('img').attributes('alt')).toBe('SEHATI');

        const full = mount(AppLogo, {
            props: { variant: 'full', alt: 'Logo SEHATI' },
        });
        expect(full.get('img').attributes('src')).toBe(
            '/storage/images/sehati-logo-full.png',
        );
        expect(full.get('img').attributes('alt')).toBe('Logo SEHATI');
    });
});
