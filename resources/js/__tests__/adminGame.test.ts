// @vitest-environment happy-dom
import { mount } from '@vue/test-utils';
import { describe, expect, it, vi } from 'vitest';
import AdminGameIndex from '@/pages/Admin/Game/Index.vue';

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
        useForm: (initial: Record<string, unknown>) => ({
            ...initial,
            errors: {},
            processing: false,
            clearErrors: vi.fn(),
            reset: vi.fn(),
            put: vi.fn(),
            post: vi.fn(),
            patch: vi.fn(),
            delete: vi.fn(),
        }),
    };
});

describe('Admin Game Management page', () => {
    const mountPage = () =>
        mount(AdminGameIndex, {
            props: {
                overview: {
                    ttsModuleCompletions: 12,
                    ttsFullCompletions: 3,
                    ttsWordsTotal: 20,
                    ttsFactsTotal: 3,
                    miniStats: {
                        myth_fact: { completedUsers: 8, totalPlays: 14 },
                        memory_match: { completedUsers: 6, totalPlays: 10 },
                        healthy_shield: { completedUsers: 7, totalPlays: 11 },
                    },
                },
                ttsModules: [
                    { moduleNumber: 1, wordCount: 4, valid: true },
                    { moduleNumber: 2, wordCount: 4, valid: true },
                ],
                settings: {
                    tts_module_duration_seconds: 180,
                    tts_full_duration_seconds: 600,
                    tts_hint_limit: 3,
                    tts_passing_percent: 80,
                    game_crossword_full_enabled: true,
                    game_myth_fact_enabled: true,
                    game_memory_match_enabled: true,
                    game_healthy_shield_enabled: true,
                },
                items: {
                    myth_fact: [
                        {
                            id: 1,
                            game_type: 'myth_fact',
                            sort_order: 1,
                            prompt: 'Contoh pernyataan fakta HPV.',
                            answer_bool: true,
                            secondary_text: 'Penjelasan singkat.',
                            category: 'Vaksinasi HPV',
                            is_active: true,
                        },
                    ],
                    memory_match: [
                        {
                            id: 2,
                            game_type: 'memory_match',
                            sort_order: 1,
                            prompt: 'Serviks',
                            answer_bool: null,
                            secondary_text: 'Leher rahim.',
                            category: 'serviks',
                            is_active: true,
                        },
                    ],
                    healthy_shield: [
                        {
                            id: 3,
                            game_type: 'healthy_shield',
                            sort_order: 1,
                            prompt: 'Vaksinasi HPV sesuai anjuran',
                            answer_bool: true,
                            secondary_text: 'Perisai utama.',
                            category: null,
                            is_active: true,
                        },
                    ],
                },
            },
        });

    it('renders game stats, rules settings tab, TTS summary tab, and mini-game CRUD tabs', async () => {
        const wrapper = mountPage();

        expect(wrapper.text()).toContain('Kelola Game');
        expect(wrapper.text()).toContain('20 Kata');
        expect(
            wrapper.find('[data-test="admin-game-panel-pengaturan"]').exists(),
        ).toBe(true);

        await wrapper.get('[data-test="admin-game-tab-tts"]').trigger('click');
        expect(
            wrapper.find('[data-test="admin-game-panel-tts"]').exists(),
        ).toBe(true);
        expect(wrapper.text()).toContain('TTS Modul 1');

        await wrapper
            .get('[data-test="admin-game-tab-myth_fact"]')
            .trigger('click');
        expect(
            wrapper.find('[data-test="admin-game-panel-myth_fact"]').exists(),
        ).toBe(true);
        expect(wrapper.text()).toContain('Contoh pernyataan fakta HPV.');

        await wrapper.get('[data-test="admin-game-add-item"]').trigger('click');
        expect(
            wrapper.find('[data-test="admin-game-create-form"]').exists(),
        ).toBe(true);
    });
});
