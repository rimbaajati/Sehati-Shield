export type CrosswordDirection = 'mendatar' | 'menurun';

export type CrosswordCellSpec = {
    key: string;
    row: number;
    col: number;
    number: number | null;
};

export type CrosswordWordSpec = {
    id: number;
    number: number;
    direction: CrosswordDirection;
    length: number;
    row: number;
    col: number;
    clue: string;
};

export type CrosswordGridSpec = {
    rows: number;
    cols: number;
    cells: CrosswordCellSpec[];
};

export type CrosswordFactItem = {
    id: number;
    urutan: number;
    teks: string;
};

export type CrosswordStatus = 'belum' | 'berjalan' | 'selesai';

export type CrosswordEntriesMap = Record<string, string>;

export type CrosswordBoardData = {
    grid: CrosswordGridSpec;
    words: CrosswordWordSpec[];
    entries: CrosswordEntriesMap | [];
    starterClues?: CrosswordEntriesMap;
    status: CrosswordStatus;
    hintsUsed: number;
    hintLimit: number;
    hintsRemaining: number;
    durationSeconds?: number;
    revealed: boolean;
    completed: boolean;
    facts: CrosswordFactItem[];
};

export type CrosswordCellFeedback = 'correct' | 'wrong';
