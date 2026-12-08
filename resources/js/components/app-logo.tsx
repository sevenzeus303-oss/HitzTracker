import { usePage } from '@inertiajs/react';

export default function AppLogo() {
    const { auth } = usePage().props;
    const isPengurus = auth.user?.role === 'pengurus';

    return (
        <>
            <span className="flex aspect-square size-9 shrink-0 items-center justify-center rounded-xl dark:bg-white dark:p-1">
                <img
                    src="/logo-pontianakhitz.png"
                    alt="Logo PontianakHitz"
                    className="size-9 shrink-0 object-contain dark:size-full"
                />
            </span>
            <div className="ml-1.5 grid flex-1 text-left group-data-[collapsible=icon]:hidden">
                <span className="truncate text-base leading-tight font-extrabold tracking-tight text-[#1e3a8a] dark:text-white">
                    PH Karya
                </span>
                <span className="truncate text-[10px] font-semibold tracking-wider text-slate-400 uppercase">
                    {isPengurus ? 'Portal Pengurus' : 'Portal Mahasiswa'}
                </span>
            </div>
        </>
    );
}
