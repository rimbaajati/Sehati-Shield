export type MiniGameStats = {
    completed: boolean;
    bestScore: number | null;
    total: number | null;
    bestMoves: number | null;
    plays: number;
};

export type TtsHubSummary = {
    completedModules: number;
    totalModules: number;
    lockedBeforePretest: boolean;
};

export type CrosswordFullSummary = {
    completed: boolean;
    correctWords: number;
    totalWords: number;
};

export type EnabledGamesMap = {
    crossword_full: boolean;
    myth_fact: boolean;
    memory_match: boolean;
    healthy_shield: boolean;
};

export type MythFactItem = {
    id: number;
    statement: string;
    isFact: boolean;
    explanation: string;
    category: string;
};

export type MemoryMatchPair = {
    id: string;
    term: string;
    meaning: string;
};

export type HealthyShieldItem = {
    id: number;
    label: string;
    isShield: boolean;
    explanation: string;
};
