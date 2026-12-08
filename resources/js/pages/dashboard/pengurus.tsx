import { Head, Link, usePage } from '@inertiajs/react';
import {
    ArrowRight,
    Award,
    BookOpen,
    CalendarDays,
    ChevronRight,
    ClipboardList,
    Download,
    FileText,
    Hand,
    Mail,
    Plus,
    Users,
} from 'lucide-react';
import { Badge } from '@/components/ui/badge';
import { useInitials } from '@/hooks/use-initials';
import { dashboard } from '@/routes';
import exportRoutes from '@/routes/export';
import periods from '@/routes/periods';
import portfolio from '@/routes/portfolio';
import studentsRoutes from '@/routes/students';
import works from '@/routes/works';
import type { PeriodItem, StudentItem, WorkItem } from '@/types';

type Props = {
    students: StudentItem[];
    stats: {
        students: number;
        works: number;
        works_this_month: number;
        with_portfolio: number;
    };
    recentWorks: WorkItem[];
    activePeriod: PeriodItem | null;
    currentMonthLabel: string;
};

export default function PengurusDashboard({
    students,
    stats,
    recentWorks,
    activePeriod,
    currentMonthLabel,
}: Props) {
    const { auth } = usePage().props;
    const getInitials = useInitials();
    const user = auth.user;

    const exportHref = exportRoutes.works.url(
        activePeriod ? { query: { period: activePeriod.id } } : undefined,
    );

    return (
        <>
            <Head title="Dashboard Pengurus | PH Karya PontianakHitz" />

            <div className="flex flex-1 flex-col gap-6 p-4 sm:p-6">
                <div className="flex flex-wrap items-center justify-between gap-4 rounded-2xl bg-gradient-to-r from-[#1e3a8a] via-[#1e40af] to-[#2563eb] px-6 py-4 text-white shadow-sm">
                    <div className="flex items-center gap-4">
                        <div className="flex size-11 shrink-0 items-center justify-center rounded-full bg-white/15 text-amber-300">
                            <Hand className="size-5" />
                        </div>
                        <div>
                            <div className="text-[11px] font-semibold tracking-wider text-blue-200 uppercase">
                                Dashboard Pengurus
                            </div>
                            <h1 className="text-base font-bold tracking-tight sm:text-lg">
                                Selamat Datang,{' '}
                                <span className="uppercase">{user?.name}</span>
                            </h1>
                            <div className="mt-0.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-blue-100">
                                <span className="inline-flex items-center gap-1">
                                    <Mail className="size-3.5" />
                                    Email: <strong>{user?.email}</strong>
                                </span>
                                <span>•</span>
                                <span className="inline-flex items-center gap-1">
                                    <CalendarDays className="size-3.5" />
                                    Periode:{' '}
                                    <strong>
                                        {activePeriod?.name ?? 'Belum Aktif'}
                                    </strong>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div className="flex flex-wrap items-center gap-2">
                        <Link
                            href={studentsRoutes.index()}
                            className="inline-flex items-center gap-1.5 rounded-lg bg-white px-4 py-2 text-xs font-semibold text-[#1e3a8a] shadow-xs transition hover:bg-blue-50"
                        >
                            <Plus className="size-3.5" />
                            Mahasiswa
                        </Link>
                        <a
                            href={exportHref}
                            className="inline-flex items-center gap-1.5 rounded-lg border border-white/30 bg-white/10 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-white/20"
                        >
                            <Download className="size-3.5" />
                            Export CSV
                        </a>
                    </div>
                </div>

                {!activePeriod && (
                    <div className="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800 dark:border-amber-900/60 dark:bg-amber-950/40 dark:text-amber-300">
                        <span>
                            Belum ada periode aktif. Mahasiswa tidak dapat
                            menambah karya sampai periode diaktifkan.
                        </span>
                        <Link
                            href={periods.index()}
                            className="rounded-lg bg-amber-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-amber-700"
                        >
                            Atur Periode
                        </Link>
                    </div>
                )}

                <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div className="rounded-2xl border border-slate-200 bg-white p-4 shadow-xs dark:border-slate-800 dark:bg-slate-900">
                        <div className="flex items-start gap-3.5">
                            <span className="flex size-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-[#1e40af] dark:bg-blue-950 dark:text-blue-300">
                                <Users className="size-5" />
                            </span>
                            <div>
                                <div className="text-[11px] font-semibold tracking-wide text-slate-400 uppercase">
                                    Mahasiswa Aktif
                                </div>
                                <div className="text-xl font-extrabold text-slate-800 dark:text-white">
                                    {stats.students}
                                </div>
                                <div className="text-[11px] text-slate-400">
                                    Terdaftar di organisasi
                                </div>
                            </div>
                        </div>
                    </div>

                    <div className="rounded-2xl border border-slate-200 bg-white p-4 shadow-xs dark:border-slate-800 dark:bg-slate-900">
                        <div className="flex items-start gap-3.5">
                            <span className="flex size-10 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 dark:bg-indigo-950 dark:text-indigo-300">
                                <FileText className="size-5" />
                            </span>
                            <div>
                                <div className="text-[11px] font-semibold tracking-wide text-slate-400 uppercase">
                                    Total Karya
                                </div>
                                <div className="text-xl font-extrabold text-slate-800 dark:text-white">
                                    {stats.works}
                                </div>
                                <div className="text-[11px] text-slate-400">
                                    Seluruh periode
                                </div>
                            </div>
                        </div>
                    </div>

                    <div className="rounded-2xl border border-slate-200 bg-white p-4 shadow-xs dark:border-slate-800 dark:bg-slate-900">
                        <div className="flex items-start gap-3.5">
                            <span className="flex size-10 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-600 dark:bg-amber-950 dark:text-amber-300">
                                <CalendarDays className="size-5" />
                            </span>
                            <div>
                                <div className="text-[11px] font-semibold tracking-wide text-slate-400 uppercase">
                                    Karya Bulan Ini
                                </div>
                                <div className="text-xl font-extrabold text-slate-800 dark:text-white">
                                    {stats.works_this_month}
                                </div>
                                <div className="text-[11px] text-slate-400">
                                    {currentMonthLabel}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div className="rounded-2xl border border-slate-200 bg-white p-4 shadow-xs dark:border-slate-800 dark:bg-slate-900">
                        <div className="flex items-start gap-3.5">
                            <span className="flex size-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 dark:bg-emerald-950 dark:text-emerald-300">
                                <Award className="size-5" />
                            </span>
                            <div>
                                <div className="text-[11px] font-semibold tracking-wide text-slate-400 uppercase">
                                    Punya Portofolio
                                </div>
                                <div className="text-xl font-extrabold text-slate-800 dark:text-white">
                                    {stats.with_portfolio}
                                </div>
                                <div className="text-[11px] text-slate-400">
                                    Minimal 1 karya
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div className="grid items-start gap-6 lg:grid-cols-12">
                    <div className="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs lg:col-span-4 dark:border-slate-800 dark:bg-slate-900">
                        <div className="h-24 bg-gradient-to-r from-[#1e3a8a] to-[#1d4ed8]" />

                        <div className="px-6 pb-6">
                            <div className="relative mx-auto -mt-10 flex size-20 items-center justify-center rounded-full border-4 border-white bg-[#1e40af] text-2xl font-bold text-white shadow-md dark:border-slate-900">
                                {getInitials(user?.name ?? 'PH')}
                                <span className="absolute right-0.5 bottom-0.5 size-4 rounded-full border-2 border-white bg-emerald-500 dark:border-slate-900" />
                            </div>

                            <div className="mt-3 text-center">
                                <h2 className="text-base font-bold text-slate-800 uppercase dark:text-white">
                                    {user?.name}
                                </h2>
                                <p className="mt-0.5 text-xs text-slate-500 dark:text-slate-400">
                                    {user?.email}
                                </p>
                                <div className="mt-2.5 inline-block rounded-full border border-blue-200 bg-blue-50 px-3.5 py-1 text-[11px] font-bold text-[#1e40af] dark:border-blue-900 dark:bg-blue-950/50 dark:text-blue-300">
                                    Pengurus PontianakHitz
                                </div>
                            </div>

                            {activePeriod && (
                                <div className="mt-4 rounded-xl border border-emerald-200 bg-emerald-50/70 px-3.5 py-2.5 text-xs text-emerald-800 dark:border-emerald-900/60 dark:bg-emerald-950/40 dark:text-emerald-300">
                                    <div className="font-bold">
                                        Periode Aktif: {activePeriod.name}
                                    </div>
                                    <div className="mt-0.5 text-[11px] text-emerald-700 dark:text-emerald-400">
                                        {activePeriod.starts_on_formatted} –{' '}
                                        {activePeriod.ends_on_formatted}
                                    </div>
                                </div>
                            )}

                            <div className="mt-6 border-t border-slate-100 pt-5 dark:border-slate-800">
                                <div className="mb-3 flex items-center justify-between">
                                    <span className="flex items-center gap-1.5 text-[11px] font-bold tracking-wider text-slate-600 uppercase dark:text-slate-300">
                                        <BookOpen className="size-3.5 text-emerald-600" />
                                        Menu Pengurus
                                    </span>
                                    <span className="rounded-md border border-slate-200 bg-slate-50 px-2 py-0.5 text-[10px] font-medium text-slate-500 dark:border-slate-700 dark:bg-slate-800">
                                        Akses Cepat
                                    </span>
                                </div>

                                <div className="space-y-2.5">
                                    <Link
                                        href={studentsRoutes.index()}
                                        className="flex items-center justify-between rounded-xl border border-slate-200 p-3 transition hover:border-blue-300 hover:bg-blue-50/40 dark:border-slate-800 dark:hover:bg-slate-800"
                                    >
                                        <div className="flex items-center gap-3">
                                            <span className="flex size-9 items-center justify-center rounded-lg bg-blue-50 text-[#1e40af] dark:bg-blue-950 dark:text-blue-300">
                                                <Users className="size-4" />
                                            </span>
                                            <div>
                                                <div className="text-xs font-bold text-slate-800 dark:text-white">
                                                    Data Mahasiswa
                                                </div>
                                                <div className="text-[11px] text-slate-400">
                                                    Kelola akun &amp; status
                                                    anggota
                                                </div>
                                            </div>
                                        </div>
                                        <ChevronRight className="size-4 text-slate-400" />
                                    </Link>

                                    <Link
                                        href={works.index()}
                                        className="flex items-center justify-between rounded-xl border border-slate-200 p-3 transition hover:border-amber-300 hover:bg-amber-50/40 dark:border-slate-800 dark:hover:bg-slate-800"
                                    >
                                        <div className="flex items-center gap-3">
                                            <span className="flex size-9 items-center justify-center rounded-lg bg-amber-50 text-amber-600 dark:bg-amber-950 dark:text-amber-300">
                                                <FileText className="size-4" />
                                            </span>
                                            <div>
                                                <div className="text-xs font-bold text-slate-800 dark:text-white">
                                                    Validasi Karya
                                                </div>
                                                <div className="text-[11px] text-slate-400">
                                                    Tinjau tautan &amp;
                                                    validitas karya
                                                </div>
                                            </div>
                                        </div>
                                        <ChevronRight className="size-4 text-slate-400" />
                                    </Link>

                                    <Link
                                        href={periods.index()}
                                        className="flex items-center justify-between rounded-xl border border-slate-200 p-3 transition hover:border-emerald-300 hover:bg-emerald-50/40 dark:border-slate-800 dark:hover:bg-slate-800"
                                    >
                                        <div className="flex items-center gap-3">
                                            <span className="flex size-9 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600 dark:bg-emerald-950 dark:text-emerald-300">
                                                <CalendarDays className="size-4" />
                                            </span>
                                            <div>
                                                <div className="text-xs font-bold text-slate-800 dark:text-white">
                                                    Periode Semester
                                                </div>
                                                <div className="text-[11px] text-slate-400">
                                                    Atur periode pendataan aktif
                                                </div>
                                            </div>
                                        </div>
                                        <ChevronRight className="size-4 text-slate-400" />
                                    </Link>
                                </div>
                            </div>

                            <div className="mt-6 border-t border-slate-100 pt-5 dark:border-slate-800">
                                <div className="mb-3 flex items-center justify-between">
                                    <h3 className="text-xs font-bold tracking-wider text-slate-600 uppercase dark:text-slate-300">
                                        Karya Terbaru
                                    </h3>
                                    <Link
                                        href={works.index()}
                                        className="text-xs font-semibold text-[#1e40af] hover:underline dark:text-blue-400"
                                    >
                                        Semua →
                                    </Link>
                                </div>

                                <ul className="divide-y divide-slate-100 dark:divide-slate-800">
                                    {recentWorks.length === 0 ? (
                                        <li className="py-6 text-center text-xs text-slate-400">
                                            Belum ada karya yang masuk.
                                        </li>
                                    ) : (
                                        recentWorks.map((work) => (
                                            <li
                                                key={work.id}
                                                className="py-2.5 first:pt-0 last:pb-0"
                                            >
                                                <div className="flex items-start justify-between gap-2.5">
                                                    <div className="min-w-0">
                                                        <a
                                                            href={work.url}
                                                            target="_blank"
                                                            rel="noopener noreferrer"
                                                            className="block truncate text-xs font-bold text-slate-800 hover:text-[#1e40af] dark:text-white dark:hover:text-blue-400"
                                                        >
                                                            {work.title}
                                                        </a>
                                                        <p className="mt-0.5 truncate text-[11px] text-slate-400">
                                                            {work.student?.name}{' '}
                                                            · {work.platform} ·{' '}
                                                            {
                                                                work.published_at_formatted
                                                            }
                                                        </p>
                                                    </div>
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
                                                </div>
                                            </li>
                                        ))
                                    )}
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div className="space-y-6 lg:col-span-8">
                        <div className="grid gap-4 md:grid-cols-3">
                            <div className="flex flex-col justify-between rounded-2xl border border-t-[3px] border-slate-200 border-t-[#3b82f6] bg-white p-5 shadow-xs dark:border-slate-800 dark:border-t-[#3b82f6] dark:bg-slate-900">
                                <div>
                                    <div className="flex items-center gap-3">
                                        <span className="flex size-10 items-center justify-center rounded-xl bg-blue-50 text-[#1e40af] dark:bg-blue-950 dark:text-blue-300">
                                            <Users className="size-5" />
                                        </span>
                                        <div>
                                            <h3 className="text-sm font-bold text-slate-800 dark:text-white">
                                                Kelola Mahasiswa
                                            </h3>
                                            <p className="text-[11px] text-slate-400">
                                                {stats.students} Anggota Aktif
                                            </p>
                                        </div>
                                    </div>
                                    <p className="mt-3 text-xs leading-relaxed text-slate-500 dark:text-slate-400">
                                        Tambah akun mahasiswa baru, kelola
                                        status aktif, dan lihat portofolio
                                        individu.
                                    </p>
                                </div>
                                <Link
                                    href={studentsRoutes.index()}
                                    className="mt-4 inline-flex w-full items-center justify-center gap-1.5 rounded-xl border border-blue-200 bg-blue-50/50 py-2 text-xs font-semibold text-[#1e40af] transition hover:bg-blue-100/70 dark:border-blue-900 dark:bg-blue-950/40 dark:text-blue-300"
                                >
                                    Buka Mahasiswa
                                    <ArrowRight className="size-3.5" />
                                </Link>
                            </div>

                            <div className="flex flex-col justify-between rounded-2xl border border-t-[3px] border-slate-200 border-t-amber-400 bg-white p-5 shadow-xs dark:border-slate-800 dark:border-t-amber-400 dark:bg-slate-900">
                                <div>
                                    <div className="flex items-center gap-3">
                                        <span className="flex size-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600 dark:bg-amber-950 dark:text-amber-300">
                                            <FileText className="size-5" />
                                        </span>
                                        <div>
                                            <h3 className="text-sm font-bold text-slate-800 dark:text-white">
                                                Daftar &amp; Validasi
                                            </h3>
                                            <p className="text-[11px] text-slate-400">
                                                {stats.works} Karya Tercatat
                                            </p>
                                        </div>
                                    </div>
                                    <p className="mt-3 text-xs leading-relaxed text-slate-500 dark:text-slate-400">
                                        Periksa karya publikasi mahasiswa,
                                        saring per periode, dan tandai status
                                        validasi.
                                    </p>
                                </div>
                                <Link
                                    href={works.index()}
                                    className="mt-4 inline-flex w-full items-center justify-center gap-1.5 rounded-xl border border-amber-200 bg-amber-50/50 py-2 text-xs font-semibold text-amber-700 transition hover:bg-amber-100/70 dark:border-amber-900 dark:bg-amber-950/40 dark:text-amber-300"
                                >
                                    Buka Daftar Karya
                                    <ArrowRight className="size-3.5" />
                                </Link>
                            </div>

                            <div className="flex flex-col justify-between rounded-2xl border border-t-[3px] border-slate-200 border-t-emerald-500 bg-white p-5 shadow-xs dark:border-slate-800 dark:border-t-emerald-500 dark:bg-slate-900">
                                <div>
                                    <div className="flex items-center gap-3">
                                        <span className="flex size-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 dark:bg-emerald-950 dark:text-emerald-300">
                                            <CalendarDays className="size-5" />
                                        </span>
                                        <div>
                                            <h3 className="text-sm font-bold text-slate-800 dark:text-white">
                                                Periode Semester
                                            </h3>
                                            <p className="text-[11px] text-slate-400">
                                                {activePeriod?.name ??
                                                    'Belum Aktif'}
                                            </p>
                                        </div>
                                    </div>
                                    <p className="mt-3 text-xs leading-relaxed text-slate-500 dark:text-slate-400">
                                        Kelola periode semester aktif dan unduh
                                        laporan CSV rekapitulasi karya
                                        organisasi.
                                    </p>
                                </div>
                                <Link
                                    href={periods.index()}
                                    className="mt-4 inline-flex w-full items-center justify-center gap-1.5 rounded-xl border border-emerald-200 bg-emerald-50/50 py-2 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-100/70 dark:border-emerald-900 dark:bg-emerald-950/40 dark:text-emerald-300"
                                >
                                    Atur Periode
                                    <ArrowRight className="size-3.5" />
                                </Link>
                            </div>
                        </div>

                        <section className="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs dark:border-slate-800 dark:bg-slate-900">
                            <div className="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4 dark:border-slate-800">
                                <div className="flex items-center gap-3">
                                    <span className="flex size-9 items-center justify-center rounded-lg bg-blue-50 text-[#1e40af] dark:bg-blue-950 dark:text-blue-300">
                                        <ClipboardList className="size-4" />
                                    </span>
                                    <div>
                                        <h2 className="text-sm font-bold text-slate-800 sm:text-base dark:text-white">
                                            Rekap Progres per Mahasiswa
                                        </h2>
                                        <p className="text-xs text-slate-400">
                                            Ringkasan jumlah karya dan akses
                                            portofolio anggota PontianakHitz
                                        </p>
                                    </div>
                                </div>
                                <Link
                                    href={studentsRoutes.index()}
                                    className="rounded-full bg-[#eef4ff] px-3 py-1 text-xs font-bold text-[#1e40af] transition hover:bg-blue-100 dark:bg-blue-950/60 dark:text-blue-300"
                                >
                                    Kelola →
                                </Link>
                            </div>

                            <div className="overflow-x-auto">
                                <table className="w-full text-left text-sm">
                                    <thead className="border-b border-slate-200 bg-slate-50/70 text-[11px] font-bold tracking-wide text-slate-500 uppercase dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-400">
                                        <tr>
                                            <th className="px-4 py-3">NIM</th>
                                            <th className="px-4 py-3">
                                                Mahasiswa
                                            </th>
                                            <th className="px-4 py-3 text-center">
                                                Karya
                                            </th>
                                            <th className="px-4 py-3 text-right">
                                                Portofolio
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody className="divide-y divide-slate-100 dark:divide-slate-800">
                                        {students.length === 0 ? (
                                            <tr>
                                                <td
                                                    colSpan={4}
                                                    className="px-4 py-12 text-center text-sm text-slate-500 dark:text-slate-400"
                                                >
                                                    Belum ada mahasiswa.
                                                    Tambahkan mahasiswa pertama
                                                    lewat menu Mahasiswa.
                                                </td>
                                            </tr>
                                        ) : (
                                            students.map((student) => (
                                                <tr
                                                    key={student.id}
                                                    className="transition hover:bg-slate-50/70 dark:hover:bg-slate-800/40"
                                                >
                                                    <td className="px-4 py-3 font-mono text-xs whitespace-nowrap text-slate-500 dark:text-slate-400">
                                                        {student.nim}
                                                    </td>
                                                    <td className="px-4 py-3">
                                                        <div className="flex items-center gap-2">
                                                            <span className="font-semibold text-slate-800 dark:text-white">
                                                                {student.name}
                                                            </span>
                                                            {!student.is_active && (
                                                                <Badge
                                                                    variant="secondary"
                                                                    className="bg-amber-50 text-amber-700 dark:bg-amber-950 dark:text-amber-300"
                                                                >
                                                                    Nonaktif
                                                                </Badge>
                                                            )}
                                                        </div>
                                                        <p className="text-xs text-slate-500 dark:text-slate-400">
                                                            {student.prodi ??
                                                                'Program Studi belum diisi'}
                                                            {student.angkatan
                                                                ? ` · ${student.angkatan}`
                                                                : ''}
                                                        </p>
                                                    </td>
                                                    <td className="px-4 py-3 text-center">
                                                        <span className="inline-flex min-w-8 justify-center rounded-lg bg-blue-50 px-2.5 py-0.5 text-xs font-bold text-[#1e40af] dark:bg-blue-950/60 dark:text-blue-300">
                                                            {
                                                                student.works_count
                                                            }
                                                        </span>
                                                    </td>
                                                    <td className="px-4 py-3 text-right">
                                                        <Link
                                                            href={portfolio.show(
                                                                student.id,
                                                            )}
                                                            className="inline-flex items-center gap-1 rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-semibold text-[#1e40af] transition hover:border-blue-300 hover:bg-blue-50/50 dark:border-slate-700 dark:text-blue-300 dark:hover:bg-slate-800"
                                                        >
                                                            Lihat →
                                                        </Link>
                                                    </td>
                                                </tr>
                                            ))
                                        )}
                                    </tbody>
                                </table>
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </>
    );
}

PengurusDashboard.layout = {
    breadcrumbs: [{ title: 'Dashboard', href: dashboard() }],
};
