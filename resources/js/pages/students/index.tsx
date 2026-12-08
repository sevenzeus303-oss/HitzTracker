import { Head, Link, router, useForm } from '@inertiajs/react';
import {
    Award,
    CheckCircle2,
    IdCard,
    Mail,
    Pencil,
    Plus,
    RotateCcw,
    Search,
    UserCheck,
    Users,
    UserX,
} from 'lucide-react';
import type { FormEvent } from 'react';
import { useState } from 'react';
import InputError from '@/components/input-error';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { dashboard } from '@/routes';
import portfolio from '@/routes/portfolio';
import studentsRoutes from '@/routes/students';
import type { Paginated, StudentItem } from '@/types';

type Props = {
    students: Paginated<StudentItem>;
    filters: {
        q: string;
    };
    stats: {
        total: number;
        active: number;
        inactive: number;
    };
};

type CreateStudentForm = {
    name: string;
    email: string;
    nim: string;
    prodi: string;
    angkatan: string;
    phone: string;
    password: string;
};

type EditStudentForm = {
    prodi: string;
    angkatan: string;
    phone: string;
    password: string;
};

const emptyCreateForm: CreateStudentForm = {
    name: '',
    email: '',
    nim: '',
    prodi: '',
    angkatan: '',
    phone: '',
    password: 'password',
};

const paginationLabel = (label: string) => {
    if (label.includes('Previous') || label.includes('pagination.previous')) {
        return '‹ Sebelumnya';
    }
    if (label.includes('Next') || label.includes('pagination.next')) {
        return 'Berikutnya ›';
    }
    return label.replace(/&laquo;|&raquo;/g, '').trim();
};

