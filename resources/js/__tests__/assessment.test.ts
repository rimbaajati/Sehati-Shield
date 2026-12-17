// @vitest-environment happy-dom
import { http } from '@inertiajs/vue3';
import { mount } from '@vue/test-utils';
import { afterEach, describe, expect, it, vi } from 'vitest';
import { defineComponent, nextTick } from 'vue';
import LikertItem from '@/components/LikertItem.vue';
import {
    useAssessmentAutosave,
    type AutosavePayload,
} from '@/composables/useAssessmentAutosave';
import Assessment from '@/pages/Assessment.vue';
import type { AssessmentItemData, AssessmentScale } from '@/types/assessment';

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
    };
});

const sampleScale: AssessmentScale = {
    min: 1,
    max: 5,
    labels: [
        'Sangat tidak yakin',
        'Tidak yakin',
        'Ragu-ragu',
        'Yakin',
        'Sangat yakin',
    ],
};

const sampleItem: AssessmentItemData = {
    item_number: 1,
    statement: '[BUTIR PLACEHOLDER 1]',
    order: 1,
};

describe('LikertItem', () => {
    it('renders radiogroup structure with legend and emits value on click', async () => {
        const wrapper = mount(LikertItem, {
            props: {
                item: sampleItem,
                scale: sampleScale,
                modelValue: undefined,
                saveStatus: 'idle',
            },
        });

        const group = wrapper.get('[role="radiogroup"]');
        const legend = wrapper.get('legend');
        expect(legend.text()).toContain('[BUTIR PLACEHOLDER 1]');
        expect(group.attributes('aria-labelledby')).toBe(
            legend.attributes('id'),
        );

        const radio4 = wrapper.get('input[type="radio"][value="4"]');
        await radio4.setValue();

        expect(wrapper.emitted('update:modelValue')).toEqual([[4]]);

        await wrapper.setProps({ modelValue: 4, saveStatus: 'saved' });
        expect(
            wrapper.get('[data-test="likert-selected-badge"]').text(),
        ).toContain('Dipilih');
        expect(wrapper.get('[data-test="autosave-status"]').text()).toContain(
            'Tersimpan',
        );
    });

    it('supports keyboard arrow selection within shared radio group name', async () => {
        const wrapper = mount(LikertItem, {
            props: {
                item: sampleItem,
                scale: sampleScale,
                modelValue: 2,
                saveStatus: 'saved',
            },
        });

        const radios = wrapper.findAll('input[type="radio"]');
        expect(radios).toHaveLength(5);
        const names = new Set(radios.map((r) => r.attributes('name')));
        expect(names.size).toBe(1);

        const radio3 = radios[2];
        await radio3.trigger('keydown', { key: 'ArrowDown' });
        await radio3.setValue();

        expect(wrapper.emitted('update:modelValue')).toEqual([[3]]);
    });
});

