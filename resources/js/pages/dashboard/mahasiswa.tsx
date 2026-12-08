import { Head, Link } from '@inertiajs/react';
import {
    ArrowRight,
    Award,
    BookOpen,
    CalendarDays,
    ChevronRight,
    ClipboardList,
    FileText,
    Hand,
    IdCard,
    Mail,
    Plus,
    SquarePlus,
} from 'lucide-react';
import { Badge } from '@/components/ui/badge';
import { useInitials } from '@/hooks/use-initials';
import { dashboard } from '@/routes';
import portfolio from '@/routes/portfolio';
import works from '@/routes/works';
import type { PeriodItem, StudentItem, WorkItem, WorkTypeValue } from '@/types';

type Props = {
    student: StudentItem;
    stats: {
        works: number;
        works_this_month: number;
        types: {
            value: WorkTypeValue;
            label: string;
            total: number;
        }[];
    };
    recentWorks: WorkItem[];
    activePeriod: PeriodItem | null;
    currentMonthLabel: string;
};

const EMPOWERING_RULES = [
    'Setiap karya yang diinput wajib memiliki tautan (URL) publikasi yang aktif dan dapat diakses publik.',
    'Pastikan memilih kategori jenis karya (Artikel Berita, Konten Berita, Desain/Poster, atau Dokumentasi) yang sesuai.',
    'Karya otomatis tercatat pada periode semester yang sedang aktif saat karya disimpan.',
    'Satu tautan karya tidak dapat didaftarkan dua kali untuk menjaga keaslian rekapitulasi portofolio.',
    'Hanya karya berstatus Valid yang akan ditampilkan pada lembar Portofolio Cetak / PDF resmi PontianakHitz.',
];

