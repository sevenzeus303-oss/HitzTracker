import { Head, Link, router, usePage } from '@inertiajs/react';
import {
    CheckCircle2,
    Download,
    ExternalLink,
    FileText,
    Plus,
    RotateCcw,
    Search,
    Trash2,
    XCircle,
} from 'lucide-react';
import { useState } from 'react';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { dashboard } from '@/routes';
import exportRoutes from '@/routes/export';
import worksRoutes from '@/routes/works';
import type { Paginated, WorkItem, WorkTypeOption } from '@/types';

type Props = {
    works: Paginated<WorkItem>;
    periods: { id: number; name: string }[];
    students: { id: number; nim: string; name: string }[];
    types: WorkTypeOption[];
    filters: {
        q: string;
        period: string;
        type: string;
        student: string;
    };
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

export default function WorksIndex({
    works,
    periods,
    students,
    types,
    filters,
}: Props) {
    const { auth } = usePage().props;
    const isPengurus = auth.user?.role === 'pengurus';

    const [search, setSearch] = useState(filters.q ?? '');
    const [periodFilter, setPeriodFilter] = useState(filters.period || 'all');
    const [typeFilter, setTypeFilter] = useState(filters.type || 'all');
    const [studentFilter, setStudentFilter] = useState(
        filters.student || 'all',
    );

    const applyFilters = (
        nextSearch = search,
        nextPeriod = periodFilter,
        nextType = typeFilter,
        nextStudent = studentFilter,
    ) => {
        router.get(
            worksRoutes.index.url(),
            {
                ...(nextSearch.trim() !== '' ? { q: nextSearch.trim() } : {}),
                ...(nextPeriod !== 'all' ? { period: nextPeriod } : {}),
                ...(nextType !== 'all' ? { type: nextType } : {}),
                ...(isPengurus && nextStudent !== 'all'
                    ? { student: nextStudent }
                    : {}),
            },
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
            },
        );
    };

    const resetFilters = () => {
        setSearch('');
        setPeriodFilter('all');
        setTypeFilter('all');
        setStudentFilter('all');

        router.get(
            worksRoutes.index.url(),
            {},
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
            },
        );
    };

    const hasActiveFilters =
        search.trim() !== '' ||
        periodFilter !== 'all' ||
        typeFilter !== 'all' ||
        (isPengurus && studentFilter !== 'all');

    const handleToggleStatus = (work: WorkItem) => {
        const nextStatus = work.status === 'approved' ? 'rejected' : 'approved';
        router.patch(
            worksRoutes.status.url(work.id),
            { status: nextStatus },
            { preserveScroll: true },
        );
    };

    const handleDelete = (work: WorkItem) => {
        if (!window.confirm(`Hapus karya "${work.title}"?`)) {
            return;
        }
        router.delete(worksRoutes.destroy.url(work.id), {
            preserveScroll: true,
        });
    };

    const exportHref = exportRoutes.works.url({
        query: {
            ...(periodFilter !== 'all' ? { period: periodFilter } : {}),
            ...(studentFilter !== 'all' ? { student: studentFilter } : {}),
        },
    });

    return (
        <>
            <Head title="Daftar Karya | PH Karya PontianakHitz" />

            <div className="flex flex-1 flex-col gap-6 p-4 sm:p-6">
                <div className="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <div className="flex flex-wrap items-center gap-2.5">
                            <FileText className="size-6 text-[#1e40af] dark:text-blue-400" />
                            <h1 className="text-xl font-extrabold tracking-tight text-slate-800 sm:text-2xl dark:text-white">
                                Daftar Karya
                            </h1>
                            <span className="rounded-full bg-emerald-600 px-2.5 py-0.5 text-xs font-bold text-white">
                                {works.total} Karya
                            </span>
                        </div>
                        <p className="mt-1 text-xs text-slate-500 sm:text-sm dark:text-slate-400">
                            {isPengurus
                                ? 'Kelola dan validasi seluruh karya publikasi mahasiswa PontianakHitz.'
                                : 'Arsip karya kreatif dan publikasi yang sudah kamu kumpulkan.'}
                        </p>
                    </div>

                    {isPengurus ? (
                        <Button variant="outline" size="sm" asChild>
                            <a href={exportHref}>
                                <Download className="mr-1.5 size-4" />
                                Export CSV
                            </a>
                        </Button>
                    ) : (
                        <Button
                            size="sm"
                            className="bg-[#1e40af] text-white hover:bg-[#1e3a8a]"
                            asChild
                        >
                            <Link href={worksRoutes.create()}>
                                <Plus className="mr-1.5 size-4" />
                                Tambah Karya
                            </Link>
                        </Button>
                    )}
                </div>

                <form
                    onSubmit={(e) => {
                        e.preventDefault();
                        applyFilters();
                    }}
                    className="flex flex-wrap items-center gap-3 rounded-2xl border border-slate-200 bg-white p-3 shadow-xs dark:border-slate-800 dark:bg-slate-900"
                >
                    <div className="relative min-w-60 flex-1">
                        <Search className="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-slate-400" />
                        <Input
                            value={search}
                            onChange={(e) => setSearch(e.target.value)}
                            placeholder="Cari judul karya..."
                            className="pl-9"
                        />
                    </div>

                    <Select
                        value={periodFilter}
                        onValueChange={(value) => {
                            setPeriodFilter(value);
                            applyFilters(
                                search,
                                value,
                                typeFilter,
                                studentFilter,
                            );
                        }}
                    >
                        <SelectTrigger className="w-44">
                            <SelectValue placeholder="Semua Periode" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem value="all">Semua Periode</SelectItem>
                            {periods.map((period) => (
                                <SelectItem
                                    key={period.id}
                                    value={String(period.id)}
                                >
                                    {period.name}
                                </SelectItem>
                            ))}
                        </SelectContent>
                    </Select>

                    <Select
                        value={typeFilter}
                        onValueChange={(value) => {
                            setTypeFilter(value);
                            applyFilters(
                                search,
                                periodFilter,
                                value,
                                studentFilter,
                            );
                        }}
                    >
                        <SelectTrigger className="w-44">
                            <SelectValue placeholder="Semua Jenis" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem value="all">Semua Jenis</SelectItem>
                            {types.map((type) => (
                                <SelectItem key={type.value} value={type.value}>
                                    {type.label}
                                </SelectItem>
                            ))}
                        </SelectContent>
                    </Select>

                    {isPengurus && (
                        <Select
                            value={studentFilter}
                            onValueChange={(value) => {
                                setStudentFilter(value);
                                applyFilters(
                                    search,
                                    periodFilter,
                                    typeFilter,
                                    value,
                                );
                            }}
                        >
                            <SelectTrigger className="w-52">
                                <SelectValue placeholder="Semua Mahasiswa" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="all">
                                    Semua Mahasiswa
                                </SelectItem>
                                {students.map((student) => (
                                    <SelectItem
                                        key={student.id}
                                        value={String(student.id)}
                                    >
                                        {student.name} ({student.nim})
                                    </SelectItem>
                                ))}
                            </SelectContent>
                        </Select>
                    )}

                    <Button type="submit" variant="outline">
                        <Search className="mr-1.5 size-4" />
                        Cari
                    </Button>

                    {hasActiveFilters && (
                        <Button
                            type="button"
                            variant="ghost"
                            onClick={resetFilters}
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
                                    <th className="px-4 py-3">Karya</th>
                                    {isPengurus && (
                                        <th className="px-4 py-3">Mahasiswa</th>
                                    )}
                                    <th className="px-4 py-3">Jenis</th>
                                    <th className="px-4 py-3">Terbit</th>
                                    <th className="px-4 py-3">Status</th>
                                    <th className="px-4 py-3 text-right">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-100 dark:divide-slate-800">
                                {works.data.length === 0 ? (
                                    <tr>
                                        <td
                                            colSpan={isPengurus ? 6 : 5}
                                            className="px-4 py-12 text-center text-sm text-slate-500 dark:text-slate-400"
                                        >
                                            Belum ada karya yang cocok dengan
                                            filter ini.
                                        </td>
                                    </tr>
                                ) : (
                                    works.data.map((work) => (
                                        <tr
                                            key={work.id}
                                            className="transition hover:bg-slate-50/70 dark:hover:bg-slate-800/40"
                                        >
                                            <td className="px-4 py-3.5">
                                                <a
                                                    href={work.url}
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                    className="font-semibold text-slate-800 transition hover:text-[#1e40af] dark:text-white dark:hover:text-blue-400"
                                                >
                                                    {work.title}
                                                </a>
                                                <p className="mt-0.5 text-xs text-slate-500 dark:text-slate-400">
                                                    {work.platform}
                                                    {work.period
                                                        ? ` · ${work.period.name}`
                                                        : ''}
                                                </p>
                                            </td>

                                            {isPengurus && (
                                                <td className="px-4 py-3.5">
                                                    <div className="font-semibold text-slate-800 dark:text-white">
                                                        {work.student?.name}
                                                    </div>
                                                    <div className="font-mono text-xs text-slate-500 dark:text-slate-400">
                                                        {work.student?.nim}
                                                    </div>
                                                </td>
                                            )}

                                            <td className="px-4 py-3.5 whitespace-nowrap">
                                                <Badge
                                                    variant="secondary"
                                                    className="bg-blue-50 text-[#1e40af] dark:bg-blue-950 dark:text-blue-300"
                                                >
                                                    {work.type_label}
                                                </Badge>
                                            </td>

                                            <td className="px-4 py-3.5 whitespace-nowrap text-slate-600 dark:text-slate-300">
                                                {work.published_at_formatted}
                                            </td>

                                            <td className="px-4 py-3.5">
                                                <Badge
                                                    variant="secondary"
                                                    className={
                                                        work.status ===
                                                        'approved'
                                                            ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300'
                                                            : 'bg-rose-50 text-rose-700 dark:bg-rose-950 dark:text-rose-300'
                                                    }
                                                >
                                                    {work.status_label}
                                                </Badge>
                                                {work.status === 'rejected' &&
                                                    work.review_note && (
                                                        <p className="mt-1 text-xs text-rose-600 dark:text-rose-400">
                                                            {work.review_note}
                                                        </p>
                                                    )}
                                            </td>

                                            <td className="px-4 py-3.5">
                                                <div className="flex items-center justify-end gap-1.5">
                                                    <Button
                                                        variant="outline"
                                                        size="sm"
                                                        asChild
                                                    >
                                                        <a
                                                            href={work.url}
                                                            target="_blank"
                                                            rel="noopener noreferrer"
                                                        >
                                                            <ExternalLink className="mr-1 size-3.5" />
                                                            Buka
                                                        </a>
                                                    </Button>

                                                    {isPengurus && (
                                                        <Button
                                                            type="button"
                                                            variant="outline"
                                                            size="sm"
                                                            onClick={() =>
                                                                handleToggleStatus(
                                                                    work,
                                                                )
                                                            }
                                                            className={
                                                                work.status ===
                                                                'approved'
                                                                    ? 'border-rose-200 text-rose-600 hover:bg-rose-50 dark:border-rose-900 dark:text-rose-400'
                                                                    : 'border-emerald-200 text-emerald-700 hover:bg-emerald-50 dark:border-emerald-900 dark:text-emerald-300'
                                                            }
                                                        >
                                                            {work.status ===
                                                            'approved' ? (
                                                                <>
                                                                    <XCircle className="mr-1 size-3.5" />
                                                                    Tandai tidak
                                                                    valid
                                                                </>
                                                            ) : (
                                                                <>
                                                                    <CheckCircle2 className="mr-1 size-3.5" />
                                                                    Validkan
                                                                </>
                                                            )}
                                                        </Button>
                                                    )}

                                                    <Button
                                                        type="button"
                                                        variant="ghost"
                                                        size="icon"
                                                        title="Hapus karya"
                                                        className="text-rose-600 hover:text-rose-700"
                                                        onClick={() =>
                                                            handleDelete(work)
                                                        }
                                                    >
                                                        <Trash2 className="size-4" />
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
                            Menampilkan {works.from ?? 0}–{works.to ?? 0} dari{' '}
                            {works.total} karya
                        </p>

                        {works.last_page > 1 && (
                            <div className="flex flex-wrap items-center gap-1">
                                {works.links.map((link, index) =>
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
        </>
    );
}

WorksIndex.layout = {
    breadcrumbs: [
        { title: 'Dashboard', href: dashboard() },
        { title: 'Daftar Karya', href: worksRoutes.index() },
    ],
};
