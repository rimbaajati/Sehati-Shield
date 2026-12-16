export type JourneyStepStatus = 'selesai' | 'berjalan' | 'terkunci';

export type JourneyStepKey = 'pretest' | 'modul' | 'crossword' | 'posttest';

export type JourneyStep = {
    key: JourneyStepKey;
    label: string;
    status: JourneyStepStatus;
    lockedReason: string | null;
    href: string;
    progressText: string;
};

export type ModuleJourneyItem = {
    number: number;
    title: string;
    status: JourneyStepStatus;
    bestQuizScore: number | null;
    lockedReason: string | null;
    href: string;
    durasiBacaMenit: number;
    posisi: number;
    jumlahKartu: number;
    jumlahSoal: number;
    skorTerbaik: number | null;
    skorPercobaanPertama: number | null;
};

export type JourneyStatus = {
    steps: JourneyStep[];
    modules: ModuleJourneyItem[];
    progressPercent: number;
    pretestTerkirim: boolean;
    posttestTerkirim: boolean;
    semuaModulSelesai: boolean;
    crosswordSelesai: boolean;
};

export type JourneySummary = {
    progressPercent: number;
    pretestTerkirim: boolean;
    posttestTerkirim: boolean;
    semuaModulSelesai: boolean;
    crosswordSelesai: boolean;
};
