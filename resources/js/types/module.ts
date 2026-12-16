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

export type QuizQuestionPublic = {
    id: number;
    question_number: number;
    question: string;
    options: string[];
};

export type QuizResultItem = {
    id: number;
    question_number: number;
    question: string;
    options: string[];
    user_answer_index: number | null;
    correct_index: number;
    is_correct: boolean;
    explanation: string;
};

export type QuizResultData = {
    moduleNumber: number;
    moduleTitle: string;
    score: number;
    totalQuestions: number;
    bestScore: number;
    firstScore: number;
    attemptCount: number;
    questions: QuizResultItem[];
    nextModuleNumber: number | null;
    ttsUnlocked: boolean;
};
