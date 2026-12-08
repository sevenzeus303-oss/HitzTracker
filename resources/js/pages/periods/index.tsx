import { Head, router, useForm } from '@inertiajs/react';
import { CalendarDays, CheckCircle2 } from 'lucide-react';
import type { FormEvent } from 'react';
import InputError from '@/components/input-error';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { dashboard } from '@/routes';
import periodsRoutes from '@/routes/periods';
import type { PeriodItem } from '@/types';

type Props = {
    periods: PeriodItem[];
};

export default function PeriodsIndex({ periods }: Props) {
    const { data, setData, post, processing, errors, reset } = useForm({
        name: '',
        starts_on: '',
        ends_on: '',
        is_active: false,
    });

    const handleSubmit = (event: FormEvent) => {
        event.preventDefault();
        post(periodsRoutes.store.url(), {
            preserveScroll: true,
            onSuccess: () => reset(),
        });
    };

    const handleActivate = (period: PeriodItem) => {
        router.patch(
            periodsRoutes.activate.url(period.id),
            {},
            { preserveScroll: true },
        );
    };

    return (
        <>
            <Head title="Periode | PH Karya PontianakHitz" />

            <div className="flex flex-1 flex-col gap-6 p-4 sm:p-6">
                <div>
                    <div className="flex flex-wrap items-center gap-2.5">
                        <CalendarDays className="size-6 text-[#1e40af] dark:text-blue-400" />
                        <h1 className="text-xl font-extrabold tracking-tight text-slate-800 sm:text-2xl dark:text-white">
                            Periode
                        </h1>
                        <span className="rounded-full bg-emerald-600 px-2.5 py-0.5 text-xs font-bold text-white">
                            {periods.length} Periode
                        </span>
                    </div>
                    <p className="mt-1 text-xs text-slate-500 sm:text-sm dark:text-slate-400">
                        Periode digunakan untuk mengelompokkan karya mahasiswa
                        per semester. Hanya satu periode yang aktif pada satu
                        waktu.
                    </p>
                </div>

                <div className="grid items-start gap-6 lg:grid-cols-5">
                    <section className="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs lg:col-span-2 dark:border-slate-800 dark:bg-slate-900">
                        <div className="border-b border-slate-100 px-5 py-4 dark:border-slate-800">
                            <h2 className="text-sm font-bold text-slate-800 sm:text-base dark:text-white">
                                Tambah Periode Baru
                            </h2>
                            <p className="text-xs text-slate-400">
                                Buat rentang tanggal pendataan semester
                            </p>
                        </div>

                        <form onSubmit={handleSubmit} className="space-y-4 p-5">
                            <div className="grid gap-1.5">
                                <Label htmlFor="name">Nama Periode</Label>
                                <Input
                                    id="name"
                                    required
                                    value={data.name}
                                    onChange={(e) =>
                                        setData('name', e.target.value)
                                    }
                                    placeholder="Ganjil 2026/2027"
                                />
                                <InputError message={errors.name} />
                            </div>

                            <div className="grid gap-3 sm:grid-cols-2">
                                <div className="grid gap-1.5">
                                    <Label htmlFor="starts_on">Mulai</Label>
                                    <Input
                                        id="starts_on"
                                        type="date"
                                        required
                                        value={data.starts_on}
                                        onChange={(e) =>
                                            setData('starts_on', e.target.value)
                                        }
                                    />
                                    <InputError message={errors.starts_on} />
                                </div>

                                <div className="grid gap-1.5">
                                    <Label htmlFor="ends_on">Selesai</Label>
                                    <Input
                                        id="ends_on"
                                        type="date"
                                        required
                                        value={data.ends_on}
                                        onChange={(e) =>
                                            setData('ends_on', e.target.value)
                                        }
                                    />
                                    <InputError message={errors.ends_on} />
                                </div>
                            </div>

                            <label className="flex cursor-pointer items-center gap-2.5 text-xs font-medium text-slate-600 dark:text-slate-300">
                                <Checkbox
                                    checked={data.is_active}
                                    onCheckedChange={(checked) =>
                                        setData('is_active', Boolean(checked))
                                    }
                                />
                                <span>
                                    Langsung jadikan sebagai periode aktif
                                </span>
                            </label>

                            <Button
                                type="submit"
                                disabled={processing}
                                className="w-full bg-[#1e40af] text-white hover:bg-[#1e3a8a]"
                            >
                                {processing && <Spinner />}
                                Simpan Periode
                            </Button>
                        </form>
                    </section>

                    <section className="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs lg:col-span-3 dark:border-slate-800 dark:bg-slate-900">
                        <div className="border-b border-slate-100 px-5 py-4 dark:border-slate-800">
                            <h2 className="text-sm font-bold text-slate-800 sm:text-base dark:text-white">
                                Daftar Periode
                            </h2>
                            <p className="text-xs text-slate-400">
                                Riwayat periode pendataan karya PontianakHitz
                            </p>
                        </div>

                        <ul className="divide-y divide-slate-100 dark:divide-slate-800">
                            {periods.length === 0 ? (
                                <li className="px-5 py-12 text-center text-sm text-slate-500 dark:text-slate-400">
                                    Belum ada periode. Tambahkan periode pertama
                                    melalui form di sebelah kiri.
                                </li>
                            ) : (
                                periods.map((period) => (
                                    <li
                                        key={period.id}
                                        className="flex flex-col gap-3 px-5 py-4 transition hover:bg-slate-50/70 sm:flex-row sm:items-center sm:justify-between dark:hover:bg-slate-800/40"
                                    >
                                        <div>
                                            <div className="flex flex-wrap items-center gap-2">
                                                <p className="font-bold text-slate-800 dark:text-white">
                                                    {period.name}
                                                </p>
                                                {period.is_active ? (
                                                    <Badge
                                                        variant="secondary"
                                                        className="bg-emerald-50 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300"
                                                    >
                                                        Aktif
                                                    </Badge>
                                                ) : (
                                                    <Badge variant="outline">
                                                        Arsip
                                                    </Badge>
                                                )}
                                            </div>
                                            <p className="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                                {period.starts_on_formatted} –{' '}
                                                {period.ends_on_formatted} ·{' '}
                                                <strong className="text-slate-700 dark:text-slate-200">
                                                    {period.works_count ?? 0}
                                                </strong>{' '}
                                                karya tercatat
                                            </p>
                                        </div>

                                        {!period.is_active && (
                                            <Button
                                                type="button"
                                                size="sm"
                                                variant="outline"
                                                onClick={() =>
                                                    handleActivate(period)
                                                }
                                                className="border-blue-200 bg-blue-50/60 text-[#1e40af] hover:bg-blue-100 dark:border-blue-900 dark:bg-blue-950/40 dark:text-blue-300"
                                            >
                                                <CheckCircle2 className="mr-1.5 size-3.5" />
                                                Jadikan Aktif
                                            </Button>
                                        )}
                                    </li>
                                ))
                            )}
                        </ul>
                    </section>
                </div>
            </div>
        </>
    );
}

PeriodsIndex.layout = {
    breadcrumbs: [
        { title: 'Dashboard', href: dashboard() },
        { title: 'Periode', href: periodsRoutes.index() },
    ],
};
