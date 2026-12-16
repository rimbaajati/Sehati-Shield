import type { CartoonIconName } from '@/components/CartoonIcon.vue';

export type AdminNavItem = {
    key: string;
    label: string;
    href: string;
    icon: CartoonIconName;
};

export type AdminShared = {
    nav: AdminNavItem[];
};

export type AdminPaginationLink = {
    url: string | null;
    label: string;
    active: boolean;
};

export type AdminPage<T> = {
    data: T[];
    links: AdminPaginationLink[];
    total: number;
    from?: number | null;
    to?: number | null;
};

export type AdminOverview = {
    totalPeserta: number;
    pesertaConsent: number;
    pesertaBelumConsent: number;
    pretestTerkirim: number;
    posttestTerkirim: number;
    crosswordSelesai: number;
    modulSelesaiTotal: number;
    pesertaSelesaiPenuh: number;
};

export type AdminFunnelItem = {
    key: string;
    label: string;
    jumlah: number;
    persen: number;
};

export type AdminSelfEfficacy = {
    pretestRata: number | null;
    posttestRata: number | null;
    selisihRata: number | null;
    jumlahPasangan: number;
};

export type AdminModuleReport = {
    modul: number;
    selesai: number;
    rata_percobaan_pertama: number | null;
    rata_terbaik: number | null;
};

export type AdminClassReport = {
    class_id: number;
    nama_kelas: string;
    guru: string | null;
    jumlah_peserta: number;
    consent: number;
    pretest: number;
    modul_selesai: number;
    tts: number;
    posttest: number;
    pretest_rata: number | null;
    posttest_rata: number | null;
    selisih_rata: number | null;
};

export type AdminParticipantRow = {
    id: number;
    kode: string;
    username: string;
    nickname: string;
    kelas: string | null;
    terdaftar: string | null;
    consent: boolean;
    progres: number;
    pretest: boolean;
    modul_selesai: number;
    tts: boolean;
    posttest: boolean;
};

export type AdminFilters = {
    from?: string | null;
    to?: string | null;
    class_id?: number | null;
    q?: string | null;
    status?: string | null;
    action?: string | null;
    sort?: string | null;
};
