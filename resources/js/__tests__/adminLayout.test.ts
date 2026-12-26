// @vitest-environment happy-dom
import { mount } from '@vue/test-utils';
import { describe, expect, it, vi } from 'vitest';
import AdminLayout from '@/layouts/AdminLayout.vue';
import AdminPageHeader from '@/components/admin/AdminPageHeader.vue';

const nav = [
    { key: 'dashboard', label: 'Dasbor', href: '/admin', icon: 'chart' },
    { key: 'peserta', label: 'Peserta', href: '/admin/peserta', icon: 'user' },
    { key: 'kelas', label: 'Kelas', href: '/admin/kelas', icon: 'home' },
    { key: 'rekap', label: 'Rekap', href: '/admin/rekap', icon: 'book' },
    { key: 'ekspor', label: 'Ekspor', href: '/admin/ekspor', icon: 'award' },
    { key: 'game', label: 'Game', href: '/admin/game', icon: 'gamepad' },
];

vi.mock('@inertiajs/vue3', async (importOriginal) => {
    const actual = await importOriginal<typeof import('@inertiajs/vue3')>();

    return {
        ...actual,
        Head: { name: 'Head', props: ['title'], template: '<div />' },
        Link: {
            name: 'Link',
            props: ['href'],
            template: '<a :href="href" v-bind="$attrs"><slot /></a>',
        },
        router: {
            flushAll: vi.fn(),
            on: vi.fn(),
            get: vi.fn(),
        },
        usePage: () => ({
            url: '/admin/peserta',
            component: 'Admin/Participants/Index',
            props: {
                auth: {
                    user: {
                        id: 1,
                        name: 'Admin',
                        username: 'admin',
                        role: 'admin',
                    },
                },
                admin: { nav },
                journey: null,
                flash: { status: null },
            },
        }),
    };
});

describe('AdminLayout navigation', () => {
    it('renders every menu item in the top navigation bar', () => {
        const wrapper = mount(AdminLayout, {
            slots: { default: '<p>konten</p>' },
        });

        const bar = wrapper.get('[data-test="admin-nav-bar"]');

        for (const item of nav) {
            const link = bar.get(`[data-test="admin-nav-${item.key}"]`);
            expect(link.attributes('href')).toBe(item.href);
            expect(link.text()).toContain(item.label);
        }

        // Tidak ada lagi sidebar kiri.
        expect(wrapper.find('aside').exists()).toBe(false);
    });

    it('keeps account-level menus out of the top navigation', () => {
        const wrapper = mount(AdminLayout, {
            slots: { default: '<p>konten</p>' },
        });

        const bar = wrapper.get('[data-test="admin-nav-bar"]');

        // Pengaturan dan Log Aktivitas hanya dapat dibuka dari dropdown profil.
        expect(
            wrapper.find('[data-test="admin-nav-pengaturan"]').exists(),
        ).toBe(false);
        expect(wrapper.find('[data-test="admin-nav-log"]').exists()).toBe(
            false,
        );
        expect(bar.text()).not.toContain('Pengaturan');
        expect(bar.text()).not.toContain('Log Aktivitas');
    });

    it('marks the active route with aria-current', () => {
        const wrapper = mount(AdminLayout, {
            slots: { default: '<p>konten</p>' },
        });

        expect(
            wrapper
                .get('[data-test="admin-nav-peserta"]')
                .attributes('aria-current'),
        ).toBe('page');
        expect(
            wrapper
                .get('[data-test="admin-nav-dashboard"]')
                .attributes('aria-current'),
        ).toBeUndefined();
    });

    it('renders the header identity and profile menu trigger', () => {
        const wrapper = mount(AdminLayout, {
            slots: { default: '<p>konten</p>' },
        });

        // Keluar kini berada di dalam dropdown (hanya dirender saat menu dibuka),
        // jadi header hanya diuji pada identitas SEHATI, badge, dan trigger profilnya.
        expect(wrapper.text()).toContain('SEHATI');
        expect(wrapper.text()).toContain('Panel Admin');
        expect(wrapper.find('[data-test="header-username"]').exists()).toBe(
            false,
        );
        expect(
            wrapper.find('[data-test="admin-profile-trigger"]').exists(),
        ).toBe(true);
    });

    it('puts the profile menu trigger in the header, not in the top nav', () => {
        const wrapper = mount(AdminLayout, {
            slots: { default: '<p>konten</p>' },
        });

        const header = wrapper.get('header');
        const trigger = header.get('[data-test="admin-profile-trigger"]');

        // Trigger menyamai tombol Profil peserta dan membuka menu dropdown.
        expect(trigger.attributes('aria-label')).toBe('Menu profil admin');
        expect(trigger.text()).toContain('Profil');

        // Menu tidak boleh ikut ke nav utama di bawah header.
        expect(
            wrapper
                .get('[data-test="admin-nav-bar"]')
                .find('[data-test="admin-profile-trigger"]')
                .exists(),
        ).toBe(false);
    });
});

describe('AdminPageHeader', () => {
    it('renders card header with cartoon icon, title, description, and optional actions', () => {
        const wrapper = mount(AdminPageHeader, {
            props: {
                title: 'Peserta',
                description: 'Daftar peserta terenkripsi kode anonim.',
                icon: 'user',
            },
            slots: {
                actions: '<button type="button">Aksi</button>',
            },
        });

        const header = wrapper.get('[data-test="admin-page-header"]');
        expect(header.classes()).toContain('sehati-card');
        expect(header.get('h1').text()).toBe('Peserta');
        expect(header.find('[data-cartoon-icon="user"]').exists()).toBe(true);
        expect(header.text()).toContain(
            'Daftar peserta terenkripsi kode anonim.',
        );
        expect(header.find('button').text()).toBe('Aksi');
    });
});
