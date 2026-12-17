export type ModuleCardData = {
    card_number: number;
    title: string;
    body: string;
    key_points: string[];
};

export type ModuleReaderData = {
    number: number;
    title: string;
    description: string | null;
    estimatedMinutes: number;
    status: 'selesai' | 'berjalan';
    isCompleted: boolean;
    lastCard: number;
    furthestCard: number;
    totalCards: number;
    questionCount: number;
    bestQuizScore: number | null;
    firstQuizScore: number | null;
    attemptCount: number;
    canStartQuiz: boolean;
    cards: ModuleCardData[];
};
