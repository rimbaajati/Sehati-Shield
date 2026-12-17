export type UserRole = 'peserta' | 'guru' | 'admin';

export type User = {
    id: number;
    name: string;
    username: string;
    role: UserRole;
    class_id: number | null;
    hpv_vaccination_history?: 'pernah' | 'belum_pernah' | null;
    email: string | null;
    has_consent?: boolean;
    created_at: string;
    updated_at: string;
};

export type Auth = {
    user: User | null;
};
