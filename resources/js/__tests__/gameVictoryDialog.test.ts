// @vitest-environment happy-dom
import { flushPromises, mount } from '@vue/test-utils';
import { describe, expect, it, vi } from 'vitest';
import GameVictoryDialog from '@/components/game/GameVictoryDialog.vue';

vi.mock('@inertiajs/vue3', async (importOriginal) => {
    const actual = await importOriginal<typeof import('@inertiajs/vue3')>();

    return {
        ...actual,
        Link: {
            name: 'Link',
            props: ['href'],
            template: '<a :href="href" v-bind="$attrs"><slot /></a>',
        },
    };
});

describe('GameVictoryDialog', () => {
    it('renders title, new record badge, metrics, and triggers playAgain or review', async () => {
        const wrapper = mount(GameVictoryDialog, {
            props: {
                open: true,
                title: 'Cocokkan Kartu Selesai!',
                subtitle: 'Semua pasangan berhasil ditemukan.',
                stars: 3,
                isNewRecord: true,
                metrics: [
                    { label: 'Langkah', value: '8' },
                    { label: 'Waktu', value: '00:25' },
                    { label: 'Combo Max', value: '×4' },
                ],
                primaryLabel: 'Kembali ke Pusat Game',
                primaryHref: '/game',
            },
            global: {
                stubs: {
                    DialogPortal: { template: '<div><slot /></div>' },
                },
            },
        });

        await flushPromises();

        const dialog = wrapper.get('[data-test="game-victory-dialog"]');
        expect(dialog.text()).toContain('STAGE CLEAR!');
        expect(dialog.text()).toContain('Rekor Baru!');
        expect(dialog.text()).toContain('Cocokkan Kartu Selesai!');
        expect(dialog.text()).toContain('00:25');
        expect(dialog.text()).toContain('×4');

        await dialog.get('[data-test="victory-play-again"]').trigger('click');
        expect(wrapper.emitted('playAgain')).toHaveLength(1);

        await dialog.get('[data-test="victory-review-btn"]').trigger('click');
        expect(wrapper.emitted('review')).toHaveLength(1);
        expect(wrapper.emitted('update:open')?.[0]).toEqual([false]);
    });

    it('renders fix action instead of next-module link when passed is false', async () => {
        const wrapper = mount(GameVictoryDialog, {
            props: {
                open: true,
                passed: false,
                badgeLabel: 'BELUM LOLOS',
                title: 'Skor Belum Memenuhi Target',
                subtitle: 'Skor kamu 60% (minimal 80%).',
                stars: 1,
                metrics: [
                    { label: 'Kata Benar', value: '3/5' },
                    { label: 'Skor', value: '60%' },
                    { label: 'Target Lulus', value: '80%' },
                ],
                primaryLabel: 'Lanjut ke Modul Selanjutnya',
                primaryHref: '/belajar/2',
                playAgainLabel: 'Ulangi Papan',
            },
            global: {
                stubs: {
                    DialogPortal: { template: '<div><slot /></div>' },
                },
            },
        });

        await flushPromises();

        const dialog = wrapper.get('[data-test="game-victory-dialog"]');
        expect(dialog.text()).toContain('BELUM LOLOS');
        expect(dialog.text()).toContain('60%');
        expect(dialog.find('[data-test="victory-primary-link"]').exists()).toBe(
            false,
        );

        const fixBtn = dialog.get('[data-test="victory-fix-btn"]');
        expect(fixBtn.text()).toContain('Perbaiki Jawaban');
        await fixBtn.trigger('click');

        expect(wrapper.emitted('review')).toHaveLength(1);
        expect(wrapper.emitted('update:open')?.[0]).toEqual([false]);
    });
});
