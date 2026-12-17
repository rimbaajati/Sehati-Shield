// @vitest-environment happy-dom
import { flushPromises, mount } from '@vue/test-utils';
import { describe, expect, it, vi } from 'vitest';
import ParticipantProfileMenu from '@/components/ParticipantProfileMenu.vue';
import AppLayout from '@/layouts/AppLayout.vue';

vi.mock('@inertiajs/vue3', async (importOriginal) => {
    const actual = await importOriginal<typeof import('@inertiajs/vue3')>();

    return {
        ...actual,
        Link: {
            name: 'Link',
            props: ['href'],
            template: '<a :href="href" v-bind="$attrs"><slot /></a>',
        },
        router: {
            flushAll: vi.fn(),
        },
        usePage: () => ({
            url: '/beranda',
            component: 'Beranda',
            props: {
                auth: {
                    user: {
                        id: 1,
                        name: 'Nadia',
                        username: 'nadia',
                        role: 'peserta',
                    },
                },
                journey: {
                    progressPercent: 40,
                    pretestTerkirim: true,
                    posttestTerkirim: false,
                    semuaModulSelesai: false,
                    crosswordSelesai: false,
                },
            },
        }),
    };
});

describe('AppLayout participant header & profile dropdown', () => {
    it('shows the Profil dropdown trigger without a standalone Keluar button in the header', () => {
        const wrapper = mount(AppLayout, {
            slots: { default: '<p>konten</p>' },
        });

        const header = wrapper.get('header');
        expect(header.find('[data-test="header-profile-link"]').exists()).toBe(
            true,
        );
        expect(header.find('[data-test="logout-button"]').exists()).toBe(false);
        expect(wrapper.find('[data-test="desktop-nav"]').exists()).toBe(true);
        expect(wrapper.find('[data-test="bottom-nav"]').exists()).toBe(true);
    });

    it('renders Profil, Pengaturan, and Keluar items inside ParticipantProfileMenu dropdown', async () => {
        const wrapper = mount(ParticipantProfileMenu, {
            props: { defaultOpen: true },
            global: {
                stubs: {
                    DropdownMenuPortal: { template: '<div><slot /></div>' },
                },
            },
        });

        await flushPromises();

        const menu = wrapper.find('[data-test="participant-profile-menu"]');
        expect(menu.exists()).toBe(true);
        expect(menu.text()).toContain('Profil');
        expect(menu.text()).toContain('Pengaturan');
        expect(menu.text()).toContain('Keluar');
    });
});
