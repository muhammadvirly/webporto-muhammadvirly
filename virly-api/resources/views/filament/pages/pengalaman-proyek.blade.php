<div class="bg-background font-body-md text-body-md text-on-surface antialiased min-h-screen overflow-x-clip">
    {{-- SIDEBAR --}}
    @include('partials.admin.sidebar')

    {{-- MAIN CONTENT AREA --}}
    <div class="pl-0 lg:pl-72 flex flex-col min-h-screen min-w-0 max-w-full">
        {{-- NAVBAR --}}
        @include('partials.admin.navbar', [
            'searchPlaceholder' => 'Cari proyek multidisiplin, role, atau tech stack...',
        ])

        <main class="w-full pt-24 px-space-lg py-space-lg bg-background flex-1">
            <div class="flex flex-col w-full gap-space-lg">
                {{-- Top Navigation & Header Row --}}
                <div class="flex flex-col gap-3">
                    <nav class="flex items-center gap-2 font-label-sm text-label-sm text-secondary">
                        <a href="{{ url('/admin') }}" class="hover:text-on-surface cursor-pointer transition-colors">Dashboard Admin</a>
                        <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                        <span class="text-primary font-bold">Pengalaman Proyek</span>
                    </nav>

                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                        <div class="flex flex-col gap-1">
                            <div class="flex items-center gap-3 flex-wrap">
                                <h1 class="font-headline-md text-headline-md text-on-surface font-bold tracking-tight">Manajemen Project Experience</h1>
                                <span id="projects-active-pill" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-primary-fixed text-primary font-label-sm text-label-sm font-bold shadow-sm">
                                    <span class="w-1.5 h-1.5 rounded-full bg-primary animate-pulse"></span>
                                    <span id="projects-published-pill-text">0 Proyek Publik</span>
                                </span>
                            </div>
                            <p class="font-body-md text-body-md text-on-surface-variant max-w-3xl">
                                Atur daftar proyek multidisiplin, penugasan teknis, stack teknologi, sampul 16:9, status unggulan, dan publikasi.
                            </p>
                        </div>

                        <div class="flex items-center gap-3 self-start lg:self-auto shrink-0">
                            <a class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-surface-container-lowest text-on-surface hover:bg-surface-container font-label-lg text-label-lg shadow-sm border border-surface-container-high/60 transition-all" href="{{ route('home') }}#proyek">
                                <span class="material-symbols-outlined text-primary text-[18px]">open_in_new</span>
                                <span>Pratinjau Live Web</span>
                            </a>
                            <button
                                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-primary text-on-primary hover:bg-primary-container font-label-lg text-label-lg shadow-sm transition-all cursor-pointer"
                                onclick="openAddProjectModal()"
                                type="button"
                            >
                                <span class="material-symbols-outlined text-[18px]">add_circle</span>
                                <span>Tambah Proyek Baru</span>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Studio Metric / KPI Cards --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-space-md">
                    <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex items-start justify-between relative overflow-hidden group hover:shadow-md transition-all">
                        <div class="flex flex-col gap-1">
                            <span class="font-label-sm text-label-sm text-secondary uppercase tracking-wider font-semibold">Total Portofolio Teknis</span>
                            <div class="flex items-baseline gap-2 mt-1">
                                <span id="kpi-total-projects" class="font-headline-sm text-headline-sm text-on-surface font-bold">0 Proyek</span>
                            </div>
                            <span class="font-label-sm text-label-sm text-on-secondary-container mt-1 flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-[15px] text-primary">layers</span>
                                5 Kategori Multidisiplin
                            </span>
                        </div>
                        <div class="w-11 h-11 rounded-xl bg-primary-fixed flex items-center justify-center text-primary shadow-xs">
                            <span class="material-symbols-outlined text-[24px]">folder_open</span>
                        </div>
                    </div>

                    <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex items-start justify-between relative overflow-hidden group hover:shadow-md transition-all">
                        <div class="flex flex-col gap-1">
                            <span class="font-label-sm text-label-sm text-secondary uppercase tracking-wider font-semibold">Status Publikasi</span>
                            <div class="flex items-baseline gap-2 mt-1">
                                <span id="kpi-published-projects" class="font-headline-sm text-headline-sm text-on-surface font-bold">0 Tampil Live</span>
                            </div>
                            <span class="font-label-sm text-label-sm text-on-secondary-container mt-1 flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-[15px] text-tertiary">sync</span>
                                Sinkron ke landing page
                            </span>
                        </div>
                        <div class="w-11 h-11 rounded-xl bg-tertiary-fixed flex items-center justify-center text-tertiary shadow-xs">
                            <span class="material-symbols-outlined text-[24px]">visibility</span>
                        </div>
                    </div>

                    <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex items-start justify-between relative overflow-hidden group hover:shadow-md transition-all">
                        <div class="flex flex-col gap-1">
                            <span class="font-label-sm text-label-sm text-secondary uppercase tracking-wider font-semibold">Proyek Unggulan</span>
                            <div class="flex items-baseline gap-2 mt-1">
                                <span id="kpi-featured-projects" class="font-headline-sm text-headline-sm text-on-surface font-bold">0 Featured</span>
                            </div>
                            <span class="font-label-sm text-label-sm text-on-secondary-container mt-1 flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-[15px] text-secondary">star</span>
                                Ditampilkan prioritas di Beranda
                            </span>
                        </div>
                        <div class="w-11 h-11 rounded-xl bg-secondary-fixed flex items-center justify-center text-secondary shadow-xs">
                            <span class="material-symbols-outlined text-[24px]">deployed_code</span>
                        </div>
                    </div>
                </div>

                {{-- 2-Column Workspace Layout --}}
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
                    {{-- LEFT COLUMN: Project Grid & Filtering --}}
                    <div class="lg:col-span-8 flex flex-col gap-4">
                        <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col gap-3">
                            <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                                <div class="relative w-full md:w-72">
                                    <span class="material-symbols-outlined absolute left-3 top-2 text-secondary text-[18px]">search</span>
                                    <input id="project-search-input" oninput="setProjectSearch(this.value)" class="w-full pl-9 pr-3 py-1.5 bg-surface-container-low rounded-lg text-on-surface placeholder:text-secondary font-label-sm text-label-sm outline-none focus:bg-surface-container transition-all" placeholder="Cari judul proyek, role, atau tag..." type="text">
                                </div>
                                <button
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface font-label-sm text-label-sm transition-colors whitespace-nowrap self-end md:self-auto cursor-pointer"
                                    onclick="saveProjectsOrder()"
                                    type="button"
                                >
                                    <span class="material-symbols-outlined text-[16px]">swap_vert</span>
                                    <span>Simpan Urutan</span>
                                </button>
                            </div>
                            <div id="project-filter-pills" class="flex items-center gap-1.5 overflow-x-auto py-0.5"></div>
                        </div>

                        {{-- 2-Column Grid of Project Cards --}}
                        <div id="projects-card-grid" class="grid grid-cols-1 md:grid-cols-2 gap-space-md"></div>
                    </div>

                    {{-- RIGHT COLUMN: Sticky Quick Preview / Info --}}
                    <div class="lg:col-span-4 flex flex-col gap-space-md sticky top-24">
                        <div class="bg-surface-container-lowest rounded-xl p-5 shadow-sm space-y-4">
                            <div class="flex items-center justify-between pb-3 border-b border-surface-container-high">
                                <div>
                                    <h2 class="font-title-md text-title-md font-bold text-on-surface">Ringkasan Proyek Terpilih</h2>
                                    <p class="font-label-sm text-label-sm text-on-surface-variant">Klik kartu proyek untuk lihat detail</p>
                                </div>
                                <span class="px-2.5 py-1 rounded-full bg-primary-fixed text-primary font-label-sm text-label-sm font-bold">Live DB</span>
                            </div>
                            <div id="project-side-preview" class="text-sm text-on-surface-variant">
                                Belum ada proyek dipilih. Klik "Tambah Proyek Baru" untuk membuat proyek portofolio pertama Anda.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    {{-- MODAL TAMBAH / EDIT PROYEK BARU --}}
    <div class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6 overflow-y-auto bg-on-surface/40 backdrop-blur-sm transition-all" id="modal-tambah-proyek" aria-modal="true" role="dialog">
        <form id="project-modal-form" onsubmit="event.preventDefault(); submitNewProject(true);" class="relative w-full max-w-3xl bg-surface-container-lowest rounded-2xl shadow-2xl border border-surface-container-high overflow-hidden my-auto flex flex-col max-h-[92vh]">
            <div class="flex items-start justify-between px-6 py-5 border-b border-surface-container bg-surface-container-low/40">
                <div class="flex flex-col gap-1">
                    <h3 id="modal-project-heading" class="font-title-lg text-title-lg font-bold text-on-surface">Tambah Proyek Portofolio Baru</h3>
                    <p class="font-label-sm text-label-sm text-secondary">Tambahkan proyek multidisiplin, peran teknis, thumbnail 16:9, dan stack teknologi.</p>
                </div>
                <button class="w-9 h-9 rounded-lg hover:bg-surface-container text-secondary hover:text-on-surface flex items-center justify-center transition-colors cursor-pointer" onclick="toggleAddProjectModal(false)" title="Tutup Modal" type="button">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>

            <div class="p-6 overflow-y-auto flex flex-col gap-5">
                <div id="project-form-error" class="hidden p-3 rounded-lg bg-error-container text-on-error-container text-xs font-medium"></div>

                <!-- 1. Kategori Multidisiplin -->
                <div class="flex flex-col gap-2">
                    <label class="font-label-sm text-label-sm text-secondary font-bold">Kategori Multidisiplin *</label>
                    <div id="modal-category-grid" class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                        <label data-category-option="3D Visualization" onclick="selectProjectCategory('3D Visualization')" class="project-category-option flex items-center gap-2 p-2.5 rounded-xl bg-primary text-on-primary font-label-sm text-[12px] font-bold cursor-pointer shadow-sm transition-all select-none">
                            <input checked class="sr-only" name="modal_category" type="radio" value="3D Visualization">
                            <span class="material-symbols-outlined text-[18px] shrink-0">view_in_ar</span>
                            <span>3D Visualization</span>
                        </label>
                        <label data-category-option="3D Game Dev" onclick="selectProjectCategory('3D Game Dev')" class="project-category-option flex items-center gap-2 p-2.5 rounded-xl bg-surface-container-low text-secondary hover:text-on-surface font-label-sm text-[12px] cursor-pointer transition-colors select-none">
                            <input class="sr-only" name="modal_category" type="radio" value="3D Game Dev">
                            <span class="material-symbols-outlined text-[18px] shrink-0">sports_esports</span>
                            <span>3D Game Dev</span>
                        </label>
                        <label data-category-option="Computer Vision" onclick="selectProjectCategory('Computer Vision')" class="project-category-option flex items-center gap-2 p-2.5 rounded-xl bg-surface-container-low text-secondary hover:text-on-surface font-label-sm text-[12px] cursor-pointer transition-colors select-none">
                            <input class="sr-only" name="modal_category" type="radio" value="Computer Vision">
                            <span class="material-symbols-outlined text-[18px] shrink-0">psychology</span>
                            <span>Computer Vision</span>
                        </label>
                        <label data-category-option="Web Dev" onclick="selectProjectCategory('Web Dev')" class="project-category-option flex items-center gap-2 p-2.5 rounded-xl bg-surface-container-low text-secondary hover:text-on-surface font-label-sm text-[12px] cursor-pointer transition-colors select-none">
                            <input class="sr-only" name="modal_category" type="radio" value="Web Dev">
                            <span class="material-symbols-outlined text-[18px] shrink-0">web</span>
                            <span>Web Dev</span>
                        </label>
                        <label data-category-option="2D & 3D Animation" onclick="selectProjectCategory('2D & 3D Animation')" class="project-category-option flex items-center gap-2 p-2.5 rounded-xl bg-surface-container-low text-secondary hover:text-on-surface font-label-sm text-[12px] cursor-pointer col-span-2 sm:col-span-2 transition-colors select-none">
                            <input class="sr-only" name="modal_category" type="radio" value="2D & 3D Animation">
                            <span class="material-symbols-outlined text-[18px] shrink-0">theaters</span>
                            <span>2D &amp; 3D Animation</span>
                        </label>
                    </div>
                </div>

                <!-- 2 & 3. Judul Proyek & Peran Teknis -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-2 flex flex-col gap-1.5">
                        <label class="font-label-sm text-label-sm text-secondary font-bold" for="modal-new-project-title">Judul Proyek *</label>
                        <input id="modal-new-project-title" required class="w-full px-3.5 py-2.5 bg-surface-container-low rounded-lg text-on-surface font-body-md text-body-md outline-none focus:bg-surface-container focus:ring-1 focus:ring-primary transition-all" placeholder="cth: Interactive Architectural Walkthrough Unreal Engine 5" type="text">
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="font-label-sm text-label-sm text-secondary font-bold" for="modal-project-role">Peran / Role Teknis</label>
                        <select id="modal-project-role" class="w-full px-3.5 py-2.5 bg-surface-container-low rounded-lg text-on-surface font-body-md text-body-md outline-none focus:bg-surface-container focus:ring-1 focus:ring-primary transition-all cursor-pointer">
                            <option value="3D Generalist" selected>3D Generalist</option>
                            <option value="Technical Animator">Technical Animator</option>
                            <option value="Environment Artist">Environment Artist</option>
                            <option value="Full-Stack Dev">Full-Stack Dev</option>
                            <option value="CV Engineer">CV Engineer</option>
                        </select>
                    </div>
                </div>

                <!-- 4. Deskripsi Singkat & Lingkup Tugas (maks 280 karakter) -->
                <div class="flex flex-col gap-1.5">
                    <div class="flex items-center justify-between">
                        <label class="font-label-sm text-label-sm text-secondary font-bold" for="modal-project-desc">Deskripsi Singkat &amp; Lingkup Tugas *</label>
                        <span id="modal-project-desc-counter" class="font-label-sm text-[11px] text-secondary font-mono">0 / 280</span>
                    </div>
                    <textarea id="modal-project-desc" required maxlength="280" oninput="updateProjectDescCounter(this)" class="w-full px-3.5 py-2.5 bg-surface-container-low rounded-lg text-on-surface font-body-md text-body-md outline-none focus:bg-surface-container focus:ring-1 focus:ring-primary transition-all resize-none" placeholder="Jelaskan peran Anda, tantangan teknis, workflow, dan hasil proyek..." rows="3"></textarea>
                </div>

                <!-- 5. Upload Thumbnail / Sampul Proyek (16:9, maks 5MB) -->
                <div class="flex flex-col gap-2">
                    <label class="font-label-sm text-label-sm text-secondary font-bold" for="modal-project-thumbnail">Upload Thumbnail / Sampul Proyek (16:9)</label>
                    <label for="modal-project-thumbnail" class="relative flex flex-col items-center justify-center p-5 rounded-xl border-2 border-dashed border-outline-variant bg-surface-container-low hover:bg-surface-container/60 cursor-pointer transition-all text-center group">
                        <input id="modal-project-thumbnail" name="thumbnail_file" type="file" accept="image/png,image/webp,image/jpeg" class="sr-only" onchange="handleProjectThumbnailSelect(this)">
                        <div id="project-thumbnail-preview-wrap" class="hidden mb-2 w-full max-w-xs aspect-video rounded-lg overflow-hidden border border-outline-variant/40">
                            <img id="project-thumbnail-preview" src="" alt="Preview Thumbnail" class="w-full h-full object-cover">
                        </div>
                        <div class="w-11 h-11 rounded-full bg-primary-fixed text-primary flex items-center justify-center mb-2 group-hover:scale-105 transition-transform">
                            <span class="material-symbols-outlined text-[24px]">cloud_upload</span>
                        </div>
                        <p class="font-label-sm text-label-sm text-on-surface font-semibold">Tarik &amp; lepas gambar sampul di sini, atau <span class="text-primary underline">pilih berkas</span></p>
                        <span id="project-thumbnail-filename" class="font-label-sm text-[11px] text-secondary mt-1">Format didukung: PNG, WEBP, atau JPG (Rasio 16:9 disarankan, maks 5MB)</span>
                    </label>
                </div>

                <!-- 6. Stack Teknologi & Tools -->
                <div class="flex flex-col gap-2">
                    <label class="font-label-sm text-label-sm text-secondary font-bold">Stack Teknologi &amp; Tools</label>
                    <div id="modal-selected-tags" class="flex flex-wrap gap-2"></div>
                    <div id="modal-recommended-tags" class="flex flex-wrap gap-1.5 pt-0.5"></div>
                    <div class="flex items-center gap-2 mt-1">
                        <input
                            id="modal-custom-tag-input"
                            onkeydown="if(event.key==='Enter'){event.preventDefault();addCustomProjectTag();}"
                            class="flex-1 px-3 py-2 bg-surface-container-low rounded-lg text-on-surface font-label-sm text-label-sm outline-none focus:bg-surface-container transition-all"
                            placeholder="+ Tambah Tag Kustom..."
                            type="text"
                        >
                        <button
                            onclick="addCustomProjectTag()"
                            class="px-3 py-2 rounded-lg bg-surface-container-low hover:bg-primary hover:text-on-primary text-secondary flex items-center gap-1 transition-colors font-label-sm text-label-sm font-semibold cursor-pointer"
                            type="button"
                        >
                            <span class="material-symbols-outlined text-[16px]">add</span>Tambah
                        </button>
                    </div>
                </div>

                <!-- 7. Pengaturan Publikasi -->
                <div class="flex flex-col gap-3.5 pt-2 border-t border-surface-container">
                    <div class="flex items-center justify-between">
                        <div class="flex flex-col">
                            <span class="font-label-sm text-label-sm text-on-surface font-bold">Tampilkan di Portofolio Publik</span>
                            <span class="font-label-sm text-[11px] text-secondary">Proyek dapat langsung diakses oleh pengunjung landing page</span>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input id="modal-project-published" checked class="sr-only peer" type="checkbox">
                            <div class="w-11 h-6 bg-surface-container-highest peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                        </label>
                    </div>
                    <label class="flex items-center gap-3 cursor-pointer select-none">
                        <input id="modal-project-featured" checked class="w-4 h-4 rounded text-primary focus:ring-primary accent-primary" type="checkbox">
                        <span class="font-label-sm text-label-sm text-on-surface font-medium">Tandai sebagai Proyek Unggulan (Featured Project di Beranda)</span>
                    </label>
                    <label class="flex items-center gap-3 cursor-pointer select-none">
                        <input id="modal-project-notify" class="w-4 h-4 rounded text-primary focus:ring-primary accent-primary" type="checkbox">
                        <span class="font-label-sm text-label-sm text-secondary font-medium">Kirim notifikasi otomatis ke ArtStation / LinkedIn</span>
                    </label>
                </div>
            </div>

            <!-- 8. Tombol Aksi -->
            <div class="flex items-center justify-between px-6 py-4 border-t border-surface-container bg-surface-container-low/30">
                <button class="px-4 py-2.5 rounded-lg border border-surface-container hover:bg-surface-container text-secondary hover:text-on-surface font-label-lg text-label-lg transition-all cursor-pointer" onclick="toggleAddProjectModal(false)" type="button">Batal</button>
                <div class="flex items-center gap-3">
                    <button id="btn-save-project-draft" class="px-4 py-2.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface font-label-lg text-label-lg transition-all cursor-pointer" onclick="submitNewProject(false)" type="button">Simpan sebagai Draf</button>
                    <button id="btn-publish-project" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg shadow-md hover:shadow-lg transition-all font-bold cursor-pointer" onclick="submitNewProject(true)" type="button">
                        <span class="material-symbols-outlined text-[18px]">check_circle</span>
                        <span id="btn-publish-project-label">Publikasikan Proyek Baru</span>
                    </button>
                </div>
            </div>
        </form>
    </div>

    {{-- MODAL KONFIRMASI HAPUS --}}
    <div id="modal-delete-project" aria-modal="true" role="dialog" class="hidden fixed inset-0 z-50 flex items-center justify-center px-4 bg-slate-900/50 backdrop-blur-sm">
        <div class="w-full max-w-sm bg-surface-container-lowest rounded-2xl shadow-xl p-6 text-center space-y-4">
            <div class="w-12 h-12 mx-auto rounded-full bg-error-container text-error flex items-center justify-center">
                <span class="material-symbols-outlined text-[26px]">delete_forever</span>
            </div>
            <div class="space-y-1">
                <h3 class="font-title-lg text-title-lg font-bold text-on-surface">Hapus Proyek?</h3>
                <p id="delete-project-label" class="font-body-md text-body-md text-on-surface-variant"></p>
            </div>
            <div class="flex items-center gap-2.5 pt-2">
                <button onclick="closeDeleteProjectModal()" type="button" class="flex-1 py-2.5 px-4 rounded-xl bg-surface-container-low hover:bg-surface-container text-on-surface font-label-lg text-label-lg font-semibold cursor-pointer">Batal</button>
                <button onclick="confirmDeleteProject()" type="button" class="flex-1 py-2.5 px-4 rounded-xl bg-error hover:opacity-90 text-on-error font-label-lg text-label-lg font-semibold cursor-pointer">Ya, Hapus</button>
            </div>
        </div>
    </div>

    {{-- MODAL POP-UP: PROYEK BERHASIL TERSIMPAN --}}
    <div id="modal-project-saved" aria-modal="true" role="dialog" class="hidden fixed inset-0 z-50 flex items-center justify-center px-4 bg-slate-900/50 backdrop-blur-sm">
        <div class="w-full max-w-sm bg-surface-container-lowest rounded-2xl shadow-xl p-space-lg text-center space-y-space-md">
            <div class="w-14 h-14 mx-auto rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center">
                <span class="material-symbols-outlined text-[32px]" style="font-variation-settings: 'FILL' 1;">check_circle</span>
            </div>
            <div class="space-y-1">
                <h2 id="project-saved-heading" class="font-title-lg text-title-lg font-bold text-on-surface">Proyek Berhasil Tersimpan</h2>
                <p id="project-saved-name" class="font-body-md text-body-md text-secondary truncate">-</p>
            </div>
            <div class="flex flex-col gap-space-xs pt-2">
                <a href="{{ route('home') }}#proyek" class="w-full py-2.5 px-4 rounded-xl bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg font-semibold transition-colors">Lihat di Portofolio</a>
                <button type="button" onclick="closeProjectSavedModal()" class="w-full py-2 px-4 rounded-xl bg-surface-container-low hover:bg-surface-container text-on-surface font-label-lg text-label-lg font-medium transition-colors cursor-pointer">Tutup</button>
            </div>
        </div>
    </div>

    @php
        $dbProjects = \App\Models\Project::orderBy('sort_order')
            ->latest()
            ->get()
            ->map(fn ($p) => [
                'id'              => $p->id,
                'category'        => $p->category,
                'title'           => $p->title,
                'role'            => $p->role,
                'description'     => $p->description,
                'thumbnail_path'  => $p->thumbnail_path,
                'thumbnail_url'   => $p->thumbnail_url,
                'tech_stack'      => $p->tech_stack ?? [],
                'is_published'    => (bool) $p->is_published,
                'is_featured'     => (bool) $p->is_featured,
                'notify_channels' => $p->notify_channels ?? [],
                'sort_order'      => (int) $p->sort_order,
            ])
            ->values();
    @endphp

    <script>
        (function () {
            const CSRF_TOKEN = '{{ csrf_token() }}';
            const ROUTES = {
                store:   '{{ route("admin.projects.store") }}',
                base:    '{{ url("/admin/portfolio-projects") }}',
                reorder: '{{ route("admin.projects.reorder") }}',
            };
            const CATEGORIES = ['3D Visualization', '3D Game Dev', 'Computer Vision', 'Web Dev', '2D & 3D Animation'];
            const CATEGORY_ICONS = {
                '3D Visualization': 'view_in_ar',
                '3D Game Dev': 'sports_esports',
                'Computer Vision': 'psychology',
                'Web Dev': 'web',
                '2D & 3D Animation': 'theaters',
            };

            let projects = @json($dbProjects);
            let currentFilter = 'all';
            let searchQuery = '';
            let editingProjectId = null;
            let pendingDeleteProjectId = null;
            let selectedProjectCategory = '3D Visualization';
            let selectedProjectTags = ['Blender Cycles', 'Unreal Engine 5', 'Photorealistic PBR'];
            const recommendedProjectTags = ['Python', 'Three.js', 'Subtitle/Audio', 'Unity Engine'];

            function escapeHtml(str) {
                return String(str ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;');
            }

            function updateProjectKPIs() {
                const total = projects.length;
                const published = projects.filter(p => p.is_published).length;
                const featured = projects.filter(p => p.is_featured).length;

                document.getElementById('kpi-total-projects').textContent = `${total} Proyek`;
                document.getElementById('kpi-published-projects').textContent = `${published} Tampil Live`;
                document.getElementById('kpi-featured-projects').textContent = `${featured} Featured`;
                document.getElementById('projects-published-pill-text').textContent = `${published} Proyek Aktif`;

                const pills = [
                    { key: 'all', label: `Semua (${total})` },
                    ...CATEGORIES.map(c => ({
                        key: c,
                        label: `${c} (${projects.filter(p => p.category === c).length})`,
                    })),
                ];

                document.getElementById('project-filter-pills').innerHTML = pills.map(pill => {
                    const active = currentFilter === pill.key;
                    return `<button type="button" onclick="setProjectFilter('${escapeHtml(pill.key)}')" class="px-3 py-1.5 rounded-full font-label-sm text-label-sm whitespace-nowrap transition-colors cursor-pointer ${active ? 'bg-primary text-on-primary font-bold shadow-sm' : 'bg-surface-container-low text-secondary hover:text-on-surface'}">${escapeHtml(pill.label)}</button>`;
                }).join('');
            }

            function renderProjectsGrid() {
                updateProjectKPIs();
                const grid = document.getElementById('projects-card-grid');
                const q = searchQuery.toLowerCase();

                const filtered = projects.filter(p => {
                    const matchCat = currentFilter === 'all' || p.category === currentFilter;
                    const matchQuery = !q ||
                        p.title.toLowerCase().includes(q) ||
                        p.role.toLowerCase().includes(q) ||
                        p.description.toLowerCase().includes(q) ||
                        (p.tech_stack || []).some(t => t.toLowerCase().includes(q));
                    return matchCat && matchQuery;
                });

                if (filtered.length === 0) {
                    grid.innerHTML = `
                        <div class="col-span-full bg-surface-container-lowest rounded-xl p-10 text-center shadow-sm space-y-2">
                            <span class="material-symbols-outlined text-[40px] text-secondary">folder_open</span>
                            <div class="font-title-md text-title-md font-bold text-on-surface">Belum ada proyek ditemukan</div>
                            <p class="font-body-md text-body-md text-secondary">Klik "Tambah Proyek Baru" untuk menambahkan proyek portofolio ke database.</p>
                        </div>
                    `;
                    return;
                }

                grid.innerHTML = filtered.map((p, idx) => {
                    const icon = CATEGORY_ICONS[p.category] || 'deployed_code';
                    const tagsHtml = (p.tech_stack || []).map(t => `<span class="px-2 py-1 rounded-md bg-surface-container-low text-on-surface font-label-sm text-[12px]">${escapeHtml(t)}</span>`).join('');
                    const thumbHtml = p.thumbnail_url
                        ? `<div class="aspect-video w-full rounded-lg overflow-hidden mb-2 bg-surface-container"><img src="${escapeHtml(p.thumbnail_url)}" alt="${escapeHtml(p.title)}" class="w-full h-full object-cover"></div>`
                        : '';

                    return `
                        <div onclick="previewProjectSide(${p.id})" class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col justify-between relative group hover:shadow-md transition-all cursor-pointer ${p.is_featured ? 'ring-2 ring-primary' : ''} ${!p.is_published ? 'opacity-75' : ''}">
                            <div class="flex flex-col gap-3">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="flex items-center gap-1.5 text-primary">
                                        <span class="material-symbols-outlined text-[18px]">${icon}</span>
                                        <span class="font-label-sm text-label-sm uppercase tracking-wider font-bold">${escapeHtml(p.category)}</span>
                                    </div>
                                    ${p.is_featured ? '<span class="px-2 py-0.5 rounded-md bg-primary-fixed text-primary font-label-sm text-[11px] font-bold">Featured</span>' : ''}
                                </div>
                                ${thumbHtml}
                                <div class="flex flex-col gap-1">
                                    <h2 class="font-title-md text-title-md font-bold text-on-surface group-hover:text-primary transition-colors">${escapeHtml(p.title)}</h2>
                                    <span class="text-[11px] font-mono text-secondary">${escapeHtml(p.role)}</span>
                                    <p class="font-body-md text-body-md text-on-surface-variant line-clamp-3">${escapeHtml(p.description)}</p>
                                </div>
                                <div class="flex flex-wrap gap-1.5 mt-1">${tagsHtml}</div>
                            </div>
                            <div onclick="event.stopPropagation()" class="flex items-center justify-between pt-4 mt-4 border-t border-surface-container-high/50">
                                <div class="flex items-center gap-2">
                                    <button onclick="moveProjectOrder(${p.id}, -1)" ${idx === 0 ? 'disabled' : ''} class="p-1 rounded hover:bg-surface-container text-secondary disabled:opacity-30 cursor-pointer" title="Geser naik" type="button"><span class="material-symbols-outlined text-[16px]">arrow_upward</span></button>
                                    <button onclick="moveProjectOrder(${p.id}, 1)" ${idx === filtered.length - 1 ? 'disabled' : ''} class="p-1 rounded hover:bg-surface-container text-secondary disabled:opacity-30 cursor-pointer" title="Geser turun" type="button"><span class="material-symbols-outlined text-[16px]">arrow_downward</span></button>
                                    <label class="relative inline-flex items-center cursor-pointer ml-1">
                                        <input ${p.is_published ? 'checked' : ''} onchange="toggleProjectPublished(${p.id})" class="sr-only peer" type="checkbox">
                                        <div class="w-9 h-5 bg-surface-container-highest peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-primary"></div>
                                        <span class="ml-2 font-label-sm text-label-sm text-on-surface font-medium">${p.is_published ? 'Publik' : 'Draf'}</span>
                                    </label>
                                </div>
                                <div class="flex items-center gap-1">
                                    <button onclick="openEditProjectModal(${p.id})" class="w-8 h-8 rounded-lg hover:bg-surface-container-low text-secondary hover:text-primary flex items-center justify-center transition-colors cursor-pointer" title="Edit Proyek" type="button">
                                        <span class="material-symbols-outlined text-[18px]">edit</span>
                                    </button>
                                    <button onclick="askDeleteProject(${p.id})" class="w-8 h-8 rounded-lg hover:bg-surface-container-low text-secondary hover:text-error flex items-center justify-center transition-colors cursor-pointer" title="Hapus Proyek" type="button">
                                        <span class="material-symbols-outlined text-[18px]">delete</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    `;
                }).join('');

                if (filtered[0]) previewProjectSide(filtered[0].id);
            }

            window.previewProjectSide = function (id) {
                const p = projects.find(x => x.id === id);
                const panel = document.getElementById('project-side-preview');
                if (!p || !panel) return;
                panel.innerHTML = `
                    <div class="space-y-3">
                        ${p.thumbnail_url ? `<img src="${escapeHtml(p.thumbnail_url)}" class="w-full aspect-video object-cover rounded-lg border border-outline-variant/30">` : ''}
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-primary uppercase">${escapeHtml(p.category)}</span>
                            <span class="text-xs font-mono text-secondary">${escapeHtml(p.role)}</span>
                        </div>
                        <h3 class="font-title-md text-title-md font-bold text-on-surface">${escapeHtml(p.title)}</h3>
                        <p class="text-xs text-on-surface-variant leading-relaxed">${escapeHtml(p.description)}</p>
                        <div class="flex flex-wrap gap-1">${(p.tech_stack || []).map(t => `<span class="px-2 py-0.5 rounded bg-surface-container-low text-[11px] font-medium text-on-surface">${escapeHtml(t)}</span>`).join('')}</div>
                    </div>
                `;
            };

            window.setProjectFilter = function (cat) {
                currentFilter = cat;
                renderProjectsGrid();
            };

            window.setProjectSearch = function (q) {
                searchQuery = q || '';
                renderProjectsGrid();
            };

            window.selectProjectCategory = function (categoryValue) {
                selectedProjectCategory = categoryValue;
                document.querySelectorAll('.project-category-option').forEach(label => {
                    const input = label.querySelector('input[name="modal_category"]');
                    const isSelected = label.getAttribute('data-category-option') === categoryValue;
                    if (input) input.checked = isSelected;

                    label.classList.toggle('bg-primary', isSelected);
                    label.classList.toggle('text-on-primary', isSelected);
                    label.classList.toggle('font-bold', isSelected);
                    label.classList.toggle('shadow-sm', isSelected);
                    label.classList.toggle('bg-surface-container-low', !isSelected);
                    label.classList.toggle('text-secondary', !isSelected);
                    label.classList.toggle('hover:text-on-surface', !isSelected);
                });
            };

            window.updateProjectDescCounter = function (textarea) {
                document.getElementById('modal-project-desc-counter').textContent = `${textarea.value.length} / 280`;
            };

            window.handleProjectThumbnailSelect = function (input) {
                const wrap = document.getElementById('project-thumbnail-preview-wrap');
                const img = document.getElementById('project-thumbnail-preview');
                const label = document.getElementById('project-thumbnail-filename');

                if (input && input.files && input.files[0]) {
                    const file = input.files[0];
                    if (file.size > 5 * 1024 * 1024) {
                        showProjectError('Ukuran thumbnail maksimal 5MB.');
                        input.value = '';
                        return;
                    }
                    label.textContent = file.name;
                    const reader = new FileReader();
                    reader.onload = e => {
                        img.src = e.target.result;
                        wrap.classList.remove('hidden');
                    };
                    reader.readAsDataURL(file);
                }
            };

            function renderProjectTags() {
                const selectedEl = document.getElementById('modal-selected-tags');
                const recEl = document.getElementById('modal-recommended-tags');

                selectedEl.innerHTML = selectedProjectTags.map((tag, idx) => `
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary text-on-primary font-label-sm text-[12px] font-semibold">
                        <span>${escapeHtml(tag)}</span>
                        <button type="button" onclick="removeProjectTag(${idx})" class="inline-flex items-center cursor-pointer hover:opacity-80" title="Hapus Tag">
                            <span class="material-symbols-outlined text-[14px]">close</span>
                        </button>
                    </span>
                `).join('');

                const availableRecs = recommendedProjectTags.filter(tag =>
                    !selectedProjectTags.some(s => s.toLowerCase() === tag.toLowerCase())
                );

                recEl.innerHTML = availableRecs.map(tag => `
                    <button type="button" onclick="addProjectTag('${escapeHtml(tag).replace(/'/g, "\\'")}')" class="px-3 py-1 rounded-full bg-surface-container-low hover:bg-surface-container text-secondary hover:text-on-surface font-label-sm text-[12px] transition-colors cursor-pointer">
                        + ${escapeHtml(tag)}
                    </button>
                `).join('');
            }

            window.addProjectTag = function (tagName) {
                const clean = String(tagName || '').trim();
                if (!clean) return;
                if (!selectedProjectTags.some(t => t.toLowerCase() === clean.toLowerCase())) {
                    selectedProjectTags.push(clean);
                    renderProjectTags();
                }
            };

            window.removeProjectTag = function (idx) {
                selectedProjectTags.splice(idx, 1);
                renderProjectTags();
            };

            window.addCustomProjectTag = function () {
                const input = document.getElementById('modal-custom-tag-input');
                const val = input.value.trim();
                if (val) {
                    addProjectTag(val);
                    input.value = '';
                }
                input.focus();
            };

            window.openAddProjectModal = function () {
                editingProjectId = null;
                document.getElementById('modal-project-heading').textContent = 'Tambah Proyek Portofolio Baru';
                document.getElementById('btn-publish-project-label').textContent = 'Publikasikan Proyek Baru';
                selectProjectCategory('3D Visualization');
                document.getElementById('modal-new-project-title').value = '';
                document.getElementById('modal-project-role').value = '3D Generalist';
                document.getElementById('modal-project-desc').value = '';
                document.getElementById('modal-project-desc-counter').textContent = '0 / 280';
                document.getElementById('modal-project-thumbnail').value = '';
                document.getElementById('project-thumbnail-preview-wrap').classList.add('hidden');
                document.getElementById('project-thumbnail-filename').textContent = 'Format didukung: PNG, WEBP, atau JPG (Rasio 16:9 disarankan, maks 5MB)';
                selectedProjectTags = ['Blender Cycles', 'Unreal Engine 5', 'Photorealistic PBR'];
                renderProjectTags();
                document.getElementById('modal-project-published').checked = true;
                document.getElementById('modal-project-featured').checked = true;
                document.getElementById('modal-project-notify').checked = false;
                hideProjectError();
                toggleAddProjectModal(true);
            };

            window.openEditProjectModal = function (id) {
                const p = projects.find(x => x.id === id);
                if (!p) return;
                editingProjectId = id;
                document.getElementById('modal-project-heading').textContent = 'Edit Proyek Portofolio';
                document.getElementById('btn-publish-project-label').textContent = 'Simpan & Publikasikan';
                selectProjectCategory(p.category);
                document.getElementById('modal-new-project-title').value = p.title;
                document.getElementById('modal-project-role').value = p.role || '3D Generalist';
                document.getElementById('modal-project-desc').value = p.description;
                document.getElementById('modal-project-desc-counter').textContent = `${(p.description || '').length} / 280`;
                document.getElementById('modal-project-thumbnail').value = '';
                if (p.thumbnail_url) {
                    document.getElementById('project-thumbnail-preview').src = p.thumbnail_url;
                    document.getElementById('project-thumbnail-preview-wrap').classList.remove('hidden');
                    document.getElementById('project-thumbnail-filename').textContent = `Sampul saat ini: ${p.thumbnail_path}`;
                } else {
                    document.getElementById('project-thumbnail-preview-wrap').classList.add('hidden');
                    document.getElementById('project-thumbnail-filename').textContent = 'Format didukung: PNG, WEBP, atau JPG (Rasio 16:9 disarankan, maks 5MB)';
                }
                selectedProjectTags = [...(p.tech_stack || [])];
                renderProjectTags();
                document.getElementById('modal-project-published').checked = p.is_published;
                document.getElementById('modal-project-featured').checked = p.is_featured;
                document.getElementById('modal-project-notify').checked = (p.notify_channels || []).length > 0;
                hideProjectError();
                toggleAddProjectModal(true);
            };

            window.toggleAddProjectModal = function (show) {
                document.getElementById('modal-tambah-proyek').classList.toggle('hidden', !show);
            };

            function showProjectError(msg) {
                const el = document.getElementById('project-form-error');
                el.textContent = msg;
                el.classList.remove('hidden');
            }
            function hideProjectError() {
                document.getElementById('project-form-error').classList.add('hidden');
            }

            window.submitNewProject = async function (publishNow) {
                hideProjectError();
                const title = document.getElementById('modal-new-project-title').value.trim();
                const role = document.getElementById('modal-project-role').value;
                const description = document.getElementById('modal-project-desc').value.trim();
                const thumbInput = document.getElementById('modal-project-thumbnail');
                const isFeatured = document.getElementById('modal-project-featured').checked;
                const notify = document.getElementById('modal-project-notify').checked;
                const isPublished = publishNow === false ? false : document.getElementById('modal-project-published').checked;

                if (!title) {
                    showProjectError('Judul proyek wajib diisi.');
                    return;
                }
                if (!description) {
                    showProjectError('Deskripsi singkat & lingkup tugas wajib diisi.');
                    return;
                }
                if (selectedProjectTags.length === 0) {
                    showProjectError('Minimal satu stack teknologi wajib dipilih.');
                    return;
                }

                const formData = new FormData();
                formData.append('category', selectedProjectCategory);
                formData.append('title', title);
                formData.append('role', role);
                formData.append('description', description);
                formData.append('is_published', isPublished ? '1' : '0');
                formData.append('is_featured', isFeatured ? '1' : '0');
                formData.append('tech_stack', JSON.stringify(selectedProjectTags));
                formData.append('notify_channels', JSON.stringify(notify ? ['ArtStation', 'LinkedIn'] : []));

                if (thumbInput.files && thumbInput.files[0]) {
                    formData.append('thumbnail_file', thumbInput.files[0]);
                }

                let url = ROUTES.store;
                if (editingProjectId) {
                    url = `${ROUTES.base}/${editingProjectId}`;
                    formData.append('_method', 'PUT');
                }

                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: formData,
                });
                const json = await res.json().catch(() => ({}));
                if (!res.ok) {
                    const firstErr = json.errors ? Object.values(json.errors).flat()[0] : null;
                    showProjectError(firstErr || json.message || 'Gagal menyimpan proyek.');
                    return;
                }

                if (editingProjectId) {
                    const idx = projects.findIndex(p => p.id === editingProjectId);
                    if (idx !== -1 && json.data) projects[idx] = json.data;
                } else if (json.data) {
                    projects.unshift(json.data);
                }
                renderProjectsGrid();
                toggleAddProjectModal(false);
                showProjectSavedModal(title, isPublished ? 'Publikasi' : 'Simpan Draf');
            };

            window.toggleProjectPublished = async function (id) {
                const res = await fetch(`${ROUTES.base}/${id}/toggle`, {
                    method: 'PATCH',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });
                if (res.ok) {
                    const p = projects.find(x => x.id === id);
                    if (p) p.is_published = !p.is_published;
                    renderProjectsGrid();
                }
            };

            window.moveProjectOrder = function (id, delta) {
                const idx = projects.findIndex(p => p.id === id);
                const targetIdx = idx + delta;
                if (idx < 0 || targetIdx < 0 || targetIdx >= projects.length) return;
                const [item] = projects.splice(idx, 1);
                projects.splice(targetIdx, 0, item);
                projects.forEach((p, i) => p.sort_order = i + 1);
                renderProjectsGrid();
            };

            window.saveProjectsOrder = async function () {
                const res = await fetch(ROUTES.reorder, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: JSON.stringify({ order: projects.map(p => p.id) }),
                });
                if (res.ok) {
                    showProjectSavedModal('Urutan Proyek Tersimpan', 'Publikasi');
                }
            };

            window.askDeleteProject = function (id) {
                const p = projects.find(x => x.id === id);
                if (!p) return;
                pendingDeleteProjectId = id;
                document.getElementById('delete-project-label').textContent = `"${p.title}" akan dihapus permanen.`;
                document.getElementById('modal-delete-project').classList.remove('hidden');
            };

            window.closeDeleteProjectModal = function () {
                pendingDeleteProjectId = null;
                document.getElementById('modal-delete-project').classList.add('hidden');
            };

            window.confirmDeleteProject = async function () {
                if (!pendingDeleteProjectId) return;
                const id = pendingDeleteProjectId;
                const res = await fetch(`${ROUTES.base}/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });
                if (res.ok) {
                    projects = projects.filter(p => p.id !== id);
                    closeDeleteProjectModal();
                    renderProjectsGrid();
                }
            };

            window.showProjectSavedModal = function (projectName, mode) {
                document.getElementById('project-saved-heading').textContent = mode === 'Simpan Draf' ? 'Draf Proyek Tersimpan' : 'Proyek Berhasil Tersimpan';
                document.getElementById('project-saved-name').textContent = projectName;
                document.getElementById('modal-project-saved').classList.remove('hidden');
            };

            window.closeProjectSavedModal = function () {
                document.getElementById('modal-project-saved').classList.add('hidden');
            };

            const navbarSearch = document.querySelector('header input[type="search"], header input[type="text"]');
            if (navbarSearch) {
                navbarSearch.addEventListener('input', e => setProjectSearch(e.target.value));
            }

            renderProjectsGrid();
        })();
    </script>
</div>
