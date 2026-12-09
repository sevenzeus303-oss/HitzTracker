import { Head, useForm, usePage } from '@inertiajs/react';
import { IdCard, KeyRound, Mail, Phone, ShieldCheck } from 'lucide-react';
import type { FormEvent } from 'react';
import InputError from '@/components/input-error';
import PasswordInput from '@/components/password-input';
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
import { Spinner } from '@/components/ui/spinner';
import { useInitials } from '@/hooks/use-initials';
import { dashboard } from '@/routes';
import profile from '@/routes/profile';

type ProfileForm = {
    name: string;
    email: string;
    phone: string;
};

type PasswordForm = {
    current_password: string;
    password: string;
    password_confirmation: string;
};

export default function ProfileEdit() {
    const { auth } = usePage().props;
    const user = auth.user;
    const getInitials = useInitials();

    const student = user?.student ?? null;
    const isMahasiswa = user?.role === 'mahasiswa';

    const profileForm = useForm<ProfileForm>({
        name: user?.name ?? '',
        email: user?.email ?? '',
        phone: student?.phone ?? '',
    });

    const passwordForm = useForm<PasswordForm>({
        current_password: '',
        password: '',
        password_confirmation: '',
    });

    const submitProfile = (event: FormEvent) => {
        event.preventDefault();

        profileForm.patch(profile.update.url(), {
            preserveScroll: true,
        });
    };

    const submitPassword = (event: FormEvent) => {
        event.preventDefault();

        passwordForm.put(profile.password.url(), {
            preserveScroll: true,
            onSuccess: () => passwordForm.reset(),
        });
    };

    return (
        <>
            <Head title="Profil Saya" />

            <div className="flex flex-1 flex-col gap-6 p-4 sm:p-6">
                <div className="flex flex-wrap items-center gap-4 rounded-2xl bg-gradient-to-r from-[#1e3a8a] via-[#1e40af] to-[#2563eb] px-6 py-5 text-white shadow-sm">
                    <div className="flex size-14 shrink-0 items-center justify-center rounded-full bg-white/15 text-lg font-bold text-white">
                        {getInitials(user?.name ?? '')}
                    </div>
                    <div className="min-w-0">
                        <h1 className="truncate text-lg font-bold tracking-tight">
                            {user?.name}
                        </h1>
                        <div className="mt-0.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-blue-100">
                            <span className="inline-flex items-center gap-1">
                                <ShieldCheck className="size-3.5" />
                                {user?.role_label}
                            </span>
                            {student && (
                                <>
                                    <span>•</span>
                                    <span className="inline-flex items-center gap-1">
                                        <IdCard className="size-3.5" />
                                        NIM: <strong>{student.nim}</strong>
                                    </span>
                                    {student.prodi && (
                                        <>
                                            <span>•</span>
                                            <span>{student.prodi}</span>
                                        </>
                                    )}
                                </>
                            )}
                        </div>
                    </div>
                </div>

                <div className="grid gap-6 lg:grid-cols-2">
                    <Card className="rounded-2xl border-slate-200 shadow-xs dark:border-slate-800">
                        <CardHeader>
                            <div className="flex items-center gap-3">
                                <span className="flex size-10 items-center justify-center rounded-xl bg-blue-50 text-[#1e40af] dark:bg-blue-950 dark:text-blue-300">
                                    <Mail className="size-5" />
                                </span>
                                <div>
                                    <CardTitle>Informasi Profil</CardTitle>
                                    <CardDescription>
                                        Perbarui data akun yang kamu gunakan
                                        untuk masuk.
                                    </CardDescription>
                                </div>
                            </div>
                        </CardHeader>

                        <CardContent>
                            <form
                                onSubmit={submitProfile}
                                className="space-y-5"
                            >
                                <div className="grid gap-2">
                                    <Label htmlFor="name">Nama Lengkap</Label>
                                    <Input
                                        id="name"
                                        value={profileForm.data.name}
                                        onChange={(e) =>
                                            profileForm.setData(
                                                'name',
                                                e.target.value,
                                            )
                                        }
                                        required
                                        maxLength={100}
                                        autoComplete="name"
                                        placeholder="Nama lengkap"
                                    />
                                    <InputError
                                        message={profileForm.errors.name}
                                    />
                                </div>

                                <div className="grid gap-2">
                                    <Label htmlFor="email">Email</Label>
                                    <Input
                                        id="email"
                                        type="email"
                                        value={profileForm.data.email}
                                        onChange={(e) =>
                                            profileForm.setData(
                                                'email',
                                                e.target.value,
                                            )
                                        }
                                        required
                                        maxLength={150}
                                        autoComplete="email"
                                        placeholder="nama@email.com"
                                    />
                                    <InputError
                                        message={profileForm.errors.email}
                                    />
                                </div>

                                {isMahasiswa && (
                                    <div className="grid gap-2">
                                        <Label htmlFor="phone">
                                            Nomor Telepon
                                        </Label>
                                        <div className="relative">
                                            <Phone className="pointer-events-none absolute inset-y-0 left-3 my-auto size-4 text-slate-400" />
                                            <Input
                                                id="phone"
                                                value={profileForm.data.phone}
                                                onChange={(e) =>
                                                    profileForm.setData(
                                                        'phone',
                                                        e.target.value,
                                                    )
                                                }
                                                maxLength={20}
                                                autoComplete="tel"
                                                placeholder="08xxxxxxxxxx"
                                                className="pl-9"
                                            />
                                        </div>
                                        <InputError
                                            message={profileForm.errors.phone}
                                        />
                                    </div>
                                )}

                                {student && (
                                    <div className="grid gap-3 rounded-xl border border-slate-200 bg-slate-50/70 p-3.5 text-xs text-slate-500 sm:grid-cols-3 dark:border-slate-800 dark:bg-slate-900/60 dark:text-slate-400">
                                        <div>
                                            <div className="font-semibold tracking-wider uppercase">
                                                NIM
                                            </div>
                                            <div className="mt-1 font-medium text-slate-800 dark:text-slate-200">
                                                {student.nim}
                                            </div>
                                        </div>
                                        <div>
                                            <div className="font-semibold tracking-wider uppercase">
                                                Program Studi
                                            </div>
                                            <div className="mt-1 font-medium text-slate-800 dark:text-slate-200">
                                                {student.prodi ?? '—'}
                                            </div>
                                        </div>
                                        <div>
                                            <div className="font-semibold tracking-wider uppercase">
                                                Angkatan
                                            </div>
                                            <div className="mt-1 font-medium text-slate-800 dark:text-slate-200">
                                                {student.angkatan ?? '—'}
                                            </div>
                                        </div>
                                    </div>
                                )}

                                <div className="flex items-center gap-3">
                                    <Button
                                        type="submit"
                                        disabled={profileForm.processing}
                                        className="bg-[#1e40af] text-white hover:bg-[#1e3a8a]"
                                    >
                                        {profileForm.processing && <Spinner />}
                                        Simpan Profil
                                    </Button>
                                </div>
                            </form>
                        </CardContent>
                    </Card>

                    <Card className="rounded-2xl border-slate-200 shadow-xs dark:border-slate-800">
                        <CardHeader>
                            <div className="flex items-center gap-3">
                                <span className="flex size-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600 dark:bg-amber-950 dark:text-amber-400">
                                    <KeyRound className="size-5" />
                                </span>
                                <div>
                                    <CardTitle>Ubah Password</CardTitle>
                                    <CardDescription>
                                        Gunakan password yang panjang dan unik
                                        agar akun tetap aman.
                                    </CardDescription>
                                </div>
                            </div>
                        </CardHeader>

                        <CardContent>
                            <form
                                onSubmit={submitPassword}
                                className="space-y-5"
                            >
                                <div className="grid gap-2">
                                    <Label htmlFor="current_password">
                                        Password Saat Ini
                                    </Label>
                                    <PasswordInput
                                        id="current_password"
                                        value={
                                            passwordForm.data.current_password
                                        }
                                        onChange={(e) =>
                                            passwordForm.setData(
                                                'current_password',
                                                e.target.value,
                                            )
                                        }
                                        required
                                        autoComplete="current-password"
                                        placeholder="Masukkan password saat ini"
                                    />
                                    <InputError
                                        message={
                                            passwordForm.errors.current_password
                                        }
                                    />
                                </div>

                                <div className="grid gap-2">
                                    <Label htmlFor="password">
                                        Password Baru
                                    </Label>
                                    <PasswordInput
                                        id="password"
                                        value={passwordForm.data.password}
                                        onChange={(e) =>
                                            passwordForm.setData(
                                                'password',
                                                e.target.value,
                                            )
                                        }
                                        required
                                        minLength={8}
                                        autoComplete="new-password"
                                        placeholder="Minimal 8 karakter"
                                    />
                                    <InputError
                                        message={passwordForm.errors.password}
                                    />
                                </div>

                                <div className="grid gap-2">
                                    <Label htmlFor="password_confirmation">
                                        Konfirmasi Password Baru
                                    </Label>
                                    <PasswordInput
                                        id="password_confirmation"
                                        value={
                                            passwordForm.data
                                                .password_confirmation
                                        }
                                        onChange={(e) =>
                                            passwordForm.setData(
                                                'password_confirmation',
                                                e.target.value,
                                            )
                                        }
                                        required
                                        minLength={8}
                                        autoComplete="new-password"
                                        placeholder="Ulangi password baru"
                                    />
                                    <InputError
                                        message={
                                            passwordForm.errors
                                                .password_confirmation
                                        }
                                    />
                                </div>

                                <div className="flex items-center gap-3">
                                    <Button
                                        type="submit"
                                        disabled={passwordForm.processing}
                                        className="bg-[#1e40af] text-white hover:bg-[#1e3a8a]"
                                    >
                                        {passwordForm.processing && <Spinner />}
                                        Perbarui Password
                                    </Button>
                                </div>
                            </form>
                        </CardContent>
                    </Card>
                </div>
            </div>
        </>
    );
}

ProfileEdit.layout = {
    breadcrumbs: [
        { title: 'Dashboard', href: dashboard() },
        { title: 'Profil Saya', href: profile.edit() },
    ],
};