export default function MahasiswaDashboard({
    student,
    stats,
    recentWorks,
    activePeriod,
    currentMonthLabel,
}: Props) {
    const getInitials = useInitials();

    return (
        <>
            <Head title="Dashboard | PH Karya PontianakHitz" />

            <div className="flex flex-1 flex-col gap-6 p-4 sm:p-6">
                <div className="flex flex-wrap items-center justify-between gap-4 rounded-2xl bg-gradient-to-r from-[#1e3a8a] via-[#1e40af] to-[#2563eb] px-6 py-4 text-white shadow-sm">
                    <div className="flex items-center gap-4">
                        <div className="flex size-11 shrink-0 items-center justify-center rounded-full bg-white/15 text-amber-300">
                            <Hand className="size-5" />
                        </div>
                        <div>
                            <h1 className="text-base font-bold tracking-tight sm:text-lg">
                                Halo, {student.name}
                            </h1>
                            <div className="mt-0.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-blue-100">
                                <span className="inline-flex items-center gap-1">
                                    <Mail className="size-3.5" />
                                    Email: <strong>{student.email}</strong>
                                </span>
                                <span>•</span>
                                <span className="inline-flex items-center gap-1">
                                    <IdCard className="size-3.5" />
                                    NIM: <strong>{student.nim}</strong>
                                </span>
                                {student.prodi && (
                                    <>
                                        <span>•</span>
                                        <span>
                                            {student.prodi}
                                            {student.angkatan
                                                ? ` (${student.angkatan})`
                                                : ''}
                                        </span>
                                    </>
                                )}
                            </div>
                        </div>
                    </div>

                    <div className="flex flex-wrap items-center gap-2">
                        <Link
                            href={works.create()}
                            className="inline-flex items-center gap-1.5 rounded-lg bg-white px-4 py-2 text-xs font-semibold text-[#1e3a8a] shadow-xs transition hover:bg-blue-50"
                        >
                            <Plus className="size-3.5" />
                            Tambah Karya
                        </Link>
                        <Link
                            href={portfolio.show(student.id)}
                            className="inline-flex items-center gap-1.5 rounded-lg border border-white/30 bg-white/10 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-white/20"
                        >
                            Lihat Portofolio
                        </Link>
                    </div>
                </div>

                <div className="grid gap-4 sm:grid-cols-3">
                    <div className="rounded-2xl border border-slate-200 bg-white p-4 shadow-xs dark:border-slate-800 dark:bg-slate-900">
                        <div className="flex items-start gap-3.5">
                            <span className="flex size-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-[#1e40af] dark:bg-blue-950 dark:text-blue-300">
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
                                    Semua periode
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
                            <div className="min-w-0">
                                <div className="text-[11px] font-semibold tracking-wide text-slate-400 uppercase">
                                    Periode Aktif
                                </div>
                                <div className="truncate text-xl font-extrabold text-slate-800 dark:text-white">
                                    {activePeriod?.name ?? '—'}
                                </div>
                                <div className="truncate text-[11px] text-slate-400">
                                    {activePeriod
                                        ? `${activePeriod.starts_on_formatted} – ${activePeriod.ends_on_formatted}`
                                        : 'Belum ada periode aktif'}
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
                                {getInitials(student.name)}
                                <span className="absolute right-0.5 bottom-0.5 size-4 rounded-full border-2 border-white bg-emerald-500 dark:border-slate-900" />
                            </div>

                            <div className="mt-3 text-center">
                                <h2 className="text-base font-bold text-slate-800 uppercase dark:text-white">
                                    {student.name}
                                </h2>
                                <p className="mt-0.5 text-xs text-slate-500 dark:text-slate-400">
                                    {student.prodi ?? 'Mahasiswa PontianakHitz'}
                                    {student.angkatan
                                        ? ` · Angkatan ${student.angkatan}`
                                        : ''}
                                </p>
                                <div className="mt-2.5 inline-block rounded-full border border-blue-200 bg-blue-50 px-3.5 py-1 text-[11px] font-bold text-[#1e40af] dark:border-blue-900 dark:bg-blue-950/50 dark:text-blue-300">
                                    NIM: {student.nim}
                                </div>
                            </div>

                            <div className="mt-6 border-t border-slate-100 pt-5 dark:border-slate-800">
                                <div className="mb-3 flex items-center justify-between">
                                    <span className="flex items-center gap-1.5 text-[11px] font-bold tracking-wider text-slate-600 uppercase dark:text-slate-300">
                                        <BookOpen className="size-3.5 text-emerald-600" />
                                        Panduan Mahasiswa
                                    </span>
                                    <span className="rounded-md border border-slate-200 bg-slate-50 px-2 py-0.5 text-[10px] font-medium text-slate-500 dark:border-slate-700 dark:bg-slate-800">
                                        Empowering
                                    </span>
                                </div>

                                <div className="space-y-2.5">
                                    <Link
                                        href={works.create()}
                                        className="flex items-center justify-between rounded-xl border border-slate-200 p-3 transition hover:border-blue-300 hover:bg-blue-50/40 dark:border-slate-800 dark:hover:bg-slate-800"
                                    >
                                        <div className="flex items-center gap-3">
                                            <span className="flex size-9 items-center justify-center rounded-lg bg-blue-50 text-[#1e40af] dark:bg-blue-950 dark:text-blue-300">
                                                <SquarePlus className="size-4" />
                                            </span>
                                            <div>
                                                <div className="text-xs font-bold text-slate-800 dark:text-white">
                                                    Input Karya Baru
                                                </div>
                                                <div className="text-[11px] text-slate-400">
                                                    Catat publikasi artikel
                                                    &amp; konten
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
                                                    Daftar Karyaku
                                                </div>
                                                <div className="text-[11px] text-slate-400">
                                                    Pantau status validasi karya
                                                </div>
                                            </div>
                                        </div>
                                        <ChevronRight className="size-4 text-slate-400" />
                                    </Link>

                                    <Link
                                        href={portfolio.show(student.id)}
                                        className="flex items-center justify-between rounded-xl border border-slate-200 p-3 transition hover:border-emerald-300 hover:bg-emerald-50/40 dark:border-slate-800 dark:hover:bg-slate-800"
                                    >
                                        <div className="flex items-center gap-3">
                                            <span className="flex size-9 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600 dark:bg-emerald-950 dark:text-emerald-300">
                                                <Award className="size-4" />
                                            </span>
                                            <div>
                                                <div className="text-xs font-bold text-slate-800 dark:text-white">
                                                    Portofolio Cetak / PDF
                                                </div>
                                                <div className="text-[11px] text-slate-400">
                                                    Unduh rekap resmi beasiswa
                                                </div>
                                            </div>
                                        </div>
                                        <ChevronRight className="size-4 text-slate-400" />
                                    </Link>
                                </div>
                            </div>

                            <div className="mt-6 border-t border-slate-100 pt-5 dark:border-slate-800">
                                <div className="mb-3 text-[11px] font-bold tracking-wider text-slate-600 uppercase dark:text-slate-300">
                                    Sebaran Jenis Karya
                                </div>
                                <div className="space-y-2">
                                    {stats.types.map((type) => (
                                        <div
                                            key={type.value}
                                            className="flex items-center justify-between rounded-xl bg-slate-50 px-3 py-2 text-xs dark:bg-slate-800/70"
                                        >
                                            <span className="font-medium text-slate-600 dark:text-slate-300">
                                                {type.label}
                                            </span>
                                            <span className="rounded-md bg-white px-2 py-0.5 font-bold text-[#1e40af] shadow-2xs dark:bg-slate-900 dark:text-blue-300">
                                                {type.total}
                                            </span>
                                        </div>
                                    ))}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div className="space-y-6 lg:col-span-8">
                        <div className="grid gap-4 md:grid-cols-3">
                            <div className="flex flex-col justify-between rounded-2xl border border-t-[3px] border-slate-200 border-t-[#3b82f6] bg-white p-5 shadow-xs dark:border-slate-800 dark:border-t-[#3b82f6] dark:bg-slate-900">
                                <div>
                                    <div className="flex items-center gap-3">
                                        <span className="flex size-10 items-center justify-center rounded-xl bg-blue-50 text-[#1e40af] dark:bg-blue-950 dark:text-blue-300">
                                            <SquarePlus className="size-5" />
                                        </span>
                                        <div>
                                            <h3 className="text-sm font-bold text-slate-800 dark:text-white">
                                                Tambah Karya
                                            </h3>
                                            <p className="text-[11px] text-slate-400">
                                                {activePeriod?.name ??
                                                    'Periode Belum Aktif'}
                                            </p>
                                        </div>
                                    </div>
                                    <p className="mt-3 text-xs leading-relaxed text-slate-500 dark:text-slate-400">
                                        Kirim tautan karya publikasi baru agar
                                        otomatis tercatat pada portofolio
                                        semester ini.
                                    </p>
                                </div>
                                <Link
                                    href={works.create()}
                                    className="mt-4 inline-flex w-full items-center justify-center gap-1.5 rounded-xl border border-blue-200 bg-blue-50/50 py-2 text-xs font-semibold text-[#1e40af] transition hover:bg-blue-100/70 dark:border-blue-900 dark:bg-blue-950/40 dark:text-blue-300"
                                >
                                    Input Karya Baru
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
                                                Arsip Karya
                                            </h3>
                                            <p className="text-[11px] text-slate-400">
                                                {stats.works} Karya Tersimpan
                                            </p>
                                        </div>
                                    </div>
                                    <p className="mt-3 text-xs leading-relaxed text-slate-500 dark:text-slate-400">
                                        Telusuri seluruh karya yang sudah
                                        dikumpulkan berdasarkan periode maupun
                                        kategori.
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
                                            <Award className="size-5" />
                                        </span>
                                        <div>
                                            <h3 className="text-sm font-bold text-slate-800 dark:text-white">
                                                Portofolio Resmi
                                            </h3>
                                            <p className="text-[11px] text-slate-400">
                                                Siap Cetak / PDF
                                            </p>
                                        </div>
                                    </div>
                                    <p className="mt-3 text-xs leading-relaxed text-slate-500 dark:text-slate-400">
                                        Lihat dan cetak dokumen portofolio karya
                                        tervalidasi untuk pelaporan beasiswa.
                                    </p>
                                </div>
                                <Link
                                    href={portfolio.show(student.id)}
                                    className="mt-4 inline-flex w-full items-center justify-center gap-1.5 rounded-xl border border-emerald-200 bg-emerald-50/50 py-2 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-100/70 dark:border-emerald-900 dark:bg-emerald-950/40 dark:text-emerald-300"
                                >
                                    Buka Portofolio
                                    <ArrowRight className="size-3.5" />
                                </Link>
                            </div>
                        </div>

                        <section className="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs dark:border-slate-800 dark:bg-slate-900">
                            <div className="flex items-center justify-between border-b border-slate-100 px-5 py-4 dark:border-slate-800">
                                <div>
                                    <h2 className="text-sm font-bold text-slate-800 sm:text-base dark:text-white">
                                        Karya Terakhirku
                                    </h2>
                                    <p className="text-xs text-slate-400">
                                        5 publikasi karya terbaru yang kamu
                                        catat
                                    </p>
                                </div>
                                <Link
                                    href={works.index()}
                                    className="rounded-full bg-[#eef4ff] px-3 py-1 text-xs font-bold text-[#1e40af] transition hover:bg-blue-100 dark:bg-blue-950/60 dark:text-blue-300"
                                >
                                    Semua karya →
                                </Link>
                            </div>

                            <div className="overflow-x-auto">
                                <table className="w-full text-left text-sm">
                                    <thead className="border-b border-slate-200 bg-slate-50/70 text-[11px] font-bold tracking-wide text-slate-500 uppercase dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-400">
                                        <tr>
                                            <th className="px-4 py-3">Karya</th>
                                            <th className="px-4 py-3">Jenis</th>
                                            <th className="px-4 py-3">
                                                Terbit
                                            </th>
                                            <th className="px-4 py-3">
                                                Status
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody className="divide-y divide-slate-100 dark:divide-slate-800">
                                        {recentWorks.length === 0 ? (
                                            <tr>
                                                <td
                                                    colSpan={4}
                                                    className="px-4 py-10 text-center text-sm text-slate-500 dark:text-slate-400"
                                                >
                                                    Belum ada karya. Yuk mulai
                                                    dengan menambahkan karya
                                                    pertamamu.
                                                </td>
                                            </tr>
                                        ) : (
                                            recentWorks.map((work) => (
                                                <tr
                                                    key={work.id}
                                                    className="transition hover:bg-slate-50/70 dark:hover:bg-slate-800/40"
                                                >
                                                    <td className="px-4 py-3">
                                                        <a
                                                            href={work.url}
                                                            target="_blank"
                                                            rel="noopener noreferrer"
                                                            className="font-semibold text-slate-800 hover:text-[#1e40af] dark:text-white dark:hover:text-blue-400"
                                                        >
                                                            {work.title}
                                                        </a>
                                                        <p className="text-xs text-slate-500 dark:text-slate-400">
                                                            {work.platform}
                                                            {work.period
                                                                ? ` · ${work.period.name}`
                                                                : ''}
                                                        </p>
                                                    </td>
                                                    <td className="px-4 py-3 whitespace-nowrap text-slate-600 dark:text-slate-300">
                                                        {work.type_label}
                                                    </td>
                                                    <td className="px-4 py-3 whitespace-nowrap text-slate-600 dark:text-slate-300">
                                                        {
                                                            work.published_at_formatted
                                                        }
                                                    </td>
                                                    <td className="px-4 py-3">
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
                                                    </td>
                                                </tr>
                                            ))
                                        )}
                                    </tbody>
                                </table>
                            </div>
                        </section>

                        <div className="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs dark:border-slate-800 dark:bg-slate-900">
                            <div className="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4 dark:border-slate-800">
                                <div className="flex items-center gap-3">
                                    <span className="flex size-9 items-center justify-center rounded-lg bg-blue-50 text-[#1e40af] dark:bg-blue-950 dark:text-blue-300">
                                        <ClipboardList className="size-4" />
                                    </span>
                                    <div>
                                        <h3 className="text-sm font-bold text-slate-800 sm:text-base dark:text-white">
                                            Ketentuan Pendataan Karya &amp;
                                            Portofolio
                                        </h3>
                                        <p className="text-xs text-slate-400">
                                            Panduan yang wajib diperhatikan pada
                                            PH Karya PontianakHitz
                                        </p>
                                    </div>
                                </div>
                                <span className="rounded-full bg-emerald-600 px-3 py-1 text-[11px] font-bold text-white">
                                    Wajib
                                </span>
                            </div>

                            <div className="mt-3 divide-y divide-slate-100 dark:divide-slate-800">
                                {EMPOWERING_RULES.map((rule, index) => (
                                    <div
                                        key={index}
                                        className="flex items-center gap-3.5 py-3 text-xs text-slate-700 sm:text-[13px] dark:text-slate-300"
                                    >
                                        <span className="flex size-7 shrink-0 items-center justify-center rounded-full bg-[#2563eb] text-xs font-bold text-white">
                                            {index + 1}
                                        </span>
                                        <span>{rule}</span>
                                    </div>
                                ))}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </>
    );
}

MahasiswaDashboard.layout = {
    breadcrumbs: [{ title: 'Dashboard', href: dashboard() }],
};
