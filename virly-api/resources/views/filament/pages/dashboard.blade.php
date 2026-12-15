@php
    $overviewData = isset($kpis) ? [
        'version'    => $version ?? '',
        'updated_at' => $updated_at ?? now()->format('H:i:s'),
        'kpis'       => $kpis,
        'slides'     => $slides ?? [],
        'assets'     => $assets ?? [],
        'pipeline'   => $pipeline ?? [],
        'projects'   => $projects ?? [],
        'inquiries'  => $inquiries ?? [],
        'activities' => $activities ?? [],
        'system'     => $system ?? \App\Models\SiteSetting::current()->toSystemArray(),
        'profile'    => $profile ?? \App\Models\SiteSetting::current()->toProfileArray(),
    ] : \App\Http\Controllers\Admin\OverviewController::buildOverviewPayload();

    $k = $overviewData['kpis'];
    $slidesItems = $overviewData['slides'];
    $assetsItems = $overviewData['assets'];
    $pipelineItems = $overviewData['pipeline'];
    $projectsItems = $overviewData['projects'];
    $inquiriesItems = $overviewData['inquiries'];
    $activityItems = $overviewData['activities'];
    $sysInfo = $overviewData['system'];
    $profInfo = $overviewData['profile'];
    $waitingInquiriesCount = (int) ($k['inquiries']['waiting'] ?? 0);
@endphp

