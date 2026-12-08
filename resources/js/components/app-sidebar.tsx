import { Link, router, usePage } from '@inertiajs/react';
import {
    Award,
    CalendarDays,
    Download,
    FileText,
    LayoutGrid,
    LogOut,
    SquarePlus,
    Users,
} from 'lucide-react';
import AppLogo from '@/components/app-logo';
import {
    Sidebar,
    SidebarContent,
    SidebarHeader,
    useSidebar,
} from '@/components/ui/sidebar';
import {
    Tooltip,
    TooltipContent,
    TooltipTrigger,
} from '@/components/ui/tooltip';
import { dashboard, logout } from '@/routes';
import exportRoutes from '@/routes/export';
import periods from '@/routes/periods';
import portfolio from '@/routes/portfolio';
import students from '@/routes/students';
import works from '@/routes/works';

export function AppSidebar() {
    const page = usePage();
    const { auth } = page.props;
    const currentPath = page.url.split('?')[0] ?? page.url;
    const isPengurus = auth.user?.role === 'pengurus';
    const studentProfile = auth.user?.student ?? null;
    const { state } = useSidebar();
    const isCollapsed = state === 'collapsed';

    const isDashboardActive = currentPath.startsWith('/dashboard');
    const isWorksCreateActive = currentPath === '/karya/tambah';
    const isWorksIndexActive =
        currentPath.startsWith('/karya') && !isWorksCreateActive;
    const isStudentsActive = currentPath.startsWith('/mahasiswa');
    const isPeriodsActive = currentPath.startsWith('/periode');
    const isPortfolioActive = currentPath.startsWith('/portofolio');

    const handleLogout = () => {
        router.post(logout.url());
    };

    const navItemClass = (active: boolean) =>
        `flex items-center gap-3 rounded-xl px-2.5 py-2 text-sm transition group-data-[collapsible=icon]:justify-center group-data-[collapsible=icon]:p-1 ${
            active
                ? 'bg-[#eef4ff] font-semibold text-[#1e40af] group-data-[collapsible=icon]:bg-transparent dark:bg-blue-950/60 dark:text-blue-300'
                : 'font-medium text-slate-600 hover:bg-slate-100 group-data-[collapsible=icon]:hover:bg-transparent dark:text-slate-300 dark:hover:bg-slate-800'
        }`;

    const navIconClass = (active: boolean) =>
        `flex size-9 shrink-0 items-center justify-center rounded-xl transition ${
            active
                ? 'bg-[#1e40af] text-white shadow-sm'
                : 'border border-slate-200 bg-slate-50/70 text-slate-600 hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300'
        }`;

    return (
        <Sidebar collapsible="icon" variant="sidebar" className="print:hidden">
            <SidebarHeader className="flex h-16 justify-center border-b border-slate-100 px-3 group-data-[collapsible=icon]:items-center group-data-[collapsible=icon]:px-0 dark:border-slate-800">
                <Link
                    href={dashboard()}
                    prefetch
                    className="flex items-center rounded-xl px-1.5 py-1 group-data-[collapsible=icon]:justify-center group-data-[collapsible=icon]:p-0"
                >
                    <AppLogo />
                </Link>
            </SidebarHeader>

            <SidebarContent className="px-3 py-4 group-data-[collapsible=icon]:px-2">
                <div className="mb-2 px-2 text-[11px] font-semibold tracking-wider text-slate-400 uppercase group-data-[collapsible=icon]:hidden">
                    Menu Utama
                </div>

                <nav className="space-y-2">
                    <Tooltip>
                        <TooltipTrigger asChild>
                            <Link
                                href={dashboard()}
                                className={navItemClass(isDashboardActive)}
                            >
                                <span
                                    className={navIconClass(isDashboardActive)}
                                >
                                    <LayoutGrid className="size-4" />
                                </span>
                                <span className="truncate group-data-[collapsible=icon]:hidden">
                                    Dashboard
                                </span>
                            </Link>
                        </TooltipTrigger>
                        {isCollapsed && (
                            <TooltipContent side="right">
                                Dashboard
                            </TooltipContent>
                        )}
                    </Tooltip>

                    <Tooltip>
                        <TooltipTrigger asChild>
                            <Link
                                href={works.index()}
                                className={navItemClass(isWorksIndexActive)}
                            >
                                <span
                                    className={navIconClass(isWorksIndexActive)}
                                >
                                    <FileText className="size-4" />
                                </span>
                                <span className="truncate group-data-[collapsible=icon]:hidden">
                                    Daftar Karya
                                </span>
                            </Link>
                        </TooltipTrigger>
                        {isCollapsed && (
                            <TooltipContent side="right">
                                Daftar Karya
                            </TooltipContent>
                        )}
                    </Tooltip>

                    {isPengurus ? (
                        <>
                            <Tooltip>
                                <TooltipTrigger asChild>
                                    <Link
                                        href={students.index()}
                                        className={navItemClass(
                                            isStudentsActive,
                                        )}
                                    >
                                        <span
                                            className={navIconClass(
                                                isStudentsActive,
                                            )}
                                        >
                                            <Users className="size-4" />
                                        </span>
                                        <span className="truncate group-data-[collapsible=icon]:hidden">
                                            Mahasiswa
                                        </span>
                                    </Link>
                                </TooltipTrigger>
                                {isCollapsed && (
                                    <TooltipContent side="right">
                                        Mahasiswa
                                    </TooltipContent>
                                )}
                            </Tooltip>

                            <Tooltip>
                                <TooltipTrigger asChild>
                                    <Link
                                        href={periods.index()}
                                        className={navItemClass(
                                            isPeriodsActive,
                                        )}
                                    >
                                        <span
                                            className={navIconClass(
                                                isPeriodsActive,
                                            )}
                                        >
                                            <CalendarDays className="size-4" />
                                        </span>
                                        <span className="truncate group-data-[collapsible=icon]:hidden">
                                            Periode
                                        </span>
                                    </Link>
                                </TooltipTrigger>
                                {isCollapsed && (
                                    <TooltipContent side="right">
                                        Periode
                                    </TooltipContent>
                                )}
                            </Tooltip>

                            <Tooltip>
                                <TooltipTrigger asChild>
                                    <a
                                        href={exportRoutes.works.url()}
                                        className={navItemClass(false)}
                                    >
                                        <span className={navIconClass(false)}>
                                            <Download className="size-4" />
                                        </span>
                                        <span className="truncate group-data-[collapsible=icon]:hidden">
                                            Export CSV
                                        </span>
                                    </a>
                                </TooltipTrigger>
                                {isCollapsed && (
                                    <TooltipContent side="right">
                                        Export CSV
                                    </TooltipContent>
                                )}
                            </Tooltip>
                        </>
                    ) : (
                        <>
                            <Tooltip>
                                <TooltipTrigger asChild>
                                    <Link
                                        href={works.create()}
                                        className={navItemClass(
                                            isWorksCreateActive,
                                        )}
                                    >
                                        <span
                                            className={navIconClass(
                                                isWorksCreateActive,
                                            )}
                                        >
                                            <SquarePlus className="size-4" />
                                        </span>
                                        <span className="truncate group-data-[collapsible=icon]:hidden">
                                            Tambah Karya
                                        </span>
                                    </Link>
                                </TooltipTrigger>
                                {isCollapsed && (
                                    <TooltipContent side="right">
                                        Tambah Karya
                                    </TooltipContent>
                                )}
                            </Tooltip>

                            {studentProfile && (
                                <Tooltip>
                                    <TooltipTrigger asChild>
                                        <Link
                                            href={portfolio.show(
                                                studentProfile.id,
                                            )}
                                            className={navItemClass(
                                                isPortfolioActive,
                                            )}
                                        >
                                            <span
                                                className={navIconClass(
                                                    isPortfolioActive,
                                                )}
                                            >
                                                <Award className="size-4" />
                                            </span>
                                            <span className="truncate group-data-[collapsible=icon]:hidden">
                                                Portofolio
                                            </span>
                                        </Link>
                                    </TooltipTrigger>
                                    {isCollapsed && (
                                        <TooltipContent side="right">
                                            Portofolio
                                        </TooltipContent>
                                    )}
                                </Tooltip>
                            )}
                        </>
                    )}

                    <div className="my-3 border-t border-slate-100 pt-3 dark:border-slate-800">
                        <Tooltip>
                            <TooltipTrigger asChild>
                                <button
                                    type="button"
                                    onClick={handleLogout}
                                    className="flex w-full items-center gap-3 rounded-xl px-2.5 py-2 text-sm font-medium text-rose-600 transition group-data-[collapsible=icon]:justify-center group-data-[collapsible=icon]:p-1 hover:bg-rose-50 group-data-[collapsible=icon]:hover:bg-transparent dark:text-rose-400 dark:hover:bg-rose-950/40"
                                >
                                    <span className="flex size-9 shrink-0 items-center justify-center rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-100 dark:bg-rose-950/60 dark:text-rose-400">
                                        <LogOut className="size-4" />
                                    </span>
                                    <span className="truncate group-data-[collapsible=icon]:hidden">
                                        Keluar
                                    </span>
                                </button>
                            </TooltipTrigger>
                            {isCollapsed && (
                                <TooltipContent side="right">
                                    Keluar
                                </TooltipContent>
                            )}
                        </Tooltip>
                    </div>
                </nav>
            </SidebarContent>
        </Sidebar>
    );
}
