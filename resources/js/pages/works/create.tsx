import { Head, Link, useForm } from '@inertiajs/react';
import { ArrowLeft, CalendarDays } from 'lucide-react';
import type { FormEvent } from 'react';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { Spinner } from '@/components/ui/spinner';
import { dashboard } from '@/routes';
import works from '@/routes/works';
import type { PeriodItem, WorkTypeOption } from '@/types';

type Props = {
    activePeriod: PeriodItem | null;
    types: WorkTypeOption[];
    platforms: string[];
    today: string;
};

export default function WorksCreate({
    activePeriod,
    types,
    platforms,
    today,
}: Props) {
    const { data, setData, post, processing, errors } = useForm<{
        title: string;
        type: string;
        platform: string;
        url: string;
        published_at: string;
        notes: string;
        period?: string;
    }>({
        title: '',
        type: types[0]?.value ?? 'artikel_berita',
        platform: '',
        url: '',
        published_at: today,
        notes: '',
    });

    const handleSubmit = (event: FormEvent) => {
        event.preventDefault();
        post(works.store.url());
    };

    return (
        <>
            <Head title="Tambah Karya | PH Karya PontianakHitz" />

            <div className="flex flex-1 flex-col gap-6 p-4 sm:p-6">
                <div className="max-w-3xl">
                    <Link
                        href={works.index()}
                        className="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 transition hover:text-[#1e40af] dark:text-slate-400 dark:hover:text-blue-400"
                    >
                        <ArrowLeft className="size-3.5" />
                        Kembali ke Daftar Karya
                    </Link>
                    <h1 className="mt-2 text-2xl font-bold tracking-tight">
                        Tambah Karya
                    </h1>
                    <p className="mt-1 text-sm text-muted-foreground">
                        Catat publikasi karya kreatifmu agar otomatis terdata
                        dalam portofolio PontianakHitz.
                    </p>
                </div>

                {activePeriod ? (
                    <div className="flex max-w-3xl items-center gap-3 rounded-2xl border border-blue-200 bg-[#eef4ff] px-4 py-3 text-xs text-[#1e3a8a] sm:text-sm dark:border-blue-900/60 dark:bg-blue-950/50 dark:text-blue-200">
                        <CalendarDays className="size-5 shrink-0 text-[#1e40af] dark:text-blue-400" />
                        <span>
                            Karya akan dicatat pada periode{' '}
                            <strong className="font-bold">
                                {activePeriod.name}
                            </strong>{' '}
                            ({activePeriod.starts_on_formatted} –{' '}
                            {activePeriod.ends_on_formatted}).
                        </span>
                    </div>
                ) : (
                    <div className="max-w-3xl rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-800 sm:text-sm dark:border-amber-900/60 dark:bg-amber-950/40 dark:text-amber-300">
                        Belum ada periode aktif. Hubungi pengurus PH sebelum
                        menambahkan karya.
                    </div>
                )}

                {errors.period && (
                    <div className="max-w-3xl rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-medium text-rose-700 dark:border-rose-900/60 dark:bg-rose-950/50 dark:text-rose-300">
                        {errors.period}
                    </div>
                )}

                <Card className="max-w-3xl">
                    <CardHeader>
                        <CardTitle>Detail Form Karya</CardTitle>
                        <CardDescription>
                            Isi informasi karya dan pastikan tautan publikasi
                            dapat dibuka tanpa login khusus.
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <form onSubmit={handleSubmit} className="space-y-5">
                            <div className="grid gap-2">
                                <Label htmlFor="title">Judul Karya</Label>
                                <Input
                                    id="title"
                                    required
                                    maxLength={150}
                                    value={data.title}
                                    onChange={(e) =>
                                        setData('title', e.target.value)
                                    }
                                    placeholder="Contoh: Liputan Kegiatan Bakti Sosial PontianakHitz"
                                />
                                <InputError message={errors.title} />
                            </div>

                            <div className="grid gap-4 sm:grid-cols-2">
                                <div className="grid gap-2">
                                    <Label>Jenis Karya</Label>
                                    <Select
                                        value={data.type}
                                        onValueChange={(value) =>
                                            setData('type', value)
                                        }
                                    >
                                        <SelectTrigger>
                                            <SelectValue placeholder="Pilih jenis karya" />
                                        </SelectTrigger>
                                        <SelectContent>
                                            {types.map((type) => (
                                                <SelectItem
                                                    key={type.value}
                                                    value={type.value}
                                                >
                                                    {type.label}
                                                </SelectItem>
                                            ))}
                                        </SelectContent>
                                    </Select>
                                    <InputError message={errors.type} />
                                </div>

                                <div className="grid gap-2">
                                    <Label htmlFor="platform">
                                        Platform Publikasi
                                    </Label>
                                    <Input
                                        id="platform"
                                        required
                                        maxLength={50}
                                        list="platform-options"
                                        value={data.platform}
                                        onChange={(e) =>
                                            setData('platform', e.target.value)
                                        }
                                        placeholder="Instagram, Website, TikTok..."
                                    />
                                    <datalist id="platform-options">
                                        {platforms.map((platform) => (
                                            <option
                                                key={platform}
                                                value={platform}
                                            />
                                        ))}
                                    </datalist>
                                    <InputError message={errors.platform} />
                                </div>
                            </div>

                            <div className="grid gap-2">
                                <Label htmlFor="url">Link Karya (URL)</Label>
                                <Input
                                    id="url"
                                    type="url"
                                    required
                                    maxLength={500}
                                    value={data.url}
                                    onChange={(e) =>
                                        setData('url', e.target.value)
                                    }
                                    placeholder="https://instagram.com/p/..."
                                />
                                <p className="text-xs text-muted-foreground">
                                    Pastikan link dapat diakses publik (tidak
                                    dikunci/private).
                                </p>
                                <InputError message={errors.url} />
                            </div>

                            <div className="grid gap-2 sm:max-w-xs">
                                <Label htmlFor="published_at">
                                    Tanggal Terbit
                                </Label>
                                <Input
                                    id="published_at"
                                    type="date"
                                    required
                                    max={today}
                                    value={data.published_at}
                                    onChange={(e) =>
                                        setData('published_at', e.target.value)
                                    }
                                />
                                <InputError message={errors.published_at} />
                            </div>

                            <div className="grid gap-2">
                                <Label htmlFor="notes">
                                    Catatan Peran (Opsional)
                                </Label>
                                <textarea
                                    id="notes"
                                    rows={3}
                                    maxLength={1000}
                                    value={data.notes}
                                    onChange={(e) =>
                                        setData('notes', e.target.value)
                                    }
                                    placeholder="Peranmu pada karya ini, misalnya: penulis berita, desainer grafis, kameramen..."
                                    className="flex w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm shadow-xs focus-visible:ring-1 focus-visible:ring-ring focus-visible:outline-none"
                                />
                                <InputError message={errors.notes} />
                            </div>

                            <div className="flex items-center gap-3 pt-2">
                                <Button
                                    type="submit"
                                    disabled={processing}
                                    className="bg-[#1e40af] text-white hover:bg-[#1e3a8a]"
                                >
                                    {processing && <Spinner />}
                                    Simpan Karya
                                </Button>
                                <Button variant="ghost" asChild>
                                    <Link href={works.index()}>Batal</Link>
                                </Button>
                            </div>
                        </form>
                    </CardContent>
                </Card>
            </div>
        </>
    );
}

WorksCreate.layout = {
    breadcrumbs: [
        { title: 'Dashboard', href: dashboard() },
        { title: 'Daftar Karya', href: works.index() },
        { title: 'Tambah Karya', href: works.create() },
    ],
};
