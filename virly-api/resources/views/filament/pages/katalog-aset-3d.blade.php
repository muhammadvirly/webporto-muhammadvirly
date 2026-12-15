<div class="bg-surface font-body-md text-body-md text-on-surface antialiased min-h-screen overflow-x-clip">
    {{-- SIDEBAR --}}
    @include('partials.admin.sidebar')

    {{-- MAIN CONTENT AREA --}}
    <div class="pl-0 lg:pl-72 flex flex-col min-h-screen min-w-0 max-w-full">
        {{-- NAVBAR --}}
        @include('partials.admin.navbar', [
            'searchPlaceholder' => 'Cari nama aset 3D atau kategori...',
        ])

        <main class="w-full pt-24 px-space-lg py-space-lg bg-surface flex-1">
            <div class="flex flex-col w-full gap-space-lg">
                {{-- Header Halaman --}}
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-space-md">
                    <div class="space-y-space-xs">
                        <nav class="flex items-center gap-space-xs font-label-sm text-label-sm text-secondary">
                            <a href="{{ url('/admin') }}" class="hover:text-on-surface transition-colors">Dashboard Admin</a>
                            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                            <span class="text-primary font-bold">Katalog Aset 3D</span>
                        </nav>
                        <h1 class="font-headline-md text-headline-md font-bold text-on-surface tracking-tight">Katalog &amp; Repositori Aset 3D</h1>
                        <p class="font-body-md text-body-md text-secondary max-w-2xl">
                            Kelola seluruh model 3D (Karakter, Property/Prop, Environment, dan Kendaraan/Senjata) dengan tampilan Gambar atau Live Sketchfab.
                        </p>
                    </div>
                    <div class="flex items-center gap-space-sm self-start md:self-auto">
                        <button
                            onclick="openAddAssetModal()"
                            class="px-space-lg py-space-sm rounded-lg bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg shadow-md transition-all flex items-center gap-space-xs cursor-pointer"
                            type="button"
                        >
                            <span class="material-symbols-outlined text-[20px]">add</span>
                            <span>Tambah Aset 3D</span>
                        </button>
                    </div>
                </div>

                {{-- Stat Cards Kategori (4 Kategori + Semua + Nonaktif) --}}
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-space-sm" id="category-stat-cards">
                    <div class="category-stat-card cursor-pointer bg-surface-container-lowest p-space-md rounded-xl shadow-sm border-2 border-primary ring-2 ring-primary/20 flex items-center justify-between transition-all hover:shadow-md" data-category="all" onclick="filterByCategory('all')">
                        <div>
                            <div class="font-label-sm text-[11px] uppercase font-semibold text-primary">Semua Aset</div>
                            <div id="stat-cat-all" class="font-headline-sm text-headline-sm font-bold text-on-surface mt-0.5">0</div>
                        </div>
                        <div class="w-9 h-9 rounded-lg bg-primary-fixed flex items-center justify-center text-primary">
                            <span class="material-symbols-outlined text-[20px]">view_in_ar</span>
                        </div>
                    </div>

                    <div class="category-stat-card cursor-pointer bg-surface-container-lowest p-space-md rounded-xl shadow-sm border-l-4 border-tertiary flex items-center justify-between transition-all hover:shadow-md" data-category="Karakter" onclick="filterByCategory('Karakter')">
                        <div>
                            <div class="font-label-sm text-[11px] uppercase font-semibold text-on-surface-variant">Karakter</div>
                            <div id="stat-cat-karakter" class="font-headline-sm text-headline-sm font-bold text-on-surface mt-0.5">0</div>
                        </div>
                        <div class="w-9 h-9 rounded-lg bg-tertiary-fixed flex items-center justify-center text-tertiary">
                            <span class="material-symbols-outlined text-[20px]">accessibility_new</span>
                        </div>
                    </div>

                    <div class="category-stat-card cursor-pointer bg-surface-container-lowest p-space-md rounded-xl shadow-sm border-l-4 border-secondary flex items-center justify-between transition-all hover:shadow-md" data-category="Property/Prop" onclick="filterByCategory('Property/Prop')">
                        <div>
                            <div class="font-label-sm text-[11px] uppercase font-semibold text-on-surface-variant">Property/Prop</div>
                            <div id="stat-cat-prop" class="font-headline-sm text-headline-sm font-bold text-on-surface mt-0.5">0</div>
                        </div>
                        <div class="w-9 h-9 rounded-lg bg-surface-container-high flex items-center justify-center text-secondary">
                            <span class="material-symbols-outlined text-[20px]">cottage</span>
                        </div>
                    </div>

                    <div class="category-stat-card cursor-pointer bg-surface-container-lowest p-space-md rounded-xl shadow-sm border-l-4 border-emerald-600 flex items-center justify-between transition-all hover:shadow-md" data-category="Environment" onclick="filterByCategory('Environment')">
                        <div>
                            <div class="font-label-sm text-[11px] uppercase font-semibold text-on-surface-variant">Environment</div>
                            <div id="stat-cat-env" class="font-headline-sm text-headline-sm font-bold text-on-surface mt-0.5">0</div>
                        </div>
                        <div class="w-9 h-9 rounded-lg bg-emerald-100 flex items-center justify-center text-emerald-700">
                            <span class="material-symbols-outlined text-[20px]">landscape</span>
                        </div>
                    </div>

                    <div class="category-stat-card cursor-pointer bg-surface-container-lowest p-space-md rounded-xl shadow-sm border-l-4 border-rose-500 flex items-center justify-between transition-all hover:shadow-md" data-category="Kendaraan/Senjata" onclick="filterByCategory('Kendaraan/Senjata')">
                        <div>
                            <div class="font-label-sm text-[11px] uppercase font-semibold text-on-surface-variant">Kendaraan/Senjata</div>
                            <div id="stat-cat-kendaraan" class="font-headline-sm text-headline-sm font-bold text-on-surface mt-0.5">0</div>
                        </div>
                        <div class="w-9 h-9 rounded-lg bg-rose-100 flex items-center justify-center text-rose-700">
                            <span class="material-symbols-outlined text-[20px]">directions_car</span>
                        </div>
                    </div>

                    <div class="category-stat-card cursor-pointer bg-surface-container-lowest p-space-md rounded-xl shadow-sm border-l-4 border-amber-500 flex items-center justify-between transition-all hover:shadow-md" data-category="draft" onclick="filterByCategory('draft')">
                        <div>
                            <div class="font-label-sm text-[11px] uppercase font-semibold text-on-surface-variant">Nonaktif</div>
                            <div id="stat-cat-draft" class="font-headline-sm text-headline-sm font-bold text-on-surface mt-0.5">0</div>
                        </div>
                        <div class="w-9 h-9 rounded-lg bg-amber-100 flex items-center justify-center text-amber-700">
                            <span class="material-symbols-outlined text-[20px]">drafts</span>
                        </div>
                    </div>
                </div>

                {{-- Filter & Pencarian --}}
                <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-space-md">
                    <div class="flex flex-1 flex-col sm:flex-row items-center gap-space-sm">
                        <div class="relative w-full sm:w-80">
                            <span class="material-symbols-outlined absolute left-space-sm top-1/2 -translate-y-1/2 text-secondary text-[18px]">search</span>
                            <input id="asset-search-input" oninput="setAssetSearch(this.value)" class="w-full pl-9 pr-space-md py-space-xs rounded-lg bg-surface-container-low text-on-surface font-body-md text-body-md placeholder:text-secondary focus:outline-none focus:bg-surface-container-lowest transition-all" placeholder="Cari nama aset atau deskripsi..." type="text">
                        </div>
                        <div class="flex items-center gap-space-xs w-full sm:w-auto">
                            <select id="kategori-select-filter" onchange="filterByCategory(this.value)" class="w-full sm:w-auto px-space-md py-space-xs rounded-lg bg-surface-container-low text-on-surface font-label-lg text-label-lg focus:outline-none cursor-pointer">
                                <option value="all">Kategori: Semua</option>
                                <option value="Karakter">Kategori: Karakter</option>
                                <option value="Property/Prop">Kategori: Property/Prop</option>
                                <option value="Environment">Kategori: Environment</option>
                                <option value="Kendaraan/Senjata">Kategori: Kendaraan/Senjata</option>
                                <option value="draft">Status: Nonaktif</option>
                            </select>
                            <select id="mode-select-filter" onchange="setAssetModeFilter(this.value)" class="w-full sm:w-auto px-space-md py-space-xs rounded-lg bg-surface-container-low text-on-surface font-label-lg text-label-lg focus:outline-none cursor-pointer">
                                <option value="all">Mode: Semua</option>
                                <option value="image">Mode: Gambar</option>
                                <option value="sketchfab">Mode: Sketchfab 3D</option>
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Grid Kartu Aset 3D (Dinamis dari Database assets_3d) --}}
                <div id="asset-card-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-space-lg"></div>

                {{-- Indikator Jumlah --}}
                <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col sm:flex-row items-center justify-between gap-space-md">
                    <div id="filter-count-indicator" class="font-body-md text-label-lg text-on-surface-variant">
                        Menampilkan <span class="font-semibold text-on-surface" id="count-visible">0</span> dari <span class="font-semibold text-on-surface" id="count-total">0</span> aset (<span class="text-primary font-semibold" id="current-category-label">Semua Kategori</span>)
                    </div>
                </div>
            </div>
        </main>
    </div>

    {{-- MODAL 1: Tambah / Edit Aset 3D --}}
    <div
        id="modal-tambah-aset"
        aria-modal="true"
        role="dialog"
        aria-labelledby="modal-aset-title"
        class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4 sm:p-6 overflow-y-auto"
    >
        <div class="max-w-3xl w-full bg-surface-container-lowest rounded-2xl shadow-2xl border border-outline-variant/40 overflow-hidden my-auto max-h-[92vh] flex flex-col">
            <!-- Header Modal -->
            <div class="px-space-lg py-space-md bg-surface-container-lowest border-b border-surface-container-high flex items-start justify-between gap-space-md">
                <div class="space-y-1">
                    <h2 id="modal-aset-title" class="font-title-lg text-title-lg font-bold text-on-surface tracking-tight">Tambah Aset 3D Baru</h2>
                </div>
                <button
                    onclick="toggleAssetModal(false)"
                    class="p-1.5 rounded-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-colors cursor-pointer"
                    title="Tutup Modal"
                    type="button"
                >
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>

            <!-- Body Modal -->
            <form id="asset-form" onsubmit="submitAssetUpload(event)" class="flex-1 overflow-y-auto flex flex-col">
                <div class="flex-1 overflow-y-auto p-space-lg space-y-space-md">
                    <div id="asset-form-error" class="hidden p-3 rounded-lg bg-error-container text-on-error-container text-xs font-medium"></div>

                    <!-- Kategori (4 Kategori Wajib) -->
                    <div class="space-y-1.5">
                        <label class="font-label-sm text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">Kategori Aset 3D *</label>
                        <div id="kategori-modal-options" class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                            <label class="kategori-modal-option flex items-center gap-2 p-2.5 rounded-xl border border-primary bg-primary/10 text-primary cursor-pointer select-none font-label-sm text-label-sm font-semibold transition-all">
                                <input checked class="accent-primary w-4 h-4 shrink-0" name="category" type="radio" value="Karakter" onchange="switchAssetCategory(this.value)">
                                <span>Karakter</span>
                            </label>
                            <label class="kategori-modal-option flex items-center gap-2 p-2.5 rounded-xl border border-surface-container-high bg-surface-container-low text-on-surface-variant hover:bg-surface-container cursor-pointer select-none font-label-sm text-label-sm transition-all">
                                <input class="accent-primary w-4 h-4 shrink-0" name="category" type="radio" value="Property/Prop" onchange="switchAssetCategory(this.value)">
                                <span>Property/Prop</span>
                            </label>
                            <label class="kategori-modal-option flex items-center gap-2 p-2.5 rounded-xl border border-surface-container-high bg-surface-container-low text-on-surface-variant hover:bg-surface-container cursor-pointer select-none font-label-sm text-label-sm transition-all">
                                <input class="accent-primary w-4 h-4 shrink-0" name="category" type="radio" value="Environment" onchange="switchAssetCategory(this.value)">
                                <span>Environment</span>
                            </label>
                            <label class="kategori-modal-option flex items-center gap-2 p-2.5 rounded-xl border border-surface-container-high bg-surface-container-low text-on-surface-variant hover:bg-surface-container cursor-pointer select-none font-label-sm text-label-sm transition-all">
                                <input class="accent-primary w-4 h-4 shrink-0" name="category" type="radio" value="Kendaraan/Senjata" onchange="switchAssetCategory(this.value)">
                                <span>Kendaraan/Senjata</span>
                            </label>
                        </div>
                    </div>

                    <!-- Nama & Deskripsi -->
                    <div class="grid grid-cols-1 gap-space-sm">
                        <div class="space-y-1">
                            <label class="font-label-sm text-label-sm font-semibold text-on-surface" for="modal-asset-name">Nama Aset 3D <span class="text-primary">*</span></label>
                            <input
                                id="modal-asset-name"
                                name="name"
                                required
                                class="w-full px-space-md py-space-xs rounded-lg bg-surface-container-low text-on-surface font-body-md text-body-md border border-outline-variant/40 focus:outline-none focus:ring-2 focus:ring-primary/20"
                                placeholder="cth: Datuk Katumanggungan - Tokoh Tetua Adat"
                                type="text"
                            >
                        </div>
                        <div class="space-y-1">
                            <div class="flex items-center justify-between">
                                <label class="font-label-sm text-label-sm font-semibold text-on-surface" for="modal-asset-desc">Deskripsi Aset (Opsional)</label>
                                <span id="modal-desc-counter" class="font-label-sm text-[11px] text-on-surface-variant font-mono">0/240 karakter</span>
                            </div>
                            <textarea
                                id="modal-asset-desc"
                                name="description"
                                maxlength="240"
                                oninput="updateDescCounter(this)"
                                class="w-full px-space-md py-space-xs rounded-lg bg-surface-container-low text-on-surface font-body-md text-body-md border border-outline-variant/40 focus:outline-none focus:ring-2 focus:ring-primary/20 resize-none"
                                placeholder="Deskripsi singkat topologi, tekstur PBR, atau spesifikasi model 3D..."
                                rows="2"
                            ></textarea>
                        </div>
                    </div>

                    <!-- Pilihan Mode Tampilan Aset 3D -->
                    <div class="space-y-2">
                        <label class="font-label-sm text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant block">
                            Mode Tampilan Aset 3D di Portofolio
                        </label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            <label
                                id="display-mode-option-image"
                                class="flex items-start gap-3 p-3 rounded-xl border-2 border-primary bg-primary/10 text-primary cursor-pointer select-none transition-all"
                            >
                                <input
                                    checked
                                    class="accent-primary w-4 h-4 mt-0.5 shrink-0"
                                    name="display_mode"
                                    type="radio"
                                    value="image"
                                    onchange="switchAssetDisplayMode('image')"
                                >
                                <div class="min-w-0">
                                    <div class="font-label-sm text-label-sm font-bold text-primary flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[18px]">image</span>
                                        <span>Gambar (image)</span>
                                    </div>
                                    <p class="font-label-sm text-[11px] text-on-surface-variant mt-0.5">Unggah file gambar aset tanpa embed 3D interaktif.</p>
                                </div>
                            </label>

                            <label
                                id="display-mode-option-sketchfab"
                                class="flex items-start gap-3 p-3 rounded-xl border border-surface-container-high bg-surface-container-low text-on-surface-variant hover:bg-surface-container cursor-pointer select-none transition-all"
                            >
                                <input
                                    class="accent-primary w-4 h-4 mt-0.5 shrink-0"
                                    name="display_mode"
                                    type="radio"
                                    value="sketchfab"
                                    onchange="switchAssetDisplayMode('sketchfab')"
                                >
                                <div class="min-w-0">
                                    <div class="font-label-sm text-label-sm font-bold text-on-surface flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[18px]">view_in_ar</span>
                                        <span>Sketchfab Live 3D (sketchfab)</span>
                                    </div>
                                    <p class="font-label-sm text-[11px] text-on-surface-variant mt-0.5">Menampilkan model 3D interaktif langsung via UID/URL Sketchfab.</p>
                                </div>
                            </label>
                        </div>

                        <!-- Upload File Gambar (Mode image) -->
                        <div id="panel-mode-image" class="pt-1 space-y-1.5">
                            <label class="font-label-sm text-label-sm font-semibold text-on-surface" for="modal-image-file">Upload Gambar Aset <span id="asset-image-req" class="text-primary">*</span></label>
                            <label
                                for="modal-image-file"
                                class="flex flex-col items-center justify-center gap-1.5 p-4 rounded-xl border-2 border-dashed border-outline-variant/50 hover:border-primary bg-surface-container-low/60 hover:bg-primary/5 transition-colors cursor-pointer text-center"
                            >
                                <input
                                    id="modal-image-file"
                                    name="image_file"
                                    type="file"
                                    accept="image/png,image/jpeg,image/webp"
                                    class="sr-only"
                                    onchange="handleAssetImageFile(this)"
                                >
                                <span class="material-symbols-outlined text-[28px] text-secondary">upload_file</span>
                                <span class="font-label-sm text-label-sm font-semibold text-on-surface">Pilih File Gambar (PNG, JPG, WEBP)</span>
                                <span id="modal-image-filename" class="font-label-sm text-[11px] text-on-surface-variant font-mono">Belum ada file dipilih</span>
                            </label>
                        </div>

                        <!-- Link Sketchfab (Mode sketchfab) -->
                        <div id="panel-mode-sketchfab" class="hidden pt-1 space-y-1">
                            <label class="font-label-sm text-label-sm font-semibold text-on-surface" for="modal-sketchfab-url">Sketchfab Model UID / URL Embed <span class="text-primary">*</span></label>
                            <div class="relative flex items-center">
                                <span class="material-symbols-outlined absolute left-space-sm text-on-surface-variant text-[18px]">link</span>
                                <input
                                    id="modal-sketchfab-url"
                                    name="sketchfab_uid"
                                    class="w-full pl-9 pr-space-md py-space-xs rounded-lg bg-surface-container-low text-on-surface font-body-md text-body-md border border-outline-variant/40 focus:outline-none focus:ring-2 focus:ring-primary/20 font-mono text-[13px]"
                                    placeholder="https://sketchfab.com/3d-models/... atau UID 32 karakter"
                                    type="text"
                                >
                            </div>
                        </div>
                    </div>

                    <!-- Urutan & Status Tampil -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-sm pt-1">
                        <div class="space-y-1">
                            <label class="font-label-sm text-label-sm font-semibold text-on-surface" for="modal-asset-sort">Urutan Tampil</label>
                            <input id="modal-asset-sort" name="sort_order" type="number" min="0" value="1" class="w-full px-space-md py-space-xs rounded-lg bg-surface-container-low text-on-surface font-mono font-bold border border-outline-variant/40">
                        </div>
                        <div class="flex items-center justify-between p-3 rounded-lg bg-surface-container-low mt-auto">
                            <div>
                                <div class="font-label-sm text-label-sm font-bold text-on-surface">Tampilkan di Publik</div>
                                <div class="text-[11px] text-on-surface-variant">Aktif di katalog portofolio</div>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input id="modal-asset-active" name="is_active" type="checkbox" checked class="sr-only peer">
                                <div class="w-11 h-6 bg-surface-container-highest rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Footer Modal -->
                <div class="px-space-lg py-space-sm bg-surface-container-low border-t border-surface-container-high flex flex-col sm:flex-row items-center justify-between gap-space-sm">
                    <div class="flex items-center gap-1.5 text-on-surface-variant font-label-sm text-label-sm">
                        <span class="material-symbols-outlined text-[16px] text-emerald-700">check_circle</span>
                        <span>Tersimpan langsung ke database MySQL</span>
                    </div>
                    <div class="flex items-center gap-space-xs w-full sm:w-auto justify-end">
                        <button
                            onclick="toggleAssetModal(false)"
                            class="px-space-md py-space-xs rounded-lg border border-outline-variant/40 hover:bg-surface-container text-on-surface-variant hover:text-on-surface font-label-lg text-label-lg transition-colors cursor-pointer"
                            type="button"
                        >
                            Batal
                        </button>
                        <button
                            id="asset-submit-btn"
                            class="px-space-md py-space-xs rounded-lg bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg shadow-sm transition-all flex items-center gap-1.5 cursor-pointer"
                            type="submit"
                        >
                            <span class="material-symbols-outlined text-[18px]">cloud_upload</span>
                            <span id="asset-submit-label">Simpan Aset 3D</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL INSPEKSI 3D / GAMBAR --}}
    <div id="modal-inspect-asset" aria-modal="true" role="dialog" class="hidden fixed inset-0 z-50 bg-black/75 backdrop-blur-sm flex items-center justify-center p-4" onclick="if(event.target===this) closeInspectAssetModal()">
        <div class="w-full max-w-4xl bg-surface-container-lowest rounded-2xl overflow-hidden shadow-2xl">
            <div class="px-5 py-3.5 border-b border-surface-container flex items-center justify-between">
                <h3 id="inspect-asset-title" class="font-title-md text-title-md font-bold text-on-surface truncate">Inspeksi Aset 3D</h3>
                <button onclick="closeInspectAssetModal()" type="button" class="p-1.5 rounded-lg hover:bg-surface-container text-secondary cursor-pointer">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>
            <div id="inspect-asset-stage" class="aspect-video bg-black flex items-center justify-center"></div>
        </div>
    </div>

    {{-- MODAL KONFIRMASI HAPUS --}}
    <div id="modal-delete-asset" aria-modal="true" role="dialog" class="hidden fixed inset-0 z-50 flex items-center justify-center px-4 bg-slate-900/50 backdrop-blur-sm">
        <div class="w-full max-w-sm bg-surface-container-lowest rounded-2xl shadow-xl p-6 text-center space-y-4">
            <div class="w-12 h-12 mx-auto rounded-full bg-error-container text-error flex items-center justify-center">
                <span class="material-symbols-outlined text-[26px]">delete_forever</span>
            </div>
            <div class="space-y-1">
                <h3 class="font-title-lg text-title-lg font-bold text-on-surface">Hapus Aset 3D?</h3>
                <p id="delete-asset-label" class="font-body-md text-body-md text-on-surface-variant"></p>
            </div>
            <div class="flex items-center gap-2.5 pt-2">
                <button onclick="closeDeleteAssetModal()" type="button" class="flex-1 py-2.5 px-4 rounded-xl bg-surface-container-low hover:bg-surface-container text-on-surface font-label-lg text-label-lg font-semibold cursor-pointer">Batal</button>
                <button onclick="confirmDeleteAsset()" type="button" class="flex-1 py-2.5 px-4 rounded-xl bg-error hover:opacity-90 text-on-error font-label-lg text-label-lg font-semibold cursor-pointer">Ya, Hapus</button>
            </div>
        </div>
    </div>

    {{-- MODAL POP-UP: BERHASIL --}}
    <div id="modal-asset-upload-success" aria-modal="true" role="dialog" class="hidden fixed inset-0 z-50 flex items-center justify-center px-4 bg-slate-900/50 backdrop-blur-sm">
        <div class="w-full max-w-sm bg-surface-container-lowest rounded-2xl shadow-xl p-space-lg text-center space-y-space-md">
            <div class="w-14 h-14 mx-auto rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center">
                <span class="material-symbols-outlined text-[32px]" style="font-variation-settings: 'FILL' 1;">check_circle</span>
            </div>
            <div class="space-y-1">
                <h2 class="font-title-lg text-title-lg font-bold text-on-surface">Aset 3D Berhasil Disimpan</h2>
                <p id="asset-upload-success-name" class="font-body-md text-body-md text-secondary truncate">-</p>
            </div>
            <div class="flex flex-col gap-space-xs pt-2">
                <a href="{{ route('home') }}#katalog-aset" class="w-full py-2.5 px-4 rounded-xl bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg font-semibold transition-colors">Lihat di Katalog Publik</a>
                <button type="button" onclick="closeAssetUploadSuccessModal()" class="w-full py-2 px-4 rounded-xl bg-surface-container-low hover:bg-surface-container text-on-surface font-label-lg text-label-lg font-medium transition-colors cursor-pointer">Tutup</button>
            </div>
        </div>
    </div>

    @php
        $dbAssets = \App\Models\Asset3d::orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn ($a) => [
                'id'                  => $a->id,
                'name'                => $a->name,
                'category'            => $a->category,
                'description'         => $a->description,
                'display_mode'        => $a->display_mode,
                'image_path'          => $a->image_path,
                'image_url'           => $a->image_url,
                'sketchfab_uid'       => $a->sketchfab_uid,
                'sketchfab_embed_url' => $a->sketchfab_embed_url,
                'is_active'           => (bool) $a->is_active,
                'sort_order'          => (int) $a->sort_order,
            ])
            ->values();
    @endphp

    <script>
        (function () {
            const CSRF_TOKEN = '{{ csrf_token() }}';
            const ROUTES = {
                store: '{{ route("admin.assets.store") }}',
                base:  '{{ url("/admin/assets-3d") }}',
            };

            let assets = @json($dbAssets);
            let currentCategory = 'all';
            let currentMode = 'all';
            let searchQuery = '';
            let editingAssetId = null;
            let pendingDeleteAssetId = null;

            function escapeHtml(str) {
                return String(str ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;');
            }

            function updateCategoryStats() {
                document.getElementById('stat-cat-all').textContent = assets.length;
                document.getElementById('stat-cat-karakter').textContent = assets.filter(a => a.category === 'Karakter').length;
                document.getElementById('stat-cat-prop').textContent = assets.filter(a => a.category === 'Property/Prop').length;
                document.getElementById('stat-cat-env').textContent = assets.filter(a => a.category === 'Environment').length;
                document.getElementById('stat-cat-kendaraan').textContent = assets.filter(a => a.category === 'Kendaraan/Senjata').length;
                document.getElementById('stat-cat-draft').textContent = assets.filter(a => !a.is_active).length;
            }

            function renderAssetsGrid() {
                updateCategoryStats();
                const grid = document.getElementById('asset-card-grid');
                const q = searchQuery.toLowerCase();

                const filtered = assets.filter(a => {
                    const matchCat = currentCategory === 'all'
                        || (currentCategory === 'draft' && !a.is_active)
                        || a.category === currentCategory;
                    const matchMode = currentMode === 'all' || a.display_mode === currentMode;
                    const matchQuery = !q || a.name.toLowerCase().includes(q) || (a.description || '').toLowerCase().includes(q);
                    return matchCat && matchMode && matchQuery;
                });

                document.getElementById('count-visible').textContent = filtered.length;
                document.getElementById('count-total').textContent = assets.length;
                document.getElementById('current-category-label').textContent = currentCategory === 'all' ? 'Semua Kategori' : (currentCategory === 'draft' ? 'Nonaktif' : currentCategory);

                if (filtered.length === 0) {
                    grid.innerHTML = `
                        <div class="col-span-full bg-surface-container-lowest rounded-xl p-10 text-center shadow-sm space-y-2">
                            <span class="material-symbols-outlined text-[40px] text-secondary">view_in_ar</span>
                            <div class="font-title-md text-title-md font-bold text-on-surface">Belum ada aset 3D ditemukan</div>
                            <p class="font-body-md text-body-md text-secondary">Tambahkan model 3D baru menggunakan tombol "Tambah Aset 3D".</p>
                        </div>
                    `;
                    return;
                }

                grid.innerHTML = filtered.map(asset => {
                    const isSketchfab = asset.display_mode === 'sketchfab';
                    const mediaHtml = isSketchfab
                        ? `<div class="w-full h-full bg-gradient-to-tr from-slate-900 via-slate-800 to-orange-950/50 flex flex-col items-center justify-center gap-1.5 text-white">
                                <span class="material-symbols-outlined text-[42px] text-primary">view_in_ar</span>
                                <span class="text-[11px] font-mono text-white/75 px-3 truncate max-w-full">${escapeHtml(asset.sketchfab_uid || 'Sketchfab 3D')}</span>
                           </div>`
                        : (asset.image_url
                            ? `<img alt="${escapeHtml(asset.name)}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" src="${escapeHtml(asset.image_url)}">`
                            : `<div class="w-full h-full bg-slate-900 flex items-center justify-center text-white/50"><span class="material-symbols-outlined text-[42px]">image</span></div>`);

                    return `
                        <div class="asset-item-card bg-surface-container-lowest rounded-xl shadow-sm overflow-hidden hover:shadow-md transition-all flex flex-col group ${!asset.is_active ? 'opacity-75' : ''}">
                            <div class="relative aspect-video w-full overflow-hidden bg-inverse-surface">
                                ${mediaHtml}
                                <div class="absolute top-2 left-2 flex items-center gap-1">
                                    <span class="px-2 py-0.5 rounded-full ${asset.is_active ? 'bg-emerald-500/90 text-white' : 'bg-slate-600/90 text-white'} backdrop-blur-sm font-label-sm text-[11px] font-bold flex items-center gap-1">
                                        <span class="w-1.5 h-1.5 rounded-full bg-white ${asset.is_active ? 'animate-pulse' : ''}"></span>
                                        <span>${asset.is_active ? 'Aktif' : 'Nonaktif'}</span>
                                    </span>
                                </div>
                                <span class="absolute top-2 right-2 px-2 py-0.5 rounded bg-inverse-surface/80 backdrop-blur-sm text-white font-label-sm text-[11px] font-semibold flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[13px] text-tertiary-fixed">${isSketchfab ? 'view_in_ar' : 'image'}</span>
                                    <span>${isSketchfab ? 'Sketchfab' : 'Image'}</span>
                                </span>
                            </div>
                            <div class="p-space-md flex-1 flex flex-col justify-between space-y-space-sm">
                                <div class="space-y-space-xs">
                                    <div class="flex items-center justify-between">
                                        <span class="font-label-sm text-label-sm font-semibold uppercase tracking-wider text-primary">${escapeHtml(asset.category)}</span>
                                        <span class="font-label-sm text-label-sm text-on-surface-variant font-mono">#${asset.sort_order}</span>
                                    </div>
                                    <h3 class="font-title-md text-title-md font-bold text-on-surface group-hover:text-primary transition-colors">${escapeHtml(asset.name)}</h3>
                                    <p class="font-label-sm text-label-sm text-on-surface-variant line-clamp-2">${escapeHtml(asset.description || 'Tidak ada deskripsi tambahan.')}</p>
                                </div>
                                <div class="pt-space-xs border-t border-surface-container flex items-center justify-between">
                                    <label class="flex items-center gap-1.5 cursor-pointer select-none">
                                        <input ${asset.is_active ? 'checked' : ''} onchange="toggleAssetActive(${asset.id})" class="accent-primary rounded w-3.5 h-3.5 cursor-pointer" type="checkbox">
                                        <span class="font-label-sm text-label-sm text-on-surface-variant font-medium">Publikasi</span>
                                    </label>
                                    <div class="flex items-center gap-1">
                                        <button onclick="openEditAssetModal(${asset.id})" class="p-1.5 rounded-md hover:bg-surface-container text-on-surface-variant hover:text-primary transition-colors cursor-pointer" title="Edit Aset" type="button"><span class="material-symbols-outlined text-[18px]">edit</span></button>
                                        <button onclick="openInspectAssetModal(${asset.id})" class="p-1.5 rounded-md hover:bg-surface-container text-on-surface-variant hover:text-tertiary transition-colors cursor-pointer" title="Pratinjau" type="button"><span class="material-symbols-outlined text-[18px]">visibility</span></button>
                                        <button onclick="askDeleteAsset(${asset.id})" class="p-1.5 rounded-md hover:bg-error-container text-on-surface-variant hover:text-error transition-colors cursor-pointer" title="Hapus" type="button"><span class="material-symbols-outlined text-[18px]">delete</span></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                }).join('');
            }

            window.filterByCategory = function (category) {
                currentCategory = category;
                document.querySelectorAll('.category-stat-card').forEach(c => {
                    const sel = c.getAttribute('data-category') === category;
                    c.classList.toggle('border-2', sel);
                    c.classList.toggle('border-primary', sel);
                    c.classList.toggle('ring-2', sel);
                    c.classList.toggle('ring-primary/20', sel);
                    c.classList.toggle('border-l-4', !sel);
                });
                const selectFilter = document.getElementById('kategori-select-filter');
                if (selectFilter) selectFilter.value = category;
                renderAssetsGrid();
            };

            window.setAssetModeFilter = function (mode) {
                currentMode = mode;
                renderAssetsGrid();
            };

            window.setAssetSearch = function (q) {
                searchQuery = q || '';
                renderAssetsGrid();
            };

            window.openAddAssetModal = function () {
                editingAssetId = null;
                document.getElementById('modal-aset-title').textContent = 'Tambah Aset 3D Baru';
                document.getElementById('asset-submit-label').textContent = 'Simpan Aset 3D';
                document.getElementById('asset-image-req').classList.remove('hidden');
                document.getElementById('modal-asset-name').value = '';
                document.getElementById('modal-asset-desc').value = '';
                document.getElementById('modal-desc-counter').textContent = '0/240 karakter';
                document.getElementById('modal-sketchfab-url').value = '';
                document.getElementById('modal-image-file').value = '';
                document.getElementById('modal-image-filename').textContent = 'Belum ada file dipilih';
                document.getElementById('modal-asset-sort').value = assets.length + 1;
                document.getElementById('modal-asset-active').checked = true;
                switchAssetCategory('Karakter');
                switchAssetDisplayMode('image');
                hideAssetError();
                toggleAssetModal(true);
            };

            window.openEditAssetModal = function (id) {
                const asset = assets.find(a => a.id === id);
                if (!asset) return;
                editingAssetId = id;
                document.getElementById('modal-aset-title').textContent = 'Edit Aset 3D';
                document.getElementById('asset-submit-label').textContent = 'Simpan Perubahan';
                document.getElementById('asset-image-req').classList.toggle('hidden', !!asset.image_path);
                document.getElementById('modal-asset-name').value = asset.name;
                document.getElementById('modal-asset-desc').value = asset.description || '';
                document.getElementById('modal-desc-counter').textContent = `${(asset.description || '').length}/240 karakter`;
                document.getElementById('modal-sketchfab-url').value = asset.sketchfab_uid || '';
                document.getElementById('modal-image-file').value = '';
                document.getElementById('modal-image-filename').textContent = asset.image_path ? `File saat ini: ${asset.image_path}` : 'Belum ada file dipilih';
                document.getElementById('modal-asset-sort').value = asset.sort_order;
                document.getElementById('modal-asset-active').checked = asset.is_active;
                switchAssetCategory(asset.category);
                switchAssetDisplayMode(asset.display_mode);
                hideAssetError();
                toggleAssetModal(true);
            };

            window.toggleAssetModal = function (show) {
                document.getElementById('modal-tambah-aset').classList.toggle('hidden', !show);
            };

            window.switchAssetCategory = function (selectedValue) {
                document.querySelectorAll('input[name="category"]').forEach(radio => {
                    const label = radio.closest('.kategori-modal-option');
                    const isSelected = radio.value === selectedValue;
                    radio.checked = isSelected;
                    if (!label) return;
                    label.classList.toggle('border-primary', isSelected);
                    label.classList.toggle('bg-primary/10', isSelected);
                    label.classList.toggle('text-primary', isSelected);
                    label.classList.toggle('font-semibold', isSelected);
                    label.classList.toggle('border-surface-container-high', !isSelected);
                    label.classList.toggle('bg-surface-container-low', !isSelected);
                    label.classList.toggle('text-on-surface-variant', !isSelected);
                });
            };

            window.switchAssetDisplayMode = function (mode) {
                const isSketchfab = mode === 'sketchfab';
                const radio = document.querySelector(`input[name="display_mode"][value="${mode}"]`);
                if (radio) radio.checked = true;

                const optionImage = document.getElementById('display-mode-option-image');
                const optionSketchfab = document.getElementById('display-mode-option-sketchfab');

                optionSketchfab.classList.toggle('border-2', isSketchfab);
                optionSketchfab.classList.toggle('border-primary', isSketchfab);
                optionSketchfab.classList.toggle('bg-primary/10', isSketchfab);
                optionSketchfab.classList.toggle('text-primary', isSketchfab);
                optionSketchfab.classList.toggle('border', !isSketchfab);
                optionSketchfab.classList.toggle('border-surface-container-high', !isSketchfab);
                optionSketchfab.classList.toggle('bg-surface-container-low', !isSketchfab);
                optionSketchfab.classList.toggle('text-on-surface-variant', !isSketchfab);

                optionImage.classList.toggle('border-2', !isSketchfab);
                optionImage.classList.toggle('border-primary', !isSketchfab);
                optionImage.classList.toggle('bg-primary/10', !isSketchfab);
                optionImage.classList.toggle('text-primary', !isSketchfab);
                optionImage.classList.toggle('border', isSketchfab);
                optionImage.classList.toggle('border-surface-container-high', isSketchfab);
                optionImage.classList.toggle('bg-surface-container-low', isSketchfab);
                optionImage.classList.toggle('text-on-surface-variant', isSketchfab);

                document.getElementById('panel-mode-sketchfab').classList.toggle('hidden', !isSketchfab);
                document.getElementById('panel-mode-image').classList.toggle('hidden', isSketchfab);
            };

            window.handleAssetImageFile = function (input) {
                const el = document.getElementById('modal-image-filename');
                el.textContent = (input && input.files && input.files[0]) ? input.files[0].name : 'Belum ada file dipilih';
            };

            window.updateDescCounter = function (textarea) {
                document.getElementById('modal-desc-counter').textContent = `${textarea.value.length}/240 karakter`;
            };

            function showAssetError(msg) {
                const el = document.getElementById('asset-form-error');
                el.textContent = msg;
                el.classList.remove('hidden');
            }
            function hideAssetError() {
                document.getElementById('asset-form-error').classList.add('hidden');
            }

            window.submitAssetUpload = async function (e) {
                e.preventDefault();
                hideAssetError();

                const name = document.getElementById('modal-asset-name').value.trim();
                const category = document.querySelector('input[name="category"]:checked')?.value || 'Karakter';
                const description = document.getElementById('modal-asset-desc').value.trim();
                const displayMode = document.querySelector('input[name="display_mode"]:checked')?.value || 'image';
                const sketchfabUid = document.getElementById('modal-sketchfab-url').value.trim();
                const imageInput = document.getElementById('modal-image-file');
                const isActive = document.getElementById('modal-asset-active').checked;
                const sortOrder = document.getElementById('modal-asset-sort').value || 1;

                if (!name) {
                    showAssetError('Nama aset 3D wajib diisi.');
                    return;
                }
                if (displayMode === 'sketchfab' && !sketchfabUid) {
                    showAssetError('UID atau link Sketchfab wajib diisi untuk mode Sketchfab.');
                    return;
                }

                const formData = new FormData();
                formData.append('name', name);
                formData.append('category', category);
                formData.append('description', description);
                formData.append('display_mode', displayMode);
                formData.append('is_active', isActive ? '1' : '0');
                formData.append('sort_order', sortOrder);

                if (displayMode === 'image' && imageInput.files && imageInput.files[0]) {
                    formData.append('image_file', imageInput.files[0]);
                } else if (displayMode === 'sketchfab') {
                    formData.append('sketchfab_uid', sketchfabUid);
                }

                let url = ROUTES.store;
                if (editingAssetId) {
                    url = `${ROUTES.base}/${editingAssetId}`;
                    formData.append('_method', 'PUT');
                }

                const btn = document.getElementById('asset-submit-btn');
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
                        showAssetError(firstErr || json.message || 'Gagal menyimpan aset 3D.');
                        return;
                    }

                    if (editingAssetId) {
                        const idx = assets.findIndex(a => a.id === editingAssetId);
                        if (idx !== -1 && json.data) assets[idx] = json.data;
                    } else if (json.data) {
                        assets.push(json.data);
                    }
                    assets.sort((a, b) => a.sort_order - b.sort_order || a.id - b.id);
                    renderAssetsGrid();
                    toggleAssetModal(false);
                    document.getElementById('asset-upload-success-name').textContent = name;
                    document.getElementById('modal-asset-upload-success').classList.remove('hidden');
                } finally {
                    btn.disabled = false;
                }
            };

            window.toggleAssetActive = async function (id) {
                const res = await fetch(`${ROUTES.base}/${id}/toggle`, {
                    method: 'PATCH',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });
                if (res.ok) {
                    const target = assets.find(a => a.id === id);
                    if (target) target.is_active = !target.is_active;
                    renderAssetsGrid();
                }
            };

            window.askDeleteAsset = function (id) {
                const asset = assets.find(a => a.id === id);
                if (!asset) return;
                pendingDeleteAssetId = id;
                document.getElementById('delete-asset-label').textContent = `"${asset.name}" akan dihapus permanen.`;
                document.getElementById('modal-delete-asset').classList.remove('hidden');
            };

            window.closeDeleteAssetModal = function () {
                pendingDeleteAssetId = null;
                document.getElementById('modal-delete-asset').classList.add('hidden');
            };

            window.confirmDeleteAsset = async function () {
                if (!pendingDeleteAssetId) return;
                const id = pendingDeleteAssetId;
                const res = await fetch(`${ROUTES.base}/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });
                if (res.ok) {
                    assets = assets.filter(a => a.id !== id);
                    closeDeleteAssetModal();
                    renderAssetsGrid();
                }
            };

            window.openInspectAssetModal = function (id) {
                const asset = assets.find(a => a.id === id);
                if (!asset) return;
                document.getElementById('inspect-asset-title').textContent = `${asset.name} (${asset.category})`;
                const stage = document.getElementById('inspect-asset-stage');
                if (asset.display_mode === 'sketchfab' && asset.sketchfab_embed_url) {
                    stage.innerHTML = `<iframe class="w-full h-full border-0" src="${escapeHtml(asset.sketchfab_embed_url)}" allow="autoplay; fullscreen; xr-spatial-tracking" allowfullscreen></iframe>`;
                } else if (asset.image_url) {
                    stage.innerHTML = `<img class="w-full h-full object-contain" src="${escapeHtml(asset.image_url)}" alt="${escapeHtml(asset.name)}">`;
                } else {
                    stage.innerHTML = `<div class="text-white/70 p-6">Tidak ada pratinjau media.</div>`;
                }
                document.getElementById('modal-inspect-asset').classList.remove('hidden');
            };

            window.closeInspectAssetModal = function () {
                document.getElementById('inspect-asset-stage').innerHTML = '';
                document.getElementById('modal-inspect-asset').classList.add('hidden');
            };

            window.closeAssetUploadSuccessModal = function () {
                document.getElementById('modal-asset-upload-success').classList.add('hidden');
            };

            const navbarSearch = document.querySelector('header input[type="search"], header input[type="text"]');
            if (navbarSearch) {
                navbarSearch.addEventListener('input', e => setAssetSearch(e.target.value));
            }

            renderAssetsGrid();
        })();
    </script>
</div>
