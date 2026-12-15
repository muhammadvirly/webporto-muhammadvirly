<header class="fixed top-0 w-full z-40">
    <div class="w-full bg-surface-container-lowest border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 flex items-center justify-between gap-space-md h-16">
            {{-- Tombol Burger Mobile (hanya tampil di bawah lg) --}}
            <div class="flex items-center gap-3 lg:hidden">
                <button
                    type="button"
                    id="public-mobile-menu-btn"
                    aria-label="Buka menu navigasi"
                    aria-expanded="false"
                    aria-controls="public-mobile-drawer"
                    class="inline-flex items-center justify-center w-10 h-10 rounded-lg border border-outline-variant bg-surface-container-lowest text-on-surface hover:border-primary hover:text-primary hover:bg-surface-container-low focus:outline-none focus:ring-2 focus:ring-primary/30 transition-colors cursor-pointer"
                >
                    <svg id="public-burger-icon-open" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg id="public-burger-icon-close" class="w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
                <a href="{{ url('/#showcase') }}" class="font-title-md text-title-md font-bold text-on-surface tracking-tight truncate">
                    Muhammad Virly
                </a>
            </div>

            {{-- Navigasi Desktop (tidak berubah di layar lg+) --}}
            <nav class="hidden lg:flex items-center gap-2" id="main-navbar">
                <a class="nav-link px-3.5 py-1.5 font-label-lg text-label-lg rounded-lg transition-colors bg-primary-container text-on-primary-container font-bold"
                   data-target="showcase" href="#showcase">Showcase</a>
                <a class="nav-link px-3.5 py-1.5 font-label-lg text-label-lg rounded-lg transition-colors text-on-surface-variant hover:text-primary hover:bg-surface-container-low"
                   data-target="tentang" href="#tentang">Tentang</a>
                <a class="nav-link px-3.5 py-1.5 font-label-lg text-label-lg rounded-lg transition-colors text-on-surface-variant hover:text-primary hover:bg-surface-container-low"
                   data-target="katalog-aset" href="#katalog-aset">Aset 3D</a>
                <!-- <a class="nav-link px-3.5 py-1.5 font-label-lg text-label-lg rounded-lg transition-colors text-on-surface-variant hover:text-primary hover:bg-surface-container-low"
                   data-target="pipeline" href="#pipeline">Pipeline</a> -->
                <a class="nav-link px-3.5 py-1.5 font-label-lg text-label-lg rounded-lg transition-colors text-on-surface-variant hover:text-primary hover:bg-surface-container-low"
                   data-target="proyek" href="#proyek">Proyek</a>
                <a class="nav-link px-3.5 py-1.5 font-label-lg text-label-lg rounded-lg transition-colors text-on-surface-variant hover:text-primary hover:bg-surface-container-low"
                   data-target="contact" href="#contact">Kontak</a>
            </nav>

            {{-- Tombol Admin Dashboard --}}
            <div class="flex items-center gap-space-md ml-auto lg:ml-0">
                <a class="px-3 py-1.5 sm:px-4 sm:py-2 rounded-lg font-label-lg text-xs sm:text-label-lg transition-colors whitespace-nowrap border hover:border-primary border-outline-variant text-primary hover:bg-surface-container-low"
                   data-path="admin-dashboard" href="{{ url('/admin') }}">
                    Admin Dashboard
                </a>
            </div>
        </div>
    </div>
    <div class="w-full bg-surface-container-low border-b border-outline-variant"></div>
</header>

{{-- Backdrop Mobile Drawer --}}
<div
    id="public-mobile-backdrop"
    class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm opacity-0 pointer-events-none transition-opacity duration-300 lg:hidden"
    aria-hidden="true"
></div>

{{-- Panel Drawer Navigasi Mobile --}}
<aside
    id="public-mobile-drawer"
    role="dialog"
    aria-modal="true"
    aria-label="Menu Navigasi Mobile"
    class="fixed top-0 left-0 z-[60] h-full w-72 max-w-[85vw] bg-surface-container-lowest border-r border-outline-variant shadow-2xl transform -translate-x-full transition-transform duration-300 ease-out flex flex-col justify-between lg:hidden"
