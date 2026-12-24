// @vitest-environment happy-dom
import { http } from '@inertiajs/vue3';
import { mount } from '@vue/test-utils';
import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';
import { defineComponent, nextTick } from 'vue';
import Board from '@/components/Board.vue';
import Cell from '@/components/Cell.vue';
import ClueBar from '@/components/ClueBar.vue';
import ClueList from '@/components/ClueList.vue';
import { useCrossword } from '@/composables/useCrossword';
import { useCrosswordAutosave } from '@/composables/useCrosswordAutosave';
import { useCrosswordCountdown } from '@/composables/useCrosswordCountdown';
import type { CrosswordGridSpec, CrosswordWordSpec } from '@/types/crossword';

const sampleWords: CrosswordWordSpec[] = [
    {
        id: 1,
        number: 1,
        direction: 'mendatar',
        length: 3,
        row: 0,
        col: 0,
        clue: 'Orang tua perempuan',
    },
    {
        id: 2,
        number: 1,
        direction: 'menurun',
        length: 3,
        row: 0,
        col: 0,
        clue: 'Air putih',
    },
    {
        id: 3,
        number: 2,
        direction: 'mendatar',
        length: 3,
        row: 2,
        col: 0,
        clue: 'Rasa sakit atau hangat',
    },
];

const sampleGrid: CrosswordGridSpec = {
    rows: 3,
    cols: 3,
    cells: [
        { key: '0,0', row: 0, col: 0, number: 1 },
        { key: '0,1', row: 0, col: 1, number: null },
        { key: '0,2', row: 0, col: 2, number: null },
        { key: '1,0', row: 1, col: 0, number: null },
        { key: '2,0', row: 2, col: 0, number: 2 },
        { key: '2,1', row: 2, col: 1, number: null },
        { key: '2,2', row: 2, col: 2, number: null },
    ],
};

describe('useCrossword', () => {
    it('selects cells, toggles direction at intersections, and advances cursor until word end', () => {
        const cw = useCrossword({
            grid: sampleGrid,
            words: sampleWords,
            initialEntries: [],
        });

        expect(cw.selectedCell.value).toBe('0,0');
        expect(cw.activeDirection.value).toBe('mendatar');

        // Mengetuk sel persimpangan (0,0) yang sedang terpilih mengalihkan arah ke menurun
        cw.selectCell('0,0');
        expect(cw.activeDirection.value).toBe('menurun');

        // Mengetuk kembali (0,0) mengalihkan ke mendatar lagi
        cw.selectCell('0,0');
        expect(cw.activeDirection.value).toBe('mendatar');

        // Ketik I -> maju ke 0,1; ketik B -> maju ke 0,2; ketik U -> tetap di 0,2
        const first = cw.typeLetter('i');
        expect(first).toEqual({ cellKey: '0,0', value: 'I' });
        expect(cw.entries['0,0']).toBe('I');
        expect(cw.selectedCell.value).toBe('0,1');

        cw.typeLetter('b');
        expect(cw.selectedCell.value).toBe('0,2');

        cw.typeLetter('u');
        expect(cw.entries['0,2']).toBe('U');
        expect(cw.selectedCell.value).toBe('0,2');
    });

    it('handles backspace on filled and empty cells, arrow moves, and word navigation', () => {
        const cw = useCrossword({
            grid: sampleGrid,
            words: sampleWords,
            initialEntries: { '0,0': 'I', '0,1': 'B' },
        });

        cw.selectCell('0,1');
        // Backspace pada sel terisi menghapus isinya di sel tersebut
        const clearedCurrent = cw.handleBackspace();
        expect(clearedCurrent).toEqual({ cellKey: '0,1', value: null });
        expect(cw.entries['0,1']).toBeUndefined();
        expect(cw.selectedCell.value).toBe('0,1');

        // Backspace pada sel kosong mundur ke 0,0 dan menghapus isinya
        const clearedPrev = cw.handleBackspace();
        expect(clearedPrev).toEqual({ cellKey: '0,0', value: null });
        expect(cw.entries['0,0']).toBeUndefined();
        expect(cw.selectedCell.value).toBe('0,0');

        // Panah bawah pindah ke sel tetangga aktif (1,0) dengan arah menurun
        cw.moveByArrow('ArrowDown');
        expect(cw.selectedCell.value).toBe('1,0');
        expect(cw.activeDirection.value).toBe('menurun');

        // Pindah kata ke kata berikutnya dan sebelumnya (Tab / tombol petunjuk)
        cw.moveWord(1);
        expect(cw.activeWord.value?.id).toBe(3);
        expect(cw.selectedCell.value).toBe('2,0');

        cw.moveWord(-1);
        expect(cw.activeWord.value?.id).toBe(2);
        expect(cw.selectedCell.value).toBe('0,0');
    });
});

