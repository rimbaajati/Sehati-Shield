// @vitest-environment happy-dom
import { mount } from '@vue/test-utils';
import { describe, expect, it, vi } from 'vitest';
import Beranda from '@/pages/Beranda.vue';
import type { JourneyStatus } from '@/types/journey';

vi.mock('@inertiajs/vue3', async (importOriginal) => {
    const actual = await importOriginal<typeof import('@inertiajs/vue3')>();

    return {
        ...actual,
        Head: {
            name: 'Head',
            props: ['title'],
            template: '<div />',
        },
        Link: {
            name: 'Link',
            props: ['href'],
            template: '<a :href="href" v-bind="$attrs"><slot /></a>',
        },
        usePage: () => ({
            props: {
                auth: {
                    user: {
                        id: 1,
                        name: 'Nadia',
                        username: 'Nadia048',
                        role: 'peserta',
                    },
                },
                flash: {},
            },
        }),
    };
});

function makeJourneyStatus(): JourneyStatus {
    return {
        progressPercent: 35,
        pretestTerkirim: true,
        posttestTerkirim: false,
        semuaModulSelesai: false,
        crosswordSelesai: false,
        steps: [
            {
                key: 'pretest',
                label: 'Pretest Self-Efficacy',
                status: 'selesai',
                lockedReason: null,
                href: '/pretest',
                progressText: 'Selesai dikerjakan',
            },
            {
                key: 'modul',
                label: 'Belajar 5 Modul',
                status: 'berjalan',
                lockedReason: null,
                href: '/belajar',
                progressText: '2 dari 5 modul',
            },
            {
                key: 'crossword',
                label: 'Teka-Teki Silang (TTS)',
                status: 'terkunci',
                lockedReason: 'Selesaikan 5 modul dulu.',
                href: '/tts',
                progressText: 'Menunggu 5 modul',
            },
            {
                key: 'posttest',
                label: 'Posttest Self-Efficacy',
                status: 'terkunci',
                lockedReason: 'Selesaikan TTS dulu.',
                href: '/posttest',
                progressText: 'Menunggu TTS',
            },
        ],
        modules: [
            {
                number: 1,
                title: 'Mengenal serviks',
                status: 'selesai',
                bestQuizScore: 3,
                lockedReason: null,
                href: '/belajar/1',
                durasiBacaMenit: 1,
                posisi: 3,
                jumlahKartu: 3,
                jumlahSoal: 3,
                skorTerbaik: 3,
                skorPercobaanPertama: 3,
            },
            {
                number: 2,
                title: 'HPV dan penularan',
                status: 'selesai',
                bestQuizScore: 3,
                lockedReason: null,
                href: '/belajar/2',
                durasiBacaMenit: 1,
                posisi: 3,
                jumlahKartu: 3,
                jumlahSoal: 3,
                skorTerbaik: 3,
                skorPercobaanPertama: 2,
            },
            {
                number: 3,
                title: 'Faktor risiko',
                status: 'berjalan',
                bestQuizScore: null,
                lockedReason: null,
                href: '/belajar/3',
                durasiBacaMenit: 1,
                posisi: 1,
                jumlahKartu: 3,
                jumlahSoal: 3,
                skorTerbaik: null,
                skorPercobaanPertama: null,
            },
            {
                number: 4,
                title: 'Vaksinasi HPV',
                status: 'terkunci',
                bestQuizScore: null,
                lockedReason: 'Selesaikan modul 3 dulu.',
                href: '/belajar/4',
                durasiBacaMenit: 1,
                posisi: 1,
                jumlahKartu: 3,
                jumlahSoal: 3,
                skorTerbaik: null,
                skorPercobaanPertama: null,
            },
            {
                number: 5,
                title: 'Skrining dini',
                status: 'terkunci',
                bestQuizScore: null,
                lockedReason: 'Selesaikan modul 4 dulu.',
                href: '/belajar/5',
                durasiBacaMenit: 1,
                posisi: 1,
                jumlahKartu: 3,
                jumlahSoal: 3,
                skorTerbaik: null,
                skorPercobaanPertama: null,
            },
        ],
    };
}

describe('Beranda bento layout', () => {
    it('renders greeting, active hero step, progress card, 4 journey cards, and module map', () => {
        const wrapper = mount(Beranda, {
            props: {
                className: 'Kelas VIII-A',
                journeyStatus: makeJourneyStatus(),
            },
        });

        expect(wrapper.get('[data-test="beranda-username"]').text()).toBe(
            'Nadia048',
        );
        expect(wrapper.text()).toContain('Kelas: Kelas VIII-A');
        expect(wrapper.get('[data-test="beranda-hero-card"]').text()).toContain(
            'Modul 3: Faktor risiko',
        );
        expect(
            wrapper.get('[data-test="beranda-hero-cta"]').attributes('href'),
        ).toBe('/belajar');
        expect(wrapper.get('[data-test="progress-percent"]').text()).toBe(
            '35%',
        );

        expect(
            wrapper.find('[data-test="journey-card-pretest"]').exists(),
        ).toBe(true);
        expect(wrapper.find('[data-test="journey-card-modul"]').exists()).toBe(
            true,
        );
        expect(
            wrapper.find('[data-test="journey-card-crossword"]').exists(),
        ).toBe(true);
        expect(
            wrapper.find('[data-test="journey-card-posttest"]').exists(),
        ).toBe(true);
        expect(
            wrapper.find('[data-test="beranda-shortcut-belajar"]').exists(),
        ).toBe(true);
        expect(
            wrapper.find('[data-test="beranda-module-map-card"]').exists(),
        ).toBe(true);
        expect(
            wrapper
                .get('[data-test="beranda-hero-card"] img')
                .attributes('src'),
        ).toBe('/storage/images/sehati-klinik.jpg');
        expect(
            wrapper
                .get('[data-test="journey-card-modul"] img')
                .attributes('src'),
        ).toBe('/storage/images/sehati-belajar.jpg');
        expect(
            wrapper
                .get('[data-test="journey-card-crossword"] img')
                .attributes('src'),
        ).toBe('/storage/images/sehati-sehat.jpg');
    });
});