>
    <div class="flex flex-col overflow-y-auto">
        {{-- Header Drawer --}}
        <div class="h-16 px-5 flex items-center justify-between border-b border-outline-variant shrink-0">
            <div class="flex flex-col min-w-0">
                <span class="font-title-md text-title-md font-bold text-on-surface tracking-tight truncate">Muhammad Virly</span>
                <span class="font-label-sm text-label-sm text-primary uppercase tracking-wider truncate">3D Generalist</span>
            </div>
            <button
                type="button"
                id="public-mobile-close-btn"
                aria-label="Tutup menu navigasi"
                class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-outline-variant text-on-surface-variant hover:text-primary hover:border-primary hover:bg-surface-container-low transition-colors cursor-pointer"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        {{-- Daftar Tautan Navigasi Mobile --}}
        <nav class="p-4 flex flex-col gap-1.5" id="mobile-main-navbar">
            <a class="mobile-nav-link flex items-center justify-between px-4 py-3 rounded-xl font-label-lg text-label-lg transition-colors bg-primary-container text-on-primary-container font-bold"
               data-target="showcase" href="#showcase">
                <span>Showcase</span>
            </a>
            <a class="mobile-nav-link flex items-center justify-between px-4 py-3 rounded-xl font-label-lg text-label-lg transition-colors text-on-surface-variant hover:text-primary hover:bg-surface-container-low"
               data-target="tentang" href="#tentang">
                <span>Tentang</span>
            </a>
            <a class="mobile-nav-link flex items-center justify-between px-4 py-3 rounded-xl font-label-lg text-label-lg transition-colors text-on-surface-variant hover:text-primary hover:bg-surface-container-low"
               data-target="katalog-aset" href="#katalog-aset">
                <span>Aset 3D</span>
            </a>
            <a class="mobile-nav-link flex items-center justify-between px-4 py-3 rounded-xl font-label-lg text-label-lg transition-colors text-on-surface-variant hover:text-primary hover:bg-surface-container-low"
               data-target="pipeline" href="#pipeline">
                <span>Pipeline</span>
            </a>
            <a class="mobile-nav-link flex items-center justify-between px-4 py-3 rounded-xl font-label-lg text-label-lg transition-colors text-on-surface-variant hover:text-primary hover:bg-surface-container-low"
               data-target="proyek" href="#proyek">
                <span>Proyek</span>
            </a>
            <a class="mobile-nav-link flex items-center justify-between px-4 py-3 rounded-xl font-label-lg text-label-lg transition-colors text-on-surface-variant hover:text-primary hover:bg-surface-container-low"
               data-target="contact" href="#contact">
                <span>Kontak</span>
            </a>
        </nav>
    </div>

    {{-- Footer Drawer --}}
    <div class="p-4 border-t border-outline-variant bg-surface-container-low/60 shrink-0">
        <a
            href="{{ url('/admin') }}"
            class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-primary text-on-primary hover:bg-primary-container font-label-lg text-label-lg font-bold shadow-sm transition-colors"
        >
            <span>Admin Dashboard</span>
        </a>
    </div>
</aside>

