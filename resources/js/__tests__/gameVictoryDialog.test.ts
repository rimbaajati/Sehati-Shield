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
});
