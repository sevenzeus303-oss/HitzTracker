import { Head, Link, router } from '@inertiajs/react';
import { ArrowLeft, Printer } from 'lucide-react';
import { useMemo } from 'react';
import { Button } from '@/components/ui/button';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { dashboard } from '@/routes';
import portfolio from '@/routes/portfolio';
import type { StudentItem, WorkItem } from '@/types';

type Props = {
    student: StudentItem;
    periods: { id: number; name: string }[];
    selectedPeriod: { id: number; name: string } | null;
    works: WorkItem[];
    printedDateLabel: string;
};

export default function PortfolioShow({
    student,
    periods,
    selectedPeriod,
    works,
    printedDateLabel,
}: Props) {
    const summary = useMemo(() => {
        const counts = new Map<string, number>();
        for (const work of works) {
            counts.set(work.type_label, (counts.get(work.type_label) ?? 0) + 1);
        }
        return Array.from(counts.entries());
    }, [works]);

    const handlePeriodChange = (nextPeriodId: string) => {
        router.get(
            portfolio.show.url(student.id),
            { period: nextPeriodId },
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
            },
        );
    };

    return (
        <>
            <Head
                title={`Portofolio ${student.name} | PH Karya PontianakHitz`}
            />

            <style>{`
                @page {
                    size: A4 portrait;
                    margin: 0;
                }

                @media print {
                    html,
                    body {
                        margin: 0 !important;
                        padding: 0 !important;
                        background: #ffffff !important;
                        -webkit-print-color-adjust: exact;
                        print-color-adjust: exact;
                    }

                    [data-slot="sidebar"] {
                        display: none !important;
                    }

                    [data-slot="sidebar-wrapper"],
                    [data-slot="sidebar-inset"] {
                        min-height: 0 !important;
                        background: #ffffff !important;
                    }
                }
            `}</style>

            <div className="flex flex-1 flex-col gap-6 p-4 sm:p-6 print:block print:p-0">
                <div className="flex flex-wrap items-center justify-between gap-4 print:hidden">
                    <div>
                        <Link
                            href={dashboard()}
                            className="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 transition hover:text-[#1e40af] dark:text-slate-400 dark:hover:text-blue-400"
                        >
                            <ArrowLeft className="size-3.5" />
                            Kembali ke Dashboard
                        </Link>
                        <h1 className="mt-2 text-xl font-extrabold tracking-tight text-slate-800 sm:text-2xl dark:text-white">
                            Portofolio Mahasiswa
                        </h1>
                        <p className="mt-0.5 text-xs text-slate-500 sm:text-sm dark:text-slate-400">
                            Dokumen rekapitulasi karya resmi yang siap dicetak
                            atau disimpan sebagai PDF (A4).
                        </p>
                    </div>

                    <div className="flex flex-wrap items-center gap-2.5">
                        {periods.length > 0 && (
                            <Select
                                value={
                                    selectedPeriod
                                        ? String(selectedPeriod.id)
                                        : ''
                                }
                                onValueChange={handlePeriodChange}
                            >
                                <SelectTrigger className="w-48 bg-white dark:bg-slate-900">
                                    <SelectValue placeholder="Pilih periode" />
                                </SelectTrigger>
                                <SelectContent>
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
                        )}

                        <Button
                            type="button"
                            onClick={() => window.print()}
                            className="bg-[#1e40af] text-white hover:bg-[#1e3a8a]"
                        >
                            <Printer className="mr-1.5 size-4" />
                            Cetak / Simpan PDF
                        </Button>
                    </div>
                </div>

                <div className="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8 dark:border-slate-800 dark:bg-slate-900 print:w-full print:rounded-none print:border-0 print:bg-white print:p-[13mm] print:text-slate-900 print:shadow-none">
                    <header className="flex flex-wrap items-start justify-between gap-4 border-b-2 border-slate-200 pb-5 dark:border-slate-800 print:border-slate-800">
                        <div className="flex items-center gap-3.5">
                            <span className="flex size-12 shrink-0 items-center justify-center rounded-xl dark:bg-white dark:p-1 print:bg-transparent print:p-0">
                                <img
                                    src="/logo-pontianakhitz.png"
                                    alt="Logo PontianakHitz"
                                    className="size-12 object-contain dark:size-full print:size-12"
                                />
                            </span>
                            <div>
                                <p className="text-lg leading-tight font-extrabold tracking-tight text-[#1e3a8a] dark:text-white print:text-slate-900">
                                    PontianakHitz
                                </p>
                                <p className="text-xs font-medium text-slate-500 dark:text-slate-400 print:text-slate-600">
                                    Organisasi Mahasiswa Penerima Beasiswa · PH
                                    Karya Empowering
                                </p>
                            </div>
                        </div>
                        <div className="text-right">
                            <p className="text-[11px] font-bold tracking-wider text-[#1e40af] uppercase dark:text-blue-400 print:text-slate-700">
                                Portofolio Karya
                            </p>
                            <p className="mt-0.5 text-sm font-bold text-slate-800 dark:text-white print:text-slate-900">
                                {selectedPeriod?.name ?? 'Semua Periode'}
                            </p>
                            <p className="text-xs text-slate-400 print:text-slate-600">
                                Total: {works.length} karya tervalidasi
                            </p>
                        </div>
                    </header>

                    <section className="mt-6 grid gap-4 rounded-xl border border-slate-100 bg-slate-50/70 p-4 sm:grid-cols-2 lg:grid-cols-4 dark:border-slate-800 dark:bg-slate-800/50 print:border-slate-300 print:bg-white">
                        <div>
                            <p className="text-[11px] font-semibold tracking-wider text-slate-400 uppercase print:text-slate-500">
                                Nama Mahasiswa
                            </p>
                            <p className="mt-0.5 text-sm font-bold text-slate-800 dark:text-white print:text-slate-900">
                                {student.name}
                            </p>
                        </div>
                        <div>
                            <p className="text-[11px] font-semibold tracking-wider text-slate-400 uppercase print:text-slate-500">
                                NIM
                            </p>
                            <p className="mt-0.5 font-mono text-sm font-semibold text-slate-800 dark:text-slate-200 print:text-slate-900">
                                {student.nim}
                            </p>
                        </div>
                        <div>
                            <p className="text-[11px] font-semibold tracking-wider text-slate-400 uppercase print:text-slate-500">
                                Program Studi
                            </p>
                            <p className="mt-0.5 text-sm font-medium text-slate-700 dark:text-slate-200 print:text-slate-900">
                                {student.prodi ?? '—'}
                            </p>
                        </div>
                        <div>
                            <p className="text-[11px] font-semibold tracking-wider text-slate-400 uppercase print:text-slate-500">
                                Angkatan
                            </p>
                            <p className="mt-0.5 text-sm font-medium text-slate-700 dark:text-slate-200 print:text-slate-900">
                                {student.angkatan ?? '—'}
                            </p>
                        </div>
                    </section>

                    <section className="mt-6">
                        <h2 className="text-xs font-bold tracking-wider text-slate-500 uppercase dark:text-slate-400 print:text-slate-700">
                            Ringkasan per Jenis Karya
                        </h2>
                        <div className="mt-2.5 flex flex-wrap gap-2">
                            {summary.length === 0 ? (
                                <span className="text-sm text-slate-500 dark:text-slate-400">
                                    Belum ada karya pada periode ini.
                                </span>
                            ) : (
                                summary.map(([label, total]) => (
                                    <span
                                        key={label}
                                        className="inline-flex items-center gap-2 rounded-xl border border-blue-100 bg-[#eef4ff] px-3 py-1.5 text-xs font-semibold text-[#1e3a8a] dark:border-blue-900/60 dark:bg-blue-950/50 dark:text-blue-200 print:border-slate-300 print:bg-slate-50 print:text-slate-800"
                                    >
                                        {label}
                                        <span className="rounded-md bg-white px-1.5 py-0.5 font-bold text-[#1e40af] shadow-2xs dark:bg-slate-900 dark:text-blue-300 print:border print:border-slate-200 print:text-slate-900">
                                            {total}
                                        </span>
                                    </span>
                                ))
                            )}
                        </div>
                    </section>

                    <section className="mt-6">
                        <h2 className="text-xs font-bold tracking-wider text-slate-500 uppercase dark:text-slate-400 print:text-slate-700">
                            Daftar Karya Tervalidasi
                        </h2>

                        <div className="mt-3 overflow-x-auto rounded-xl border border-slate-200 dark:border-slate-800 print:rounded-none print:border-slate-400">
                            <table className="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800 print:divide-slate-400">
                                <thead className="bg-slate-50/80 text-left text-[11px] font-bold tracking-wide text-slate-500 uppercase dark:bg-slate-800/60 dark:text-slate-400 print:bg-slate-100 print:text-slate-800">
                                    <tr>
                                        <th className="px-3.5 py-2.5">No</th>
                                        <th className="px-3.5 py-2.5">
                                            Judul Karya
                                        </th>
                                        <th className="px-3.5 py-2.5">Jenis</th>
                                        <th className="px-3.5 py-2.5">
                                            Platform
                                        </th>
                                        <th className="px-3.5 py-2.5">
                                            Tanggal
                                        </th>
                                        <th className="px-3.5 py-2.5">
                                            Link Publikasi
                                        </th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-slate-100 dark:divide-slate-800 print:divide-slate-300">
                                    {works.length === 0 ? (
                                        <tr>
                                            <td
                                                colSpan={6}
                                                className="px-3.5 py-10 text-center text-sm text-slate-500 dark:text-slate-400"
                                            >
                                                Belum ada karya yang tercatat
                                                pada periode ini.
                                            </td>
                                        </tr>
                                    ) : (
                                        works.map((work, index) => (
                                            <tr key={work.id}>
                                                <td className="px-3.5 py-2.5 text-slate-500 dark:text-slate-400 print:text-slate-700">
                                                    {index + 1}
                                                </td>
                                                <td className="px-3.5 py-2.5 font-semibold text-slate-800 dark:text-white print:text-slate-900">
                                                    {work.title}
                                                </td>
                                                <td className="px-3.5 py-2.5 whitespace-nowrap text-slate-600 dark:text-slate-300 print:text-slate-800">
                                                    {work.type_label}
                                                </td>
                                                <td className="px-3.5 py-2.5 whitespace-nowrap text-slate-600 dark:text-slate-300 print:text-slate-800">
                                                    {work.platform}
                                                </td>
                                                <td className="px-3.5 py-2.5 whitespace-nowrap text-slate-600 dark:text-slate-300 print:text-slate-800">
                                                    {
                                                        work.published_at_formatted
                                                    }
                                                </td>
                                                <td className="px-3.5 py-2.5">
                                                    <a
                                                        href={work.url}
                                                        target="_blank"
                                                        rel="noopener noreferrer"
                                                        className="text-xs font-medium break-all text-[#1e40af] underline hover:text-[#2563eb] dark:text-blue-400 print:text-slate-800"
                                                    >
                                                        {work.url}
                                                    </a>
                                                </td>
                                            </tr>
                                        ))
                                    )}
                                </tbody>
                            </table>
                        </div>
                    </section>

                    <footer className="mt-10 flex flex-wrap items-end justify-between gap-6 border-t border-slate-200 pt-6 dark:border-slate-800 print:border-slate-400">
                        <p className="text-xs text-slate-500 dark:text-slate-400 print:text-slate-600">
                            Dicetak pada {printedDateLabel} melalui Portal
                            Empowering PH Karya PontianakHitz.
                        </p>
                        <div className="text-center text-sm">
                            <p className="text-slate-600 dark:text-slate-300 print:text-slate-800">
                                Pontianak, {printedDateLabel}
                            </p>
                            <p className="mt-1 font-medium text-slate-700 dark:text-slate-200 print:text-slate-800">
                                Pengurus PontianakHitz
                            </p>
                            <div className="mt-16 w-48 border-t border-slate-400" />
                        </div>
                    </footer>
                </div>
            </div>
        </>
    );
}

PortfolioShow.layout = {
    breadcrumbs: [{ title: 'Dashboard', href: dashboard() }],
};
