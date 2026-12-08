export type WorkStatusValue = 'approved' | 'rejected';

export type WorkTypeValue =
    | 'artikel_berita'
    | 'konten_berita'
    | 'desain_poster'
    | 'dokumentasi'
    | 'lainnya';

export type WorkTypeOption = {
    value: WorkTypeValue;
    label: string;
};

export type PeriodItem = {
    id: number;
    name: string;
    starts_on: string;
    ends_on: string;
    starts_on_formatted: string;
    ends_on_formatted: string;
    is_active: boolean;
    works_count?: number;
};

export type StudentItem = {
    id: number;
    nim: string;
    name: string;
    email: string;
    prodi: string | null;
    angkatan: string | null;
    phone: string | null;
    is_active: boolean;
    works_count: number;
};

export type WorkItem = {
    id: number;
    title: string;
    type: WorkTypeValue;
    type_label: string;
    platform: string;
    url: string;
    published_at: string | null;
    published_at_formatted: string | null;
    notes: string | null;
    status: WorkStatusValue;
    status_label: string;
    review_note: string | null;
    period: {
        id: number;
        name: string;
    } | null;
    student?: {
        id: number;
        nim: string;
        name: string;
    };
};

export type PaginationLink = {
    url: string | null;
    label: string;
    active: boolean;
};

export type Paginated<T> = {
    data: T[];
    current_page: number;
    last_page: number;
    from: number | null;
    to: number | null;
    total: number;
    links: PaginationLink[];
};