describe('useAssessmentAutosave', () => {
    afterEach(() => {
        vi.useRealTimers();
    });

    it('saves immediately on selectAnswer and marks saved', async () => {
        const transport = vi.fn(async (_payload: AutosavePayload) => ({
            saved: true,
        }));

        const Harness = defineComponent({
            setup() {
                return useAssessmentAutosave({
                    answerUrl: '/pretest/jawaban',
                    initialAnswers: {},
                    transport,
                });
            },
            template: '<div />',
        });

        const wrapper = mount(Harness);
        wrapper.vm.selectAnswer(1, 5);

        expect(wrapper.vm.answers[1]).toBe(5);
        expect(wrapper.vm.hasUnsavedChanges).toBe(true);

        await Promise.resolve();
        await Promise.resolve();
        await nextTick();

        expect(transport).toHaveBeenCalledWith({ item_number: 1, value: 5 });
        expect(wrapper.vm.saveStatus).toBe('saved');
        expect(wrapper.vm.hasUnsavedChanges).toBe(false);
    });

    it('marks error on failure, retries with backoff, and clears unsaved gate on recovery', async () => {
        vi.useFakeTimers();

        let attempt = 0;
        const transport = vi.fn(async (_payload: AutosavePayload) => {
            attempt += 1;
            if (attempt < 3) {
                throw new Error('Network offline');
            }
            return { saved: true };
        });

        const Harness = defineComponent({
            setup() {
                return useAssessmentAutosave({
                    answerUrl: '/pretest/jawaban',
                    initialAnswers: {},
                    transport,
                    backoffDelaysMs: [500, 1000],
                });
            },
            template: '<div />',
        });

        const wrapper = mount(Harness);
        wrapper.vm.selectAnswer(1, 3);

        await vi.advanceTimersByTimeAsync(10);
        expect(wrapper.vm.saveStatus).toBe('error');
        expect(wrapper.vm.hasUnsavedChanges).toBe(true);
        expect(attempt).toBe(1);

        // Percobaan ulang pertama (500ms) -> masih gagal
        await vi.advanceTimersByTimeAsync(500);
        expect(wrapper.vm.saveStatus).toBe('error');
        expect(wrapper.vm.hasUnsavedChanges).toBe(true);
        expect(attempt).toBe(2);

        // Percobaan ulang kedua (1000ms) -> berhasil
        await vi.advanceTimersByTimeAsync(1000);
        expect(wrapper.vm.saveStatus).toBe('saved');
        expect(wrapper.vm.hasUnsavedChanges).toBe(false);
        expect(attempt).toBe(3);
    });

    it('holds Next button in Assessment.vue while unsaved changes exist and unlocks when saved', async () => {
        vi.useFakeTimers();

        let shouldFail = true;
        const requestSpy = vi.fn(async () => {
            if (shouldFail) {
                throw new Error('Offline');
            }
            return { status: 200, data: { saved: true } };
        });

        const getClientSpy = vi
            .spyOn(http, 'getClient')
            .mockReturnValue({ request: requestSpy } as unknown as ReturnType<
                typeof http.getClient
            >);

        try {
            const wrapper = mount(Assessment, {
                props: {
                    kind: 'pretest',
                    items: [
                        sampleItem,
                        {
                            item_number: 2,
                            statement: '[BUTIR PLACEHOLDER 2]',
                            order: 2,
                        },
                    ],
                    scale: sampleScale,
                    answers: {},
                    status: 'new',
                    firstUnansweredIndex: 0,
                },
            });

            await wrapper
                .get('[data-test="assessment-start-button"]')
                .trigger('click');

            const nextBtn = wrapper.get('[data-test="assessment-next-button"]');
            expect(nextBtn.attributes('disabled')).toBeDefined();

            await wrapper.get('input[type="radio"][value="4"]').setValue();
            await vi.advanceTimersByTimeAsync(10);

            expect(
                wrapper.get('[data-test="autosave-error-banner"]').text(),
            ).toContain('Belum tersimpan, mencoba lagi');
            // Tombol Berikutnya tetap ditahan selama masih ada jawaban yang belum tersimpan
            expect(nextBtn.attributes('disabled')).toBeDefined();

            shouldFail = false;
            await wrapper
                .get('[data-test="autosave-retry-button"]')
                .trigger('click');
            await vi.advanceTimersByTimeAsync(10);

            expect(
                wrapper.find('[data-test="autosave-error-banner"]').exists(),
            ).toBe(false);
            expect(nextBtn.attributes('disabled')).toBeUndefined();
        } finally {
            getClientSpy.mockRestore();
        }
    });

    it('renders a clear empty state instead of a blank screen when items are empty', () => {
        const wrapper = mount(Assessment, {
            props: {
                kind: 'pretest',
                items: [],
                scale: sampleScale,
                answers: {},
                status: 'new',
                firstUnansweredIndex: 0,
            },
        });

        expect(wrapper.find('[data-test="assessment-empty"]').exists()).toBe(
            true,
        );
        expect(wrapper.find('[data-test="assessment-intro"]').exists()).toBe(
            false,
        );
        expect(wrapper.text()).toContain('ContentSeeder');
    });
});
