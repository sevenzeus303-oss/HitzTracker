import { Head, useForm } from '@inertiajs/react';
import type { FormEvent } from 'react';
import InputError from '@/components/input-error';
import PasswordInput from '@/components/password-input';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { store } from '@/routes/login';

type Props = {
    isLocal: boolean;
};

export default function Login({ isLocal }: Props) {
    const { data, setData, post, processing, errors, reset } = useForm({
        login: '',
        password: '',
        remember: false,
    });

    const handleSubmit = (event: FormEvent) => {
        event.preventDefault();

        post(store.url(), {
            onFinish: () => reset('password'),
        });
    };

    return (
        <>
            <Head title="Masuk | PH Karya PontianakHitz" />

            <form onSubmit={handleSubmit} className="flex flex-col gap-5">
                <div className="grid gap-4">
                    <div className="grid gap-1.5">
                        <Label
                            htmlFor="login"
                            className="text-xs font-semibold tracking-wider text-slate-500 uppercase"
                        >
                            Email / NIM
                        </Label>
                        <Input
                            id="login"
                            type="text"
                            name="login"
                            required
                            autoFocus
                            tabIndex={1}
                            autoComplete="username"
                            value={data.login}
                            onChange={(e) => setData('login', e.target.value)}
                            placeholder="Masukkan Email atau NIM (contoh: H10712301)"
                            className="h-11 bg-slate-50 dark:bg-slate-800"
                        />
                        <InputError message={errors.login} />
                    </div>

                    <div className="grid gap-1.5">
                        <Label
                            htmlFor="password"
                            className="text-xs font-semibold tracking-wider text-slate-500 uppercase"
                        >
                            Password
                        </Label>
                        <PasswordInput
                            id="password"
                            name="password"
                            required
                            tabIndex={2}
                            autoComplete="current-password"
                            value={data.password}
                            onChange={(e) =>
                                setData('password', e.target.value)
                            }
                            placeholder="Masukkan password"
                            className="h-11 bg-slate-50 dark:bg-slate-800"
                        />
                        <InputError message={errors.password} />
                    </div>

                    <div className="flex items-center justify-between gap-2">
                        <div className="flex items-center space-x-2.5">
                            <Checkbox
                                id="remember"
                                name="remember"
                                tabIndex={3}
                                checked={data.remember}
                                onCheckedChange={(checked) =>
                                    setData('remember', Boolean(checked))
                                }
                            />
                            <Label
                                htmlFor="remember"
                                className="text-xs text-slate-600 dark:text-slate-300"
                            >
                                Ingat sesi masuk saya
                            </Label>
                        </div>
                    </div>

                    <Button
                        type="submit"
                        className="mt-2 h-11 w-full bg-gradient-to-r from-[#37517e] to-[#2563eb] font-semibold tracking-wide text-white hover:opacity-95"
                        tabIndex={4}
                        disabled={processing}
                        data-test="login-button"
                    >
                        {processing && <Spinner />}
                        Masuk
                    </Button>
                </div>
            </form>

            {isLocal && (
                <div className="mt-5 rounded-2xl border border-blue-100 bg-blue-50/70 px-3.5 py-3 text-[11px] text-slate-600 dark:border-blue-900/50 dark:bg-blue-950/40 dark:text-slate-300">
                    <p className="font-bold text-[#1e40af] dark:text-blue-300">
                        Akun Demo (Local)
                    </p>
                    <p className="mt-1">
                        Pengurus:{' '}
                        <span className="font-mono">
                            deni@pontianakhitz.test
                        </span>{' '}
                        / <span className="font-mono">password</span>
                    </p>
                    <p className="mt-0.5">
                        Mahasiswa: <span className="font-mono">H10712301</span>{' '}
                        / <span className="font-mono">password</span>
                    </p>
                </div>
            )}
        </>
    );
}

Login.layout = {
    title: 'Masuk Portal PH Karya',
    description: 'Silakan masuk menggunakan email atau NIM PontianakHitz',
};
