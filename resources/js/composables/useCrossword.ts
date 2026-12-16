import { computed, reactive, ref } from 'vue';
import type {
    CrosswordCellFeedback,
    CrosswordCellSpec,
    CrosswordDirection,
    CrosswordEntriesMap,
    CrosswordGridSpec,
    CrosswordWordSpec,
} from '@/types/crossword';

export type CellWordMembership = {
    mendatar?: CrosswordWordSpec;
    menurun?: CrosswordWordSpec;
};

export type CrosswordLookup = {
    grid: CrosswordGridSpec;
    activeCellsByKey: Record<string, CrosswordCellSpec>;
    orderedWords: CrosswordWordSpec[];
    wordsByCell: Record<string, CellWordMembership>;
    cellsByWordId: Record<number, string[]>;
};

export type ArrowDirectionKey =
    | 'ArrowUp'
    | 'ArrowDown'
    | 'ArrowLeft'
    | 'ArrowRight';

export function toCellKey(row: number, col: number): string {
    return `${row},${col}`;
}

export function getWordCellKeys(word: CrosswordWordSpec): string[] {
    const keys: string[] = [];
    for (let offset = 0; offset < word.length; offset++) {
        const r = word.direction === 'mendatar' ? word.row : word.row + offset;
        const c = word.direction === 'mendatar' ? word.col + offset : word.col;
        keys.push(toCellKey(r, c));
    }
    return keys;
}

export function sortWordsForNavigation(
    words: CrosswordWordSpec[],
): CrosswordWordSpec[] {
    return [...words].sort((a, b) => {
        if (a.number !== b.number) {
            return a.number - b.number;
        }
        if (a.direction === b.direction) {
            return 0;
        }
        return a.direction === 'mendatar' ? -1 : 1;
    });
}

export function buildCrosswordLookup(
    grid: CrosswordGridSpec,
    words: CrosswordWordSpec[],
): CrosswordLookup {
    const activeCellsByKey: Record<string, CrosswordCellSpec> = {};
    for (const cell of grid.cells) {
        activeCellsByKey[cell.key] = cell;
    }

    const orderedWords = sortWordsForNavigation(words);
    const wordsByCell: Record<string, CellWordMembership> = {};
    const cellsByWordId: Record<number, string[]> = {};

    for (const word of orderedWords) {
        const keys = getWordCellKeys(word);
        cellsByWordId[word.id] = keys;
        for (const key of keys) {
            wordsByCell[key] ??= {};
            wordsByCell[key][word.direction] = word;
        }
    }

    return {
        grid,
        activeCellsByKey,
        orderedWords,
        wordsByCell,
        cellsByWordId,
    };
}

export function normalizeDirectionForCell(
    lookup: CrosswordLookup,
    cellKey: string,
    preferredDirection: CrosswordDirection,
): CrosswordDirection {
    const membership = lookup.wordsByCell[cellKey];
    if (!membership) {
        return preferredDirection;
    }
    if (membership.mendatar && membership.menurun) {
        return preferredDirection;
    }
    return membership.mendatar ? 'mendatar' : 'menurun';
}

export function resolveSelectCell(
    lookup: CrosswordLookup,
    currentCell: string | null,
    currentDirection: CrosswordDirection,
    targetCell: string,
): { cellKey: string; direction: CrosswordDirection } | null {
    if (!lookup.activeCellsByKey[targetCell]) {
        return null;
    }

    const membership = lookup.wordsByCell[targetCell];
    if (!membership) {
        return null;
    }

    if (
        currentCell === targetCell &&
        membership.mendatar &&
        membership.menurun
    ) {
        return {
            cellKey: targetCell,
            direction: currentDirection === 'mendatar' ? 'menurun' : 'mendatar',
        };
    }

    return {
        cellKey: targetCell,
        direction: normalizeDirectionForCell(
            lookup,
            targetCell,
            currentDirection,
        ),
    };
}

export function resolveDirectionToggle(
    lookup: CrosswordLookup,
    selectedCell: string | null,
    currentDirection: CrosswordDirection,
): CrosswordDirection {
    if (!selectedCell) {
        return currentDirection;
    }

    const membership = lookup.wordsByCell[selectedCell];
    if (membership?.mendatar && membership?.menurun) {
        return currentDirection === 'mendatar' ? 'menurun' : 'mendatar';
    }

    return normalizeDirectionForCell(lookup, selectedCell, currentDirection);
}