export default function StudentsIndex({ students, filters, stats }: Props) {
    const [search, setSearch] = useState(filters.q ?? '');
    const [createOpen, setCreateOpen] = useState(false);
    const [editing, setEditing] = useState<StudentItem | null>(null);

    const createForm = useForm<CreateStudentForm>({ ...emptyCreateForm });
    const editForm = useForm<EditStudentForm>({
        prodi: '',
        angkatan: '',
        phone: '',
        password: '',
    });

    const applySearch = (nextSearch = search) => {
        router.get(
            studentsRoutes.index.url(),
            nextSearch.trim() !== '' ? { q: nextSearch.trim() } : {},
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
            },
        );
    };

    const resetSearch = () => {
        setSearch('');
        router.get(
            studentsRoutes.index.url(),
            {},
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
            },
        );
    };

    const openCreate = () => {
        createForm.setData({ ...emptyCreateForm });
        createForm.clearErrors();
        setCreateOpen(true);
    };

    const openEdit = (student: StudentItem) => {
        setEditing(student);
        editForm.setData({
            prodi: student.prodi ?? '',
            angkatan: student.angkatan ?? '',
            phone: student.phone ?? '',
            password: '',
        });
        editForm.clearErrors();
    };

    const handleCreateSubmit = (event: FormEvent) => {
        event.preventDefault();
        createForm.post(studentsRoutes.store.url(), {
            preserveScroll: true,
            onSuccess: () => {
                setCreateOpen(false);
                createForm.reset();
            },
        });
    };

    const handleEditSubmit = (event: FormEvent) => {
        event.preventDefault();
        if (!editing) {
            return;
        }
        editForm.patch(studentsRoutes.update.url(editing.id), {
            preserveScroll: true,
            onSuccess: () => {
                setEditing(null);
                editForm.reset();
            },
        });
    };

    const handleToggleActive = (student: StudentItem) => {
        router.patch(
            studentsRoutes.update.url(student.id),
            { is_active: !student.is_active },
            { preserveScroll: true },
        );
    };

    return (
        <>
            <Head title="Mahasiswa | PH Karya PontianakHitz" />

            <div className="flex flex-1 flex-col gap-6 p-4 sm:p-6">
                <div className="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <div className="flex items-center gap-2.5">
                            <Users className="size-6 text-[#1e40af] dark:text-blue-400" />
                            <h1 className="text-xl font-extrabold tracking-tight text-slate-800 sm:text-2xl dark:text-white">
                                Mahasiswa
                            </h1>
                        </div>
                        <p className="mt-1 text-xs text-slate-500 sm:text-sm dark:text-slate-400">
                            Kelola akun, data akademik, status aktif, dan reset
                            password mahasiswa PontianakHitz.
                        </p>
                    </div>

                    <Button
                        size="sm"
                        className="bg-[#1e40af] text-white hover:bg-[#1e3a8a]"
                        onClick={openCreate}
                    >
                        <Plus className="mr-1.5 size-4" />
                        Tambah Mahasiswa
                    </Button>
                </div>

                <div className="grid gap-4 sm:grid-cols-3">
                    <div className="rounded-2xl border border-slate-200 bg-white p-4 shadow-xs dark:border-slate-800 dark:bg-slate-900">
                        <div className="flex items-center gap-3">
                            <span className="flex size-10 items-center justify-center rounded-xl bg-blue-50 text-[#1e40af] dark:bg-blue-950 dark:text-blue-300">
                                <Users className="size-5" />
                            </span>
                            <div>
                                <div className="text-[11px] font-semibold tracking-wide text-slate-400 uppercase">
                                    Total Mahasiswa
                                </div>
                                <div className="text-lg font-extrabold text-slate-800 dark:text-white">
                                    {stats.total}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div className="rounded-2xl border border-slate-200 bg-white p-4 shadow-xs dark:border-slate-800 dark:bg-slate-900">
                        <div className="flex items-center gap-3">
                            <span className="flex size-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 dark:bg-emerald-950 dark:text-emerald-300">
                                <UserCheck className="size-5" />
                            </span>
                            <div>
                                <div className="text-[11px] font-semibold tracking-wide text-slate-400 uppercase">
                                    Aktif
                                </div>
                                <div className="text-lg font-extrabold text-slate-800 dark:text-white">
                                    {stats.active}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div className="rounded-2xl border border-slate-200 bg-white p-4 shadow-xs dark:border-slate-800 dark:bg-slate-900">
                        <div className="flex items-center gap-3">
                            <span className="flex size-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600 dark:bg-amber-950 dark:text-amber-300">
                                <IdCard className="size-5" />
                            </span>
                            <div>
                                <div className="text-[11px] font-semibold tracking-wide text-slate-400 uppercase">
                                    Nonaktif
                                </div>
                                <div className="text-lg font-extrabold text-slate-800 dark:text-white">
                                    {stats.inactive}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <form
                    onSubmit={(e) => {
                        e.preventDefault();
                        applySearch();
                    }}
                    className="flex flex-wrap items-center gap-3 rounded-2xl border border-slate-200 bg-white p-3 shadow-xs dark:border-slate-800 dark:bg-slate-900"
                >
                    <div className="relative min-w-60 flex-1">
                        <Search className="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-slate-400" />
                        <Input
                            value={search}
                            onChange={(e) => setSearch(e.target.value)}
                            placeholder="Cari nama mahasiswa atau NIM..."
                            className="pl-9"
                        />
                    </div>

                    <Button type="submit" variant="outline">
                        <Search className="mr-1.5 size-4" />
                        Cari
                    </Button>

                    {search.trim() !== '' && (
                        <Button
                            type="button"
                            variant="ghost"
                            onClick={resetSearch}
                        >
                            <RotateCcw className="mr-1.5 size-4" />
                            Reset
                        </Button>
                    )}
                </form>

                <div className="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs dark:border-slate-800 dark:bg-slate-900">
                    <div className="overflow-x-auto">
                        <table className="w-full min-w-[48rem] text-left text-sm">
                            <thead className="border-b border-slate-200 bg-slate-50/70 text-[11px] font-bold tracking-wide text-slate-500 uppercase dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-400">
                                <tr>
                                    <th className="px-4 py-3">
                                        Akun Mahasiswa
                                    </th>
                                    <th className="px-4 py-3">NIM</th>
                                    <th className="px-4 py-3">Program Studi</th>
                                    <th className="px-4 py-3 text-center">
                                        Karya
                                    </th>
                                    <th className="px-4 py-3">Status</th>
                                    <th className="px-4 py-3 text-right">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-100 dark:divide-slate-800">
                                {students.data.length === 0 ? (
                                    <tr>
                                        <td
                                            colSpan={6}
                                            className="px-4 py-12 text-center text-sm text-slate-500 dark:text-slate-400"
                                        >
                                            Belum ada mahasiswa yang cocok
                                            dengan pencarian.
                                        </td>
                                    </tr>
                                ) : (
                                    students.data.map((student) => (
                                        <tr
                                            key={student.id}
                                            className="transition hover:bg-slate-50/70 dark:hover:bg-slate-800/40"
                                        >
                                            <td className="px-4 py-3.5">
                                                <div className="font-semibold text-slate-800 dark:text-white">
                                                    {student.name}
                                                </div>
                                                <div className="mt-0.5 flex items-center gap-1 text-[11px] text-slate-500 dark:text-slate-400">
                                                    <Mail className="size-3" />
                                                    {student.email}
                                                </div>
                                            </td>
                                            <td className="px-4 py-3.5 font-mono text-xs whitespace-nowrap text-slate-600 dark:text-slate-300">
                                                {student.nim}
                                            </td>
                                            <td className="px-4 py-3.5 text-slate-600 dark:text-slate-300">
                                                {student.prodi ?? '—'}
                                                {student.angkatan && (
                                                    <span className="text-xs text-slate-400">
                                                        {' '}
                                                        · {student.angkatan}
                                                    </span>
                                                )}
                                            </td>
                                            <td className="px-4 py-3.5 text-center">
                                                <span className="inline-flex min-w-8 justify-center rounded-lg bg-blue-50 px-2.5 py-0.5 text-xs font-bold text-[#1e40af] dark:bg-blue-950/60 dark:text-blue-300">
                                                    {student.works_count}
                                                </span>
                                            </td>
                                            <td className="px-4 py-3.5">
                                                <Badge
                                                    variant="secondary"
                                                    className={
                                                        student.is_active
                                                            ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300'
                                                            : 'bg-amber-50 text-amber-700 dark:bg-amber-950 dark:text-amber-300'
                                                    }
                                                >
                                                    {student.is_active
                                                        ? 'Aktif'
                                                        : 'Nonaktif'}
                                                </Badge>
                                            </td>
                                            <td className="px-4 py-3.5">
                                                <div className="flex items-center justify-end gap-1.5">
                                                    <Button
                                                        variant="outline"
                                                        size="sm"
                                                        asChild
                                                    >
                                                        <Link
                                                            href={portfolio.show(
                                                                student.id,
                                                            )}
                                                        >
                                                            <Award className="mr-1 size-3.5" />
                                                            Portofolio
                                                        </Link>
                                                    </Button>

                                                    <Button
                                                        type="button"
                                                        size="icon"
                                                        variant="ghost"
                                                        title="Edit data & reset password"
                                                        onClick={() =>
                                                            openEdit(student)
                                                        }
                                                    >
                                                        <Pencil className="size-4" />
                                                    </Button>

                                                    <Button
                                                        type="button"
                                                        size="sm"
                                                        variant="ghost"
                                                        onClick={() =>
                                                            handleToggleActive(
                                                                student,
                                                            )
                                                        }
                                                        className={
                                                            student.is_active
                                                                ? 'text-amber-600 hover:bg-amber-50 hover:text-amber-700 dark:text-amber-400'
                                                                : 'text-emerald-700 hover:bg-emerald-50 hover:text-emerald-800 dark:text-emerald-300'
                                                        }
                                                    >
                                                        {student.is_active ? (
                                                            <>
                                                                <UserX className="mr-1 size-3.5" />
                                                                Nonaktifkan
                                                            </>
                                                        ) : (
                                                            <>
                                                                <CheckCircle2 className="mr-1 size-3.5" />
                                                                Aktifkan
                                                            </>
                                                        )}
                                                    </Button>
                                                </div>
                                            </td>
                                        </tr>
                                    ))
                                )}
                            </tbody>
                        </table>
                    </div>

                    <div className="flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 px-4 py-3 dark:border-slate-800">
                        <p className="text-xs text-slate-500 dark:text-slate-400">
                            Menampilkan {students.from ?? 0}–{students.to ?? 0}{' '}
                            dari {students.total} mahasiswa
                        </p>

                        {students.last_page > 1 && (
                            <div className="flex flex-wrap items-center gap-1">
                                {students.links.map((link, index) =>
                                    link.url ? (
                                        <Link
                                            key={`${link.label}-${index}`}
                                            href={link.url}
                                            preserveScroll
                                            preserveState
                                            className={`rounded-lg border px-3 py-1.5 text-xs font-semibold transition ${
                                                link.active
                                                    ? 'border-[#1e40af] bg-[#1e40af] text-white'
                                                    : 'border-slate-200 bg-white text-slate-600 hover:border-blue-300 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300'
                                            }`}
                                        >
                                            {paginationLabel(link.label)}
                                        </Link>
                                    ) : (
                                        <span
                                            key={`${link.label}-${index}`}
                                            className="rounded-lg border border-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-300 dark:border-slate-800 dark:text-slate-600"
                                        >
                                            {paginationLabel(link.label)}
                                        </span>
                                    ),
                                )}
                            </div>
                        )}
                    </div>
                </div>
            </div>

            <Dialog open={createOpen} onOpenChange={setCreateOpen}>
                <DialogContent className="max-w-lg">
                    <form onSubmit={handleCreateSubmit}>
                        <DialogHeader>
                            <DialogTitle>Tambah Mahasiswa Baru</DialogTitle>
                            <DialogDescription>
                                Buat akun mahasiswa PontianakHitz. Akun langsung
                                aktif dan dapat digunakan untuk login.
                            </DialogDescription>
                        </DialogHeader>

                        <div className="grid gap-3.5 py-4">
                            <div className="grid gap-1.5">
                                <Label htmlFor="create-name">
                                    Nama Lengkap
                                </Label>
                                <Input
                                    id="create-name"
                                    required
                                    value={createForm.data.name}
                                    onChange={(e) =>
                                        createForm.setData(
                                            'name',
                                            e.target.value,
                                        )
                                    }
                                    placeholder="Contoh: Aulia Rahma"
                                />
                                <InputError message={createForm.errors.name} />
                            </div>

                            <div className="grid grid-cols-2 gap-3">
                                <div className="grid gap-1.5">
                                    <Label htmlFor="create-email">Email</Label>
                                    <Input
                                        id="create-email"
                                        type="email"
                                        required
                                        value={createForm.data.email}
                                        onChange={(e) =>
                                            createForm.setData(
                                                'email',
                                                e.target.value,
                                            )
                                        }
                                        placeholder="nama@pontianakhitz.id"
                                    />
                                    <InputError
                                        message={createForm.errors.email}
                                    />
                                </div>

                                <div className="grid gap-1.5">
                                    <Label htmlFor="create-nim">NIM</Label>
                                    <Input
                                        id="create-nim"
                                        required
                                        value={createForm.data.nim}
                                        onChange={(e) =>
                                            createForm.setData(
                                                'nim',
                                                e.target.value,
                                            )
                                        }
                                        placeholder="H10712301"
                                    />
                                    <InputError
                                        message={createForm.errors.nim}
                                    />
                                </div>
                            </div>

                            <div className="grid grid-cols-2 gap-3">
                                <div className="grid gap-1.5">
                                    <Label htmlFor="create-prodi">
                                        Program Studi
                                    </Label>
                                    <Input
                                        id="create-prodi"
                                        value={createForm.data.prodi}
                                        onChange={(e) =>
                                            createForm.setData(
                                                'prodi',
                                                e.target.value,
                                            )
                                        }
                                        placeholder="Ilmu Komunikasi"
                                    />
                                    <InputError
                                        message={createForm.errors.prodi}
                                    />
                                </div>

                                <div className="grid gap-1.5">
                                    <Label htmlFor="create-angkatan">
                                        Angkatan
                                    </Label>
                                    <Input
                                        id="create-angkatan"
                                        maxLength={4}
                                        value={createForm.data.angkatan}
                                        onChange={(e) =>
                                            createForm.setData(
                                                'angkatan',
                                                e.target.value,
                                            )
                                        }
                                        placeholder="2024"
                                    />
                                    <InputError
                                        message={createForm.errors.angkatan}
                                    />
                                </div>
                            </div>

                            <div className="grid grid-cols-2 gap-3">
                                <div className="grid gap-1.5">
                                    <Label htmlFor="create-phone">
                                        No. HP / WhatsApp
                                    </Label>
                                    <Input
                                        id="create-phone"
                                        value={createForm.data.phone}
                                        onChange={(e) =>
                                            createForm.setData(
                                                'phone',
                                                e.target.value,
                                            )
                                        }
                                        placeholder="0812xxxxxxxx"
                                    />
                                    <InputError
                                        message={createForm.errors.phone}
                                    />
                                </div>

                                <div className="grid gap-1.5">
                                    <Label htmlFor="create-password">
                                        Password Awal
                                    </Label>
                                    <Input
                                        id="create-password"
                                        type="text"
                                        required
                                        minLength={8}
                                        value={createForm.data.password}
                                        onChange={(e) =>
                                            createForm.setData(
                                                'password',
                                                e.target.value,
                                            )
                                        }
                                    />
                                    <InputError
                                        message={createForm.errors.password}
                                    />
                                </div>
                            </div>
                        </div>

                        <DialogFooter>
                            <Button
                                type="button"
                                variant="ghost"
                                onClick={() => setCreateOpen(false)}
                            >
                                Batal
                            </Button>
                            <Button
                                type="submit"
                                disabled={createForm.processing}
                                className="bg-[#1e40af] text-white hover:bg-[#1e3a8a]"
                            >
                                {createForm.processing && <Spinner />}
                                Simpan Mahasiswa
                            </Button>
                        </DialogFooter>
                    </form>
                </DialogContent>
            </Dialog>

            <Dialog
                open={editing !== null}
                onOpenChange={(open) => !open && setEditing(null)}
            >
                <DialogContent className="max-w-md">
                    <form onSubmit={handleEditSubmit}>
                        <DialogHeader>
                            <DialogTitle>
                                Edit Mahasiswa · {editing?.name}
                            </DialogTitle>
                            <DialogDescription>
                                Perbarui informasi akademik atau isi password
                                baru untuk mereset akses login mahasiswa.
                            </DialogDescription>
                        </DialogHeader>

                        <div className="grid gap-3.5 py-4">
                            <div className="grid gap-1.5">
                                <Label htmlFor="edit-prodi">
                                    Program Studi
                                </Label>
                                <Input
                                    id="edit-prodi"
                                    value={editForm.data.prodi}
                                    onChange={(e) =>
                                        editForm.setData(
                                            'prodi',
                                            e.target.value,
                                        )
                                    }
                                    placeholder="Ilmu Komunikasi"
                                />
                                <InputError message={editForm.errors.prodi} />
                            </div>

                            <div className="grid grid-cols-2 gap-3">
                                <div className="grid gap-1.5">
                                    <Label htmlFor="edit-angkatan">
                                        Angkatan
                                    </Label>
                                    <Input
                                        id="edit-angkatan"
                                        maxLength={4}
                                        value={editForm.data.angkatan}
                                        onChange={(e) =>
                                            editForm.setData(
                                                'angkatan',
                                                e.target.value,
                                            )
                                        }
                                        placeholder="2024"
                                    />
                                    <InputError
                                        message={editForm.errors.angkatan}
                                    />
                                </div>

                                <div className="grid gap-1.5">
                                    <Label htmlFor="edit-phone">No. HP</Label>
                                    <Input
                                        id="edit-phone"
                                        value={editForm.data.phone}
                                        onChange={(e) =>
                                            editForm.setData(
                                                'phone',
                                                e.target.value,
                                            )
                                        }
                                        placeholder="0812xxxxxxxx"
                                    />
                                    <InputError
                                        message={editForm.errors.phone}
                                    />
                                </div>
                            </div>

                            <div className="grid gap-1.5">
                                <Label htmlFor="edit-password">
                                    Password Baru (Opsional)
                                </Label>
                                <Input
                                    id="edit-password"
                                    type="text"
                                    minLength={8}
                                    value={editForm.data.password}
                                    onChange={(e) =>
                                        editForm.setData(
                                            'password',
                                            e.target.value,
                                        )
                                    }
                                    placeholder="Kosongkan bila tidak ingin diganti"
                                />
                                <InputError
                                    message={editForm.errors.password}
                                />
                            </div>
                        </div>

                        <DialogFooter>
                            <Button
                                type="button"
                                variant="ghost"
                                onClick={() => setEditing(null)}
                            >
                                Batal
                            </Button>
                            <Button
                                type="submit"
                                disabled={editForm.processing}
                                className="bg-[#1e40af] text-white hover:bg-[#1e3a8a]"
                            >
                                {editForm.processing && <Spinner />}
                                Simpan Perubahan
                            </Button>
                        </DialogFooter>
                    </form>
                </DialogContent>
            </Dialog>
        </>
    );
}

StudentsIndex.layout = {
    breadcrumbs: [
        { title: 'Dashboard', href: dashboard() },
        { title: 'Mahasiswa', href: studentsRoutes.index() },
    ],
};