describe('Board and Cell accessibility and feedback markers', () => {
    it('keeps blocked cells unfocusable, provides descriptive labels, and renders non-color correct/wrong icons', async () => {
        const cw = useCrossword({
            grid: sampleGrid,
            words: sampleWords,
            initialEntries: { '0,0': 'I', '0,1': 'Z' },
        });
        cw.applyCheckResult(['0,0'], ['0,1']);

        const wrapper = mount(Board, {
            props: {
                grid: sampleGrid,
                entries: cw.entries,
                selectedCell: '0,0',
                activeWordCellSet: cw.activeWordCellSet.value,
                checkMarks: cw.checkMarks,
                hintCells: cw.hintCells,
                revealed: false,
                wordsByCell: cw.lookup.wordsByCell,
                isAtFirstWord: true,
                isAtLastWord: false,
            },
        });

        // Sel gelap (1,1) tidak dapat difokuskan
        const blocked = wrapper.get('[data-test="tts-block-1,1"]');
        expect(blocked.attributes('tabindex')).toBeUndefined();
        expect(blocked.attributes('aria-hidden')).toBe('true');

        // Label aksesibilitas menyebut baris, kolom, nomor, isi, dan status periksa
        const firstCell = wrapper.get('[data-test="tts-cell-0,0"]');
        expect(firstCell.attributes('aria-label')).toContain(
            'Baris 1, Kolom 1',
        );
        expect(firstCell.attributes('aria-label')).toContain('Nomor 1');
        expect(firstCell.attributes('aria-label')).toContain('isi I');
        expect(firstCell.attributes('aria-label')).toContain('benar');
        expect(
            firstCell.find('[data-test="tts-cell-correct-icon"]').exists(),
        ).toBe(true);

        const wrongCell = wrapper.get('[data-test="tts-cell-0,1"]');
        expect(wrongCell.attributes('aria-label')).toContain(
            'perlu diperbaiki',
        );
        expect(
            wrongCell.find('[data-test="tts-cell-wrong-icon"]').exists(),
        ).toBe(true);

        // Uji Cell langsung untuk atribut roving tabindex dan placeholder klu awal
        const cellComp = mount(Cell, {
            props: {
                cell: sampleGrid.cells[1],
                letter: '',
                starterClue: 'B',
                isSelected: false,
                isInActiveWord: true,
            },
        });
        expect(cellComp.get('button').attributes('tabindex')).toBe('-1');
        expect(cellComp.get('[data-test="tts-cell-placeholder"]').text()).toBe(
            'B',
        );
        expect(cellComp.get('button').attributes('aria-label')).toContain(
            'klu awal B',
        );

        await cellComp.setProps({ letter: 'X' });
        expect(
            cellComp.find('[data-test="tts-cell-placeholder"]').exists(),
        ).toBe(false);
        expect(cellComp.get('[data-test="tts-cell-letter"]').text()).toBe('X');
    });
});

describe('useCrosswordAutosave', () => {
    beforeEach(() => {
        vi.useFakeTimers();
    });

    afterEach(() => {
        vi.useRealTimers();
    });

    it('debounces saves, marks error and blocks Check/Hint on failure, then retries to saved', async () => {
        let failOnce = true;
        const transport = vi.fn(async () => {
            if (failOnce) {
                failOnce = false;
                throw new Error('Offline');
            }
            return { saved: true };
        });

        const autosave = useCrosswordAutosave({
            fillUrl: '/tts/isi',
            transport,
            debounceMs: 250,
            backoffDelaysMs: [1000, 2000],
        });

        autosave.queueChange('0,0', 'I');
        expect(autosave.hasUnsavedChanges.value).toBe(true);
        expect(autosave.canRunServerActions.value).toBe(false);
        expect(transport).not.toHaveBeenCalled();

        // Jalankan timer debounce -> gagal sekali
        await vi.advanceTimersByTimeAsync(250);
        await nextTick();

        expect(transport).toHaveBeenCalledTimes(1);
        expect(autosave.saveStatus.value).toBe('error');
        expect(autosave.errorMessage.value).toContain('Belum tersimpan');
        expect(autosave.canRunServerActions.value).toBe(false);

        // Jalankan timer backoff -> berhasil
        await vi.advanceTimersByTimeAsync(1000);
        await nextTick();

        expect(transport).toHaveBeenCalledTimes(2);
        expect(autosave.saveStatus.value).toBe('saved');
        expect(autosave.hasUnsavedChanges.value).toBe(false);
        expect(autosave.canRunServerActions.value).toBe(true);
    });

    it('parses raw JSON string responses from Inertia XhrHttpClient and invokes onSaved with evaluation flags', async () => {
        const spy = vi
            .spyOn(http.getClient(), 'request')
            .mockResolvedValueOnce({
                status: 200,
                data: JSON.stringify({
                    saved: true,
                    allFilled: true,
                    passed: true,
                    selesai: true,
                    completed: true,
                    correctWords: 4,
                    totalWords: 4,
                    percent: 100,
                    passingPercent: 80,
                }),
                headers: {},
            });
        const onSaved = vi.fn();

        const autosave = useCrosswordAutosave({
            fillUrl: '/tts/1/isi',
            onSaved,
            debounceMs: 100,
        });

        autosave.queueChange('0,0', 'K');
        await vi.advanceTimersByTimeAsync(100);
        await nextTick();

        expect(spy).toHaveBeenCalledTimes(1);
        expect(onSaved).toHaveBeenCalledWith(
            expect.objectContaining({
                saved: true,
                allFilled: true,
                passed: true,
                selesai: true,
                percent: 100,
            }),
        );

        spy.mockRestore();
    });
});