<div class="bg-surface font-body-md text-body-md text-on-surface antialiased min-h-screen overflow-x-clip">
    {{-- SIDEBAR --}}
    @include('partials.admin.sidebar')

    {{-- MAIN CONTENT AREA --}}
    <div class="pl-0 lg:pl-72 flex flex-col min-h-screen min-w-0 max-w-full">
        {{-- NAVBAR --}}
        @include('partials.admin.navbar', [
            'searchPlaceholder' => 'Cari proyek, aset 3D, slide, atau pesan...',
        ])

        <main class="w-full pt-24 px-space-lg py-space-lg bg-surface flex-1">
            <div class="flex flex-col w-full">
                {{-- Page Header --}}
                <div class="flex flex-col xl:flex-row xl:items-end justify-between gap-space-lg mb-space-xl">
                    <div class="flex flex-col gap-space-xs max-w-3xl">
                        <div class="flex items-center gap-space-xs font-label-sm text-label-sm text-secondary">
                            <span>Dashboard Admin</span>
                            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                            <span class="text-primary font-bold">Overview</span>
                        </div>
                        <h1 class="font-display-lg text-headline-lg xl:text-display-lg text-on-surface tracking-tight font-extrabold">Studio Hub &amp; Command Overview</h1>
                        <p class="font-body-lg text-body-lg text-secondary">Pantau status langsung, statistik performa etalase, notifikasi kontak masuk, dan ringkasan seluruh modul studio dalam satu layar terpusat.</p>
                    </div>
                    <div class="flex items-center gap-space-sm flex-wrap self-start xl:self-end">
                        <span id="overview-sync-pill" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-surface-container-lowest border border-outline-variant/40 font-label-sm text-label-sm text-secondary shadow-sm">
                            <span class="w-2 h-2 rounded-full bg-[#10b981] animate-pulse"></span>
                            <span>Sync DB: <strong id="overview-last-sync">{{ $overviewData['updated_at'] }}</strong></span>
                        </span>
                        <a href="{{ url('/admin/pesan-and-sla-karier') }}" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-primary text-on-primary font-label-sm text-label-sm font-semibold shadow-sm hover:bg-primary-container transition-colors">
                            <span class="material-symbols-outlined text-[16px]">mark_email_unread</span>
                            <span>Pesan Masuk (<span id="overview-header-waiting">{{ $waitingInquiriesCount }}</span>)</span>
                        </a>
                    </div>
                </div>

                {{-- 1. Top Stats Metric Bar (6 KPI Cards Dinamis dari Database) --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-space-md mb-space-xl">
                    {{-- KPI 1: Showcase Reel --}}
                    <a href="{{ url('/admin/kelola-slideshow-video') }}" class="p-space-lg rounded-xl bg-surface-container-lowest shadow-sm flex flex-col justify-between transition-all hover:shadow-md group">
                        <div class="flex items-start justify-between mb-space-sm">
                            <div class="w-9 h-9 rounded-lg bg-surface-container flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-on-primary transition-colors">
                                <span class="material-symbols-outlined text-[20px]">slideshow</span>
                            </div>
                            <span id="kpi-slides-badge" class="px-2 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm font-semibold text-[11px]">{{ $k['slides']['badge'] }}</span>
                        </div>
                        <div>
                            <span class="font-label-sm text-label-sm text-secondary uppercase tracking-wider block">Showcase Reel</span>
                            <div id="kpi-slides-headline" class="font-headline-sm text-headline-sm text-on-surface font-bold mt-0.5">{{ $k['slides']['headline'] }}</div>
                            <p id="kpi-slides-subtext" class="font-label-sm text-label-sm text-on-surface-variant mt-1">{{ $k['slides']['subtext'] }}</p>
                        </div>
                    </a>

                    {{-- KPI 2: Katalog Aset 3D --}}
                    <a href="{{ url('/admin/katalog-aset-3d') }}" class="p-space-lg rounded-xl bg-surface-container-lowest shadow-sm flex flex-col justify-between transition-all hover:shadow-md group">
                        <div class="flex items-start justify-between mb-space-sm">
                            <div class="w-9 h-9 rounded-lg bg-surface-container flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-on-primary transition-colors">
                                <span class="material-symbols-outlined text-[20px]">token</span>
                            </div>
                            <span id="kpi-assets-badge" class="px-2 py-0.5 rounded-full bg-surface-container-high text-on-surface font-label-sm text-label-sm font-semibold text-[11px]">{{ $k['assets']['badge'] }}</span>
                        </div>
                        <div>
                            <span class="font-label-sm text-label-sm text-secondary uppercase tracking-wider block">Katalog Aset 3D</span>
                            <div id="kpi-assets-headline" class="font-headline-sm text-headline-sm text-on-surface font-bold mt-0.5">{{ $k['assets']['headline'] }}</div>
                            <p id="kpi-assets-subtext" class="font-label-sm text-label-sm text-on-surface-variant mt-1 line-clamp-1">{{ $k['assets']['subtext'] }}</p>
                        </div>
                    </a>

                    {{-- KPI 3: Pipeline & SOP --}}
                    <a href="{{ url('/admin/pipeline-and-sop') }}" class="p-space-lg rounded-xl bg-surface-container-lowest shadow-sm flex flex-col justify-between transition-all hover:shadow-md group">
                        <div class="flex items-start justify-between mb-space-sm">
                            <div class="w-9 h-9 rounded-lg bg-surface-container flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-on-primary transition-colors">
                                <span class="material-symbols-outlined text-[20px]">schema</span>
                            </div>
                            <span id="kpi-pipeline-badge" class="px-2 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm font-semibold text-[11px]">{{ $k['pipeline']['badge'] }}</span>
                        </div>
                        <div>
                            <span class="font-label-sm text-label-sm text-secondary uppercase tracking-wider block">Pipeline &amp; SOP</span>
                            <div id="kpi-pipeline-headline" class="font-headline-sm text-headline-sm text-on-surface font-bold mt-0.5">{{ $k['pipeline']['headline'] }}</div>
                            <p id="kpi-pipeline-subtext" class="font-label-sm text-label-sm text-on-surface-variant mt-1 line-clamp-1">{{ $k['pipeline']['subtext'] }}</p>
                        </div>
                    </a>

                    {{-- KPI 4: Project Experience --}}
                    <a href="{{ url('/admin/pengalaman-proyek') }}" class="p-space-lg rounded-xl bg-surface-container-lowest shadow-sm flex flex-col justify-between transition-all hover:shadow-md group">
                        <div class="flex items-start justify-between mb-space-sm">
                            <div class="w-9 h-9 rounded-lg bg-surface-container flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-on-primary transition-colors">
                                <span class="material-symbols-outlined text-[20px]">workspaces</span>
                            </div>
                            <span id="kpi-projects-badge" class="px-2 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm font-semibold text-[11px]">{{ $k['projects']['badge'] }}</span>
                        </div>
                        <div>
                            <span class="font-label-sm text-label-sm text-secondary uppercase tracking-wider block">Project Experience</span>
                            <div id="kpi-projects-headline" class="font-headline-sm text-headline-sm text-on-surface font-bold mt-0.5">{{ $k['projects']['headline'] }}</div>
                            <p id="kpi-projects-subtext" class="font-label-sm text-label-sm text-on-surface-variant mt-1 line-clamp-1">{{ $k['projects']['subtext'] }}</p>
                        </div>
                    </a>

                    {{-- KPI 5: Pesan & Karier SLA --}}
                    <a href="{{ url('/admin/pesan-and-sla-karier') }}" class="p-space-lg rounded-xl bg-surface-container-lowest shadow-sm flex flex-col justify-between transition-all hover:shadow-md group relative">
                        <div class="flex items-start justify-between mb-space-sm">
                            <div class="w-9 h-9 rounded-lg bg-surface-container flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-on-primary transition-colors relative">
                                <span class="material-symbols-outlined text-[20px]">mark_email_unread</span>
                                <span id="kpi-inquiries-dot" class="{{ $waitingInquiriesCount > 0 ? '' : 'hidden' }} w-2.5 h-2.5 rounded-full bg-primary ring-2 ring-white absolute -top-0.5 -right-0.5 animate-pulse"></span>
                            </div>
                            <span id="kpi-inquiries-badge" class="px-2 py-0.5 rounded-full {{ ($k['inquiries']['near_sla'] ?? 0) > 0 ? 'bg-error-container text-on-error-container' : 'bg-primary-fixed text-on-primary-fixed' }} font-label-sm text-label-sm font-semibold text-[11px]">{{ $k['inquiries']['badge'] }}</span>
                        </div>
                        <div>
                            <span class="font-label-sm text-label-sm text-secondary uppercase tracking-wider block">Pesan &amp; Karier SLA</span>
                            <div id="kpi-inquiries-headline" class="font-headline-sm text-headline-sm text-on-surface font-bold mt-0.5">{{ $k['inquiries']['headline'] }}</div>
                            <p id="kpi-inquiries-subtext" class="font-label-sm text-label-sm text-on-surface-variant mt-1">{{ $k['inquiries']['subtext'] }}</p>
                        </div>
                    </a>

                    {{-- KPI 6: Kesehatan Node / Storage --}}
                    <a href="{{ url('/admin/pengaturan-sistem') }}" class="p-space-lg rounded-xl bg-surface-container-lowest shadow-sm flex flex-col justify-between transition-all hover:shadow-md group">
                        <div class="flex items-start justify-between mb-space-sm">
                            <div class="w-9 h-9 rounded-lg bg-surface-container flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-on-primary transition-colors">
                                <span class="material-symbols-outlined text-[20px]">verified</span>
                            </div>
                            <span id="kpi-storage-badge" class="px-2 py-0.5 rounded-full bg-surface-container text-on-surface font-label-sm text-label-sm font-semibold text-[11px]">{{ $k['storage']['badge'] }}</span>
                        </div>
                        <div>
                            <span class="font-label-sm text-label-sm text-secondary uppercase tracking-wider block">Kesehatan Storage</span>
                            <div id="kpi-storage-headline" class="font-headline-sm text-headline-sm text-on-surface font-bold mt-0.5">{{ $k['storage']['headline'] }}</div>
                            <p id="kpi-storage-subtext" class="font-label-sm text-label-sm text-on-surface-variant mt-1 line-clamp-1">{{ $k['storage']['subtext'] }}</p>
                        </div>
                    </a>
                </div>

                {{-- 2. Main 12-Column Dashboard Grid --}}
                <div class="grid grid-cols-12 gap-space-lg">
                    {{-- Left Column (Span 8) --}}
                    <div class="col-span-12 xl:col-span-8 flex flex-col gap-space-md">
                        {{-- SECTION A: Kelola Slideshow & Showreel Video --}}
                        <div class="p-space-lg rounded-xl bg-surface-container-lowest shadow-sm">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm pb-space-md">
                                <div class="flex items-center gap-space-sm">
                                    <span class="material-symbols-outlined text-primary text-[24px]">movie_edit</span>
                                    <div>
                                        <h2 class="font-title-lg text-title-lg text-on-surface font-bold">Kelola Slideshow &amp; Showreel Video</h2>
                                        <p class="font-label-sm text-label-sm text-secondary">Slide video aktif yang sedang ditampilkan di Hero Portofolio</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-space-xs">
                                    <a class="px-space-md py-1.5 rounded-lg bg-surface-container-low text-on-surface font-label-sm text-label-sm font-semibold hover:bg-surface-container transition-colors flex items-center gap-1" href="{{ url('/admin/kelola-slideshow-video') }}">
                                        <span class="material-symbols-outlined text-[16px]">upload</span>
                                        <span>+ Unggah Video Baru</span>
                                    </a>
                                    <a class="px-space-md py-1.5 rounded-lg text-primary hover:bg-primary-fixed/30 font-label-sm text-label-sm font-bold transition-colors flex items-center gap-1" href="{{ url('/admin/kelola-slideshow-video') }}">
                                        <span>Buka Modul</span>
                                        <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                    </a>
                                </div>
                            </div>

                            <div id="overview-slides-grid" class="grid grid-cols-1 md:grid-cols-3 gap-space-md pt-space-xs">
                                @forelse (array_slice($slidesItems, 0, 3) as $idx => $slide)
                                    @php $slotNum = str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT); @endphp
                                    <div data-overview-search="{{ strtolower($slide['title'] . ' ' . $slide['video_path']) }}" class="flex flex-col rounded-lg bg-surface-container-low overflow-hidden group shadow-sm transition-all hover:shadow-md">
                                        <div class="relative h-44 w-full bg-slate-900 overflow-hidden">
                                            @if (!empty($slide['video_url']))
                                                <video class="w-full h-full object-cover opacity-85 group-hover:scale-105 transition-transform duration-300" src="{{ $slide['video_url'] }}" muted playsinline preload="metadata"></video>
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-slate-500">
                                                    <span class="material-symbols-outlined text-[36px]">movie</span>
                                                </div>
                                            @endif
                                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent pointer-events-none"></div>
                                            @if ($slide['is_active'])
                                                <div class="absolute top-2 left-2 flex items-center gap-1 px-2 py-0.5 rounded-full bg-primary text-on-primary font-label-sm text-label-sm font-bold text-[10px]">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                                                    <span>HERO AKTIF</span>
                                                </div>
                                            @else
                                                <div class="absolute top-2 left-2 px-2 py-0.5 rounded-full bg-black/70 text-slate-200 font-label-sm text-label-sm text-[10px] font-semibold">Nonaktif</div>
                                            @endif
                                            <div class="absolute top-2 right-2 px-2 py-0.5 rounded-full bg-black/60 backdrop-blur-md text-white font-label-sm text-label-sm text-[10px]">Urutan #{{ $slide['sort_order'] }}</div>
                                            <div class="absolute bottom-2 left-2 right-2 flex items-center justify-between text-white">
                                                <span class="font-label-sm text-label-sm text-[11px] truncate max-w-[75%]">{{ basename((string) $slide['video_path']) }}</span>
                                                <a href="{{ url('/admin/kelola-slideshow-video') }}" class="w-7 h-7 rounded-full bg-white/20 backdrop-blur-md flex items-center justify-center hover:bg-primary transition-colors">
                                                    <span class="material-symbols-outlined text-[16px]">play_arrow</span>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="p-space-md flex flex-col justify-between flex-1">
                                            <div>
                                                <span class="font-title-md text-title-md font-bold text-on-surface line-clamp-1">{{ $slide['title'] }}</span>
                                                <p class="font-label-sm text-label-sm text-secondary mt-1 truncate">Diperbarui {{ $slide['updated_human'] }}</p>
                                            </div>
                                            <div class="mt-space-md pt-space-sm flex items-center justify-between border-t border-outline-variant/20">
                                                <span class="font-label-sm text-label-sm font-semibold text-secondary">Slot #{{ $slotNum }}</span>
                                                <button type="button" data-toggle-slide="{{ $slide['id'] }}" class="text-primary font-label-sm text-label-sm font-bold cursor-pointer hover:underline">Ubah Status</button>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="md:col-span-3 p-6 rounded-lg bg-surface-container-low text-center text-secondary">
                                        Belum ada slide video di database. <a href="{{ url('/admin/kelola-slideshow-video') }}" class="text-primary font-bold hover:underline">Unggah slide pertama</a>.
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        {{-- SECTION C: Alur Pipeline Produksi 3D (SOP Studio) --}}
                        <div class="p-space-lg rounded-xl bg-surface-container-lowest shadow-sm">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm pb-space-md">
                                <div class="flex items-center gap-space-sm">
                                    <span class="material-symbols-outlined text-primary text-[24px]">account_tree</span>
                                    <div>
                                        <h2 class="font-title-lg text-title-lg text-on-surface font-bold">Alur Pipeline Produksi 3D (SOP Studio)</h2>
                                        <p class="font-label-sm text-label-sm text-secondary">Daftar tahapan pipeline aktual dari database `pipeline_steps`</p>
                                    </div>
                                </div>
                                <a class="px-space-md py-1.5 rounded-lg text-primary hover:bg-primary-fixed/30 font-label-sm text-label-sm font-bold transition-colors flex items-center gap-1 self-start sm:self-auto" href="{{ url('/admin/pipeline-and-sop') }}">
                                    <span>Buka Pipeline &amp; SOP</span>
                                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                </a>
                            </div>

                            <div id="overview-pipeline-grid" class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-4 gap-space-xs pt-space-xs">
                                @forelse ($pipelineItems as $step)
                                    @php
                                        $toolsPreview = !empty($step['tools']) ? implode(', ', array_slice($step['tools'], 0, 2)) : 'Tahap Produksi';
                                    @endphp
                                    <div data-overview-search="{{ strtolower($step['title'] . ' ' . $toolsPreview) }}" class="p-space-sm rounded-lg {{ $step['is_active'] ? 'bg-surface-container-low' : 'bg-surface-container-low/50 opacity-60' }} flex flex-col justify-between hover:bg-surface-container transition-colors">
                                        <div class="flex items-center justify-between text-secondary">
                                            <span class="font-label-sm text-label-sm font-bold text-primary">{{ $step['step_number'] }}</span>
                                            <span class="material-symbols-outlined text-[16px] {{ $step['is_active'] ? 'text-primary' : 'text-secondary' }}">{{ $step['is_active'] ? 'check_circle' : 'pause_circle' }}</span>
                                        </div>
                                        <div class="mt-space-md">
                                            <span class="font-label-sm text-label-sm font-bold text-on-surface block leading-tight truncate">{{ $step['title'] }}</span>
                                            <span class="text-[10px] text-secondary font-medium line-clamp-1">{{ $toolsPreview }}</span>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-span-full p-5 rounded-lg bg-surface-container-low text-center text-secondary">
                                        Belum ada tahapan pipeline. <a href="{{ url('/admin/pipeline-and-sop') }}" class="text-primary font-bold hover:underline">Tambah tahapan sekarang</a>.
                                    </div>
                                @endforelse
                            </div>

                            <div id="overview-pipeline-summary" class="mt-space-md p-space-md rounded-lg bg-surface-container-low flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm">
                                <div class="flex items-center gap-space-sm">
                                    <span class="material-symbols-outlined text-primary text-[20px]">speed</span>
                                    <span class="font-label-sm text-label-sm text-on-surface">Status SOP: <strong id="overview-pipeline-summary-text" class="text-primary font-bold">{{ $k['pipeline']['active'] }} dari {{ $k['pipeline']['total'] }} tahapan aktif</strong></span>
                                </div>
                                <div class="flex items-center gap-space-sm">
                                    <span id="overview-pipeline-range" class="font-label-sm text-label-sm text-secondary">{{ $k['pipeline']['subtext'] }}</span>
                                </div>
                            </div>
                        </div>

                        {{-- SECTION D: Project Experience & Portofolio Teknis --}}
                        <div class="p-space-lg rounded-xl bg-surface-container-lowest shadow-sm">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm pb-space-md">
                                <div class="flex items-center gap-space-sm">
                                    <span class="material-symbols-outlined text-primary text-[24px]">view_timeline</span>
                                    <div>
                                        <h2 class="font-title-lg text-title-lg text-on-surface font-bold">Project Experience &amp; Portofolio Teknis</h2>
                                        <p class="font-label-sm text-label-sm text-secondary">Studi kasus klien dan prototipe riset interaktif dari database `projects`</p>
                                    </div>
                                </div>
                                <a class="px-space-md py-1.5 rounded-lg text-primary hover:bg-primary-fixed/30 font-label-sm text-label-sm font-bold transition-colors flex items-center gap-1 self-start sm:self-auto" href="{{ url('/admin/pengalaman-proyek') }}">
                                    <span>Kelola Proyek Portofolio</span>
                                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                </a>
                            </div>

                            <div id="overview-projects-grid" class="grid grid-cols-1 md:grid-cols-3 gap-space-md pt-space-xs">
                                @forelse (array_slice($projectsItems, 0, 3) as $proj)
                                    <div data-overview-search="{{ strtolower($proj['title'] . ' ' . $proj['category'] . ' ' . $proj['role']) }}" class="p-space-md rounded-lg bg-surface-container-low flex flex-col justify-between hover:bg-surface-container transition-all">
                                        <div>
                                            <div class="flex items-center justify-between mb-space-sm gap-2">
                                                <span class="px-2 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm font-bold text-[10px] truncate">{{ $proj['category'] }}</span>
                                                <span class="flex items-center gap-1 text-[11px] font-bold {{ $proj['is_published'] ? 'text-primary' : 'text-secondary' }} shrink-0">
                                                    <span class="w-2 h-2 rounded-full {{ $proj['is_published'] ? 'bg-primary' : 'bg-secondary' }}"></span>
                                                    {{ $proj['is_published'] ? ($proj['is_featured'] ? 'Unggulan' : 'Live') : 'Draft' }}
                                                </span>
                                            </div>
                                            <h3 class="font-title-md text-title-md font-bold text-on-surface line-clamp-1">{{ $proj['title'] }}</h3>
                                            <p class="font-label-sm text-label-sm text-secondary mt-1 line-clamp-2">{{ $proj['description'] ?: 'Studi kasus & dokumentasi proyek studio.' }}</p>
                                        </div>
                                        <div class="mt-space-md pt-space-sm flex items-center justify-between border-t border-outline-variant/20">
                                            <span class="font-label-sm text-label-sm text-secondary text-[12px] truncate">{{ $proj['role'] ?: '3D Generalist' }}</span>
                                            <a href="{{ url('/admin/pengalaman-proyek') }}" class="text-primary hover:underline flex items-center" title="Kelola di Pengalaman Proyek">
                                                <span class="material-symbols-outlined text-[18px]">launch</span>
                                            </a>
                                        </div>
                                    </div>
                                @empty
                                    <div class="md:col-span-3 p-6 rounded-lg bg-surface-container-low text-center text-secondary">
                                        Belum ada proyek portofolio tersimpan. <a href="{{ url('/admin/pengalaman-proyek') }}" class="text-primary font-bold hover:underline">Tambah proyek baru</a>.
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        {{-- SECTION G: Log Aktivitas Admin Terkini --}}
                        <div class="p-space-lg rounded-xl bg-surface-container-lowest shadow-sm">
                            <div class="flex items-center justify-between pb-space-md">
                                <div class="flex items-center gap-space-sm">
                                    <span class="material-symbols-outlined text-primary text-[22px]">history</span>
                                    <div>
                                        <h2 class="font-title-lg text-title-lg text-on-surface font-bold">Log Aktivitas Studio Terkini</h2>
                                        <p class="font-label-sm text-label-sm text-secondary">Pembaruan data terbaru dari seluruh modul portofolio &amp; pesan masuk</p>
                                    </div>
                                </div>
                            </div>

                            <div id="overview-activity-log" class="divide-y divide-outline-variant/20">
                                @forelse ($activityItems as $act)
                                    <a href="{{ $act['url'] }}" data-overview-search="{{ strtolower($act['module'] . ' ' . $act['title'] . ' ' . $act['detail']) }}" class="py-2.5 px-2 -mx-2 rounded-lg hover:bg-surface-container-low transition-colors flex items-center justify-between gap-3">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <div class="w-8 h-8 rounded-lg bg-primary-fixed/50 text-primary flex items-center justify-center shrink-0">
                                                <span class="material-symbols-outlined text-[18px]">{{ $act['icon'] }}</span>
                                            </div>
                                            <div class="min-w-0">
                                                <div class="flex items-center gap-2">
                                                    <span class="font-label-sm text-label-sm font-bold text-on-surface truncate">{{ $act['title'] }}</span>
                                                    <span class="px-1.5 py-0.5 rounded bg-surface-container text-secondary text-[10px] font-semibold shrink-0">{{ $act['module'] }}</span>
                                                </div>
                                                <p class="text-[11.5px] text-secondary truncate">{{ $act['detail'] }}</p>
                                            </div>
                                        </div>
                                        <div class="text-right shrink-0">
                                            <span class="px-2 py-0.5 rounded-full bg-surface-container-low text-on-surface text-[10px] font-bold block">{{ $act['status_badge'] }}</span>
                                            <span class="text-[10.5px] text-secondary">{{ $act['time_human'] }}</span>
                                        </div>
                                    </a>
                                @empty
                                    <p class="py-4 text-center text-secondary text-sm">Belum ada aktivitas tercatat.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    {{-- Right Column (Span 4) --}}
                    <div class="col-span-12 xl:col-span-4 flex flex-col gap-space-lg">
                        {{-- SECTION E: Notifikasi Kontak / Pesan Masuk & SLA Karier --}}
                        <div class="p-space-lg rounded-xl bg-surface-container-lowest shadow-sm flex flex-col border border-primary/15">
                            <div class="flex items-center justify-between pb-space-sm">
                                <div class="flex items-center gap-space-sm">
                                    <div class="relative">
                                        <span class="material-symbols-outlined text-primary text-[22px]">inbox</span>
                                        <span id="overview-inbox-pulse" class="{{ $waitingInquiriesCount > 0 ? '' : 'hidden' }} w-2 h-2 rounded-full bg-primary absolute -top-0.5 -right-0.5 animate-pulse"></span>
                                    </div>
                                    <div>
                                        <h2 class="font-title-lg text-title-lg text-on-surface font-bold">Notifikasi Kontak &amp; SLA</h2>
                                        <span id="overview-inbox-target" class="font-label-sm text-label-sm text-secondary">Target respon: &lt; {{ $k['inquiries']['sla_target_hours'] ?? 24 }} Jam</span>
                                    </div>
                                </div>
                                <a id="overview-inbox-all-link" class="font-label-sm text-label-sm text-primary font-bold hover:underline" href="{{ url('/admin/pesan-and-sla-karier') }}">Semua ({{ $k['inquiries']['total'] }})</a>
                            </div>

                            <div id="overview-inquiries-list" class="flex flex-col gap-space-sm pt-space-xs">
                                @forelse ($inquiriesItems as $inq)
                                    @php
                                        $isReplied = ($inq['status'] ?? '') === 'replied';
                                        $isUrgent = !$isReplied && !empty($inq['is_near_sla']);
                                        $cardTone = $isReplied
                                            ? 'bg-surface-container-low opacity-80'
                                            : ($isUrgent ? 'bg-error-container/20 border border-error/20' : 'bg-surface-container-low border border-primary/10');
                                        $badgeTone = $isReplied
                                            ? 'bg-tertiary-fixed text-tertiary'
                                            : ($isUrgent ? 'bg-error-container text-on-error-container' : 'bg-secondary-fixed text-on-secondary-fixed');
                                    @endphp
                                    <div data-overview-search="{{ strtolower($inq['sender_name'] . ' ' . $inq['subject'] . ' ' . $inq['category'] . ' ' . $inq['ticket_code']) }}" class="p-space-sm rounded-lg {{ $cardTone }} hover:bg-surface-container transition-colors flex flex-col gap-1.5">
                                        <div class="flex items-center justify-between gap-2">
                                            <div class="min-w-0 flex items-center gap-1.5">
                                                <span class="font-title-md text-title-md font-bold text-on-surface text-[14px] truncate">{{ $inq['sender_name'] }}</span>
                                                <span class="px-1.5 py-0.5 rounded bg-surface-container-lowest text-secondary text-[10px] font-semibold shrink-0">{{ $inq['category'] }}</span>
                                            </div>
                                            <span class="px-2 py-0.5 rounded-full {{ $badgeTone }} font-label-sm text-label-sm text-[10px] font-bold shrink-0">
                                                {{ $inq['sla_remaining_label'] }}
                                            </span>
                                        </div>
                                        <p class="font-label-sm text-label-sm font-semibold text-on-surface line-clamp-1">{{ $inq['subject'] }}</p>
                                        <p class="text-[11.5px] text-secondary line-clamp-1">{{ $inq['message'] }}</p>
                                        <div class="flex items-center justify-between text-[11px] text-secondary mt-1 pt-1 border-t border-outline-variant/20">
                                            <span>{{ $inq['ticket_code'] }} &bull; {{ $inq['created_human'] }}</span>
                                            <a href="{{ $inq['reply_url'] }}" class="text-primary font-bold hover:underline inline-flex items-center gap-1 shrink-0">
                                                <span>{{ $isReplied ? 'Buka Pesan' : 'Balas di Halaman Pesan' }}</span>
                                                <span class="material-symbols-outlined text-[13px]">arrow_forward</span>
                                            </a>
                                        </div>
                                    </div>
                                @empty
                                    <div class="p-4 rounded-lg bg-surface-container-low text-center text-xs text-secondary">
                                        Belum ada pesan masuk dari pengunjung.
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        {{-- SECTION B: Katalog Aset 3D Terkini --}}
                        <div class="p-space-lg rounded-xl bg-surface-container-lowest shadow-sm flex flex-col">
                            <div class="flex items-center justify-between pb-space-md">
                                <div class="flex items-center gap-space-sm">
                                    <span class="material-symbols-outlined text-primary text-[22px]">deployed_code</span>
                                    <h2 class="font-title-lg text-title-lg text-on-surface font-bold">Katalog Aset 3D Terkini</h2>
                                </div>
                                <a id="overview-assets-all-link" class="font-label-sm text-label-sm text-primary font-bold hover:underline" href="{{ url('/admin/katalog-aset-3d') }}">Lihat Semua ({{ $k['assets']['total'] }})</a>
                            </div>
                            <div id="overview-assets-list" class="flex flex-col gap-space-sm">
                                @forelse (array_slice($assetsItems, 0, 4) as $asset)
                                    <a href="{{ url('/admin/katalog-aset-3d') }}" data-overview-search="{{ strtolower($asset['name'] . ' ' . $asset['category'] . ' ' . $asset['display_mode']) }}" class="p-space-sm rounded-lg bg-surface-container-low hover:bg-surface-container transition-colors flex items-center gap-space-sm">
                                        @if (!empty($asset['image_url']))
                                            <div class="w-12 h-12 rounded-lg bg-cover bg-center shrink-0 border border-outline-variant/20" style="background-image: url('{{ $asset['image_url'] }}')"></div>
                                        @else
                                            <div class="w-12 h-12 rounded-lg bg-surface-container flex items-center justify-center text-primary shrink-0">
                                                <span class="material-symbols-outlined text-[22px]">3d_rotation</span>
                                            </div>
                                        @endif
                                        <div class="flex flex-col min-w-0 flex-1">
                                            <div class="flex items-center justify-between gap-2">
                                                <span class="font-title-md text-title-md font-bold text-on-surface truncate">{{ $asset['name'] }}</span>
                                                <span class="px-1.5 py-0.5 rounded {{ $asset['is_active'] ? 'bg-secondary-fixed text-on-secondary-fixed' : 'bg-error-container text-on-error-container' }} font-label-sm text-label-sm text-[10px] font-bold shrink-0">
                                                    {{ $asset['is_active'] ? 'Published' : 'Draft' }}
                                                </span>
                                            </div>
                                            <div class="flex items-center gap-2 font-label-sm text-label-sm text-secondary text-[11px] mt-0.5 truncate">
                                                <span>{{ $asset['category'] }}</span>
                                                <span>&bull;</span>
                                                <span class="text-primary font-semibold uppercase">{{ $asset['display_mode'] }}</span>
                                            </div>
                                        </div>
                                    </a>
                                @empty
                                    <div class="p-4 rounded-lg bg-surface-container-low text-center text-xs text-secondary">
                                        Belum ada aset 3D di katalog.
                                    </div>
                                @endforelse
                            </div>
                            <a class="mt-space-md w-full py-2 rounded-lg bg-surface-container-high hover:bg-surface-container text-on-surface font-label-sm text-label-sm font-semibold transition-colors flex items-center justify-center gap-1" href="{{ url('/admin/katalog-aset-3d') }}">
                                <span class="material-symbols-outlined text-[16px]">add</span>
                                <span>Daftarkan Entri Aset 3D Baru</span>
                            </a>
                        </div>

                        {{-- SECTION F: Status Pengaturan & Infrastruktur Studio --}}
                        <div class="p-space-lg rounded-xl bg-surface-container-lowest shadow-sm flex flex-col">
                            <div class="flex items-center justify-between pb-space-sm">
                                <div class="flex items-center gap-space-sm">
                                    <span class="material-symbols-outlined text-primary text-[22px]">settings_input_component</span>
                                    <h2 class="font-title-lg text-title-lg text-on-surface font-bold">Infrastruktur Studio</h2>
                                </div>
                                <a class="font-label-sm text-label-sm text-primary font-bold hover:underline" href="{{ url('/admin/pengaturan-sistem') }}">Kelola</a>
                            </div>
                            <div class="flex flex-col gap-space-sm pt-space-xs">
                                <div class="flex items-center justify-between p-space-sm rounded-lg bg-surface-container-low">
                                    <div class="flex items-center gap-space-sm min-w-0">
                                        <span class="material-symbols-outlined text-secondary text-[20px]">3d_rotation</span>
                                        <div class="flex flex-col min-w-0">
                                            <span class="font-label-sm text-label-sm font-bold text-on-surface">Sketchfab Studio</span>
                                            <span id="infra-sketchfab" class="text-[11px] text-secondary truncate">{{ $profInfo['social_sketchfab'] ?? 'Terhubung' }}</span>
                                        </div>
                                    </div>
                                    <span class="px-2 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm text-[11px] font-bold shrink-0">Terhubung</span>
                                </div>

                                <div class="p-space-sm rounded-lg bg-surface-container-low flex flex-col gap-1.5">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-space-sm">
                                            <span class="material-symbols-outlined text-secondary text-[20px]">cloud</span>
                                            <span class="font-label-sm text-label-sm font-bold text-on-surface">Storage Media Publik</span>
                                        </div>
                                        <span id="infra-storage-size" class="font-label-sm text-label-sm font-bold text-on-surface">{{ $k['storage']['used_label'] }} ({{ $k['storage']['file_count'] }} file)</span>
                                    </div>
                                    <div class="w-full bg-surface-container-high h-2 rounded-full overflow-hidden">
                                        <div id="infra-storage-bar" class="bg-primary h-full rounded-full transition-all" style="width: {{ min(100, max(5, (int) round($k['storage']['disk_used_pct'] ?? 10))) }}%"></div>
                                    </div>
                                    <span id="infra-storage-free" class="text-[11px] text-secondary">Disk tersisa: {{ $k['storage']['disk_free_label'] }}</span>
                                </div>

                                <div class="flex items-center justify-between p-space-sm rounded-lg bg-surface-container-low">
                                    <div class="flex items-center gap-space-sm min-w-0">
                                        <span class="material-symbols-outlined text-secondary text-[20px]">chat</span>
                                        <div class="flex flex-col min-w-0">
                                            <span class="font-label-sm text-label-sm font-bold text-on-surface">WhatsApp &amp; Formulir Kontak</span>
                                            <span id="infra-whatsapp" class="text-[11px] text-secondary truncate">+{{ $sysInfo['whatsapp_number'] ?? '6282286524212' }} &bull; {{ !empty($sysInfo['show_contact_form']) ? 'Form Aktif' : 'WA Only' }}</span>
                                        </div>
                                    </div>
                                    <span class="w-2.5 h-2.5 rounded-full {{ !empty($sysInfo['open_for_opportunities']) ? 'bg-[#10b981]' : 'bg-amber-400' }} shrink-0" title="Status Ketersediaan"></span>
                                </div>

                                <div class="flex items-center justify-between p-space-sm rounded-lg bg-surface-container-low">
                                    <div class="flex items-center gap-space-sm min-w-0">
                                        <span class="material-symbols-outlined text-secondary text-[20px]">palette</span>
                                        <div class="flex flex-col min-w-0">
                                            <span class="font-label-sm text-label-sm font-bold text-on-surface">Tema Publik &amp; Analytics</span>
                                            <span id="infra-theme-ga" class="text-[11px] text-secondary truncate">Tema {{ ucfirst($sysInfo['portfolio_theme'] ?? 'light') }} &bull; {{ $sysInfo['ga_measurement_id'] ?: 'GA4 Belum Diisi' }}</span>
                                        </div>
                                    </div>
                                    <span class="font-label-sm text-label-sm text-primary font-semibold shrink-0">Live</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        (function () {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || @json(csrf_token());
            const realtimeUrl = @json(route('admin.overview.realtime'));
            const slideModuleUrl = @json(url('/admin/kelola-slideshow-video'));
            const assetModuleUrl = @json(url('/admin/katalog-aset-3d'));
            const projectModuleUrl = @json(url('/admin/pengalaman-proyek'));
            const pesanBaseUrl = @json(url('/admin/pesan-and-sla-karier'));

            let currentVersion = @json($overviewData['version']);

            function esc(str) {
                return String(str ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;');
            }

            function bindSlideToggles() {
                document.querySelectorAll('[data-toggle-slide]').forEach((btn) => {
                    if (btn.dataset.bound === '1') return;
                    btn.dataset.bound = '1';
                    btn.addEventListener('click', async () => {
                        const slideId = btn.getAttribute('data-toggle-slide');
                        if (!slideId) return;
                        btn.disabled = true;
                        try {
                            const res = await fetch(`{{ url('/admin/hero-slides') }}/${slideId}/toggle`, {
                                method: 'PATCH',
                                headers: {
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': csrfToken,
                                },
                            });
                            if (res.ok) {
                                await refreshOverview(true);
                            }
                        } finally {
                            btn.disabled = false;
                        }
                    });
                });
            }

            function applyNavbarSearch() {
                const input = document.getElementById('admin-navbar-search');
                const query = (input?.value || '').trim().toLowerCase();
                document.querySelectorAll('[data-overview-search]').forEach((el) => {
                    const haystack = el.getAttribute('data-overview-search') || '';
                    el.classList.toggle('hidden', query !== '' && !haystack.includes(query));
                });
            }

            function renderOverview(data) {
                if (!data || !data.kpis) return;
                const k = data.kpis;

                const setText = (id, value) => {
                    const el = document.getElementById(id);
                    if (el) el.textContent = value ?? '';
                };

                setText('overview-last-sync', data.updated_at || '');
                setText('overview-header-waiting', k.inquiries?.waiting ?? 0);

                // KPI Cards
                setText('kpi-slides-badge', k.slides?.badge);
                setText('kpi-slides-headline', k.slides?.headline);
                setText('kpi-slides-subtext', k.slides?.subtext);

                setText('kpi-assets-badge', k.assets?.badge);
                setText('kpi-assets-headline', k.assets?.headline);
                setText('kpi-assets-subtext', k.assets?.subtext);

                setText('kpi-pipeline-badge', k.pipeline?.badge);
                setText('kpi-pipeline-headline', k.pipeline?.headline);
                setText('kpi-pipeline-subtext', k.pipeline?.subtext);

                setText('kpi-projects-badge', k.projects?.badge);
                setText('kpi-projects-headline', k.projects?.headline);
                setText('kpi-projects-subtext', k.projects?.subtext);

                setText('kpi-inquiries-badge', k.inquiries?.badge);
                setText('kpi-inquiries-headline', k.inquiries?.headline);
                setText('kpi-inquiries-subtext', k.inquiries?.subtext);

                setText('kpi-storage-badge', k.storage?.badge);
                setText('kpi-storage-headline', k.storage?.headline);
                setText('kpi-storage-subtext', k.storage?.subtext);

                // Badges across Overview, Sidebar, and Navbar
                const waiting = Number(k.inquiries?.waiting ?? 0);
                ['kpi-inquiries-dot', 'overview-inbox-pulse'].forEach((id) => {
                    document.getElementById(id)?.classList.toggle('hidden', waiting <= 0);
                });
                ['sidebar-waiting-inquiries-badge', 'navbar-waiting-inquiries-badge'].forEach((id) => {
                    const badge = document.getElementById(id);
                    if (!badge) return;
                    badge.textContent = waiting;
                    badge.classList.toggle('hidden', waiting <= 0);
                    badge.classList.toggle('inline-flex', waiting > 0);
                });
                const navSubtitle = document.getElementById('navbar-notif-subtitle');
                if (navSubtitle) navSubtitle.textContent = `${waiting} pesan menunggu balasan`;

                // Slides grid
                const slidesGrid = document.getElementById('overview-slides-grid');
                if (slidesGrid) {
                    const slides = (data.slides || []).slice(0, 3);
                    slidesGrid.innerHTML = slides.length ? slides.map((s, idx) => {
                        const slot = String(idx + 1).padStart(2, '0');
                        const fileName = (s.video_path || '').split('/').pop() || 'video.mp4';
                        const statusBadge = s.is_active
                            ? `<div class="absolute top-2 left-2 flex items-center gap-1 px-2 py-0.5 rounded-full bg-primary text-on-primary font-label-sm text-label-sm font-bold text-[10px]"><span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span><span>HERO AKTIF</span></div>`
                            : `<div class="absolute top-2 left-2 px-2 py-0.5 rounded-full bg-black/70 text-slate-200 font-label-sm text-label-sm text-[10px] font-semibold">Nonaktif</div>`;
                        const media = s.video_url
                            ? `<video class="w-full h-full object-cover opacity-85 group-hover:scale-105 transition-transform duration-300" src="${esc(s.video_url)}" muted playsinline preload="metadata"></video>`
                            : `<div class="w-full h-full flex items-center justify-center text-slate-500"><span class="material-symbols-outlined text-[36px]">movie</span></div>`;

                        return `
                            <div data-overview-search="${esc((s.title + ' ' + s.video_path).toLowerCase())}" class="flex flex-col rounded-lg bg-surface-container-low overflow-hidden group shadow-sm transition-all hover:shadow-md">
                                <div class="relative h-44 w-full bg-slate-900 overflow-hidden">
                                    ${media}
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent pointer-events-none"></div>
                                    ${statusBadge}
                                    <div class="absolute top-2 right-2 px-2 py-0.5 rounded-full bg-black/60 backdrop-blur-md text-white font-label-sm text-label-sm text-[10px]">Urutan #${s.sort_order}</div>
                                    <div class="absolute bottom-2 left-2 right-2 flex items-center justify-between text-white">
                                        <span class="font-label-sm text-label-sm text-[11px] truncate max-w-[75%]">${esc(fileName)}</span>
                                        <a href="${slideModuleUrl}" class="w-7 h-7 rounded-full bg-white/20 backdrop-blur-md flex items-center justify-center hover:bg-primary transition-colors"><span class="material-symbols-outlined text-[16px]">play_arrow</span></a>
                                    </div>
                                </div>
                                <div class="p-space-md flex flex-col justify-between flex-1">
                                    <div>
                                        <span class="font-title-md text-title-md font-bold text-on-surface line-clamp-1">${esc(s.title)}</span>
                                        <p class="font-label-sm text-label-sm text-secondary mt-1 truncate">Diperbarui ${esc(s.updated_human)}</p>
                                    </div>
                                    <div class="mt-space-md pt-space-sm flex items-center justify-between border-t border-outline-variant/20">
                                        <span class="font-label-sm text-label-sm font-semibold text-secondary">Slot #${slot}</span>
                                        <button type="button" data-toggle-slide="${s.id}" class="text-primary font-label-sm text-label-sm font-bold cursor-pointer hover:underline">Ubah Status</button>
                                    </div>
                                </div>
                            </div>`;
                    }).join('') : `<div class="md:col-span-3 p-6 rounded-lg bg-surface-container-low text-center text-secondary">Belum ada slide video di database.</div>`;
                    bindSlideToggles();
                }

                // Pipeline grid
                const pipeGrid = document.getElementById('overview-pipeline-grid');
                if (pipeGrid) {
                    const steps = data.pipeline || [];
                    pipeGrid.innerHTML = steps.length ? steps.map((st) => {
                        const toolsTxt = (st.tools && st.tools.length) ? st.tools.slice(0, 2).join(', ') : 'Tahap Produksi';
                        return `
                            <div data-overview-search="${esc((st.title + ' ' + toolsTxt).toLowerCase())}" class="p-space-sm rounded-lg ${st.is_active ? 'bg-surface-container-low' : 'bg-surface-container-low/50 opacity-60'} flex flex-col justify-between hover:bg-surface-container transition-colors">
                                <div class="flex items-center justify-between text-secondary">
                                    <span class="font-label-sm text-label-sm font-bold text-primary">${esc(st.step_number)}</span>
                                    <span class="material-symbols-outlined text-[16px] ${st.is_active ? 'text-primary' : 'text-secondary'}">${st.is_active ? 'check_circle' : 'pause_circle'}</span>
                                </div>
                                <div class="mt-space-md">
                                    <span class="font-label-sm text-label-sm font-bold text-on-surface block leading-tight truncate">${esc(st.title)}</span>
                                    <span class="text-[10px] text-secondary font-medium line-clamp-1">${esc(toolsTxt)}</span>
                                </div>
                            </div>`;
                    }).join('') : `<div class="col-span-full p-5 rounded-lg bg-surface-container-low text-center text-secondary">Belum ada tahapan pipeline.</div>`;
                    setText('overview-pipeline-summary-text', `${k.pipeline?.active ?? 0} dari ${k.pipeline?.total ?? 0} tahapan aktif`);
                    setText('overview-pipeline-range', k.pipeline?.subtext || '');
                }

                // Projects grid
                const projGrid = document.getElementById('overview-projects-grid');
                if (projGrid) {
                    const projs = (data.projects || []).slice(0, 3);
                    projGrid.innerHTML = projs.length ? projs.map((p) => `
                        <div data-overview-search="${esc((p.title + ' ' + p.category + ' ' + (p.role || '')).toLowerCase())}" class="p-space-md rounded-lg bg-surface-container-low flex flex-col justify-between hover:bg-surface-container transition-all">
                            <div>
                                <div class="flex items-center justify-between mb-space-sm gap-2">
                                    <span class="px-2 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm font-bold text-[10px] truncate">${esc(p.category)}</span>
                                    <span class="flex items-center gap-1 text-[11px] font-bold ${p.is_published ? 'text-primary' : 'text-secondary'} shrink-0">
                                        <span class="w-2 h-2 rounded-full ${p.is_published ? 'bg-primary' : 'bg-secondary'}"></span>
                                        ${p.is_published ? (p.is_featured ? 'Unggulan' : 'Live') : 'Draft'}
                                    </span>
                                </div>
                                <h3 class="font-title-md text-title-md font-bold text-on-surface line-clamp-1">${esc(p.title)}</h3>
                                <p class="font-label-sm text-label-sm text-secondary mt-1 line-clamp-2">${esc(p.description || 'Studi kasus & dokumentasi proyek studio.')}</p>
                            </div>
                            <div class="mt-space-md pt-space-sm flex items-center justify-between border-t border-outline-variant/20">
                                <span class="font-label-sm text-label-sm text-secondary text-[12px] truncate">${esc(p.role || '3D Generalist')}</span>
                                <a href="${projectModuleUrl}" class="text-primary hover:underline flex items-center"><span class="material-symbols-outlined text-[18px]">launch</span></a>
                            </div>
                        </div>`).join('') : `<div class="md:col-span-3 p-6 rounded-lg bg-surface-container-low text-center text-secondary">Belum ada proyek portofolio tersimpan.</div>`;
                }

                // Inquiries notification list (Overview & Navbar dropdown)
                setText('overview-inbox-target', `Target respon: < ${k.inquiries?.sla_target_hours ?? 24} Jam`);
                setText('overview-inbox-all-link', `Semua (${k.inquiries?.total ?? 0})`);
                const inqListEl = document.getElementById('overview-inquiries-list');
                const inqs = data.inquiries || [];
                if (inqListEl) {
                    inqListEl.innerHTML = inqs.length ? inqs.map((inq) => {
                        const isRep = inq.status === 'replied';
                        const isUrg = !isRep && Boolean(inq.is_near_sla);
                        const cardTone = isRep
                            ? 'bg-surface-container-low opacity-80'
                            : (isUrg ? 'bg-error-container/20 border border-error/20' : 'bg-surface-container-low border border-primary/10');
                        const badgeTone = isRep
                            ? 'bg-tertiary-fixed text-tertiary'
                            : (isUrg ? 'bg-error-container text-on-error-container' : 'bg-secondary-fixed text-on-secondary-fixed');
                        return `
                            <div data-overview-search="${esc((inq.sender_name + ' ' + inq.subject + ' ' + inq.category + ' ' + inq.ticket_code).toLowerCase())}" class="p-space-sm rounded-lg ${cardTone} hover:bg-surface-container transition-colors flex flex-col gap-1.5">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="min-w-0 flex items-center gap-1.5">
                                        <span class="font-title-md text-title-md font-bold text-on-surface text-[14px] truncate">${esc(inq.sender_name)}</span>
                                        <span class="px-1.5 py-0.5 rounded bg-surface-container-lowest text-secondary text-[10px] font-semibold shrink-0">${esc(inq.category)}</span>
                                    </div>
                                    <span class="px-2 py-0.5 rounded-full ${badgeTone} font-label-sm text-label-sm text-[10px] font-bold shrink-0">${esc(inq.sla_remaining_label)}</span>
                                </div>
                                <p class="font-label-sm text-label-sm font-semibold text-on-surface line-clamp-1">${esc(inq.subject)}</p>
                                <p class="text-[11.5px] text-secondary line-clamp-1">${esc(inq.message)}</p>
                                <div class="flex items-center justify-between text-[11px] text-secondary mt-1 pt-1 border-t border-outline-variant/20">
                                    <span>${esc(inq.ticket_code)} &bull; ${esc(inq.created_human)}</span>
                                    <a href="${esc(inq.reply_url)}" class="text-primary font-bold hover:underline inline-flex items-center gap-1 shrink-0">
                                        <span>${isRep ? 'Buka Pesan' : 'Balas di Halaman Pesan'}</span>
                                        <span class="material-symbols-outlined text-[13px]">arrow_forward</span>
                                    </a>
                                </div>
                            </div>`;
                    }).join('') : `<div class="p-4 rounded-lg bg-surface-container-low text-center text-xs text-secondary">Belum ada pesan masuk dari pengunjung.</div>`;
                }

                const navNotifList = document.getElementById('navbar-notif-list');
                if (navNotifList) {
                    const waitingList = inqs.filter((i) => i.status !== 'replied');
                    navNotifList.innerHTML = waitingList.length ? waitingList.map((i) => `
                        <div class="p-3 hover:bg-surface-container-low/70 transition-colors flex flex-col gap-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-bold text-on-surface truncate">${esc(i.sender_name)}</span>
                                <span class="px-1.5 py-0.5 rounded bg-primary-fixed text-primary text-[10px] font-bold shrink-0">${esc(i.category)}</span>
                            </div>
                            <p class="text-xs text-on-surface-variant line-clamp-1">${esc(i.subject)}</p>
                            <div class="flex items-center justify-between pt-1">
                                <span class="text-[11px] text-secondary">${esc(i.ticket_code)} &bull; ${esc(i.created_human)}</span>
                                <a href="${pesanBaseUrl}?pesan=${i.id}" class="text-[11px] font-bold text-primary hover:underline flex items-center gap-0.5">
                                    <span>Balas di Halaman Pesan</span>
                                    <span class="material-symbols-outlined text-[13px]">arrow_forward</span>
                                </a>
                            </div>
                        </div>`).join('') : `<div class="p-4 text-center text-xs text-on-surface-variant">Semua pesan masuk sudah dibalas.</div>`;
                }

                // Assets list
                setText('overview-assets-all-link', `Lihat Semua (${k.assets?.total ?? 0})`);
                const assetsEl = document.getElementById('overview-assets-list');
                if (assetsEl) {
                    const assets = (data.assets || []).slice(0, 4);
                    assetsEl.innerHTML = assets.length ? assets.map((a) => `
                        <a href="${assetModuleUrl}" data-overview-search="${esc((a.name + ' ' + a.category + ' ' + a.display_mode).toLowerCase())}" class="p-space-sm rounded-lg bg-surface-container-low hover:bg-surface-container transition-colors flex items-center gap-space-sm">
                            ${a.image_url
                                ? `<div class="w-12 h-12 rounded-lg bg-cover bg-center shrink-0 border border-outline-variant/20" style="background-image: url('${esc(a.image_url)}')"></div>`
                                : `<div class="w-12 h-12 rounded-lg bg-surface-container flex items-center justify-center text-primary shrink-0"><span class="material-symbols-outlined text-[22px]">3d_rotation</span></div>`}
                            <div class="flex flex-col min-w-0 flex-1">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-title-md text-title-md font-bold text-on-surface truncate">${esc(a.name)}</span>
                                    <span class="px-1.5 py-0.5 rounded ${a.is_active ? 'bg-secondary-fixed text-on-secondary-fixed' : 'bg-error-container text-on-error-container'} font-label-sm text-label-sm text-[10px] font-bold shrink-0">${a.is_active ? 'Published' : 'Draft'}</span>
                                </div>
                                <div class="flex items-center gap-2 font-label-sm text-label-sm text-secondary text-[11px] mt-0.5 truncate">
                                    <span>${esc(a.category)}</span><span>&bull;</span><span class="text-primary font-semibold uppercase">${esc(a.display_mode)}</span>
                                </div>
                            </div>
                        </a>`).join('') : `<div class="p-4 rounded-lg bg-surface-container-low text-center text-xs text-secondary">Belum ada aset 3D di katalog.</div>`;
                }

                // Activity log
                const actEl = document.getElementById('overview-activity-log');
                if (actEl) {
                    const acts = data.activities || [];
                    actEl.innerHTML = acts.length ? acts.map((act) => `
                        <a href="${esc(act.url)}" data-overview-search="${esc((act.module + ' ' + act.title + ' ' + act.detail).toLowerCase())}" class="py-2.5 px-2 -mx-2 rounded-lg hover:bg-surface-container-low transition-colors flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-8 h-8 rounded-lg bg-primary-fixed/50 text-primary flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[18px]">${esc(act.icon)}</span></div>
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        <span class="font-label-sm text-label-sm font-bold text-on-surface truncate">${esc(act.title)}</span>
                                        <span class="px-1.5 py-0.5 rounded bg-surface-container text-secondary text-[10px] font-semibold shrink-0">${esc(act.module)}</span>
                                    </div>
                                    <p class="text-[11.5px] text-secondary truncate">${esc(act.detail)}</p>
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                                <span class="px-2 py-0.5 rounded-full bg-surface-container-low text-on-surface text-[10px] font-bold block">${esc(act.status_badge)}</span>
                                <span class="text-[10.5px] text-secondary">${esc(act.time_human)}</span>
                            </div>
                        </a>`).join('') : `<p class="py-4 text-center text-secondary text-sm">Belum ada aktivitas tercatat.</p>`;
                }

                // Infrastructure info
                const s = data.system || {};
                const p = data.profile || {};
                setText('infra-sketchfab', p.social_sketchfab || 'Terhubung');
                setText('infra-storage-size', `${k.storage?.used_label ?? '0 B'} (${k.storage?.file_count ?? 0} file)`);
                setText('infra-storage-free', `Disk tersisa: ${k.storage?.disk_free_label ?? 'Tersedia'}`);
                const bar = document.getElementById('infra-storage-bar');
                if (bar) bar.style.width = `${Math.min(100, Math.max(5, Math.round(k.storage?.disk_used_pct ?? 10)))}%`;
                setText('infra-whatsapp', `+${s.whatsapp_number || '6282286524212'} • ${s.show_contact_form ? 'Form Aktif' : 'WA Only'}`);
                const themeCap = (s.portfolio_theme || 'light').charAt(0).toUpperCase() + (s.portfolio_theme || 'light').slice(1);
                setText('infra-theme-ga', `Tema ${themeCap} • ${s.ga_measurement_id || 'GA4 Belum Diisi'}`);

                applyNavbarSearch();
            }

            async function refreshOverview(force = false) {
                try {
                    const res = await fetch(realtimeUrl, { headers: { 'Accept': 'application/json' } });
                    if (!res.ok) return;
                    const payload = await res.json();
                    if (force || payload.version !== currentVersion) {
                        currentVersion = payload.version;
                        renderOverview(payload);
                    } else {
                        const syncEl = document.getElementById('overview-last-sync');
                        if (syncEl && payload.updated_at) syncEl.textContent = payload.updated_at;
                    }
                } catch (_) {}
            }

            function initOverview() {
                bindSlideToggles();
                const searchInput = document.getElementById('admin-navbar-search');
                if (searchInput && searchInput.dataset.overviewBound !== '1') {
                    searchInput.dataset.overviewBound = '1';
                    searchInput.addEventListener('input', applyNavbarSearch);
                }
                if (!window.__virlyOverviewPoller) {
                    window.__virlyOverviewPoller = setInterval(() => refreshOverview(false), 15000);
                    document.addEventListener('visibilitychange', () => {
                        if (!document.hidden) refreshOverview(false);
                    });
                    window.addEventListener('focus', () => refreshOverview(false));
                }
            }

            initOverview();
            document.addEventListener('livewire:navigated', initOverview);
        })();
    </script>
</div>