<script>
    (function () {
        if (window.__virlyPublicNavbarInit) return;
        window.__virlyPublicNavbarInit = true;

        document.addEventListener('DOMContentLoaded', function () {
            const desktopLinks = document.querySelectorAll('#main-navbar .nav-link');
            const mobileLinks = document.querySelectorAll('#mobile-main-navbar .mobile-nav-link');
            const allNavLinks = [...desktopLinks, ...mobileLinks];

            const activeClasses = ['bg-primary-container', 'text-on-primary-container', 'font-bold'];
            const inactiveClasses = ['text-on-surface-variant', 'hover:text-primary', 'hover:bg-surface-container-low'];

            const menuBtn = document.getElementById('public-mobile-menu-btn');
            const closeBtn = document.getElementById('public-mobile-close-btn');
            const drawer = document.getElementById('public-mobile-drawer');
            const backdrop = document.getElementById('public-mobile-backdrop');
            const iconOpen = document.getElementById('public-burger-icon-open');
            const iconClose = document.getElementById('public-burger-icon-close');

            let isDrawerOpen = false;
            let isManualClick = false;
            let clickTimeout = null;

            function setMobileDrawer(open) {
                if (!drawer || !backdrop || !menuBtn) return;
                isDrawerOpen = Boolean(open);

                menuBtn.setAttribute('aria-expanded', isDrawerOpen ? 'true' : 'false');
                menuBtn.setAttribute('aria-label', isDrawerOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi');

                if (iconOpen) iconOpen.classList.toggle('hidden', isDrawerOpen);
                if (iconClose) iconClose.classList.toggle('hidden', !isDrawerOpen);

                drawer.classList.toggle('-translate-x-full', !isDrawerOpen);
                drawer.classList.toggle('translate-x-0', isDrawerOpen);

                backdrop.classList.toggle('opacity-0', !isDrawerOpen);
                backdrop.classList.toggle('pointer-events-none', !isDrawerOpen);
                backdrop.classList.toggle('opacity-100', isDrawerOpen);

                document.body.classList.toggle('overflow-hidden', isDrawerOpen);
            }

            if (menuBtn) {
                menuBtn.addEventListener('click', function () {
                    setMobileDrawer(!isDrawerOpen);
                });
            }

            if (closeBtn) {
                closeBtn.addEventListener('click', function () {
                    setMobileDrawer(false);
                });
            }

            if (backdrop) {
                backdrop.addEventListener('click', function () {
                    setMobileDrawer(false);
                });
            }

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && isDrawerOpen) {
                    setMobileDrawer(false);
                }
            });

            window.addEventListener('resize', function () {
                if (window.innerWidth >= 1024 && isDrawerOpen) {
                    setMobileDrawer(false);
                }
            });

            function setActiveLink(targetId) {
                allNavLinks.forEach((link) => {
                    if (link.dataset.target === targetId) {
                        link.classList.remove(...inactiveClasses);
                        link.classList.add(...activeClasses);
                        link.setAttribute('aria-current', 'page');
                    } else {
                        link.classList.remove(...activeClasses);
                        link.classList.add(...inactiveClasses);
                        link.removeAttribute('aria-current');
                    }
                });
            }

            // 1. Update warna aktif langsung saat tombol diklik & tutup drawer mobile
            allNavLinks.forEach((link) => {
                link.addEventListener('click', function () {
                    const targetId = this.dataset.target;
                    setActiveLink(targetId);

                    if (isDrawerOpen) {
                        setMobileDrawer(false);
                    }

                    isManualClick = true;
                    clearTimeout(clickTimeout);
                    clickTimeout = setTimeout(() => {
                        isManualClick = false;
                    }, 800);
                });
            });

            // 2. Scroll-spy berdasarkan posisi section
            const sections = Array.from(desktopLinks)
                .map((link) => document.getElementById(link.dataset.target))
                .filter((el) => el !== null)
                .sort((a, b) => a.offsetTop - b.offsetTop);

            function onScrollSpy() {
                if (isManualClick) return;

                const scrollPosition = window.scrollY + 180;

                if ((window.innerHeight + window.scrollY) >= document.body.offsetHeight - 40) {
                    const bottomSection = sections[sections.length - 1];
                    if (bottomSection) setActiveLink(bottomSection.id);
                    return;
                }

                let currentSectionId = sections.length > 0 ? sections[0].id : 'showcase';

                for (let i = 0; i < sections.length; i++) {
                    if (scrollPosition >= sections[i].offsetTop) {
                        currentSectionId = sections[i].id;
                    }
                }

                setActiveLink(currentSectionId);
            }

            window.addEventListener('scroll', onScrollSpy, { passive: true });
            onScrollSpy();
        });
    })();
</script>
