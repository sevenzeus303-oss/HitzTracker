const prefersDark = () => window.matchMedia('(prefers-color-scheme: dark)').matches;

const resolveAppearance = () => {
    const stored = localStorage.getItem('appearance') || 'light';
    if (stored === 'system') {
        return prefersDark() ? 'dark' : 'light';
    }

    return stored === 'dark' ? 'dark' : 'light';
};

const syncThemeIcons = (isDark) => {
    document.querySelectorAll('[data-theme-icon-sun]').forEach((el) => {
        el.classList.toggle('hidden', !isDark);
    });
    document.querySelectorAll('[data-theme-icon-moon]').forEach((el) => {
        el.classList.toggle('hidden', isDark);
    });
};

const applyTheme = (mode) => {
    const isDark = mode === 'dark';
    document.documentElement.classList.toggle('dark', isDark);
    document.documentElement.style.colorScheme = isDark ? 'dark' : 'light';
    syncThemeIcons(isDark);
};

document.addEventListener('DOMContentLoaded', () => {
    applyTheme(resolveAppearance());

    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const next = document.documentElement.classList.contains('dark') ? 'light' : 'dark';
            localStorage.setItem('appearance', next);
            applyTheme(next);
        });
    });

    // Sidebar collapse (desktop) & slide-over drawer (mobile)
    const shell = document.querySelector('[data-app-shell]');
    const mobileSidebar = document.querySelector('[data-mobile-sidebar]');
    const mobileBackdrop = document.querySelector('[data-sidebar-backdrop]');

    const closeMobileSidebar = () => {
        if (!mobileSidebar || !mobileBackdrop) {
            return;
        }
        mobileSidebar.classList.add('-translate-x-full');
        mobileBackdrop.classList.add('hidden');
    };

    const openMobileSidebar = () => {
        if (!mobileSidebar || !mobileBackdrop) {
            return;
        }
        mobileSidebar.classList.remove('-translate-x-full');
        mobileBackdrop.classList.remove('hidden');
    };

    if (shell) {
        const savedSidebar = localStorage.getItem('sidebar_state') || 'expanded';
        shell.setAttribute('data-sidebar-state', savedSidebar);

        document.querySelectorAll('[data-sidebar-toggle]').forEach((trigger) => {
            trigger.addEventListener('click', () => {
                if (window.innerWidth >= 1024) {
                    const current = shell.getAttribute('data-sidebar-state') || 'expanded';
                    const next = current === 'collapsed' ? 'expanded' : 'collapsed';
                    shell.setAttribute('data-sidebar-state', next);
                    localStorage.setItem('sidebar_state', next);
                } else if (mobileSidebar?.classList.contains('-translate-x-full')) {
                    openMobileSidebar();
                } else {
                    closeMobileSidebar();
                }
            });
        });

        mobileBackdrop?.addEventListener('click', closeMobileSidebar);
        document.querySelectorAll('[data-mobile-sidebar-close]').forEach((btn) => {
            btn.addEventListener('click', closeMobileSidebar);
        });
    }

    // Dropdown menus (user menu in header)
    document.querySelectorAll('[data-dropdown]').forEach((dropdown) => {
        const trigger = dropdown.querySelector('[data-dropdown-trigger]');
        const menu = dropdown.querySelector('[data-dropdown-menu]');

        if (!trigger || !menu) {
            return;
        }

        trigger.addEventListener('click', (event) => {
            event.stopPropagation();
            const isHidden = menu.classList.contains('hidden');
            document.querySelectorAll('[data-dropdown-menu]').forEach((other) => other.classList.add('hidden'));
            menu.classList.toggle('hidden', !isHidden);
            trigger.setAttribute('aria-expanded', String(isHidden));
        });
    });

    document.addEventListener('click', () => {
        document.querySelectorAll('[data-dropdown-menu]').forEach((menu) => menu.classList.add('hidden'));
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            document.querySelectorAll('[data-dropdown-menu]').forEach((menu) => menu.classList.add('hidden'));
            closeMobileSidebar();
        }
    });

    // Password input show/hide toggle
    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const targetId = button.getAttribute('data-password-toggle');
            const input = targetId ? document.getElementById(targetId) : null;
            if (!input) {
                return;
            }

            const showPassword = input.type === 'password';
            input.type = showPassword ? 'text' : 'password';
            button.querySelector('[data-eye-open]')?.classList.toggle('hidden', showPassword);
            button.querySelector('[data-eye-closed]')?.classList.toggle('hidden', !showPassword);
        });
    });
});
