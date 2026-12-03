@php
    $profileUrl = \Illuminate\Support\Facades\Route::has('profile.artist')
        ? route('profile.artist')
        : url('/admin/profil-artist');

    $isProfileActive = \Illuminate\Support\Facades\Route::has('profile.artist')
        ? request()->routeIs('profile.artist')
        : request()->is('admin/profil-artist*');

    $logoutUrl = route('logout');

    $hasInquiryTbl = \Illuminate\Support\Facades\Schema::hasTable('career_inquiries');
    $navWaitingInquiries = $hasInquiryTbl
        ? \App\Models\CareerInquiry::whereIn('status', ['pending', 'draft'])
            ->orderBy('sla_due_at')
            ->orderByDesc('id')
            ->limit(5)
            ->get()
        : collect();
    $navWaitingCount = $hasInquiryTbl
        ? \App\Models\CareerInquiry::whereIn('status', ['pending', 'draft'])->count()
        : 0;
@endphp


<header class="fixed top-0 left-0 lg:left-72 right-0 h-16 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-40 flex items-center justify-between gap-3 px-4 lg:px-space-lg border-b border-surface-container-high/60">
    {{-- Tombol Burger Mobile + Kolom Pencarian --}}
    <div class="flex items-center gap-3 flex-1 max-w-md min-w-0">
        <button
            type="button"
            id="admin-mobile-menu-btn"
            aria-label="Buka menu navigasi admin"
            aria-expanded="false"
            aria-controls="admin-sidebar"
            class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-lg border border-outline-variant/40 bg-surface-container-low text-on-surface hover:border-primary hover:text-primary transition-colors cursor-pointer shrink-0"
        >
            <span id="admin-burger-icon" class="material-symbols-outlined text-[22px]">menu</span>
        </button>

        <div class="relative w-full flex items-center min-w-0">
            <span class="material-symbols-outlined absolute left-3 lg:left-space-md text-on-surface-variant text-[20px] pointer-events-none">search</span>
            <input
                id="admin-navbar-search"
                type="search"
                class="w-full pl-9 lg:pl-10 pr-3 lg:pr-space-md py-space-xs rounded-lg bg-surface-container-low text-on-surface placeholder:text-on-surface-variant font-body-md text-body-md border border-outline-variant/40 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:bg-surface-container-lowest transition-all"
                placeholder="{{ $searchPlaceholder ?? 'Cari aset, pipeline, proyek, tiket, atau pengaturan...' }}"
            >
        </div>
    </div>

    {{-- Status & Trigger Profil --}}
    <div class="flex items-center gap-space-md shrink-0">
        <div class="hidden xl:flex items-center gap-space-xs px-space-sm py-1 rounded-full bg-secondary-container/40 border border-secondary-container">
            <span class="w-2 h-2 rounded-full bg-tertiary-container animate-pulse"></span>
            <span class="font-label-sm text-label-sm text-on-secondary-fixed-variant font-semibold uppercase tracking-wider">Syncing Live</span>
        </div>

        {{-- Notifikasi Kontak / Pesan Masuk --}}
        <div x-data="{ notifOpen: false }" @click.outside="notifOpen = false" class="relative">
            <button
                type="button"
                id="navbar-inquiry-bell"
                @click="notifOpen = !notifOpen"
                :aria-expanded="notifOpen"
                aria-label="Notifikasi pesan masuk"
                title="Notifikasi Kontak & Pesan Masuk"
                class="relative inline-flex items-center justify-center w-9 h-9 rounded-lg border border-outline-variant/40 bg-surface-container-low text-on-surface hover:border-primary hover:text-primary transition-colors cursor-pointer"
            >
                <span class="material-symbols-outlined text-[20px]">notifications</span>
                <span
                    id="navbar-waiting-inquiries-badge"
                    class="{{ $navWaitingCount > 0 ? 'inline-flex' : 'hidden' }} -top-1.5 -right-1.5 absolute min-w-[18px] h-[18px] px-1 rounded-full bg-primary text-on-primary text-[10px] font-bold items-center justify-center shadow-sm"
                >{{ $navWaitingCount }}</span>
            </button>

            <div
                x-show="notifOpen"
                x-transition:enter="transition ease-out duration-150"
                x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-100"
                x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
                style="display: none;"
                class="absolute right-0 mt-2 w-80 sm:w-96 rounded-xl bg-white shadow-xl border border-outline-variant/40 z-50 overflow-hidden"
            >
                <div class="px-4 py-3 border-b border-outline-variant/30 flex items-center justify-between bg-surface-container-low/60">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-on-surface">Notifikasi Pesan Masuk</p>
                        <p id="navbar-notif-subtitle" class="text-[11px] text-on-surface-variant">{{ $navWaitingCount }} pesan menunggu balasan</p>
                    </div>
                    <a href="{{ url('/admin/pesan-and-sla-karier') }}" class="text-xs font-bold text-primary hover:underline">Buka Semua</a>
                </div>

                <div id="navbar-notif-list" class="max-h-72 overflow-y-auto divide-y divide-outline-variant/20">
                    @forelse ($navWaitingInquiries as $navInq)
                        <div class="p-3 hover:bg-surface-container-low/70 transition-colors flex flex-col gap-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-bold text-on-surface truncate">{{ $navInq->sender_name }}</span>
                                <span class="px-1.5 py-0.5 rounded bg-primary-fixed text-primary text-[10px] font-bold shrink-0">{{ $navInq->category }}</span>
                            </div>
                            <p class="text-xs text-on-surface-variant line-clamp-1">{{ $navInq->subject }}</p>
                            <div class="flex items-center justify-between pt-1">
                                <span class="text-[11px] text-secondary">{{ $navInq->ticket_code }} &bull; {{ $navInq->created_at?->diffForHumans() ?? 'Baru saja' }}</span>
                                <a href="{{ url('/admin/pesan-and-sla-karier?pesan=' . $navInq->id) }}" class="text-[11px] font-bold text-primary hover:underline flex items-center gap-0.5">
                                    <span>Balas di Halaman Pesan</span>
                                    <span class="material-symbols-outlined text-[13px]">arrow_forward</span>
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="p-4 text-center text-xs text-on-surface-variant">
                            Semua pesan masuk sudah dibalas.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Dropdown Menu Profil Artist --}}
        <div x-data="{ open: false }" @click.outside="open = false" class="relative">
            <button
                type="button"
                id="navbar-profile-trigger"
                @click="open = !open"
                :aria-expanded="open"
                aria-label="Menu Profil Artist"
                title="Menu Akun & Profil Studio"
                class="group flex items-center gap-space-sm rounded-xl py-1 px-2 -mr-2 text-left transition-colors hover:bg-surface-container-high/70 focus:outline-none focus:ring-2 focus:ring-primary/30 cursor-pointer {{ $isProfileActive ? 'bg-primary-fixed/60 ring-1 ring-primary/30' : '' }}"
            >
                <div class="hidden md:block text-right">
                    <div class="font-title-md text-title-md leading-none text-on-surface font-semibold group-hover:text-primary transition-colors">
                        {{ auth()->user()->name ?? 'Muhammad Virly' }}
                    </div>
                    <div class="font-label-sm text-label-sm text-on-surface-variant leading-none mt-1">
                        {{ $userRole ?? 'Lead 3D Generalist' }}
                    </div>
                </div>
                <div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center shrink-0 shadow-sm group-hover:scale-105 transition-transform">
                    <span class="material-symbols-outlined text-on-primary text-[18px]">person</span>
                </div>
                <span
                    class="material-symbols-outlined text-on-surface-variant text-[18px] transition-transform duration-200"
                    :class="{ 'rotate-180': open }"
                >expand_more</span>
            </button>

            {{-- Kotak Menu Dropdown --}}
            <div
                x-show="open"
                x-transition:enter="transition ease-out duration-150"
                x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-100"
                x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
                style="display: none;"
                class="absolute right-0 mt-2 w-56 rounded-xl bg-white shadow-lg border border-outline-variant/40 py-1.5 z-50"
            >
                {{-- Info Singkat Akun (Muncul di layar kecil/mobile) --}}
                <div class="px-4 py-2 border-b border-outline-variant/30 md:hidden">
                    <p class="text-sm font-semibold text-on-surface truncate">{{ auth()->user()->name ?? 'Muhammad Virly' }}</p>
                    <p class="text-xs text-on-surface-variant truncate">{{ auth()->user()->email ?? env('ADMIN_EMAIL', 'muhammadvirly350@gmail.com') }}</p>
                </div>

                {{-- Tombol Profil Studio --}}
                <a
                    href="{{ $profileUrl }}"
                    class="flex items-center gap-2.5 px-4 py-2.5 text-sm font-medium transition-colors {{ $isProfileActive ? 'bg-primary-fixed/50 text-primary font-semibold' : 'text-on-surface hover:bg-surface-container-low' }}"
                >
                    <span class="material-symbols-outlined text-[19px]">badge</span>
                    <span>Profil Studio</span>
                </a>

                <div class="my-1 border-t border-outline-variant/30"></div>

                {{-- Tombol Logout (Wajib menggunakan Form POST untuk keamanan CSRF Laravel) --}}
                <form method="POST" action="{{ $logoutUrl }}" class="m-0">
                    @csrf
                    <button
                        type="submit"
                        class="w-full flex items-center gap-2.5 px-4 py-2.5 text-sm font-medium text-red-600 hover:bg-red-50 transition-colors cursor-pointer text-left"
                    >
                        <span class="material-symbols-outlined text-[19px]">logout</span>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>

