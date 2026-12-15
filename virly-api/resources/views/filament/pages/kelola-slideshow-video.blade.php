<div class="bg-surface font-body-md text-body-md text-on-surface antialiased min-h-screen overflow-x-clip">
    {{-- SIDEBAR --}}
    @include('partials.admin.sidebar')

    {{-- MAIN CONTENT AREA --}}
    <div class="pl-0 lg:pl-72 flex flex-col min-h-screen min-w-0 max-w-full">
        {{-- NAVBAR --}}
        @include('partials.admin.navbar', [
            'searchPlaceholder' => 'Cari judul slide video...',
        ])

        <main class="w-full pt-24 px-space-lg py-space-lg bg-surface flex-1">
            <div class="flex flex-col w-full gap-space-lg">
                <!-- Header & Tombol Aksi -->
                <div class="flex flex-col gap-space-sm">
                    <div class="flex items-center gap-space-xs text-secondary font-label-sm text-label-sm">
                        <a href="{{ url('/admin') }}" class="hover:text-on-surface transition-colors">Admin Console</a>
                        <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                        <span class="text-primary font-bold">Kelola Slideshow &amp; Video</span>
                    </div>
                    <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-space-md">
                        <div class="flex flex-col max-w-3xl">
                            <h1 class="font-headline-md text-headline-md text-on-surface tracking-tight font-bold">Kelola Slideshow &amp; Video Showcase</h1>
                            <p class="font-body-md text-body-md text-secondary">Atur rotasi video showreel, cinematic trailer, turnaround 3D, dan media visual interaktif di halaman utama portofolio.</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-space-sm">
                            <button
                                onclick="saveSlidesOrder()"
                                class="flex items-center gap-space-xs px-space-md py-space-sm bg-surface-container-lowest border border-outline-variant/40 text-on-surface font-label-lg text-label-lg rounded-lg shadow-sm hover:bg-surface-container transition-all cursor-pointer"
                                type="button"
                            >
                                <span class="material-symbols-outlined text-[18px]">save</span>
                                <span>Simpan Urutan</span>
                            </button>
                            <button
                                id="btn-open-video-modal"
                                onclick="openAddSlideModal()"
                                class="flex items-center gap-space-xs px-space-lg py-space-sm bg-primary text-on-primary font-label-lg text-label-lg rounded-lg shadow-md hover:bg-primary-container transition-all cursor-pointer"
                                type="button"
                            >
                                <span class="material-symbols-outlined text-[20px]">add_circle</span>
                                <span class="font-bold">Tambah Slideshow / Video</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Ringkasan Statistik -->
                <div class="grid grid-cols-2 md:grid-cols-3 gap-space-sm">
                    <div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between">
                        <div class="flex items-center justify-between text-secondary">
                            <span class="font-label-sm text-label-sm uppercase tracking-wider">Video Aktif</span>
                            <span class="material-symbols-outlined text-primary text-[20px]">movie</span>
                        </div>
                        <div class="mt-space-sm flex items-baseline gap-space-xs">
                            <span id="stat-active-slides" class="font-headline-sm text-headline-sm text-on-surface font-bold">0</span>
                            <span class="font-label-sm text-label-sm text-secondary">Media Tayang</span>
                        </div>
                        <div class="w-full bg-surface-container-low h-1.5 rounded-full mt-space-sm overflow-hidden">
                            <div id="stat-active-bar" class="bg-primary h-full rounded-full transition-all" style="width: 0%;"></div>
                        </div>
                    </div>

                    <div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between">
                        <div class="flex items-center justify-between text-secondary">
                            <span class="font-label-sm text-label-sm uppercase tracking-wider">Total Slide</span>
                            <span class="material-symbols-outlined text-tertiary text-[20px]">slideshow</span>
                        </div>
                        <div class="mt-space-sm flex items-baseline gap-space-xs">
                            <span id="stat-total-slides" class="font-headline-sm text-headline-sm text-on-surface font-bold">0</span>
                            <span class="font-label-sm text-label-sm text-secondary">Terdaftar di DB</span>
                        </div>
                        <div class="w-full bg-surface-container-low h-1.5 rounded-full mt-space-sm overflow-hidden">
                            <div class="bg-tertiary h-full rounded-full" style="width: 100%;"></div>
                        </div>
                    </div>

                    <div class="col-span-2 md:col-span-1 bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between">
                        <div class="flex items-center justify-between text-secondary">
                            <span class="font-label-sm text-label-sm uppercase tracking-wider">Slide Nonaktif</span>
                            <span class="material-symbols-outlined text-secondary text-[20px]">visibility_off</span>
                        </div>
                        <div class="mt-space-sm flex items-baseline gap-space-xs">
                            <span id="stat-inactive-slides" class="font-headline-sm text-headline-sm text-on-surface font-bold">0</span>
                            <span class="font-label-sm text-label-sm text-secondary">Disembunyikan</span>
                        </div>
                        <div class="w-full bg-surface-container-low h-1.5 rounded-full mt-space-sm overflow-hidden">
                            <div class="bg-secondary h-full rounded-full" style="width: 40%;"></div>
                        </div>
                    </div>
                </div>

                <!-- Filter Kategori & Pencarian -->
                <div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-space-md">
                    <div class="flex items-center gap-space-xs overflow-x-auto pb-1 lg:pb-0">
                        <button id="slide-filter-all" onclick="setSlideFilter('all')" class="px-space-md py-space-xs rounded-full bg-primary text-on-primary font-label-sm text-label-sm whitespace-nowrap shadow-sm cursor-pointer" type="button">Semua Media (0)</button>
                        <button id="slide-filter-active" onclick="setSlideFilter('active')" class="px-space-md py-space-xs rounded-full bg-surface-container-low text-secondary hover:bg-surface-container hover:text-on-surface font-label-sm text-label-sm whitespace-nowrap transition-colors cursor-pointer" type="button">Tayang Aktif (0)</button>
                        <button id="slide-filter-inactive" onclick="setSlideFilter('inactive')" class="px-space-md py-space-xs rounded-full bg-surface-container-low text-secondary hover:bg-surface-container hover:text-on-surface font-label-sm text-label-sm whitespace-nowrap transition-colors cursor-pointer" type="button">Nonaktif / Draf (0)</button>
                    </div>
                    <div class="flex flex-col sm:flex-row items-center gap-space-sm">
                        <div class="relative w-full sm:w-72">
                            <span class="material-symbols-outlined absolute left-space-sm top-1/2 -translate-y-1/2 text-secondary text-[18px]">search</span>
                            <input id="slide-search-input" oninput="setSlideSearch(this.value)" class="w-full pl-9 pr-space-md py-space-xs bg-surface-container-low rounded-lg text-on-surface font-body-md text-body-md placeholder:text-secondary focus:outline-none focus:bg-surface-container-lowest transition-all" placeholder="Cari judul video..." type="text">
                        </div>
                    </div>
                </div>

                {{-- Daftar Kartu Video (Dinamis dari Database hero_slides) --}}
                <div id="slides-list" class="flex flex-col gap-space-md"></div>
            </div>
        </main>
    </div>

    <!-- Modal Pop-up: Tambah / Edit Slideshow Video -->
    <div
        id="modal-tambah-video"
        aria-modal="true"
        role="dialog"
        aria-labelledby="modal-video-title"
        class="hidden fixed inset-0 z-50 bg-[#0f172a]/45 backdrop-blur-sm flex items-center justify-center p-space-md md:p-space-lg overflow-y-auto"
    >
        <div class="relative w-full max-w-[620px] bg-surface-container-lowest rounded-xl shadow-[0_20px_50px_rgba(15,23,42,0.18)] overflow-hidden flex flex-col my-auto transition-all">
            <div class="px-space-xl pt-space-xl pb-space-md flex items-start justify-between border-b border-surface-container">
                <div class="flex flex-col gap-1">
                    <h2 id="modal-video-title" class="font-headline-sm text-headline-sm text-on-surface font-bold tracking-tight">Tambah Slideshow / Video Baru</h2>
                    <p class="font-body-md text-body-md text-secondary">Unggah video showcase portofolio ke storage publik dan atur urutan tampil.</p>
                </div>
                <button
                    aria-label="Tutup dialog"
                    onclick="toggleVideoModal(false)"
                    class="w-9 h-9 rounded-lg flex items-center justify-center text-secondary hover:text-on-surface hover:bg-surface-container transition-colors -mr-2 -mt-1 cursor-pointer"
                    type="button"
                >
                    <span class="material-symbols-outlined text-[22px]">close</span>
                </button>
            </div>

            <form id="slide-form" onsubmit="submitVideoUpload(event)" class="px-space-xl py-space-md flex flex-col gap-space-md">
                <div id="slide-form-error" class="hidden p-3 rounded-lg bg-error-container text-on-error-container text-xs font-medium"></div>

                <!-- Input Judul Slide -->
                <div class="flex flex-col gap-space-xs">
                    <label class="font-label-lg text-label-lg text-on-surface font-semibold flex items-center gap-1" for="video-title">
                        Judul Video / Slideshow <span class="text-primary font-bold">*</span>
                    </label>
                    <input
                        class="w-full px-space-md py-3 rounded-lg bg-surface-container-low text-on-surface font-body-md text-body-md placeholder:text-secondary/70 focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary shadow-inner transition-all"
                        id="video-title"
                        name="title"
                        required
                        placeholder="Contoh: Showreel Animasi 3D 2026 atau Turntable Karakter..."
                        type="text"
                    >
                </div>

                <!-- Urutan & Status Aktif -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
                    <div class="flex flex-col gap-space-xs">
                        <label class="font-label-sm text-label-sm text-on-surface font-semibold" for="video-sort-order">Urutan Tampil</label>
                        <input
                            id="video-sort-order"
                            name="sort_order"
                            type="number"
                            min="0"
                            value="1"
                            class="w-full px-space-md py-2.5 rounded-lg bg-surface-container-low text-on-surface font-mono font-bold focus:outline-none focus:ring-2 focus:ring-primary"
                        >
                    </div>
                    <div class="flex items-center justify-between p-3 rounded-lg bg-surface-container-low mt-auto">
                        <div>
                            <div class="font-label-sm text-label-sm font-bold text-on-surface">Status Tampil</div>
                            <div id="slide-active-text" class="text-[11px] text-secondary">Aktif di Hero Publik</div>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input id="video-is-active" name="is_active" type="checkbox" checked class="sr-only peer" onchange="document.getElementById('slide-active-text').textContent = this.checked ? 'Aktif di Hero Publik' : 'Nonaktif (Draf)'">
                            <div class="w-11 h-6 bg-surface-container-highest rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                        </label>
                    </div>
                </div>

                <!-- Area Upload Video -->
                <div class="flex flex-col gap-space-xs">
                    <label class="font-label-lg text-label-lg text-on-surface font-semibold flex items-center gap-1" for="video-file-input">
                        Berkas Video <span id="video-required-star" class="text-primary font-bold">*</span>
                    </label>

                    <div class="group relative w-full rounded-xl border-2 border-dashed border-outline-variant/50 hover:border-primary bg-surface-container-low/70 hover:bg-surface-container-low p-space-lg flex flex-col items-center justify-center text-center cursor-pointer transition-all">
                        <input
                            id="video-file-input"
                            name="video_file"
                            accept="video/mp4,video/webm,video/quicktime"
                            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                            type="file"
                            onchange="handleVideoFileSelect(this)"
                        >
                        <div class="w-12 h-12 rounded-full bg-primary-fixed flex items-center justify-center text-primary group-hover:scale-105 transition-transform mb-space-xs shadow-sm">
                            <span class="material-symbols-outlined text-[24px]">cloud_upload</span>
                        </div>
                        <div class="flex items-center gap-1 flex-wrap justify-center">
                            <span class="font-label-lg text-label-lg text-on-surface font-bold">Tarik &amp; lepas file video di sini</span>
                            <span class="font-body-md text-body-md text-secondary">atau</span>
                            <span class="font-label-lg text-label-lg text-primary font-bold hover:underline">telusuri berkas</span>
                        </div>
                        <span class="font-label-sm text-label-sm text-secondary mt-1">
                            MP4, WebM, atau MOV (Maksimal 250 MB)
                        </span>
                    </div>

                    <!-- Preview File Terpilih -->
                    <div id="video-file-preview" class="hidden p-space-md rounded-lg bg-surface-container-low flex flex-col gap-space-xs mt-space-xs">
                        <div class="flex items-center justify-between gap-space-sm">
                            <div class="flex items-center gap-space-sm min-w-0">
                                <div class="w-10 h-10 rounded-lg bg-secondary-container text-on-secondary-fixed flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-[22px]">video_file</span>
                                </div>
                                <div class="flex flex-col min-w-0">
                                    <span id="video-file-name" class="font-label-lg text-label-lg text-on-surface font-semibold truncate">-</span>
                                    <div class="flex items-center gap-space-xs text-secondary font-label-sm text-label-sm">
                                        <span id="video-file-size">-</span>
                                        <span>&bull;</span>
                                        <span class="text-tertiary flex items-center gap-0.5">
                                            <span class="material-symbols-outlined text-[14px]">check_circle</span> Siap diunggah
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <button
                                aria-label="Hapus file"
                                onclick="clearVideoFile()"
                                class="w-8 h-8 rounded-lg flex items-center justify-center text-secondary hover:text-error hover:bg-error-container/30 transition-colors cursor-pointer shrink-0"
                                type="button"
                            >
                                <span class="material-symbols-outlined text-[18px]">delete</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="pt-space-sm flex items-center justify-end gap-space-sm border-t border-surface-container">
                    <button
                        onclick="toggleVideoModal(false)"
                        class="px-space-lg py-2.5 rounded-lg bg-surface-container text-on-surface hover:bg-surface-container-high font-label-lg text-label-lg transition-colors cursor-pointer"
                        type="button"
                    >
                        Batal
                    </button>
                    <button
                        id="slide-submit-btn"
                        class="flex items-center gap-space-xs px-space-lg py-2.5 rounded-lg bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg shadow-sm hover:shadow transition-all cursor-pointer"
                        type="submit"
                    >
                        <span class="material-symbols-outlined text-[18px]">publish</span>
                        <span id="slide-submit-label">Unggah &amp; Simpan Slide</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL PRATINJAU VIDEO -->
    <div id="modal-preview-video" aria-modal="true" role="dialog" class="hidden fixed inset-0 z-50 bg-black/75 backdrop-blur-sm flex items-center justify-center p-4" onclick="if(event.target===this) closeVideoPreviewModal()">
        <div class="w-full max-w-4xl bg-surface-container-lowest rounded-2xl overflow-hidden shadow-2xl">
            <div class="px-5 py-3.5 border-b border-surface-container flex items-center justify-between">
                <h3 id="preview-video-title" class="font-title-md text-title-md font-bold text-on-surface truncate">Pratinjau Video</h3>
                <button onclick="closeVideoPreviewModal()" type="button" class="p-1.5 rounded-lg hover:bg-surface-container text-secondary cursor-pointer">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>
            <div class="aspect-video bg-black">
                <video id="preview-video-player" class="w-full h-full object-contain" controls playsinline></video>
            </div>
        </div>
    </div>

    <!-- MODAL KONFIRMASI HAPUS -->
    <div id="modal-delete-slide" aria-modal="true" role="dialog" class="hidden fixed inset-0 z-50 flex items-center justify-center px-4 bg-slate-900/50 backdrop-blur-sm">
        <div class="w-full max-w-sm bg-surface-container-lowest rounded-2xl shadow-xl p-6 text-center space-y-4">
            <div class="w-12 h-12 mx-auto rounded-full bg-error-container text-error flex items-center justify-center">
                <span class="material-symbols-outlined text-[26px]">delete_forever</span>
            </div>
            <div class="space-y-1">
                <h3 class="font-title-lg text-title-lg font-bold text-on-surface">Hapus Slide Video?</h3>
                <p id="delete-slide-label" class="font-body-md text-body-md text-on-surface-variant"></p>
            </div>
            <div class="flex items-center gap-2.5 pt-2">
                <button onclick="closeDeleteSlideModal()" type="button" class="flex-1 py-2.5 px-4 rounded-xl bg-surface-container-low hover:bg-surface-container text-on-surface font-label-lg text-label-lg font-semibold cursor-pointer">Batal</button>
                <button onclick="confirmDeleteSlide()" type="button" class="flex-1 py-2.5 px-4 rounded-xl bg-error hover:opacity-90 text-on-error font-label-lg text-label-lg font-semibold cursor-pointer">Ya, Hapus</button>
            </div>
        </div>
    </div>

    <!-- MODAL POP-UP: BERHASIL -->
    <div id="modal-upload-success" aria-modal="true" role="dialog" class="hidden fixed inset-0 z-50 flex items-center justify-center px-4 bg-slate-900/50 backdrop-blur-sm">
        <div class="w-full max-w-sm bg-surface-container-lowest rounded-2xl shadow-xl p-space-lg text-center space-y-space-md">
            <div class="w-14 h-14 mx-auto rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center">
                <span class="material-symbols-outlined text-[32px]" style="font-variation-settings: 'FILL' 1;">check_circle</span>
            </div>
            <div class="space-y-1">
                <h2 class="font-title-lg text-title-lg font-bold text-on-surface">Slide Video Tersimpan</h2>
                <p id="upload-success-item" class="font-body-md text-body-md text-secondary truncate">-</p>
            </div>
            <div class="flex flex-col gap-space-xs pt-2">
                <a href="{{ route('home') }}" class="w-full py-2.5 px-4 rounded-xl bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg font-semibold transition-colors">Lihat di Showcase</a>
                <button type="button" onclick="closeSimpleSuccessModal()" class="w-full py-2 px-4 rounded-xl bg-surface-container-low hover:bg-surface-container text-on-surface font-label-lg text-label-lg font-medium transition-colors cursor-pointer">Tutup</button>
            </div>
        </div>
    </div>

    @php
        $dbSlides = \App\Models\HeroSlide::orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn ($s) => [
                'id'         => $s->id,
                'title'      => $s->title,
                'video_path' => $s->video_path,
                'video_url'  => $s->video_url,
                'is_active'  => (bool) $s->is_active,
                'sort_order' => (int) $s->sort_order,
            ])
            ->values();
    @endphp

    <script>
        (function () {
            const CSRF_TOKEN = '{{ csrf_token() }}';
            const ROUTES = {
                store:   '{{ route("admin.slides.store") }}',
                base:    '{{ url("/admin/hero-slides") }}',
                reorder: '{{ route("admin.slides.reorder") }}',
            };

            let slides = @json($dbSlides);
            let currentFilter = 'all';
            let searchQuery = '';
            let editingSlideId = null;
            let pendingDeleteSlideId = null;

            function escapeHtml(str) {
                return String(str ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;');
            }

            function updateSlideStats() {
                const total = slides.length;
                const active = slides.filter(s => s.is_active).length;
                const inactive = total - active;
                const pct = total > 0 ? Math.round((active / total) * 100) : 0;

                document.getElementById('stat-active-slides').textContent = active;
                document.getElementById('stat-total-slides').textContent = total;
                document.getElementById('stat-inactive-slides').textContent = inactive;
                document.getElementById('stat-active-bar').style.width = `${pct}%`;

                document.getElementById('slide-filter-all').textContent = `Semua Media (${total})`;
                document.getElementById('slide-filter-active').textContent = `Tayang Aktif (${active})`;
                document.getElementById('slide-filter-inactive').textContent = `Nonaktif / Draf (${inactive})`;

                const activeCls = 'px-space-md py-space-xs rounded-full bg-primary text-on-primary font-label-sm text-label-sm whitespace-nowrap shadow-sm cursor-pointer';
                const idleCls = 'px-space-md py-space-xs rounded-full bg-surface-container-low text-secondary hover:bg-surface-container hover:text-on-surface font-label-sm text-label-sm whitespace-nowrap transition-colors cursor-pointer';
                document.getElementById('slide-filter-all').className = currentFilter === 'all' ? activeCls : idleCls;
                document.getElementById('slide-filter-active').className = currentFilter === 'active' ? activeCls : idleCls;
                document.getElementById('slide-filter-inactive').className = currentFilter === 'inactive' ? activeCls : idleCls;
            }

            function renderSlidesList() {
                updateSlideStats();
                const container = document.getElementById('slides-list');
                const q = searchQuery.toLowerCase();

                const filtered = slides.filter(s => {
                    const matchFilter = currentFilter === 'all' ||
                        (currentFilter === 'active' && s.is_active) ||
                        (currentFilter === 'inactive' && !s.is_active);
                    const matchQuery = !q || s.title.toLowerCase().includes(q);
                    return matchFilter && matchQuery;
                });

                if (filtered.length === 0) {
                    container.innerHTML = `
                        <div class="bg-surface-container-lowest rounded-xl p-10 text-center shadow-sm space-y-2">
                            <span class="material-symbols-outlined text-[40px] text-secondary">movie</span>
                            <div class="font-title-md text-title-md font-bold text-on-surface">Belum ada slide video</div>
                            <p class="font-body-md text-body-md text-secondary">Klik tombol "Tambah Slideshow / Video" untuk mengunggah video showcase pertama.</p>
                        </div>
                    `;
                    return;
                }

                container.innerHTML = filtered.map((slide, idx) => `
                    <div class="bg-surface-container-lowest p-space-md lg:p-space-lg rounded-xl shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group ${!slide.is_active ? 'opacity-75' : ''}">
                        ${slide.is_active ? '<div class="absolute left-0 top-0 bottom-0 w-1.5 bg-primary"></div>' : ''}
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-center">
                            <div class="lg:col-span-4 relative rounded-lg overflow-hidden aspect-video bg-black shadow-inner">
                                <video class="w-full h-full object-cover" src="${escapeHtml(slide.video_url)}" muted playsinline preload="metadata"></video>
                                <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-transparent to-black/25 flex flex-col justify-between p-space-sm">
                                    <div class="flex items-center justify-between">
                                        <span class="px-space-sm py-0.5 rounded-full ${slide.is_active ? 'bg-primary text-on-primary' : 'bg-secondary-container text-on-secondary-container'} font-label-sm text-[11px] font-bold flex items-center gap-1">
                                            <span class="w-1.5 h-1.5 rounded-full ${slide.is_active ? 'bg-white animate-pulse' : 'bg-secondary'}"></span>
                                            <span>${slide.is_active ? 'AKTIF DI HERO' : 'NONAKTIF'}</span>
                                        </span>
                                        <span class="px-space-sm py-0.5 rounded bg-black/70 text-white font-label-sm text-[11px] font-mono">#${slide.sort_order}</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <button onclick="openVideoPreviewModal('${escapeHtml(slide.title)}', '${escapeHtml(slide.video_url)}')" class="w-10 h-10 rounded-full bg-primary/95 text-on-primary flex items-center justify-center shadow-lg hover:scale-110 transition-transform cursor-pointer" type="button">
                                            <span class="material-symbols-outlined text-[24px]">play_arrow</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="lg:col-span-8 flex flex-col justify-between h-full gap-space-md">
                                <div class="flex flex-col gap-space-xs">
                                    <div class="flex flex-wrap items-center gap-space-sm">
                                        <span class="px-space-sm py-0.5 rounded-full bg-surface-container-high ${slide.is_active ? 'text-primary' : 'text-secondary'} font-label-sm text-label-sm font-bold flex items-center gap-1">
                                            <span class="material-symbols-outlined text-[14px]">${slide.is_active ? 'check_circle' : 'pause_circle'}</span>
                                            <span>${slide.is_active ? 'Tayang di Slideshow Publik' : 'Disembunyikan'}</span>
                                        </span>
                                        <span class="text-secondary font-label-sm text-label-sm">Urutan #${slide.sort_order}</span>
                                    </div>
                                    <h2 class="font-title-lg text-title-lg text-on-surface font-bold">${escapeHtml(slide.title)}</h2>
                                    <div class="text-on-surface-variant font-label-sm text-label-sm font-mono truncate">${escapeHtml(slide.video_path)}</div>
                                </div>
                                <div class="flex flex-wrap items-center justify-between gap-space-xs pt-space-sm border-t border-surface-container">
                                    <div class="flex items-center gap-2">
                                        <button onclick="moveSlideOrder(${slide.id}, -1)" ${idx === 0 ? 'disabled' : ''} class="p-1.5 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface disabled:opacity-40 cursor-pointer" title="Naikkan urutan" type="button">
                                            <span class="material-symbols-outlined text-[18px]">arrow_upward</span>
                                        </button>
                                        <button onclick="moveSlideOrder(${slide.id}, 1)" ${idx === filtered.length - 1 ? 'disabled' : ''} class="p-1.5 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface disabled:opacity-40 cursor-pointer" title="Turunkan urutan" type="button">
                                            <span class="material-symbols-outlined text-[18px]">arrow_downward</span>
                                        </button>
                                        <button type="button" role="switch" aria-checked="${slide.is_active}" onclick="toggleSlideActive(${slide.id})" class="inline-flex items-center gap-2 cursor-pointer ml-2">
                                            <span class="relative inline-flex h-5 w-9 shrink-0 items-center rounded-full transition-colors ${slide.is_active ? 'bg-primary' : 'bg-surface-container-high'}">
                                                <span class="inline-block h-4 w-4 transform rounded-full bg-white shadow transition-transform ${slide.is_active ? 'translate-x-[18px]' : 'translate-x-[2px]'}"></span>
                                            </span>
                                            <span class="font-label-sm text-label-sm font-bold ${slide.is_active ? 'text-primary' : 'text-secondary'}">${slide.is_active ? 'Aktif' : 'Nonaktif'}</span>
                                        </button>
                                    </div>
                                    <div class="flex items-center gap-space-xs">
                                        <button onclick="openVideoPreviewModal('${escapeHtml(slide.title)}', '${escapeHtml(slide.video_url)}')" class="px-space-md py-space-xs rounded-lg bg-surface-container-high text-on-surface hover:bg-surface-container-highest font-label-lg text-label-lg transition-colors flex items-center gap-1 cursor-pointer" type="button">
                                            <span class="material-symbols-outlined text-[16px]">visibility</span>
                                            <span>Pratinjau</span>
                                        </button>
                                        <button onclick="openEditSlideModal(${slide.id})" class="px-space-md py-space-xs rounded-lg bg-primary text-on-primary hover:bg-primary-container font-label-lg text-label-lg transition-colors flex items-center gap-1 shadow-sm cursor-pointer" type="button">
                                            <span class="material-symbols-outlined text-[16px]">edit</span>
                                            <span>Edit</span>
                                        </button>
                                        <button onclick="askDeleteSlide(${slide.id})" class="p-space-xs rounded-lg bg-error-container text-on-error-container hover:bg-error hover:text-on-error transition-colors flex items-center justify-center cursor-pointer" type="button">
                                            <span class="material-symbols-outlined text-[18px]">delete</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `).join('');
            }

            window.setSlideFilter = function (f) {
                currentFilter = f;
                renderSlidesList();
            };

            window.setSlideSearch = function (q) {
                searchQuery = q || '';
                renderSlidesList();
            };

            window.openAddSlideModal = function () {
                editingSlideId = null;
                document.getElementById('modal-video-title').textContent = 'Tambah Slideshow / Video Baru';
                document.getElementById('slide-submit-label').textContent = 'Unggah & Simpan Slide';
                document.getElementById('video-required-star').classList.remove('hidden');
                document.getElementById('video-title').value = '';
                document.getElementById('video-sort-order').value = slides.length + 1;
                document.getElementById('video-is-active').checked = true;
                document.getElementById('slide-active-text').textContent = 'Aktif di Hero Publik';
                clearVideoFile();
                hideSlideError();
                toggleVideoModal(true);
            };

            window.openEditSlideModal = function (id) {
                const slide = slides.find(s => s.id === id);
                if (!slide) return;
                editingSlideId = id;
                document.getElementById('modal-video-title').textContent = 'Edit Slide Video';
                document.getElementById('slide-submit-label').textContent = 'Simpan Perubahan';
                document.getElementById('video-required-star').classList.add('hidden');
                document.getElementById('video-title').value = slide.title;
                document.getElementById('video-sort-order').value = slide.sort_order;
                document.getElementById('video-is-active').checked = slide.is_active;
                document.getElementById('slide-active-text').textContent = slide.is_active ? 'Aktif di Hero Publik' : 'Nonaktif (Draf)';
                clearVideoFile();
                hideSlideError();
                toggleVideoModal(true);
            };

            window.toggleVideoModal = function (show) {
                const modal = document.getElementById('modal-tambah-video');
                if (modal) modal.classList.toggle('hidden', !show);
            };

            window.handleVideoFileSelect = function (input) {
                const preview = document.getElementById('video-file-preview');
                const nameEl = document.getElementById('video-file-name');
                const sizeEl = document.getElementById('video-file-size');
                if (input && input.files && input.files.length > 0) {
                    const file = input.files[0];
                    nameEl.textContent = file.name;
                    sizeEl.textContent = (file.size / (1024 * 1024)).toFixed(1) + ' MB';
                    preview.classList.remove('hidden');
                }
            };

            window.clearVideoFile = function () {
                const input = document.getElementById('video-file-input');
                const preview = document.getElementById('video-file-preview');
                if (input) input.value = '';
                if (preview) preview.classList.add('hidden');
            };

            function showSlideError(msg) {
                const el = document.getElementById('slide-form-error');
                el.textContent = msg;
                el.classList.remove('hidden');
            }
            function hideSlideError() {
                document.getElementById('slide-form-error').classList.add('hidden');
            }

            window.submitVideoUpload = async function (e) {
                e.preventDefault();
                hideSlideError();

                const title = document.getElementById('video-title').value.trim();
                const fileInput = document.getElementById('video-file-input');
                const isActive = document.getElementById('video-is-active').checked;
                const sortOrder = document.getElementById('video-sort-order').value || 1;

                if (!title) {
                    showSlideError('Judul slide wajib diisi.');
                    return;
                }
                if (!editingSlideId && (!fileInput.files || fileInput.files.length === 0)) {
                    showSlideError('Silakan pilih berkas video MP4/WebM/MOV terlebih dahulu.');
                    return;
                }

                const formData = new FormData();
                formData.append('title', title);
                formData.append('is_active', isActive ? '1' : '0');
                formData.append('sort_order', sortOrder);
                if (fileInput.files && fileInput.files[0]) {
                    formData.append('video_file', fileInput.files[0]);
                }

                let url = ROUTES.store;
                if (editingSlideId) {
                    url = `${ROUTES.base}/${editingSlideId}`;
                    formData.append('_method', 'PUT');
                }

                const btn = document.getElementById('slide-submit-btn');
                btn.disabled = true;

                try {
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
                        showSlideError(firstErr || json.message || 'Gagal mengunggah video.');
                        return;
                    }

                    if (editingSlideId) {
                        const idx = slides.findIndex(s => s.id === editingSlideId);
                        if (idx !== -1 && json.data) slides[idx] = json.data;
                    } else if (json.data) {
                        slides.push(json.data);
                    }
                    slides.sort((a, b) => a.sort_order - b.sort_order || a.id - b.id);
                    renderSlidesList();
                    toggleVideoModal(false);
                    showSimpleSuccessModal(title);
                } finally {
                    btn.disabled = false;
                }
            };

            window.toggleSlideActive = async function (id) {
                const res = await fetch(`${ROUTES.base}/${id}/toggle`, {
                    method: 'PATCH',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });
                if (res.ok) {
                    const target = slides.find(s => s.id === id);
                    if (target) target.is_active = !target.is_active;
                    renderSlidesList();
                }
            };

            window.moveSlideOrder = function (id, delta) {
                const idx = slides.findIndex(s => s.id === id);
                const targetIdx = idx + delta;
                if (idx < 0 || targetIdx < 0 || targetIdx >= slides.length) return;
                const [item] = slides.splice(idx, 1);
                slides.splice(targetIdx, 0, item);
                slides.forEach((s, i) => s.sort_order = i + 1);
                renderSlidesList();
            };

            window.saveSlidesOrder = async function () {
                const res = await fetch(ROUTES.reorder, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: JSON.stringify({ order: slides.map(s => s.id) }),
                });
                if (res.ok) {
                    showSimpleSuccessModal('Urutan slide video diperbarui');
                }
            };

            window.askDeleteSlide = function (id) {
                const s = slides.find(x => x.id === id);
                if (!s) return;
                pendingDeleteSlideId = id;
                document.getElementById('delete-slide-label').textContent = `"${s.title}" akan dihapus permanen.`;
                document.getElementById('modal-delete-slide').classList.remove('hidden');
            };

            window.closeDeleteSlideModal = function () {
                pendingDeleteSlideId = null;
                document.getElementById('modal-delete-slide').classList.add('hidden');
            };

            window.confirmDeleteSlide = async function () {
                if (!pendingDeleteSlideId) return;
                const id = pendingDeleteSlideId;
                const res = await fetch(`${ROUTES.base}/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });
                if (res.ok) {
                    slides = slides.filter(s => s.id !== id);
                    closeDeleteSlideModal();
                    renderSlidesList();
                }
            };

            window.openVideoPreviewModal = function (title, url) {
                document.getElementById('preview-video-title').textContent = title;
                const player = document.getElementById('preview-video-player');
                player.src = url;
                document.getElementById('modal-preview-video').classList.remove('hidden');
                player.play().catch(() => {});
            };

            window.closeVideoPreviewModal = function () {
                const player = document.getElementById('preview-video-player');
                player.pause();
                player.src = '';
                document.getElementById('modal-preview-video').classList.add('hidden');
            };

            window.showSimpleSuccessModal = function (itemName) {
                document.getElementById('upload-success-item').textContent = itemName;
                document.getElementById('modal-upload-success').classList.remove('hidden');
            };

            window.closeSimpleSuccessModal = function () {
                document.getElementById('modal-upload-success').classList.add('hidden');
            };

            const navbarSearch = document.querySelector('header input[type="search"], header input[type="text"]');
            if (navbarSearch) {
                navbarSearch.addEventListener('input', e => setSlideSearch(e.target.value));
            }

            renderSlidesList();
        })();
    </script>
</div>