export function resolveArrowMove(
    lookup: CrosswordLookup,
    selectedCell: string | null,
    currentDirection: CrosswordDirection,
    arrowKey: ArrowDirectionKey,
): { cellKey: string; direction: CrosswordDirection } | null {
    const startCell = selectedCell
        ? lookup.activeCellsByKey[selectedCell]
        : lookup.grid.cells[0];

    if (!startCell) {
        return null;
    }

    const deltas: Record<ArrowDirectionKey, [number, number]> = {
        ArrowUp: [-1, 0],
        ArrowDown: [1, 0],
        ArrowLeft: [0, -1],
        ArrowRight: [0, 1],
    };

    const [dr, dc] = deltas[arrowKey];
    let r = startCell.row + dr;
    let c = startCell.col + dc;

    while (r >= 0 && r < lookup.grid.rows && c >= 0 && c < lookup.grid.cols) {
        const key = toCellKey(r, c);
        if (lookup.activeCellsByKey[key]) {
            const preferred: CrosswordDirection =
                dr !== 0 ? 'menurun' : 'mendatar';
            return {
                cellKey: key,
                direction: normalizeDirectionForCell(
                    lookup,
                    key,
                    preferred || currentDirection,
                ),
            };
        }
        r += dr;
        c += dc;
    }

    return null;
}

export function getActiveWordAt(
    lookup: CrosswordLookup,
    selectedCell: string | null,
    direction: CrosswordDirection,
): CrosswordWordSpec | null {
    if (!selectedCell) {
        return lookup.orderedWords[0] ?? null;
    }

    const membership = lookup.wordsByCell[selectedCell];
    if (!membership) {
        return null;
    }

    return (
        membership[direction] ??
        membership.mendatar ??
        membership.menurun ??
        null
    );
}

export function resolveNextWord(
    lookup: CrosswordLookup,
    currentWord: CrosswordWordSpec | null,
    delta: 1 | -1,
): CrosswordWordSpec | null {
    const words = lookup.orderedWords;
    if (words.length === 0) {
        return null;
    }

    if (!currentWord) {
        return delta === 1 ? words[0] : words[words.length - 1];
    }

    const currentIndex = words.findIndex((w) => w.id === currentWord.id);
    if (currentIndex === -1) {
        return words[0];
    }

    const nextIndex = (currentIndex + delta + words.length) % words.length;
    return words[nextIndex];
}

export function resolveLetterInput(
    lookup: CrosswordLookup,
    selectedCell: string | null,
    activeDirection: CrosswordDirection,
    rawLetter: string,
): { cellKey: string; letter: string; nextCell: string } | null {
    if (!selectedCell || !lookup.activeCellsByKey[selectedCell]) {
        return null;
    }

    const cleaned = rawLetter.trim().toUpperCase();
    if (!/^[A-Z]$/.test(cleaned)) {
        return null;
    }

    const activeWord = getActiveWordAt(lookup, selectedCell, activeDirection);
    const wordCells = activeWord
        ? (lookup.cellsByWordId[activeWord.id] ?? [selectedCell])
        : [selectedCell];

    const index = wordCells.indexOf(selectedCell);
    const nextCell =
        index >= 0 && index < wordCells.length - 1
            ? wordCells[index + 1]
            : selectedCell;

    return {
        cellKey: selectedCell,
        letter: cleaned,
        nextCell,
    };
}

export function resolveBackspace(
    lookup: CrosswordLookup,
    selectedCell: string | null,
    activeDirection: CrosswordDirection,
    entries: CrosswordEntriesMap,
): { clearedCell: string | null; nextCell: string } | null {
    if (!selectedCell || !lookup.activeCellsByKey[selectedCell]) {
        return null;
    }

    if (entries[selectedCell]) {
        return {
            clearedCell: selectedCell,
            nextCell: selectedCell,
        };
    }

    const activeWord = getActiveWordAt(lookup, selectedCell, activeDirection);
    const wordCells = activeWord
        ? (lookup.cellsByWordId[activeWord.id] ?? [selectedCell])
        : [selectedCell];

    const index = wordCells.indexOf(selectedCell);
    if (index <= 0) {
        return {
            clearedCell: null,
            nextCell: selectedCell,
        };
    }

    const prevCell = wordCells[index - 1];
    return {
        clearedCell: entries[prevCell] ? prevCell : null,
        nextCell: prevCell,
    };
}

export type UseCrosswordOptions = {
    grid: CrosswordGridSpec;
    words: CrosswordWordSpec[];
    initialEntries: CrosswordEntriesMap | [];
    initialRevealed?: boolean;
};

