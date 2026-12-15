<div class="bg-surface font-body-md text-body-md text-on-surface antialiased min-h-screen overflow-x-clip">
    {{-- SIDEBAR --}}
    @include('partials.admin.sidebar')

    {{-- MAIN CONTENT AREA --}}
    <div class="pl-0 lg:pl-72 flex flex-col min-h-screen min-w-0 max-w-full">
        {{-- NAVBAR --}}
        @include('partials.admin.navbar', [
            'searchPlaceholder' => 'Cari tahap pipeline, SOP, atau tag...',
        ])

        {{-- WORKSPACE CONTENT --}}
        <main class="w-full pt-24 px-space-lg py-space-lg bg-surface flex-1 min-w-0 max-w-full">
            <div class="flex flex-col w-full gap-space-lg min-w-0 max-w-full">
                {{-- 1. HEADER BAR & NAVIGATION CONTEXT --}}
                <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-4 min-w-0 max-w-full">
                    <div class="space-y-1.5 min-w-0">
                        <nav class="flex items-center gap-2 text-on-surface-variant font-label-sm text-label-sm">
                            <a href="{{ url('/admin') }}" class="hover:text-on-surface cursor-pointer transition-colors">Dashboard Admin</a>
                            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                            <span class="text-primary font-semibold">Kelola Alur Kerja Produksi</span>
                        </nav>
                        <div class="flex items-center gap-3 flex-wrap">
                            <h1 class="font-headline-md text-headline-md text-on-surface font-bold tracking-tight">
                                Manajemen Pipeline Produksi 3D
                            </h1>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-secondary-container/60 text-on-secondary-container font-label-sm text-label-sm font-semibold">
                                <span class="w-1.5 h-1.5 rounded-full bg-tertiary-container"></span> Live Production
                            </span>
                        </div>
                        <p class="font-body-md text-body-md text-on-surface-variant max-w-3xl">
                            Atur urutan, deskripsi SOP, visibilitas tahap pengerjaan, dan ikon representatif yang tampil di landing page portofolio publik.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3 shrink-0">
                        <a class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-surface-container-lowest text-on-surface font-label-lg text-label-lg shadow-sm border border-surface-container-high/60 hover:bg-surface-container-low transition-all" href="{{ route('home') }}" target="_blank" rel="noopener noreferrer">
                            <span class="material-symbols-outlined text-primary text-[18px]">open_in_new</span>
                            <span>Pratinjau Live Web</span>
                        </a>
                        <button onclick="openAddModal()" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-primary text-on-primary font-label-lg text-label-lg shadow-sm hover:bg-primary-container transition-all cursor-pointer" type="button">
                            <span class="material-symbols-outlined text-[20px]">add</span>
                            <span>Tambah Tahap Baru</span>
                        </button>
                    </div>
                </div>

                {{-- 2. SUMMARY KPI RIBBON --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-space-md min-w-0 max-w-full">
                    <div class="bg-surface-container-lowest rounded-xl p-5 shadow-sm relative overflow-hidden flex items-start justify-between gap-3 min-w-0">
                        <div class="space-y-1 min-w-0">
                            <div class="font-label-sm text-label-sm text-on-surface-variant font-semibold uppercase tracking-wider">
                                Total Tahapan Aktif
                            </div>
                            <div id="kpi-active-count" class="font-headline-sm text-headline-sm text-on-surface font-bold">
                                {{ \App\Models\PipelineStep::where('is_active', true)->count() }} Langkah
                            </div>
                            <div id="kpi-active-percent" class="inline-flex items-center gap-1.5 font-label-sm text-label-sm text-on-secondary-container">
                                <span class="material-symbols-outlined text-[16px] text-tertiary">check_circle</span>
                                <span>100% tampil di landing page</span>
                            </div>
                        </div>
                        <div class="w-11 h-11 rounded-lg bg-primary-fixed/50 flex items-center justify-center text-primary">
                            <span class="material-symbols-outlined text-[24px]">view_timeline</span>
                        </div>
                        <div class="absolute -right-4 -bottom-4 w-20 h-20 rounded-full bg-primary/5 pointer-events-none"></div>
                    </div>

                    <div class="bg-surface-container-lowest rounded-xl p-5 shadow-sm relative overflow-hidden flex items-start justify-between gap-3 min-w-0">
                        <div class="space-y-1 min-w-0">
                            <div class="font-label-sm text-label-sm text-on-surface-variant font-semibold uppercase tracking-wider">
                                Durasi Pipeline Rata-rata
                            </div>
                            <div class="font-headline-sm text-headline-sm text-on-surface font-bold">
                                Terstandar
                            </div>
                            <div class="inline-flex items-center gap-1.5 font-label-sm text-label-sm text-on-secondary-container">
                                <span class="material-symbols-outlined text-[16px] text-tertiary">schedule</span>
                                <span>Alur Produksi 3D Studio</span>
                            </div>
                        </div>
                        <div class="w-11 h-11 rounded-lg bg-secondary-container/50 flex items-center justify-center text-secondary">
                            <span class="material-symbols-outlined text-[24px]">timelapse</span>
                        </div>
                        <div class="absolute -right-4 -bottom-4 w-20 h-20 rounded-full bg-secondary-container/30 pointer-events-none"></div>
                    </div>

                    <div class="bg-surface-container-lowest rounded-xl p-5 shadow-sm relative overflow-hidden flex items-start justify-between gap-3 min-w-0">
                        <div class="space-y-1 min-w-0">
                            <div class="font-label-sm text-label-sm text-on-surface-variant font-semibold uppercase tracking-wider">
                                Status Standarisasi
                            </div>
                            <div class="font-headline-sm text-headline-sm text-on-surface font-bold">
                                Live Sync DB
                            </div>
                            <div class="inline-flex items-center gap-1.5 font-label-sm text-label-sm text-on-secondary-container">
                                <span class="material-symbols-outlined text-[16px] text-tertiary">sync</span>
                                <span>Sinkron dengan tim eksternal</span>
                            </div>
                        </div>
                        <div class="w-11 h-11 rounded-lg bg-tertiary-fixed/60 flex items-center justify-center text-tertiary">
                            <span class="material-symbols-outlined text-[24px]">verified</span>
                        </div>
                        <div class="absolute -right-4 -bottom-4 w-20 h-20 rounded-full bg-tertiary/5 pointer-events-none"></div>
                    </div>
                </div>

                {{-- 3. TWO-COLUMN WORKSPACE --}}
                <div class="grid grid-cols-1 xl:grid-cols-12 gap-space-lg items-start min-w-0 max-w-full">
                    {{-- LEFT COLUMN --}}
                    <div class="xl:col-span-8 space-y-4 min-w-0 max-w-full">
                        <div class="bg-surface-container-lowest rounded-xl p-4 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4 min-w-0 max-w-full">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-9 h-9 rounded-lg bg-surface-container flex items-center justify-center text-on-surface shrink-0">
                                    <span class="material-symbols-outlined text-[20px]">reorder</span>
                                </div>
                                <div class="min-w-0">
                                    <div id="toolbar-step-title" class="font-title-md text-title-md font-bold text-on-surface leading-tight truncate">
                                        Daftar Tahapan Standar ({{ \App\Models\PipelineStep::count() }} Langkah)
                                    </div>
                                    <div class="font-label-sm text-label-sm text-on-surface-variant">
                                        Klik Edit untuk tulis ulang, atau atur tombol On/Off visibilitas
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 flex-wrap shrink-0 max-w-full">
                                <div class="inline-flex flex-wrap items-center p-1 rounded-lg bg-surface-container-low text-label-sm font-label-sm max-w-full">
                                    <button id="filter-all" onclick="setFilter('all')" class="px-3 py-1 rounded-md bg-surface-container-lowest text-on-surface font-semibold shadow-sm cursor-pointer transition-colors" type="button">
                                        Semua (8)
                                    </button>
                                    <button id="filter-active" onclick="setFilter('active')" class="px-3 py-1 rounded-md text-on-surface-variant hover:text-on-surface transition-colors cursor-pointer" type="button">
                                        Aktif (8)
                                    </button>
                                    <button id="filter-off" onclick="setFilter('off')" class="px-3 py-1 rounded-md text-on-surface-variant hover:text-on-surface transition-colors cursor-pointer" type="button">
                                        Nonaktif (0)
                                    </button>
                                </div>
                                <button onclick="saveOrderToServer()" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-surface-container text-on-surface hover:bg-surface-container-high transition-colors font-label-sm text-label-sm font-semibold cursor-pointer" type="button">
                                    <span class="material-symbols-outlined text-[16px]">save</span>
                                    <span>Simpan Urutan</span>
                                </button>
                            </div>
                        </div>

                        <div class="space-y-3 min-w-0 max-w-full" id="pipeline-list"></div>
                    </div>

                    {{-- RIGHT COLUMN --}}
                    <div class="xl:col-span-4 xl:sticky xl:top-24 space-y-4 min-w-0 max-w-full">
                        <div class="bg-surface-container-lowest rounded-xl p-5 shadow-sm space-y-5 min-w-0 max-w-full">
                            <div class="flex items-center justify-between gap-2 pb-3 border-b border-surface-container-high min-w-0">
                                <div class="min-w-0">
                                    <h2 class="font-title-md text-title-md font-bold text-on-surface">
                                        Edit / Tulis Tahapan
                                    </h2>
                                    <p class="font-label-sm text-label-sm text-on-surface-variant">Konfigurasi &amp; tulis ulang alur</p>
                                </div>
                                <span id="edit-panel-badge" class="px-2.5 py-1 rounded-full bg-primary-fixed text-primary font-label-sm text-label-sm font-bold">
                                    Mode: Edit 01
                                </span>
                            </div>

                            <form id="side-edit-form" class="space-y-4" onsubmit="saveSideEdit(event)">
                                <div class="grid grid-cols-3 gap-3">
                                    <div class="space-y-1">
                                        <label class="font-label-sm text-label-sm font-semibold text-on-surface-variant block">
                                            Nomor (2 Digit)
                                        </label>
                                        <input id="edit-step-num" oninput="updateSidePreview()" class="w-full px-3 py-2 rounded-lg bg-surface-container-low font-mono font-bold text-on-surface text-center focus:outline-none focus:ring-2 focus:ring-primary/20 text-title-md" maxlength="2" type="text" value="01">
                                    </div>
                                    <div class="col-span-2 space-y-1">
                                        <label class="font-label-sm text-label-sm font-semibold text-on-surface-variant block">
                                            Judul Tahapan
                                        </label>
                                        <input id="edit-step-title" oninput="updateSidePreview()" class="w-full px-3 py-2 rounded-lg bg-surface-container-low font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20" type="text" value="Modeling & Sculpting">
                                    </div>
                                </div>

                                <div class="space-y-1">
                                    <div class="flex items-center justify-between">
                                        <label class="font-label-sm text-label-sm font-semibold text-on-surface-variant">
                                            Deskripsi Alur Kerja (SOP)
                                        </label>
                                        <span id="edit-desc-counter" class="font-label-sm text-label-sm text-on-surface-variant">138/160</span>
                                    </div>
                                    <textarea id="edit-step-desc" oninput="updateSidePreview()" maxlength="160" class="w-full px-3 py-2 rounded-lg bg-surface-container-low font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 resize-none" rows="3"></textarea>
                                </div>

                                <div class="space-y-1.5">
                                    <label class="font-label-sm text-label-sm font-semibold text-on-surface-variant block">
                                        Keyword Teknis (Maks 2 Tag)
                                    </label>
                                    <div id="edit-tags-container" class="flex items-center gap-2 flex-wrap"></div>
                                    <div id="edit-tag-input-row" class="hidden flex items-center gap-1.5 pt-1">
                                        <input id="edit-new-tag-input" onkeydown="if(event.key==='Enter'){event.preventDefault();confirmAddSideTag();}" class="flex-1 px-2.5 py-1 rounded-lg bg-surface-container-low text-label-sm text-on-surface border border-outline-variant/40 focus:outline-none focus:ring-2 focus:ring-primary/20" placeholder="Tulis tag baru..." type="text">
                                        <button onclick="confirmAddSideTag()" class="px-2.5 py-1 rounded-lg bg-primary text-on-primary text-label-sm font-semibold cursor-pointer" type="button">OK</button>
                                        <button onclick="toggleSideTagInput(false)" class="px-2.5 py-1 rounded-lg bg-surface-container text-on-surface-variant text-label-sm cursor-pointer" type="button">Batal</button>
                                    </div>
                                </div>

                                <div class="space-y-2">
                                    <label class="font-label-sm text-label-sm font-semibold text-on-surface-variant block">
                                        Pilih Ikon Representatif (3D Workflow):
                                    </label>
                                    <div id="edit-icon-grid" class="grid grid-cols-4 gap-2">
                                        <button data-icon="deployed_code" onclick="selectSideIcon('deployed_code')" class="p-2 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface flex items-center justify-center transition-all cursor-pointer" title="Cube" type="button"><span class="material-symbols-outlined text-[20px]">deployed_code</span></button>
                                        <button data-icon="draw" onclick="selectSideIcon('draw')" class="p-2 rounded-lg bg-primary-fixed text-primary flex items-center justify-center shadow-xs ring-2 ring-primary cursor-pointer" title="Sculpt Pen" type="button"><span class="material-symbols-outlined text-[20px]">draw</span></button>
                                        <button data-icon="grid_4x4" onclick="selectSideIcon('grid_4x4')" class="p-2 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface flex items-center justify-center transition-all cursor-pointer" title="UV Mesh" type="button"><span class="material-symbols-outlined text-[20px]">grid_4x4</span></button>
                                        <button data-icon="accessibility_new" onclick="selectSideIcon('accessibility_new')" class="p-2 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface flex items-center justify-center transition-all cursor-pointer" title="Armature Bone" type="button"><span class="material-symbols-outlined text-[20px]">accessibility_new</span></button>
                                        <button data-icon="auto_awesome" onclick="selectSideIcon('auto_awesome')" class="p-2 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface flex items-center justify-center transition-all cursor-pointer" title="VFX Sparks" type="button"><span class="material-symbols-outlined text-[20px]">auto_awesome</span></button>
                                        <button data-icon="directions_run" onclick="selectSideIcon('directions_run')" class="p-2 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface flex items-center justify-center transition-all cursor-pointer" title="Keyframe" type="button"><span class="material-symbols-outlined text-[20px]">directions_run</span></button>
                                        <button data-icon="wb_sunny" onclick="selectSideIcon('wb_sunny')" class="p-2 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface flex items-center justify-center transition-all cursor-pointer" title="Lightbulb" type="button"><span class="material-symbols-outlined text-[20px]">wb_sunny</span></button>
                                        <button data-icon="layers" onclick="selectSideIcon('layers')" class="p-2 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface flex items-center justify-center transition-all cursor-pointer" title="Compositor Layer" type="button"><span class="material-symbols-outlined text-[20px]">layers</span></button>
                                        <button data-icon="graphic_eq" onclick="selectSideIcon('graphic_eq')" class="p-2 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface flex items-center justify-center transition-all cursor-pointer" title="Audio Wave" type="button"><span class="material-symbols-outlined text-[20px]">graphic_eq</span></button>
                                        <button data-icon="videocam" onclick="selectSideIcon('videocam')" class="p-2 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface flex items-center justify-center transition-all cursor-pointer" title="Camera Setup" type="button"><span class="material-symbols-outlined text-[20px]">videocam</span></button>
                                    </div>
                                </div>

                                <div class="space-y-2">
                                    <label class="font-label-sm text-label-sm font-semibold text-on-surface-variant block">
                                        Pilihan Warna Aksen Kartu:
                                    </label>
                                    <div id="edit-swatch-grid" class="flex flex-wrap items-center gap-2.5">
                                        <button data-theme="orange" onclick="selectSideTheme('orange')" class="w-7 h-7 rounded-full bg-primary flex items-center justify-center text-on-primary ring-2 ring-primary ring-offset-2 ring-offset-surface-container-lowest cursor-pointer" title="Blender Orange" type="button"><span class="material-symbols-outlined text-[14px]">check</span></button>
                                        <button data-theme="slate" onclick="selectSideTheme('slate')" class="w-6 h-6 rounded-full bg-secondary hover:scale-110 transition-transform flex items-center justify-center text-white cursor-pointer" title="Slate Purple" type="button"></button>
                                        <button data-theme="blue" onclick="selectSideTheme('blue')" class="w-6 h-6 rounded-full bg-tertiary hover:scale-110 transition-transform flex items-center justify-center text-white cursor-pointer" title="Studio Cyan" type="button"></button>
                                        <button data-theme="terracotta" onclick="selectSideTheme('terracotta')" class="w-6 h-6 rounded-full bg-surface-tint hover:scale-110 transition-transform flex items-center justify-center text-white cursor-pointer" title="Terracotta" type="button"></button>
                                        <button data-theme="amber" onclick="selectSideTheme('amber')" class="w-6 h-6 rounded-full bg-outline hover:scale-110 transition-transform flex items-center justify-center text-white cursor-pointer" title="Amber" type="button"></button>
                                        <button data-theme="rose" onclick="selectSideTheme('rose')" class="w-6 h-6 rounded-full bg-error hover:scale-110 transition-transform flex items-center justify-center text-white cursor-pointer" title="Rose" type="button"></button>
                                        <button data-theme="dark" onclick="selectSideTheme('dark')" class="w-6 h-6 rounded-full bg-inverse-surface hover:scale-110 transition-transform flex items-center justify-center text-white cursor-pointer" title="Deep Slate" type="button"></button>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between py-2 px-3 rounded-lg bg-surface-container-low">
                                    <div>
                                        <div class="font-label-sm text-label-sm font-bold text-on-surface">Status Tampil (On / Off)</div>
                                        <div id="side-status-subtext" class="font-label-sm text-[11px] text-on-surface-variant">Aktif di landing page publik</div>
                                    </div>
                                    <button id="side-toggle-btn" onclick="toggleSideActive()" type="button" role="switch" aria-checked="true" class="inline-flex items-center gap-2 cursor-pointer focus:outline-none">
                                        <span id="side-toggle-track" class="relative inline-flex h-6 w-11 shrink-0 items-center rounded-full bg-primary transition-colors duration-200">
                                            <span id="side-toggle-thumb" class="inline-block h-4 w-4 transform rounded-full bg-white shadow-sm transition-transform duration-200 translate-x-6"></span>
                                        </span>
                                        <span id="side-toggle-label" class="font-label-sm text-label-sm font-bold text-primary w-7 text-left">ON</span>
                                    </button>
                                </div>

                                <div class="pt-1 space-y-2">
                                    <div class="flex items-center justify-between">
                                        <span class="font-label-sm text-label-sm font-semibold text-on-surface-variant">
                                            Live Preview di Portofolio Publik:
                                        </span>
                                        <span class="font-label-sm text-label-sm text-primary font-semibold">1:1 Render</span>
                                    </div>
                                    <div class="p-3.5 rounded-xl bg-surface-container-low shadow-xs space-y-2.5">
                                        <div class="flex items-center justify-between">
                                            <div id="preview-icon-box" class="w-8 h-8 rounded-lg bg-primary-fixed flex items-center justify-center text-primary">
                                                <span id="preview-icon" class="material-symbols-outlined text-[18px]">draw</span>
                                            </div>
                                            <span id="preview-step-badge" class="px-2 py-0.5 rounded font-label-sm text-label-sm uppercase font-bold tracking-wider bg-surface-container-lowest text-on-surface font-mono">
                                                LANGKAH 01
                                            </span>
                                        </div>
                                        <div>
                                            <h4 id="preview-title" class="font-title-md text-title-md font-bold text-on-surface">
                                                Modeling &amp; Sculpting
                                            </h4>
                                            <p id="preview-desc" class="font-label-sm text-label-sm text-on-surface-variant line-clamp-2 mt-0.5">
                                                Pembuatan aset 3D (Karakter &amp; Properti) dengan pendekatan high-poly sculpting untuk detail organik...
                                            </p>
                                        </div>
                                        <div id="preview-tags" class="flex items-center gap-1.5 pt-0.5 flex-wrap"></div>
                                    </div>
                                </div>

                                <div class="flex items-center gap-2 pt-2">
                                    <button onclick="resetSideEdit()" class="flex-1 py-2.5 px-4 rounded-lg bg-surface-container text-on-surface hover:bg-surface-container-high transition-colors font-label-lg text-label-lg font-semibold text-center cursor-pointer" type="button">
                                        Reset
                                    </button>
                                    <button class="flex-2 py-2.5 px-4 rounded-lg bg-primary text-on-primary hover:bg-primary-container transition-all font-label-lg text-label-lg font-semibold text-center shadow-sm cursor-pointer" type="submit">
                                        Simpan Perubahan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    {{-- MODAL TAMBAH TAHAP PIPELINE BARU --}}
    <div class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6 overflow-y-auto bg-slate-900/40 backdrop-blur-sm" id="modal-tambah-tahap" aria-modal="true" role="dialog">
        <div class="relative w-full max-w-2xl bg-surface-container-lowest rounded-2xl shadow-2xl border border-surface-container-high/80 overflow-hidden my-auto">
            <div class="flex items-start justify-between p-6 pb-4 border-b border-surface-container-high/60 bg-surface-container-lowest">
                <div class="space-y-1">
                    <h2 class="font-headline-sm text-headline-sm font-bold text-on-surface tracking-tight">Tambah Tahap Pipeline Produksi Baru</h2>
                    <p class="font-label-lg text-label-lg text-on-surface-variant">Tulis tahapan alur kerja standar 3D baru yang akan tampil pada alur kerja portofolio publik.</p>
                </div>
                <button class="p-2 -mr-2 -mt-1 rounded-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-colors cursor-pointer" onclick="closeAddModal()" title="Tutup Modal" type="button">
                    <span class="material-symbols-outlined text-[22px]">close</span>
                </button>
            </div>

            <form class="p-6 space-y-5 max-h-[calc(85vh-130px)] overflow-y-auto" onsubmit="event.preventDefault();">
                <div class="grid grid-cols-1 sm:grid-cols-4 gap-3.5">
                    <div class="space-y-1">
                        <label class="font-label-sm text-label-sm font-semibold text-on-surface-variant block">Nomor Langkah</label>
                        <div class="relative">
                            <input id="modal-num" oninput="updateModalPreview()" class="w-full px-3 py-2 rounded-lg bg-surface-container-low font-mono font-bold text-primary text-center focus:outline-none focus:ring-2 focus:ring-primary/20 text-title-md border border-outline-variant/30" maxlength="2" type="text" value="09">
                            <span class="material-symbols-outlined absolute right-2.5 top-2.5 text-[16px] text-on-surface-variant pointer-events-none">tag</span>
                        </div>
                    </div>
                    <div class="sm:col-span-3 space-y-1">
                        <label class="font-label-sm text-label-sm font-semibold text-on-surface-variant block">Judul Tahap Pipeline</label>
                        <input id="modal-title" oninput="updateModalPreview()" class="w-full px-3.5 py-2 rounded-lg bg-surface-container-low font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 border border-outline-variant/30 font-medium" placeholder="cth: Real-Time Shader &amp; VFX" type="text" value="Real-Time Shader &amp; VFX Simulation">
                    </div>
                </div>

                <div class="space-y-1">
                    <div class="flex items-center justify-between">
                        <label class="font-label-sm text-label-sm font-semibold text-on-surface-variant">Deskripsi Alur Kerja (SOP)</label>
                        <span id="modal-desc-counter" class="font-label-sm text-label-sm text-on-surface-variant">142/160</span>
                    </div>
                    <textarea id="modal-desc" oninput="updateModalPreview()" maxlength="160" class="w-full px-3.5 py-2 rounded-lg bg-surface-container-low font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 border border-outline-variant/30 resize-none" rows="3"></textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between">
                            <label class="font-label-sm text-label-sm font-semibold text-on-surface-variant block">Software &amp; Tools Utama</label>
                            <button onclick="toggleModalInput('tool')" class="text-primary hover:underline font-label-sm text-[11px] font-semibold cursor-pointer" type="button">+ Tulis Tool</button>
                        </div>
                        <div id="modal-tools-list" class="flex items-center gap-1.5 flex-wrap"></div>
                        <div id="modal-tool-input-box" class="hidden flex items-center gap-1.5 pt-1">
                            <input id="modal-new-tool" onkeydown="if(event.key==='Enter'){event.preventDefault();addModalTool();}" class="flex-1 px-2.5 py-1 rounded-lg bg-surface-container-low text-label-sm border border-outline-variant/40 focus:outline-none focus:ring-2 focus:ring-primary/20" placeholder="Nama software..." type="text">
                            <button onclick="addModalTool()" class="px-2.5 py-1 rounded-lg bg-primary text-on-primary text-label-sm font-semibold cursor-pointer" type="button">Tambah</button>
                        </div>
                        <div class="space-y-1 pt-1">
                            <div class="font-label-sm text-label-sm text-on-surface-variant text-[11px] font-medium">Rekomendasi Software &amp; Tools:</div>
                            <div class="flex items-center gap-1 flex-wrap">
                                <button onclick="addModalTool('Blender')" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-surface-container-low text-on-surface hover:bg-surface-container border border-outline-variant/30 text-[11px] font-medium transition-colors cursor-pointer" type="button"><span class="material-symbols-outlined text-[12px] text-primary">add</span><span>Blender</span></button>
                                <button onclick="addModalTool('Substance 3D Painter')" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-surface-container-low text-on-surface hover:bg-surface-container border border-outline-variant/30 text-[11px] font-medium transition-colors cursor-pointer" type="button"><span class="material-symbols-outlined text-[12px] text-primary">add</span><span>Substance 3D Painter</span></button>
                                <button onclick="addModalTool('ZBrush')" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-surface-container-low text-on-surface hover:bg-surface-container border border-outline-variant/30 text-[11px] font-medium transition-colors cursor-pointer" type="button"><span class="material-symbols-outlined text-[12px] text-primary">add</span><span>ZBrush</span></button>
                                <button onclick="addModalTool('DaVinci Resolve')" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-surface-container-low text-on-surface hover:bg-surface-container border border-outline-variant/30 text-[11px] font-medium transition-colors cursor-pointer" type="button"><span class="material-symbols-outlined text-[12px] text-primary">add</span><span>DaVinci Resolve</span></button>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between">
                            <label class="font-label-sm text-label-sm font-semibold text-on-surface-variant block">Keyword / Tag Teknis</label>
                            <button onclick="toggleModalInput('tag')" class="text-primary hover:underline font-label-sm text-[11px] font-semibold cursor-pointer" type="button">+ Tulis Tag</button>
                        </div>
                        <div id="modal-tags-list" class="flex items-center gap-1.5 flex-wrap pt-0.5"></div>
                        <div id="modal-tag-input-box" class="hidden flex items-center gap-1.5 pt-1">
                            <input id="modal-new-tag" onkeydown="if(event.key==='Enter'){event.preventDefault();addModalTag();}" class="flex-1 px-2.5 py-1 rounded-lg bg-surface-container-low text-label-sm border border-outline-variant/40 focus:outline-none focus:ring-2 focus:ring-primary/20" placeholder="Tulis tag teknis..." type="text">
                            <button onclick="addModalTag()" class="px-2.5 py-1 rounded-lg bg-primary text-on-primary text-label-sm font-semibold cursor-pointer" type="button">Tambah</button>
                        </div>
                        <div class="space-y-1 pt-1">
                            <div class="font-label-sm text-label-sm text-on-surface-variant text-[11px] font-medium">Rekomendasi Tag 3D:</div>
                            <div class="flex items-center gap-1 flex-wrap">
                                <button onclick="addModalTag('Animating')" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-surface-container-low text-on-surface hover:bg-surface-container border border-outline-variant/30 text-[11px] font-medium transition-colors cursor-pointer" type="button"><span class="material-symbols-outlined text-[12px] text-primary">add</span><span>Animating</span></button>
                                <button onclick="addModalTag('PBR Texturing')" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-surface-container-low text-on-surface hover:bg-surface-container border border-outline-variant/30 text-[11px] font-medium transition-colors cursor-pointer" type="button"><span class="material-symbols-outlined text-[12px] text-primary">add</span><span>PBR Texturing</span></button>
                                <button onclick="addModalTag('Painting')" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-surface-container-low text-on-surface hover:bg-surface-container border border-outline-variant/30 text-[11px] font-medium transition-colors cursor-pointer" type="button"><span class="material-symbols-outlined text-[12px] text-primary">add</span><span>Painting</span></button>
                                <button onclick="addModalTag('Texturing')" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-surface-container-low text-on-surface hover:bg-surface-container border border-outline-variant/30 text-[11px] font-medium transition-colors cursor-pointer" type="button"><span class="material-symbols-outlined text-[12px] text-primary">add</span><span>Texturing</span></button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1">
                    <div class="space-y-2">
                        <label class="font-label-sm text-label-sm font-semibold text-on-surface-variant block">Pilih Ikon Representatif</label>
                        <div id="modal-icon-grid" class="grid grid-cols-5 gap-1.5">
                            <button data-icon="deployed_code" onclick="selectModalIcon('deployed_code')" class="p-2 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface flex items-center justify-center transition-all border border-outline-variant/20 cursor-pointer" title="Cube" type="button"><span class="material-symbols-outlined text-[18px]">deployed_code</span></button>
                            <button data-icon="draw" onclick="selectModalIcon('draw')" class="p-2 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface flex items-center justify-center transition-all border border-outline-variant/20 cursor-pointer" title="Sculpting Brush" type="button"><span class="material-symbols-outlined text-[18px]">draw</span></button>
                            <button data-icon="grid_4x4" onclick="selectModalIcon('grid_4x4')" class="p-2 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface flex items-center justify-center transition-all border border-outline-variant/20 cursor-pointer" title="UV Grid" type="button"><span class="material-symbols-outlined text-[18px]">grid_4x4</span></button>
                            <button data-icon="accessibility_new" onclick="selectModalIcon('accessibility_new')" class="p-2 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface flex items-center justify-center transition-all border border-outline-variant/20 cursor-pointer" title="Rigging" type="button"><span class="material-symbols-outlined text-[18px]">accessibility_new</span></button>
                            <button data-icon="auto_awesome" onclick="selectModalIcon('auto_awesome')" class="p-2 rounded-lg bg-primary-fixed text-primary flex items-center justify-center shadow-xs ring-2 ring-primary cursor-pointer" title="VFX Sparks" type="button"><span class="material-symbols-outlined text-[18px]">auto_awesome</span></button>
                            <button data-icon="directions_run" onclick="selectModalIcon('directions_run')" class="p-2 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface flex items-center justify-center transition-all border border-outline-variant/20 cursor-pointer" title="Animation Run" type="button"><span class="material-symbols-outlined text-[18px]">directions_run</span></button>
                            <button data-icon="wb_sunny" onclick="selectModalIcon('wb_sunny')" class="p-2 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface flex items-center justify-center transition-all border border-outline-variant/20 cursor-pointer" title="Lighting Sun" type="button"><span class="material-symbols-outlined text-[18px]">wb_sunny</span></button>
                            <button data-icon="layers" onclick="selectModalIcon('layers')" class="p-2 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface flex items-center justify-center transition-all border border-outline-variant/20 cursor-pointer" title="Compositing" type="button"><span class="material-symbols-outlined text-[18px]">layers</span></button>
                            <button data-icon="graphic_eq" onclick="selectModalIcon('graphic_eq')" class="p-2 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface flex items-center justify-center transition-all border border-outline-variant/20 cursor-pointer" title="Audio" type="button"><span class="material-symbols-outlined text-[18px]">graphic_eq</span></button>
                            <button data-icon="videocam" onclick="selectModalIcon('videocam')" class="p-2 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface flex items-center justify-center transition-all border border-outline-variant/20 cursor-pointer" title="Camera Setup" type="button"><span class="material-symbols-outlined text-[18px]">videocam</span></button>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <label class="font-label-sm text-label-sm font-semibold text-on-surface-variant block">Pilihan Warna Aksen Kartu</label>
                        <div id="modal-swatch-grid" class="flex items-center gap-2 pt-1.5 flex-wrap">
                            <button data-theme="orange" onclick="selectModalTheme('orange')" class="w-7 h-7 rounded-full bg-[#ea580c] flex items-center justify-center text-white ring-2 ring-primary ring-offset-2 ring-offset-surface-container-lowest shadow-xs cursor-pointer" title="Orange Studio" type="button"><span class="material-symbols-outlined text-[14px]">check</span></button>
                            <button data-theme="blue" onclick="selectModalTheme('blue')" class="w-6 h-6 rounded-full bg-[#2563eb] hover:scale-110 transition-transform flex items-center justify-center text-white cursor-pointer" title="Electric Blue" type="button"></button>
                            <button data-theme="terracotta" onclick="selectModalTheme('terracotta')" class="w-6 h-6 rounded-full bg-[#0d9488] hover:scale-110 transition-transform flex items-center justify-center text-white cursor-pointer" title="Teal Cyan" type="button"></button>
                            <button data-theme="slate" onclick="selectModalTheme('slate')" class="w-6 h-6 rounded-full bg-[#7c3aed] hover:scale-110 transition-transform flex items-center justify-center text-white cursor-pointer" title="Purple Violet" type="button"></button>
                            <button data-theme="rose" onclick="selectModalTheme('rose')" class="w-6 h-6 rounded-full bg-[#e11d48] hover:scale-110 transition-transform flex items-center justify-center text-white cursor-pointer" title="Rose Red" type="button"></button>
                            <button data-theme="amber" onclick="selectModalTheme('amber')" class="w-6 h-6 rounded-full bg-[#515f74] hover:scale-110 transition-transform flex items-center justify-center text-white cursor-pointer" title="Slate Indigo" type="button"></button>
                            <button data-theme="dark" onclick="selectModalTheme('dark')" class="w-6 h-6 rounded-full bg-[#131b2e] hover:scale-110 transition-transform flex items-center justify-center text-white cursor-pointer" title="Obsidian Dark" type="button"></button>
                        </div>
                    </div>
                </div>

                <div class="space-y-2 pt-1">
                    <div class="flex items-center justify-between">
                        <span class="font-label-sm text-label-sm font-semibold text-on-surface-variant">Live Mini Preview Kartu di Portofolio Publik:</span>
                        <span class="font-label-sm text-label-sm text-primary font-semibold flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-primary animate-pulse"></span>1:1 Real-Time Preview</span>
                    </div>
                    <div class="p-3.5 rounded-xl bg-surface-container-low border border-surface-container-high/60 shadow-xs space-y-2">
                        <div class="flex items-center justify-between">
                            <div id="modal-preview-icon-box" class="w-8 h-8 rounded-lg bg-primary-fixed flex items-center justify-center text-primary shadow-xs">
                                <span id="modal-preview-icon" class="material-symbols-outlined text-[18px]">auto_awesome</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span id="modal-preview-step" class="px-2 py-0.5 rounded font-label-sm text-label-sm uppercase font-bold tracking-wider bg-surface-container-lowest text-on-surface font-mono">LANGKAH 09</span>
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-surface-container-lowest text-primary font-label-sm text-label-sm font-bold">Baru</span>
                            </div>
                        </div>
                        <div>
                            <h4 id="modal-preview-title" class="font-title-md text-title-md font-bold text-on-surface">Real-Time Shader &amp; VFX Simulation</h4>
                            <p id="modal-preview-desc" class="font-label-sm text-label-sm text-on-surface-variant line-clamp-2 mt-0.5"></p>
                        </div>
                        <div id="modal-preview-tags" class="flex items-center gap-1.5 pt-0.5 flex-wrap"></div>
                    </div>
                </div>

                <div class="pt-1 pb-1">
                    <div class="flex items-center justify-between p-3 rounded-xl bg-surface-container-low">
                        <div>
                            <span class="font-label-lg text-label-lg font-semibold text-on-surface block leading-tight">Tampilkan Langsung di Portofolio Publik</span>
                            <span id="modal-toggle-desc" class="font-label-sm text-label-sm text-on-surface-variant">Status ON: Tahap ini akan langsung terlihat oleh klien.</span>
                        </div>
                        <button id="modal-toggle-btn" onclick="toggleModalActive()" type="button" role="switch" aria-checked="true" class="inline-flex items-center gap-2 cursor-pointer focus:outline-none shrink-0">
                            <span id="modal-toggle-track" class="relative inline-flex h-6 w-11 shrink-0 items-center rounded-full bg-primary transition-colors duration-200">
                                <span id="modal-toggle-thumb" class="inline-block h-4 w-4 transform rounded-full bg-white shadow-sm transition-transform duration-200 translate-x-6"></span>
                            </span>
                            <span id="modal-toggle-label" class="font-label-sm text-label-sm font-bold text-primary w-7 text-left">ON</span>
                        </button>
                    </div>
                </div>
            </form>

            <div class="flex items-center justify-between p-5 border-t border-surface-container-high/60 bg-surface-container-lowest">
                <button class="px-4 py-2.5 rounded-xl bg-surface-container-low hover:bg-surface-container text-on-surface font-label-lg text-label-lg font-semibold transition-colors cursor-pointer" onclick="closeAddModal()" type="button">Batal</button>
                <div class="flex items-center gap-2.5">
                    <button class="px-4 py-2.5 rounded-xl border border-outline-variant/50 text-on-surface hover:bg-surface-container font-label-lg text-label-lg font-semibold transition-colors cursor-pointer" onclick="submitNewStep(false)" type="button">Simpan sebagai Draf</button>
                    <button class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#ea580c] hover:bg-[#c2410c] text-white font-label-lg text-label-lg font-semibold shadow-sm transition-all cursor-pointer" onclick="submitNewStep(true)" type="button">
                        <span class="material-symbols-outlined text-[18px]">add</span>
                        <span>Tambahkan Tahap ke Pipeline</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL KONFIRMASI HAPUS --}}
    <div id="modal-confirm-delete" aria-modal="true" role="dialog" class="hidden fixed inset-0 z-50 flex items-center justify-center px-4 bg-slate-900/50 backdrop-blur-sm">
        <div class="w-full max-w-sm bg-surface-container-lowest rounded-2xl shadow-xl p-6 text-center space-y-4">
            <div class="w-12 h-12 mx-auto rounded-full bg-error-container text-error flex items-center justify-center">
                <span class="material-symbols-outlined text-[26px]">delete_forever</span>
            </div>
            <div class="space-y-1">
                <h3 class="font-title-lg text-title-lg font-bold text-on-surface">Hapus Tahap Pipeline?</h3>
                <p id="delete-target-label" class="font-body-md text-body-md text-on-surface-variant"></p>
            </div>
            <div class="flex items-center gap-2.5 pt-2">
                <button onclick="closeDeleteModal()" type="button" class="flex-1 py-2.5 px-4 rounded-xl bg-surface-container-low hover:bg-surface-container text-on-surface font-label-lg text-label-lg font-semibold cursor-pointer">Batal</button>
                <button onclick="confirmDeleteStep()" type="button" class="flex-1 py-2.5 px-4 rounded-xl bg-error hover:opacity-90 text-on-error font-label-lg text-label-lg font-semibold cursor-pointer">Ya, Hapus</button>
            </div>
        </div>
    </div>

    {{-- POP-UP SIMPEL TERSIMPAN --}}
    <div id="modal-pipeline-saved" aria-modal="true" role="dialog" class="hidden fixed inset-0 z-50 flex items-center justify-center px-4 bg-slate-900/50 backdrop-blur-sm">
        <div class="w-full max-w-sm bg-surface-container-lowest rounded-2xl shadow-xl p-space-lg text-center space-y-space-md">
            <div class="w-14 h-14 mx-auto rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center">
                <span class="material-symbols-outlined text-[32px]" style="font-variation-settings: 'FILL' 1;">check_circle</span>
            </div>
            <div class="space-y-1">
                <h2 id="saved-popup-title" class="font-title-lg text-title-lg font-bold text-on-surface">Pipeline Berhasil Tersimpan</h2>
                <p id="saved-popup-subtitle" class="font-body-md text-body-md text-secondary truncate">Langkah 01 - Modeling &amp; Sculpting</p>
            </div>
            <div class="flex flex-col gap-space-xs pt-2">
                <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="w-full py-2.5 px-4 rounded-xl bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg font-semibold transition-colors">
                    Lihat di Portofolio
                </a>
                <button type="button" onclick="closeSavedPopup()" class="w-full py-2 px-4 rounded-xl bg-surface-container-low hover:bg-surface-container text-on-surface font-label-lg text-label-lg font-medium transition-colors cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    @php
        $dbSteps = \App\Models\PipelineStep::orderBy('sort_order')
            ->orderBy('step_number')
            ->get()
            ->map(fn ($s) => [
                'id'     => $s->id,
                'num'    => $s->step_number,
                'title'  => $s->title,
                'desc'   => $s->description,
                'tools'  => $s->tools ?? ['Blender', 'Substance 3D Painter'],
                'tags'   => $s->tags ?? ['Modeling', 'Render'],
                'icon'   => $s->icon,
                'theme'  => $s->accent_color,
                'active' => (bool) $s->is_active,
            ])
            ->values();
    @endphp

    <script>
        (function () {
            const CSRF_TOKEN = '{{ csrf_token() }}';
            const ROUTES = {
                store:   '{{ route("admin.steps.store") }}',
                update:  '{{ url("/admin/pipeline-steps") }}',
                destroy: '{{ url("/admin/pipeline-steps") }}',
                toggle:  '{{ url("/admin/pipeline-steps") }}',
                reorder: '{{ route("admin.steps.reorder") }}',
            };

            const THEME_STYLES = {
                orange: { box: 'bg-primary-fixed text-primary', dot: 'bg-primary' },
                blue: { box: 'bg-tertiary-fixed text-tertiary', dot: 'bg-tertiary' },
                terracotta: { box: 'bg-tertiary-container/20 text-tertiary', dot: 'bg-tertiary' },
                slate: { box: 'bg-secondary-fixed text-secondary', dot: 'bg-secondary' },
                amber: { box: 'bg-surface-container-high text-on-surface', dot: 'bg-outline' },
                rose: { box: 'bg-error-container/60 text-error', dot: 'bg-error' },
                dark: { box: 'bg-surface-container text-on-surface', dot: 'bg-inverse-surface' }
            };

            let steps = @json($dbSteps);
            let editingStepId = steps.length > 0 ? steps[0].id : null;
            let sideEditState = null;
            let currentFilter = 'all';
            let searchQuery = '';
            let pendingDeleteId = null;
            let modalTools = ['Blender', 'Substance 3D Painter'];
            let modalTags = ['Modeling', 'Render'];
            let modalIcon = 'auto_awesome';
            let modalTheme = 'orange';
            let modalActive = true;

            async function apiRequest(url, method = 'POST', payload = null) {
                const res = await fetch(url, {
                    method,
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: payload ? JSON.stringify(payload) : null,
                });
                if (!res.ok) {
                    const err = await res.json().catch(() => ({}));
                    alert(err.message || 'Gagal menyimpan perubahan ke database.');
                    throw new Error('Request failed');
                }
                return res;
            }

            function escapeHtml(str) {
                return String(str ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;');
            }

            function updateStatsAndFilters() {
                const total = steps.length;
                const activeCount = steps.filter(s => s.active).length;
                const offCount = total - activeCount;
                const pct = total > 0 ? Math.round((activeCount / total) * 100) : 0;

                document.getElementById('kpi-active-count').textContent = `${activeCount} Langkah`;
                document.getElementById('kpi-active-percent').innerHTML = `
                    <span class="material-symbols-outlined text-[16px] ${activeCount > 0 ? 'text-tertiary' : 'text-on-surface-variant'}">check_circle</span>
                    <span>${pct}% tampil di landing page</span>
                `;
                document.getElementById('toolbar-step-title').textContent = `Daftar Tahapan Standar (${total} Langkah)`;

                const btnAll = document.getElementById('filter-all');
                const btnActive = document.getElementById('filter-active');
                const btnOff = document.getElementById('filter-off');

                btnAll.textContent = `Semua (${total})`;
                btnActive.textContent = `Aktif (${activeCount})`;
                btnOff.textContent = `Nonaktif (${offCount})`;

                const activeCls = 'px-3 py-1 rounded-md bg-surface-container-lowest text-on-surface font-semibold shadow-sm cursor-pointer transition-colors';
                const idleCls = 'px-3 py-1 rounded-md text-on-surface-variant hover:text-on-surface transition-colors cursor-pointer';

                btnAll.className = currentFilter === 'all' ? activeCls : idleCls;
                btnActive.className = currentFilter === 'active' ? activeCls : idleCls;
                btnOff.className = currentFilter === 'off' ? activeCls : idleCls;
            }

            window.setFilter = function (filter) {
                currentFilter = filter;
                renderPipelineList();
            };

            function renderPipelineList() {
                const container = document.getElementById('pipeline-list');
                updateStatsAndFilters();

                const q = searchQuery.toLowerCase();
                const filtered = steps.filter(step => {
                    const matchFilter = currentFilter === 'all' ||
                        (currentFilter === 'active' && step.active) ||
                        (currentFilter === 'off' && !step.active);
                    const matchQuery = !q ||
                        step.title.toLowerCase().includes(q) ||
                        step.desc.toLowerCase().includes(q) ||
                        step.num.includes(q) ||
                        (step.tags || []).some(t => t.toLowerCase().includes(q));
                    return matchFilter && matchQuery;
                });

                if (filtered.length === 0) {
                    container.innerHTML = `
                        <div class="bg-surface-container-lowest rounded-xl p-8 text-center shadow-sm space-y-2">
                            <span class="material-symbols-outlined text-[36px] text-on-surface-variant">inbox</span>
                            <div class="font-title-md text-title-md font-bold text-on-surface">Tidak ada tahap pipeline ditemukan</div>
                        </div>
                    `;
                    return;
                }

                container.innerHTML = filtered.map(step => {
                    const isEditing = step.id === editingStepId;
                    const theme = THEME_STYLES[step.theme] || THEME_STYLES.orange;
                    const tagsHtml = (step.tags || []).map(t => `
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-surface-container text-on-surface font-label-sm text-label-sm">
                            ${escapeHtml(t)}
                        </span>
                    `).join('');

                    return `
                        <div class="bg-surface-container-lowest rounded-xl p-4 shadow-sm transition-all hover:shadow-md flex flex-col md:flex-row md:items-center gap-4 relative group min-w-0 max-w-full ${isEditing ? 'ring-2 ring-primary/40' : ''} ${!step.active ? 'opacity-70' : ''}">
                            <div class="flex flex-wrap items-center gap-3 shrink-0">
                                <span class="material-symbols-outlined text-outline-variant hover:text-on-surface cursor-grab active:cursor-grabbing text-[22px]">drag_indicator</span>
                                <div class="w-12 h-12 rounded-xl ${theme.box} flex items-center justify-center shadow-xs">
                                    <span class="material-symbols-outlined text-[26px]">${escapeHtml(step.icon)}</span>
                                </div>
                            </div>
                            <div class="flex-1 min-w-0 space-y-1.5">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="px-2 py-0.5 rounded font-label-sm text-label-sm uppercase font-bold tracking-wider bg-surface-container text-on-surface-variant font-mono">
                                        LANGKAH ${escapeHtml(step.num)}
                                    </span>
                                    ${isEditing ? `<span class="w-1.5 h-1.5 rounded-full bg-primary"></span><span class="font-label-sm text-label-sm font-semibold text-primary">Sedang Diedit</span>` : ''}
                                    ${!step.active ? `<span class="px-2 py-0.5 rounded-full bg-surface-container-high text-on-surface-variant font-label-sm text-[11px] font-semibold">Disembunyikan</span>` : ''}
                                </div>
                                <h3 class="font-title-lg text-title-lg font-bold text-on-surface truncate">${escapeHtml(step.title)}</h3>
                                <p class="font-body-md text-body-md text-on-surface-variant line-clamp-2">${escapeHtml(step.desc)}</p>
                                <div class="flex items-center gap-2 pt-1 flex-wrap">${tagsHtml}</div>
                            </div>
                            <div class="flex items-center justify-between md:justify-end gap-3 flex-wrap shrink-0 pt-2 md:pt-0">
                                <div class="flex items-center gap-1">
                                    <button type="button" onclick="moveStepOrder(${step.id}, -1)" class="p-1 rounded hover:bg-surface-container text-on-surface-variant cursor-pointer" title="Naikkan urutan">
                                        <span class="material-symbols-outlined text-[16px]">arrow_upward</span>
                                    </button>
                                    <button type="button" onclick="moveStepOrder(${step.id}, 1)" class="p-1 rounded hover:bg-surface-container text-on-surface-variant cursor-pointer" title="Turunkan urutan">
                                        <span class="material-symbols-outlined text-[16px]">arrow_downward</span>
                                    </button>
                                </div>
                                <button type="button" role="switch" aria-checked="${step.active}" onclick="toggleStepActive(${step.id})" class="inline-flex items-center gap-2 cursor-pointer focus:outline-none select-none">
                                    <span class="relative inline-flex h-5 w-9 shrink-0 items-center rounded-full transition-colors duration-200 ${step.active ? 'bg-primary' : 'bg-surface-container-high'}">
                                        <span class="inline-block h-4 w-4 transform rounded-full bg-white shadow-xs transition-transform duration-200 ${step.active ? 'translate-x-[18px]' : 'translate-x-[2px]'}"></span>
                                    </span>
                                    <span class="font-label-sm text-label-sm font-bold w-7 text-left ${step.active ? 'text-primary' : 'text-on-surface-variant'}">${step.active ? 'ON' : 'OFF'}</span>
                                </button>
                                <div class="flex items-center gap-1">
                                    <button type="button" onclick="loadStepIntoEditor(${step.id})" class="p-2 rounded-lg ${isEditing ? 'bg-primary-fixed text-primary' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface'} transition-colors cursor-pointer" title="Edit Tahap">
                                        <span class="material-symbols-outlined text-[18px]">edit</span>
                                    </button>
                                    <button type="button" onclick="askDeleteStep(${step.id})" class="p-2 rounded-lg text-on-surface-variant hover:bg-error-container hover:text-on-error-container transition-colors cursor-pointer" title="Hapus Tahap">
                                        <span class="material-symbols-outlined text-[18px]">delete</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    `;
                }).join('');
            }

            window.toggleStepActive = async function (id) {
                const target = steps.find(s => s.id === id);
                if (!target) return;
                await apiRequest(`${ROUTES.toggle}/${id}/toggle`, 'PATCH');
                target.active = !target.active;
                if (sideEditState && sideEditState.id === id) {
                    sideEditState.active = target.active;
                    syncSideToggleUI();
                }
                renderPipelineList();
            };

            window.moveStepOrder = function (id, delta) {
                const idx = steps.findIndex(s => s.id === id);
                const targetIdx = idx + delta;
                if (idx < 0 || targetIdx < 0 || targetIdx >= steps.length) return;
                const [item] = steps.splice(idx, 1);
                steps.splice(targetIdx, 0, item);
                renderPipelineList();
            };

            window.saveOrderToServer = async function () {
                await apiRequest(ROUTES.reorder, 'POST', {
                    order: steps.map(s => s.id),
                });
                window.showSavedPopup('Urutan Pipeline & Status Visibilitas', 'Publikasi');
            };

            window.loadStepIntoEditor = function (id) {
                const target = steps.find(s => s.id === id) || steps[0];
                if (!target) {
                    renderPipelineList();
                    return;
                }
                editingStepId = target.id;
                sideEditState = JSON.parse(JSON.stringify(target));

                document.getElementById('edit-panel-badge').textContent = `Mode: Edit ${sideEditState.num}`;
                document.getElementById('edit-step-num').value = sideEditState.num;
                document.getElementById('edit-step-title').value = sideEditState.title;
                document.getElementById('edit-step-desc').value = sideEditState.desc;

                renderSideTags();
                updateSideIconSelection();
                updateSideSwatchSelection();
                syncSideToggleUI();
                updateSidePreview();
                renderPipelineList();
            };

            function renderSideTags() {
                if (!sideEditState) return;
                const tagsHtml = sideEditState.tags.map((tag, idx) => `
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-surface-container text-on-surface font-label-sm text-label-sm font-medium">
                        <span>${escapeHtml(tag)}</span>
                        <button onclick="removeSideTag(${idx})" class="text-on-surface-variant hover:text-error transition-colors cursor-pointer" type="button">
                            <span class="material-symbols-outlined text-[14px]">close</span>
                        </button>
                    </span>
                `).join('');
                const addBtn = sideEditState.tags.length < 2 ? `
                    <button onclick="toggleSideTagInput(true)" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-surface-container-low text-primary hover:bg-surface-container transition-colors font-label-sm text-label-sm font-semibold cursor-pointer" type="button">
                        <span class="material-symbols-outlined text-[14px]">add</span><span>Tambah</span>
                    </button>
                ` : '';
                document.getElementById('edit-tags-container').innerHTML = tagsHtml + addBtn;
            }

            window.removeSideTag = function (idx) {
                if (!sideEditState) return;
                sideEditState.tags.splice(idx, 1);
                renderSideTags();
                updateSidePreview();
            };

            window.toggleSideTagInput = function (show) {
                const row = document.getElementById('edit-tag-input-row');
                const input = document.getElementById('edit-new-tag-input');
                if (show) {
                    row.classList.remove('hidden');
                    input.value = '';
                    input.focus();
                } else {
                    row.classList.add('hidden');
                }
            };

            window.confirmAddSideTag = function () {
                const input = document.getElementById('edit-new-tag-input');
                const val = input.value.trim();
                if (val && sideEditState && sideEditState.tags.length < 2) {
                    sideEditState.tags.push(val);
                    renderSideTags();
                    updateSidePreview();
                }
                window.toggleSideTagInput(false);
            };

            window.selectSideIcon = function (iconName) {
                if (!sideEditState) return;
                sideEditState.icon = iconName;
                updateSideIconSelection();
                updateSidePreview();
            };

            function updateSideIconSelection() {
                document.querySelectorAll('#edit-icon-grid button').forEach(btn => {
                    const sel = btn.getAttribute('data-icon') === sideEditState.icon;
                    btn.className = sel
                        ? 'p-2 rounded-lg bg-primary-fixed text-primary flex items-center justify-center shadow-xs ring-2 ring-primary cursor-pointer'
                        : 'p-2 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface flex items-center justify-center transition-all cursor-pointer';
                });
            }

            window.selectSideTheme = function (themeName) {
                if (!sideEditState) return;
                sideEditState.theme = themeName;
                updateSideSwatchSelection();
                updateSidePreview();
            };

            function updateSideSwatchSelection() {
                document.querySelectorAll('#edit-swatch-grid button').forEach(btn => {
                    const sel = btn.getAttribute('data-theme') === sideEditState.theme;
                    btn.innerHTML = sel ? '<span class="material-symbols-outlined text-[14px]">check</span>' : '';
                    if (sel) {
                        btn.classList.add('w-7', 'h-7', 'ring-2', 'ring-primary', 'ring-offset-2', 'ring-offset-surface-container-lowest');
                        btn.classList.remove('w-6', 'h-6');
                    } else {
                        btn.classList.remove('w-7', 'h-7', 'ring-2', 'ring-primary', 'ring-offset-2', 'ring-offset-surface-container-lowest');
                        btn.classList.add('w-6', 'h-6');
                    }
                });
            }

            window.toggleSideActive = function () {
                if (!sideEditState) return;
                sideEditState.active = !sideEditState.active;
                syncSideToggleUI();
            };

            function syncSideToggleUI() {
                if (!sideEditState) return;
                const btn = document.getElementById('side-toggle-btn');
                const track = document.getElementById('side-toggle-track');
                const thumb = document.getElementById('side-toggle-thumb');
                const label = document.getElementById('side-toggle-label');
                const subtext = document.getElementById('side-status-subtext');
                btn.setAttribute('aria-checked', String(sideEditState.active));
                if (sideEditState.active) {
                    track.className = 'relative inline-flex h-6 w-11 shrink-0 items-center rounded-full bg-primary transition-colors duration-200';
                    thumb.className = 'inline-block h-4 w-4 transform rounded-full bg-white shadow-sm transition-transform duration-200 translate-x-6';
                    label.textContent = 'ON';
                    label.className = 'font-label-sm text-label-sm font-bold text-primary w-7 text-left';
                    subtext.textContent = 'Aktif di landing page publik';
                } else {
                    track.className = 'relative inline-flex h-6 w-11 shrink-0 items-center rounded-full bg-surface-container-high transition-colors duration-200';
                    thumb.className = 'inline-block h-4 w-4 transform rounded-full bg-white shadow-sm transition-transform duration-200 translate-x-1';
                    label.textContent = 'OFF';
                    label.className = 'font-label-sm text-label-sm font-bold text-on-surface-variant w-7 text-left';
                    subtext.textContent = 'Nonaktif (disembunyikan sementara)';
                }
            }

            window.updateSidePreview = function () {
                if (!sideEditState) return;
                const num = document.getElementById('edit-step-num').value.trim() || '01';
                const title = document.getElementById('edit-step-title').value.trim() || 'Judul Tahapan';
                const desc = document.getElementById('edit-step-desc').value;

                sideEditState.num = num;
                sideEditState.title = title;
                sideEditState.desc = desc;

                document.getElementById('edit-desc-counter').textContent = `${desc.length}/160`;
                document.getElementById('edit-panel-badge').textContent = `Mode: Edit ${num}`;
                document.getElementById('preview-step-badge').textContent = `LANGKAH ${num}`;
                document.getElementById('preview-title').textContent = title;
                document.getElementById('preview-desc').textContent = desc || 'Deskripsi alur kerja SOP...';

                const theme = THEME_STYLES[sideEditState.theme] || THEME_STYLES.orange;
                document.getElementById('preview-icon-box').className = `w-8 h-8 rounded-lg ${theme.box} flex items-center justify-center`;
                document.getElementById('preview-icon').textContent = sideEditState.icon;
                document.getElementById('preview-tags').innerHTML = sideEditState.tags.map(t => `
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-surface-container-lowest text-on-surface font-label-sm text-label-sm">
                        <span class="w-1.5 h-1.5 rounded-full ${theme.dot}"></span> ${escapeHtml(t)}
                    </span>
                `).join('');
            };

            window.resetSideEdit = function () {
                window.loadStepIntoEditor(editingStepId);
            };

            window.saveSideEdit = async function (e) {
                e.preventDefault();
                if (!sideEditState) return;

                const paddedNum = sideEditState.num.padStart(2, '0');
                await apiRequest(`${ROUTES.update}/${sideEditState.id}`, 'PUT', {
                    step_number: paddedNum,
                    title: sideEditState.title,
                    description: sideEditState.desc,
                    tools: sideEditState.tools && sideEditState.tools.length > 0 ? sideEditState.tools : ['Blender'],
                    tags: sideEditState.tags && sideEditState.tags.length > 0 ? sideEditState.tags : ['3D Workflow'],
                    icon: sideEditState.icon,
                    accent_color: sideEditState.theme,
                    is_active: sideEditState.active,
                });

                sideEditState.num = paddedNum;
                const idx = steps.findIndex(s => s.id === sideEditState.id);
                if (idx !== -1) steps[idx] = JSON.parse(JSON.stringify(sideEditState));
                renderPipelineList();
                window.showSavedPopup(`Langkah ${sideEditState.num} - ${sideEditState.title}`, 'Publikasi');
            };

            window.askDeleteStep = function (id) {
                const target = steps.find(s => s.id === id);
                if (!target) return;
                pendingDeleteId = id;
                document.getElementById('delete-target-label').textContent = `Langkah ${target.num} - ${target.title} akan dihapus permanen dari daftar.`;
                document.getElementById('modal-confirm-delete').classList.remove('hidden');
            };

            window.closeDeleteModal = function () {
                pendingDeleteId = null;
                document.getElementById('modal-confirm-delete').classList.add('hidden');
            };

            window.confirmDeleteStep = async function () {
                if (pendingDeleteId === null) return;
                const removedId = pendingDeleteId;
                await apiRequest(`${ROUTES.destroy}/${removedId}`, 'DELETE');
                steps = steps.filter(s => s.id !== removedId);
                window.closeDeleteModal();
                if (editingStepId === removedId && steps.length > 0) {
                    window.loadStepIntoEditor(steps[0].id);
                } else {
                    renderPipelineList();
                }
            };

            window.openAddModal = function () {
                document.getElementById('modal-num').value = steps.length >= 8 ? String(steps.length + 1).padStart(2, '0') : '09';
                document.getElementById('modal-title').value = 'Real-Time Shader & VFX Simulation';
                document.getElementById('modal-desc').value = '';
                modalTools = ['Blender', 'Substance 3D Painter'];
                modalTags = ['Modeling', 'Render'];
                modalIcon = 'auto_awesome';
                modalTheme = 'orange';
                modalActive = true;

                renderModalTools();
                renderModalTags();
                updateModalIconSelection();
                updateModalSwatchSelection();
                syncModalToggleUI();
                window.updateModalPreview();
                document.getElementById('modal-tambah-tahap').classList.remove('hidden');
            };

            window.closeAddModal = function () {
                document.getElementById('modal-tambah-tahap').classList.add('hidden');
            };

            function renderModalTools() {
                document.getElementById('modal-tools-list').innerHTML = modalTools.map((tool, i) => `
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-surface-container text-on-surface font-label-sm text-label-sm font-medium">
                        <span>${escapeHtml(tool)}</span>
                        <button onclick="removeModalTool(${i})" class="text-on-surface-variant hover:text-error transition-colors cursor-pointer" type="button">
                            <span class="material-symbols-outlined text-[13px]">close</span>
                        </button>
                    </span>
                `).join('');
            }

            window.removeModalTool = function (i) {
                modalTools.splice(i, 1);
                renderModalTools();
            };

            window.toggleModalInput = function (type) {
                const box = document.getElementById(type === 'tool' ? 'modal-tool-input-box' : 'modal-tag-input-box');
                const inp = document.getElementById(type === 'tool' ? 'modal-new-tool' : 'modal-new-tag');
                box.classList.toggle('hidden');
                if (!box.classList.contains('hidden')) {
                    inp.value = '';
                    inp.focus();
                }
            };

            window.addModalTool = function (preset) {
                const inp = document.getElementById('modal-new-tool');
                const val = (preset || inp.value).trim();
                if (val && !modalTools.includes(val)) {
                    modalTools.push(val);
                    renderModalTools();
                }
                if (!preset) {
                    inp.value = '';
                    document.getElementById('modal-tool-input-box').classList.add('hidden');
                }
            };

            function renderModalTags() {
                document.getElementById('modal-tags-list').innerHTML = modalTags.map((tag, i) => `
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-secondary-container/40 text-on-secondary-container font-label-sm text-label-sm font-medium">
                        <span>${escapeHtml(tag)}</span>
                        <button onclick="removeModalTag(${i})" class="text-on-secondary-container hover:text-error transition-colors cursor-pointer" type="button">
                            <span class="material-symbols-outlined text-[13px]">close</span>
                        </button>
                    </span>
                `).join('');
                window.updateModalPreview();
            }

            window.removeModalTag = function (i) {
                modalTags.splice(i, 1);
                renderModalTags();
            };

            window.addModalTag = function (preset) {
                const inp = document.getElementById('modal-new-tag');
                const val = (preset || inp.value).trim();
                if (val && !modalTags.includes(val)) {
                    modalTags.push(val);
                    renderModalTags();
                }
                if (!preset) {
                    inp.value = '';
                    document.getElementById('modal-tag-input-box').classList.add('hidden');
                }
            };

            window.selectModalIcon = function (iconName) {
                modalIcon = iconName;
                updateModalIconSelection();
                window.updateModalPreview();
            };

            function updateModalIconSelection() {
                document.querySelectorAll('#modal-icon-grid button').forEach(btn => {
                    const sel = btn.getAttribute('data-icon') === modalIcon;
                    btn.className = sel
                        ? 'p-2 rounded-lg bg-primary-fixed text-primary flex items-center justify-center shadow-xs ring-2 ring-primary cursor-pointer'
                        : 'p-2 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface flex items-center justify-center transition-all border border-outline-variant/20 cursor-pointer';
                });
            }

            window.selectModalTheme = function (themeName) {
                modalTheme = themeName;
                updateModalSwatchSelection();
                window.updateModalPreview();
            };

            function updateModalSwatchSelection() {
                document.querySelectorAll('#modal-swatch-grid button').forEach(btn => {
                    const sel = btn.getAttribute('data-theme') === modalTheme;
                    btn.innerHTML = sel ? '<span class="material-symbols-outlined text-[14px]">check</span>' : '';
                    if (sel) {
                        btn.classList.add('w-7', 'h-7', 'ring-2', 'ring-primary', 'ring-offset-2', 'ring-offset-surface-container-lowest');
                        btn.classList.remove('w-6', 'h-6');
                    } else {
                        btn.classList.remove('w-7', 'h-7', 'ring-2', 'ring-primary', 'ring-offset-2', 'ring-offset-surface-container-lowest');
                        btn.classList.add('w-6', 'h-6');
                    }
                });
            }

            window.toggleModalActive = function () {
                modalActive = !modalActive;
                syncModalToggleUI();
            };

            function syncModalToggleUI() {
                const btn = document.getElementById('modal-toggle-btn');
                const track = document.getElementById('modal-toggle-track');
                const thumb = document.getElementById('modal-toggle-thumb');
                const label = document.getElementById('modal-toggle-label');
                const desc = document.getElementById('modal-toggle-desc');
                btn.setAttribute('aria-checked', String(modalActive));
                if (modalActive) {
                    track.className = 'relative inline-flex h-6 w-11 shrink-0 items-center rounded-full bg-primary transition-colors duration-200';
                    thumb.className = 'inline-block h-4 w-4 transform rounded-full bg-white shadow-sm transition-transform duration-200 translate-x-6';
                    label.textContent = 'ON';
                    label.className = 'font-label-sm text-label-sm font-bold text-primary w-7 text-left';
                    desc.textContent = 'Status ON: Tahap ini akan langsung terlihat oleh klien.';
                } else {
                    track.className = 'relative inline-flex h-6 w-11 shrink-0 items-center rounded-full bg-surface-container-high transition-colors duration-200';
                    thumb.className = 'inline-block h-4 w-4 transform rounded-full bg-white shadow-sm transition-transform duration-200 translate-x-1';
                    label.textContent = 'OFF';
                    label.className = 'font-label-sm text-label-sm font-bold text-on-surface-variant w-7 text-left';
                    desc.textContent = 'Status OFF: Tahap disimpan sebagai nonaktif/tersembunyi.';
                }
            }

            window.updateModalPreview = function () {
                const num = document.getElementById('modal-num').value.trim() || '09';
                const title = document.getElementById('modal-title').value.trim() || 'Judul Tahap Pipeline Baru';
                const desc = document.getElementById('modal-desc').value;

                document.getElementById('modal-desc-counter').textContent = `${desc.length}/160`;
                document.getElementById('modal-preview-step').textContent = `LANGKAH ${num}`;
                document.getElementById('modal-preview-title').textContent = title;
                document.getElementById('modal-preview-desc').textContent = desc || 'Tulis deskripsi prosedur standar pada kolom di atas...';

                const theme = THEME_STYLES[modalTheme] || THEME_STYLES.orange;
                document.getElementById('modal-preview-icon-box').className = `w-8 h-8 rounded-lg ${theme.box} flex items-center justify-center shadow-xs`;
                document.getElementById('modal-preview-icon').textContent = modalIcon;
                document.getElementById('modal-preview-tags').innerHTML = modalTags.slice(0, 3).map((t, i) => `
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-surface-container-lowest text-on-surface font-label-sm text-label-sm font-medium">
                        ${i === 0 ? `<span class="w-1.5 h-1.5 rounded-full ${theme.dot}"></span>` : ''}
                        ${escapeHtml(t)}
                    </span>
                `).join('');
            };

            window.submitNewStep = async function (publishNow) {
                const num = (document.getElementById('modal-num').value.trim() || String(steps.length + 1).padStart(2, '0')).padStart(2, '0');
                const title = document.getElementById('modal-title').value.trim() || 'Tahap Pipeline Baru';
                const desc = document.getElementById('modal-desc').value.trim() || 'Standar operasional tahap produksi 3D studio.';
                const isActive = publishNow ? modalActive : false;

                await apiRequest(ROUTES.store, 'POST', {
                    step_number: num,
                    title,
                    description: desc,
                    tools: modalTools.length > 0 ? modalTools : ['Blender', 'Substance 3D Painter'],
                    tags: modalTags.length > 0 ? modalTags : ['Modeling', 'Render'],
                    icon: modalIcon,
                    accent_color: modalTheme,
                    is_active: isActive,
                });

                window.closeAddModal();
                window.location.reload();
            };

            window.showSavedPopup = function (subtitle, mode) {
                document.getElementById('saved-popup-title').textContent = mode === 'Draf' ? 'Draf Pipeline Tersimpan' : 'Pipeline Berhasil Tersimpan';
                document.getElementById('saved-popup-subtitle').textContent = subtitle;
                document.getElementById('modal-pipeline-saved').classList.remove('hidden');
            };

            window.closeSavedPopup = function () {
                document.getElementById('modal-pipeline-saved').classList.add('hidden');
            };

            // Terhubung otomatis ke input search di partials.admin.navbar
            const navbarSearch = document.querySelector('header input[type="search"], header input[type="text"], #global-search-input');
            if (navbarSearch) {
                navbarSearch.addEventListener('input', function (e) {
                    searchQuery = e.target.value;
                    renderPipelineList();
                });
            }

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    window.closeAddModal();
                    window.closeDeleteModal();
                    window.closeSavedPopup();
                }
            });

            if (steps.length > 0) {
                window.loadStepIntoEditor(steps[0].id);
            } else {
                renderPipelineList();
            }
        })();
    </script>
</div>