{{-- Backdrop Mobile Drawer Admin --}}
<div
    id="admin-sidebar-backdrop"
    class="fixed inset-0 z-40 bg-black/50 backdrop-blur-sm opacity-0 pointer-events-none transition-opacity duration-300 lg:hidden"
    aria-hidden="true"
></div>

<aside
    id="admin-sidebar"
    aria-label="Navigasi Studio Admin"
    class="fixed left-0 top-0 h-full w-72 max-w-[85vw] bg-surface-container-lowest z-50 flex flex-col justify-between shadow-[0_1px_8px_rgba(0,0,0,0.04)] border-r border-surface-container-high/60 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-out overflow-y-auto"
>
    <div class="flex flex-col">
        {{-- Brand Header --}}
        <div class="h-16 px-space-lg flex items-center justify-between gap-space-sm bg-surface-container-lowest border-b border-surface-container-high/60 shrink-0">
            <div class="flex items-center gap-space-sm min-w-0">
                <div class="w-9 h-9 rounded-lg bg-primary flex items-center justify-center text-on-primary shadow-sm shrink-0">
                    <span class="material-symbols-outlined text-[20px]">view_in_ar</span>
                </div>
                <div class="flex flex-col min-w-0">
                    <span class="font-title-md text-title-md text-on-surface leading-tight font-bold tracking-tight truncate">VIRLY STUDIO</span>
                    <span class="font-label-sm text-label-sm text-on-surface-variant truncate">3D Pipeline &amp; Admin</span>
                </div>
            </div>
            <button
                type="button"
                id="admin-sidebar-close-btn"
                aria-label="Tutup menu navigasi"
                class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded-lg text-on-surface-variant hover:text-primary hover:bg-surface-container transition-colors cursor-pointer shrink-0"
            >
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>

        {{-- Navigation Links --}}
        <div class="px-space-md py-space-sm">
            <span class="font-label-sm text-label-sm uppercase tracking-wider font-semibold text-on-surface-variant px-space-sm py-1.5 block">
                Navigasi Studio
            </span>

            <nav class="flex flex-col gap-1">
                <a
                    class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg transition-colors font-label-lg text-label-lg {{ request()->is('admin') ? 'bg-primary-container text-on-primary-container font-semibold shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}"
                    href="{{ url('/admin') }}"
                >
                    <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' {{ request()->is('admin') ? '1' : '0' }};">dashboard</span>
                    <span>Overview</span>
                </a>

                <a
                    class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg transition-colors font-label-lg text-label-lg {{ request()->is('admin/kelola-slideshow-video*') ? 'bg-primary-container text-on-primary-container font-semibold shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}"
                    href="{{ url('/admin/kelola-slideshow-video') }}"
                >
                    <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' {{ request()->is('admin/kelola-slideshow-video*') ? '1' : '0' }};">slideshow</span>
                    <span>Kelola Slideshow/Video</span>
                </a>

                <a
                    class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg transition-colors font-label-lg text-label-lg {{ request()->is('admin/katalog-aset-3d*') ? 'bg-primary-container text-on-primary-container font-semibold shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}"
                    href="{{ url('/admin/katalog-aset-3d') }}"
                >
                    <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' {{ request()->is('admin/katalog-aset-3d*') ? '1' : '0' }};">category</span>
                    <span>Katalog Aset 3D</span>
                </a>

                <a
                    class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg transition-colors font-label-lg text-label-lg {{ request()->is('admin/pipeline-and-sop*') ? 'bg-primary-container text-on-primary-container font-semibold shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}"
                    href="{{ url('/admin/pipeline-and-sop') }}"
                >
                    <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' {{ request()->is('admin/pipeline-and-sop*') ? '1' : '0' }};">account_tree</span>
                    <span>Pipeline &amp; SOP</span>
                </a>

                <a
                    class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg transition-colors font-label-lg text-label-lg {{ request()->is('admin/pengalaman-proyek*') ? 'bg-primary-container text-on-primary-container font-semibold shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}"
                    href="{{ url('/admin/pengalaman-proyek') }}"
                >
                    <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' {{ request()->is('admin/pengalaman-proyek*') ? '1' : '0' }};">verified</span>
                    <span>Pengalaman Proyek</span>
                </a>

                @php
                    $waitingInquiriesBadgeCount = \Illuminate\Support\Facades\Schema::hasTable('career_inquiries')
                        ? \App\Models\CareerInquiry::whereIn('status', ['pending', 'draft'])->count()
                        : 0;
                @endphp
                <a
                    class="flex items-center justify-between gap-space-sm px-space-md py-space-sm rounded-lg transition-colors font-label-lg text-label-lg {{ request()->is('admin/pesan-and-sla-karier*') ? 'bg-primary-container text-on-primary-container font-semibold shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}"
                    href="{{ url('/admin/pesan-and-sla-karier') }}"
                >
                    <span class="flex items-center gap-space-sm min-w-0">
                        <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' {{ request()->is('admin/pesan-and-sla-karier*') ? '1' : '0' }};">mark_email_unread</span>
                        <span class="truncate">Pesan &amp; SLA Karier</span>
                    </span>
                    <span
                        id="sidebar-waiting-inquiries-badge"
                        class="{{ $waitingInquiriesBadgeCount > 0 ? 'inline-flex' : 'hidden' }} items-center justify-center min-w-[20px] h-5 px-1.5 rounded-full text-[11px] font-bold {{ request()->is('admin/pesan-and-sla-karier*') ? 'bg-white text-primary' : 'bg-primary text-on-primary' }} shrink-0"
                    >{{ $waitingInquiriesBadgeCount }}</span>
                </a>

                <a
                    class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg transition-colors font-label-lg text-label-lg {{ request()->is('admin/pengaturan-sistem*') ? 'bg-primary-container text-on-primary-container font-semibold shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}"
                    href="{{ url('/admin/pengaturan-sistem') }}"
                >
                    <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' {{ request()->is('admin/pengaturan-sistem*') ? '1' : '0' }};">settings</span>
                    <span>Pengaturan Sistem</span>
                </a>
            </nav>
        </div>
    </div>

    {{-- Client Portal Footer --}}
    <div class="p-space-md m-space-md rounded-xl bg-surface-container-low flex flex-col gap-space-xs border border-surface-container-high/60 shrink-0">
        <div class="flex items-center justify-between text-on-surface-variant">
            <span class="font-label-sm text-label-sm uppercase tracking-wider font-semibold">Client Portal</span>
            <span class="material-symbols-outlined text-[16px]">home</span>
        </div>
        <a
            class="flex items-center justify-between px-space-sm py-2 rounded-lg bg-surface-container-lowest text-on-surface hover:bg-surface-container transition-colors shadow-[0_1px_4px_rgba(0,0,0,0.03)]"
            href="{{ route('home') }}"
        >
            <span class="font-label-lg text-label-lg font-semibold">Showcase View</span>
            <span class="material-symbols-outlined text-primary text-[18px]">arrow_forward</span>
        </a>
    </div>
</aside>