export function useCrossword(options: UseCrosswordOptions) {
    const lookup = buildCrosswordLookup(options.grid, options.words);

    const normalizedInitial: CrosswordEntriesMap = Array.isArray(
        options.initialEntries,
    )
        ? {}
        : { ...options.initialEntries };

    const entries = reactive<CrosswordEntriesMap>(normalizedInitial);
    const checkMarks = reactive<Record<string, CrosswordCellFeedback>>({});
    const hintCells = reactive<Record<string, boolean>>({});
    const revealed = ref<boolean>(options.initialRevealed ?? false);

    const firstWord = lookup.orderedWords[0] ?? null;
    const selectedCell = ref<string | null>(
        firstWord
            ? toCellKey(firstWord.row, firstWord.col)
            : (options.grid.cells[0]?.key ?? null),
    );
    const activeDirection = ref<CrosswordDirection>(
        firstWord?.direction ?? 'mendatar',
    );

    const activeWord = computed<CrosswordWordSpec | null>(() =>
        getActiveWordAt(lookup, selectedCell.value, activeDirection.value),
    );

    const activeWordCellSet = computed<Set<string>>(() => {
        if (!activeWord.value) {
            return new Set();
        }
        return new Set(lookup.cellsByWordId[activeWord.value.id] ?? []);
    });

    const filledCount = computed<number>(() => Object.keys(entries).length);
    const totalCells = computed<number>(() => lookup.grid.cells.length);

    const clearAllFeedback = () => {
        for (const key of Object.keys(checkMarks)) {
            delete checkMarks[key];
        }
    };

    const clearAllHintMarks = () => {
        for (const key of Object.keys(hintCells)) {
            delete hintCells[key];
        }
    };

    const selectCell = (cellKey: string): boolean => {
        const next = resolveSelectCell(
            lookup,
            selectedCell.value,
            activeDirection.value,
            cellKey,
        );
        if (!next) {
            return false;
        }
        selectedCell.value = next.cellKey;
        activeDirection.value = next.direction;
        return true;
    };

    const selectWord = (word: CrosswordWordSpec): boolean => {
        const startKey = toCellKey(word.row, word.col);
        if (!lookup.activeCellsByKey[startKey]) {
            return false;
        }
        activeDirection.value = word.direction;
        selectedCell.value = startKey;
        return true;
    };

    const toggleDirection = (): void => {
        activeDirection.value = resolveDirectionToggle(
            lookup,
            selectedCell.value,
            activeDirection.value,
        );
    };

    const moveWord = (delta: 1 | -1): CrosswordWordSpec | null => {
        const nextWord = resolveNextWord(lookup, activeWord.value, delta);
        if (!nextWord) {
            return null;
        }
        selectWord(nextWord);
        return nextWord;
    };

    const moveByArrow = (arrowKey: ArrowDirectionKey): boolean => {
        const next = resolveArrowMove(
            lookup,
            selectedCell.value,
            activeDirection.value,
            arrowKey,
        );
        if (!next) {
            return false;
        }
        selectedCell.value = next.cellKey;
        activeDirection.value = next.direction;
        return true;
    };

    const typeLetter = (
        rawLetter: string,
    ): { cellKey: string; value: string } | null => {
        if (revealed.value) {
            return null;
        }

        const result = resolveLetterInput(
            lookup,
            selectedCell.value,
            activeDirection.value,
            rawLetter,
        );
        if (!result) {
            return null;
        }

        entries[result.cellKey] = result.letter;
        delete checkMarks[result.cellKey];
        delete hintCells[result.cellKey];
        selectedCell.value = result.nextCell;

        return {
            cellKey: result.cellKey,
            value: result.letter,
        };
    };

    const handleBackspace = (): { cellKey: string; value: null } | null => {
        if (revealed.value) {
            return null;
        }

        const result = resolveBackspace(
            lookup,
            selectedCell.value,
            activeDirection.value,
            entries,
        );
        if (!result) {
            return null;
        }

        selectedCell.value = result.nextCell;

        if (!result.clearedCell) {
            return null;
        }

        delete entries[result.clearedCell];
        delete checkMarks[result.clearedCell];
        delete hintCells[result.clearedCell];

        return {
            cellKey: result.clearedCell,
            value: null,
        };
    };

    const applyCheckResult = (
        correctCells: string[],
        incorrectCells: string[],
    ): void => {
        clearAllFeedback();
        for (const key of correctCells) {
            if (lookup.activeCellsByKey[key]) {
                checkMarks[key] = 'correct';
            }
        }
        for (const key of incorrectCells) {
            if (lookup.activeCellsByKey[key]) {
                checkMarks[key] = 'wrong';
            }
        }
    };

    const applyHintLetter = (cellKey: string, letter: string): void => {
        entries[cellKey] = letter.toUpperCase();
        delete checkMarks[cellKey];
        hintCells[cellKey] = true;
    };

    const replaceAllEntries = (
        nextEntries: CrosswordEntriesMap | [],
        isRevealed: boolean,
    ): void => {
        for (const key of Object.keys(entries)) {
            delete entries[key];
        }
        if (!Array.isArray(nextEntries)) {
            for (const [key, val] of Object.entries(nextEntries)) {
                if (lookup.activeCellsByKey[key] && val) {
                    entries[key] = val.toUpperCase();
                }
            }
        }
        revealed.value = isRevealed;
        clearAllFeedback();
        if (!isRevealed) {
            clearAllHintMarks();
        }
    };

    return {
        lookup,
        entries,
        checkMarks,
        hintCells,
        revealed,
        selectedCell,
        activeDirection,
        activeWord,
        activeWordCellSet,
        filledCount,
        totalCells,
        selectCell,
        selectWord,
        toggleDirection,
        moveWord,
        moveByArrow,
        typeLetter,
        handleBackspace,
        applyCheckResult,
        applyHintLetter,
        replaceAllEntries,
    };
}
