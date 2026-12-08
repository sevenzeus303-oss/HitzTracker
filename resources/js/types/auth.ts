export type UserRole = 'pengurus' | 'mahasiswa';

export type StudentProfile = {
    id: number;
    nim: string;
    prodi: string | null;
    angkatan: string | null;
    phone: string | null;
    is_active: boolean;
};

export type User = {
    id: number;
    name: string;
    email: string;
    role: UserRole;
    role_label: string;
    student: StudentProfile | null;
};

export type Auth = {
    user: User | null;
};
