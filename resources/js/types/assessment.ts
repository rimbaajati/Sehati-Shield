export type AssessmentKind = 'pretest' | 'posttest';

export type AssessmentItemData = {
    item_number: number;
    statement: string;
    order: number;
};

export type AssessmentScale = {
    min: number;
    max: number;
    labels: string[];
};

export type AssessmentAnswersMap = Record<number, number>;

export type AutosaveStatus = 'idle' | 'saving' | 'saved' | 'error';