describe('Crossword game UI helpers (ClueBar, ClueList)', () => {
    it('renders word letter slots and direction toggle in ClueBar and fill counts in ClueList', async () => {
        const clueBar = mount(ClueBar, {
            props: {
                activeWord: sampleWords[0],
                wordLetters: ['I', '', 'U'],
                wordPlaceholders: ['', 'B', ''],
                canToggleDirection: true,
            },
        });

        expect(
            clueBar.get('[data-test="tts-clue-slot-placeholder"]').text(),
        ).toBe('B');

        expect(
            clueBar.get('[data-test="tts-active-clue-text"]').text(),
        ).toContain('Orang tua perempuan');
        await clueBar
            .get('[data-test="tts-clue-toggle-direction"]')
            .trigger('click');
        expect(clueBar.emitted('toggleDirection')).toHaveLength(1);

        const clueList = mount(ClueList, {
            props: {
                words: sampleWords,
                activeWordId: 1,
                entries: { '0,0': 'I', '0,1': 'B', '0,2': 'U' },
                stackOnDesktop: true,
            },
        });

        expect(
            clueList
                .get(`[data-test="tts-clue-item-${sampleWords[0].id}"]`)
                .text(),
        ).toContain('3/3');
        expect(
            clueList
                .get(`[data-test="tts-clue-item-${sampleWords[2].id}"]`)
                .text(),
        ).toContain('0/3');
    });
});

describe('useCrosswordCountdown', () => {
    beforeEach(() => {
        vi.useFakeTimers();
    });

    afterEach(() => {
        vi.useRealTimers();
    });

    it('counts down 3 minutes, flags last 30s and 5s ticks, then flushes and triggers timeout at 00:00', async () => {
        const events: string[] = [];
        const fiveSecondTicks: number[] = [];

        const autosave = useCrosswordAutosave({
            fillUrl: '/tts/1/isi',
            transport: async () => {
                events.push('flush');
                return { saved: true };
            },
        });

        let countdownRef!: ReturnType<typeof useCrosswordCountdown>;
        const Host = defineComponent({
            setup() {
                countdownRef = useCrosswordCountdown({
                    initialSeconds: 180,
                    onFiveSecondTick: (sec) => fiveSecondTicks.push(sec),
                    onTimeout: async () => {
                        await autosave.flushPending();
                        events.push('periksa');
                    },
                });
                return {};
            },
            template: '<div />',
        });

        mount(Host);

        expect(countdownRef.formattedTimer.value).toBe('03:00');
        expect(countdownRef.formattedVerboseTimer.value).toBe(
            '3 menit 00 detik',
        );
        expect(countdownRef.isLowTime.value).toBe(false);

        countdownRef.start();

        await vi.advanceTimersByTimeAsync(150_000);
        expect(countdownRef.formattedTimer.value).toBe('00:30');
        expect(countdownRef.formattedVerboseTimer.value).toBe(
            '0 menit 30 detik',
        );
        expect(countdownRef.isLowTime.value).toBe(true);

        await vi.advanceTimersByTimeAsync(29_000);
        expect(countdownRef.formattedTimer.value).toBe('00:01');
        expect(countdownRef.formattedVerboseTimer.value).toBe(
            '0 menit 01 detik',
        );
        expect(fiveSecondTicks).toEqual([5, 4, 3, 2, 1]);

        // Simulasikan ketikan tepat sebelum 00:00 (masih di dalam debounce 280ms)
        await vi.advanceTimersByTimeAsync(900);
        autosave.queueChange('0,0', 'V');
        expect(events).toEqual([]);

        await vi.advanceTimersByTimeAsync(100);
        await Promise.resolve();
        expect(countdownRef.formattedTimer.value).toBe('00:00');
        expect(countdownRef.formattedVerboseTimer.value).toBe(
            '0 menit 00 detik',
        );
        expect(countdownRef.isRunning.value).toBe(false);
        expect(events).toEqual(['flush', 'periksa']);

        countdownRef.reset();
        expect(countdownRef.formattedTimer.value).toBe('03:00');
    });
});
