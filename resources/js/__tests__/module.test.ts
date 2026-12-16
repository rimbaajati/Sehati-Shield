// @vitest-environment happy-dom
import { mount } from '@vue/test-utils';
import { afterEach, describe, expect, it, vi } from 'vitest';
import { nextTick } from 'vue';
import ChoiceQuestion from '@/components/ChoiceQuestion.vue';
import Show from '@/pages/Belajar/Show.vue';
import type { ModuleReaderData, QuizQuestionPublic } from '@/types/module';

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
                flash: {},
            },
        }),
    };
});

function createReaderModule(
    overrides: Partial<ModuleReaderData> = {},
): ModuleReaderData {
    return {
        number: 1,
        title: '[PLACEHOLDER] Mengenal serviks',
        description: null,
        estimatedMinutes: 2,
        status: 'berjalan',
        isCompleted: false,
        lastCard: 1,
        furthestCard: 1,
        totalCards: 3,
        questionCount: 3,
        bestQuizScore: null,
        firstQuizScore: null,
        attemptCount: 0,
        canStartQuiz: false,
        cards: [
            {
                card_number: 1,
                title: '[PLACEHOLDER] Kartu 1',
                body: 'Isi kartu 1',
                key_points: ['Poin 1'],
            },
            {
                card_number: 2,
                title: '[PLACEHOLDER] Kartu 2',
                body: 'Isi kartu 2',
                key_points: ['Poin 2'],
            },
            {
                card_number: 3,
                title: '[PLACEHOLDER] Kartu 3',
                body: 'Isi kartu 3',
                key_points: ['Poin 3'],
            },
        ],
        ...overrides,
    };
}

describe('Belajar/Show card reader', () => {
    afterEach(() => {
        vi.useRealTimers();
    });

    it('navigates sequentially, moves focus to card title, updates aria-live, and holds Mulai Kuis until position is saved', async () => {
        vi.useFakeTimers();

        let shouldFailLastSave = false;
        const transport = vi.fn(async (payload: { card_number: number }) => {
            if (payload.card_number === 3 && shouldFailLastSave) {
                throw new Error('Offline');
            }
            return {
                saved: true,
                last_card: payload.card_number,
                furthest_card: payload.card_number,
                can_start_quiz: payload.card_number === 3,
            };
        });

        const wrapper = mount(Show, {
            props: {
                module: createReaderModule(),
                positionTransport: transport,
            },
            attachTo: document.body,
        });

        expect(wrapper.get('[data-test="card-counter"]').text()).toContain(
            'Kartu 1 dari 3',
        );
        expect(
            wrapper
                .get('[data-test="card-prev-button"]')
                .attributes('disabled'),
        ).toBeDefined();

        // Kartu 1 -> Kartu 2
        await wrapper.get('[data-test="card-next-button"]').trigger('click');
        await vi.advanceTimersByTimeAsync(10);
        await nextTick();

        expect(wrapper.get('[data-test="card-counter"]').text()).toContain(
            'Kartu 2 dari 3',
        );
        expect(document.activeElement).toBe(
            wrapper.get('[data-test="module-card-title"]').element,
        );
        expect(wrapper.get('[data-test="card-live-region"]').text()).toContain(
            'Kartu 2 dari 3',
        );

        // Kartu 2 -> Kartu 3 dengan kondisi gagal simpan -> Mulai Kuis tertahan
        shouldFailLastSave = true;
        await wrapper.get('[data-test="card-next-button"]').trigger('click');
        await vi.advanceTimersByTimeAsync(10);
        await nextTick();

        expect(wrapper.get('[data-test="card-counter"]').text()).toContain(
            'Kartu 3 dari 3',
        );
        const startQuizBtn = wrapper.get('[data-test="start-quiz-button"]');
        expect(startQuizBtn.attributes('disabled')).toBeDefined();
        expect(
            wrapper.get('[data-test="position-error-banner"]').text(),
        ).toContain('Belum tersimpan');

        // Pulihkan koneksi & retry -> Mulai Kuis terbuka
        shouldFailLastSave = false;
        await wrapper
            .get('[data-test="position-retry-button"]')
            .trigger('click');
        await vi.advanceTimersByTimeAsync(10);
        await nextTick();

        expect(startQuizBtn.attributes('disabled')).toBeUndefined();
        expect(startQuizBtn.text()).toContain('Mulai Kuis');

        wrapper.unmount();
    });

    it('starts completed module from card 1 with clear repeat-quiz shortcut', () => {
        const wrapper = mount(Show, {
            props: {
                module: createReaderModule({
                    status: 'selesai',
                    isCompleted: true,
                    lastCard: 3,
                    furthestCard: 3,
                    bestQuizScore: 3,
                    canStartQuiz: true,
                }),
            },
        });

        expect(wrapper.get('[data-test="card-counter"]').text()).toContain(
            'Kartu 1 dari 3',
        );
        expect(
            wrapper.get('[data-test="module-completed-banner"]').text(),
        ).toContain('Modul ini sudah selesai');
        expect(
            wrapper.get('[data-test="repeat-quiz-shortcut"]').text(),
        ).toContain('Ulangi kuis');
    });
});

describe('ChoiceQuestion', () => {
    it('renders radiogroup with legend, emits selected option via click and keyboard', async () => {
        const question: QuizQuestionPublic = {
            id: 10,
            question_number: 1,
            question: '[PLACEHOLDER] Soal kuis?',
            options: ['Pilihan A', 'Pilihan B', 'Pilihan C', 'Pilihan D'],
        };

        const wrapper = mount(ChoiceQuestion, {
            props: {
                question,
                modelValue: undefined,
            },
        });

        const group = wrapper.get('[role="radiogroup"]');
        const legend = wrapper.get('legend');
        expect(legend.text()).toContain('[PLACEHOLDER] Soal kuis?');
        expect(group.attributes('aria-labelledby')).toBe(
            legend.attributes('id'),
        );

        const radios = wrapper.findAll('input[type="radio"]');
        expect(radios).toHaveLength(4);
        expect(new Set(radios.map((r) => r.attributes('name'))).size).toBe(1);

        await radios[1].setValue();
        expect(wrapper.emitted('update:modelValue')).toEqual([[1]]);

        await radios[2].trigger('keydown', { key: 'ArrowDown' });
        await radios[2].setValue();
        expect(wrapper.emitted('update:modelValue')).toEqual([[1], [2]]);

        await wrapper.setProps({ modelValue: 2 });
        expect(
            wrapper.get('[data-test="choice-selected-badge"]').text(),
        ).toContain('Dipilih');
    });
});