<script>
    (function () {
        if (window.__virlyAdminDrawerBound) return;
        window.__virlyAdminDrawerBound = true;

        function getDrawerElements() {
            return {
                btn: document.getElementById('admin-mobile-menu-btn'),
                sidebar: document.getElementById('admin-sidebar'),
                backdrop: document.getElementById('admin-sidebar-backdrop'),
                icon: document.getElementById('admin-burger-icon'),
            };
        }

        function isAdminDrawerOpen() {
            const { sidebar } = getDrawerElements();
            return Boolean(sidebar && sidebar.classList.contains('translate-x-0'));
        }

        function unlockAdminScroll() {
            document.documentElement.classList.remove('overflow-hidden');
            document.body.classList.remove('overflow-hidden');
            document.querySelectorAll('.fi-main-ctn[inert]').forEach(function (el) {
                el.removeAttribute('inert');
            });
        }

        function setAdminDrawer(open) {
            const { btn, sidebar, backdrop, icon } = getDrawerElements();
            const shouldOpen = Boolean(open) && window.innerWidth < 1024;

            if (btn) {
                btn.setAttribute('aria-expanded', shouldOpen ? 'true' : 'false');
                btn.setAttribute('aria-label', shouldOpen ? 'Tutup menu navigasi admin' : 'Buka menu navigasi admin');
            }
            if (icon) icon.textContent = shouldOpen ? 'close' : 'menu';

            if (sidebar) {
                sidebar.classList.toggle('-translate-x-full', !shouldOpen);
                sidebar.classList.toggle('translate-x-0', shouldOpen);
            }
            if (backdrop) {
                backdrop.classList.toggle('opacity-0', !shouldOpen);
                backdrop.classList.toggle('pointer-events-none', !shouldOpen);
                backdrop.classList.toggle('opacity-100', shouldOpen);
            }

            if (shouldOpen) {
                document.body.classList.add('overflow-hidden');
            } else {
                unlockAdminScroll();
            }
        }

        window.setAdminDrawer = setAdminDrawer;
        window.unlockAdminScroll = unlockAdminScroll;

        unlockAdminScroll();
        document.addEventListener('DOMContentLoaded', function () {
            setAdminDrawer(false);
        });
        window.addEventListener('pageshow', function () {
            setAdminDrawer(false);
        });

        document.addEventListener('click', function (e) {
            if (e.target.closest('#admin-mobile-menu-btn')) {
                setAdminDrawer(!isAdminDrawerOpen());
                return;
            }
            if (e.target.closest('#admin-sidebar-close-btn') || e.target.closest('#admin-sidebar-backdrop')) {
                setAdminDrawer(false);
                return;
            }
            if (e.target.closest('#admin-sidebar a') && isAdminDrawerOpen()) {
                setAdminDrawer(false);
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && isAdminDrawerOpen()) {
                setAdminDrawer(false);
            }
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth >= 1024 && isAdminDrawerOpen()) {
                setAdminDrawer(false);
            }
        });

        document.addEventListener('livewire:navigated', function () {
            setAdminDrawer(false);
        });
    })();
</script>
