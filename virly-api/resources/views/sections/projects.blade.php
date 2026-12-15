@php
    /*
     * Struktur item proyek yang diterima oleh section ini mengikuti Project::toPortfolioCardArray():
     * [
     *   'id', 'category', 'title', 'role', 'year', 'description',
     *   'thumbnail_url', 'tech_stack' => [...], 'is_featured', 'demo_url', 'repo_url'
     * ]
     */
    $projectCards = ($projects ?? collect())
        ->map(fn ($item) => $item instanceof \App\Models\Project ? $item->toPortfolioCardArray() : (array) $item)
        ->values();

    $totalProjects = $projectCards->count();
    $categoryCounts = $projectCards->groupBy('category')->map->count();
    $activeCategories = collect(\App\Models\Project::CATEGORIES)
        ->merge($categoryCounts->keys())
        ->unique()
        ->filter(fn (string $cat) => ($categoryCounts->get($cat, 0) > 0))
        ->values();
@endphp

<section class="max-w-7xl mx-auto px-6 lg:px-12 py-20 w-full" id="proyek" style="scroll-margin-top: 5rem;">
    {{-- Header Section selaras dengan 02 // KATALOG ASET 3D --}}
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
        <div>
            <span class="font-label-sm text-label-sm text-primary uppercase tracking-widest font-bold">
                04 // PROJECT EXPERIENCE (<span id="projects-total-count">{{ $totalProjects }}</span> PROYEK TERPUBLIKASI)
            </span>
            <h2 class="font-headline-lg text-headline-lg text-on-surface mt-2">Project Experience &amp; Portofolio Teknis</h2>
        </div>
        <p class="font-body-md text-body-md text-on-surface-variant max-w-md">
            Studi kasus multidisiplin dari produksi 3D, game development, computer vision, hingga pengembangan aplikasi web interaktif.
        </p>
    </div>

    {{-- Filter Kategori Dinamis: hanya menampilkan kategori yang memiliki data (> 0) --}}
    @if ($totalProjects > 0)
        <div class="flex flex-wrap items-center gap-2 mb-10" id="public-project-filters" role="tablist" aria-label="Filter kategori proyek">
            <button
                type="button"
                onclick="filterPublicProjects('all')"
                data-filter="all"
                aria-selected="true"
                class="public-project-filter-btn px-4 py-2 rounded-full bg-primary text-on-primary font-label-sm text-label-sm font-bold shadow-sm transition-colors cursor-pointer"
            >
                Semua ({{ $totalProjects }})
            </button>
            @foreach ($activeCategories as $cat)
                <button
                    type="button"
                    onclick="filterPublicProjects(@js($cat))"
                    data-filter="{{ $cat }}"
                    aria-selected="false"
                    class="public-project-filter-btn px-4 py-2 rounded-full bg-surface-container-low text-on-surface-variant hover:bg-surface-container hover:text-on-surface font-label-sm text-label-sm font-semibold transition-colors cursor-pointer"
                >
                    {{ $cat }} ({{ $categoryCounts->get($cat) }})
                </button>
            @endforeach
        </div>
    @endif

    {{-- Grid Kartu Proyek Seragam --}}
    <div id="public-projects-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
        @forelse ($projectCards as $card)
            @php
                $modalMeta = trim($card['category'] . ' • ' . $card['role'] . ' • ' . $card['year']);
            @endphp
            <article
                data-project-category="{{ $card['category'] }}"
                class="public-project-card h-full bg-surface-container-lowest rounded-xl p-4 shadow-sm hover:shadow-xl transition-all duration-300 group flex flex-col justify-between gap-4 border {{ $card['is_featured'] ? 'border-primary ring-2 ring-primary/20' : 'border-outline-variant/60' }}"
            >
                <div class="flex flex-col gap-3.5 flex-1">
                    {{-- Thumbnail 16:9 Konsisten + Badge Kategori & Unggulan --}}
                    <div class="relative aspect-video w-full rounded-lg overflow-hidden bg-inverse-surface shrink-0">
                        @if (!empty($card['thumbnail_url']))
                            <img
                                src="{{ $card['thumbnail_url'] }}"
                                alt="{{ $card['title'] }}"
                                loading="lazy"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                            >
                        @else
                            {{-- Fallback bersih bila thumbnail proyek belum diunggah di admin --}}
                            <div class="w-full h-full flex flex-col items-center justify-center gap-1.5 text-inverse-on-surface/55">
                                <span class="material-symbols-outlined text-[40px] text-primary">view_in_ar</span>
                                <span class="font-mono text-[11px] uppercase tracking-wider">{{ $card['category'] }}</span>
                            </div>
                        @endif

                        <div class="absolute top-3 left-3 flex items-center gap-1.5 px-2.5 py-1 rounded bg-inverse-surface/85 text-inverse-on-surface font-label-sm text-label-sm pointer-events-none">
                            <span class="material-symbols-outlined text-[14px] text-primary">deployed_code</span>
                            <span>{{ $card['category'] }}</span>
                        </div>

                        @if (!empty($card['is_featured']))
                            <div class="absolute top-3 right-3 inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-primary text-on-primary font-label-sm text-[11px] font-bold shadow-sm pointer-events-none">
                                <span class="material-symbols-outlined text-[13px]" style="font-variation-settings: 'FILL' 1;">star</span>
                                <span>Proyek Unggulan</span>
                            </div>
                        @endif
                    </div>

                    {{-- Meta Peran & Tahun + Judul + Ringkasan 2-3 Baris --}}
                    <div class="flex flex-col gap-1.5 flex-1">
                        <div class="flex items-center justify-between gap-2 font-mono text-[12px] text-on-surface-variant font-semibold">
                            <span class="truncate">{{ $card['role'] }}</span>
                            @if (!empty($card['year']))
                                <span class="px-2 py-0.5 rounded bg-surface-container-low text-on-surface text-[11px] shrink-0">{{ $card['year'] }}</span>
                            @endif
                        </div>

                        <h3 class="font-headline-sm text-headline-sm text-on-surface leading-snug line-clamp-2">
                            {{ $card['title'] }}
                        </h3>

                        <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed line-clamp-3">
                            {{ $card['description'] }}
                        </p>
                    </div>

                    {{-- Stack Teknis --}}
                    @if (!empty($card['tech_stack']))
                        <div class="flex flex-wrap gap-1.5 pt-1">
                            @foreach (array_slice($card['tech_stack'], 0, 4) as $tag)
                                <span class="px-2.5 py-1 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-[11px] font-medium">
                                    {{ $tag }}
                                </span>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Footer Aksi Valid (tanpa href="#") --}}
                <div class="flex items-center justify-between gap-2 pt-3 border-t border-outline-variant/60 mt-auto">
                    <button
                        type="button"
                        onclick="openShowcaseModal(@js($card['title']), @js($modalMeta), '', '', @js($card['thumbnail_url'] ?? ''))"
                        class="inline-flex items-center gap-1.5 font-label-sm text-label-sm font-bold text-primary hover:text-primary-container transition-colors cursor-pointer"
                    >
                        <span class="material-symbols-outlined text-[17px]">visibility</span>
                        <span>Detail</span>
                    </button>

                    <div class="flex items-center gap-3">
                        @if (!empty($card['demo_url']))
                            <a
                                href="{{ $card['demo_url'] }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-1 font-label-sm text-label-sm font-semibold text-on-surface hover:text-primary transition-colors"
                            >
                                <span>Demo</span>
                                <span class="material-symbols-outlined text-[15px]">open_in_new</span>
                            </a>
                        @endif

                        @if (!empty($card['repo_url']))
                            <a
                                href="{{ $card['repo_url'] }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-1 font-label-sm text-label-sm font-semibold text-on-surface-variant hover:text-primary transition-colors"
                            >
                                <span>Repo</span>
                                <span class="material-symbols-outlined text-[15px]">code</span>
                            </a>
                        @endif
                    </div>
                </div>
            </article>
        @empty
            <div class="col-span-full rounded-xl border border-dashed border-outline-variant p-8 text-center text-on-surface-variant">
                Belum ada proyek yang dipublikasikan. Tambahkan dan publikasikan proyek melalui panel Admin Filament.
            </div>
        @endforelse
    </div>

    <script>
        window.filterPublicProjects = function (category) {
            const buttons = document.querySelectorAll('.public-project-filter-btn');
            buttons.forEach(btn => {
                const active = btn.getAttribute('data-filter') === category;
                btn.setAttribute('aria-selected', active ? 'true' : 'false');
                btn.classList.toggle('bg-primary', active);
                btn.classList.toggle('text-on-primary', active);
                btn.classList.toggle('font-bold', active);
                btn.classList.toggle('shadow-sm', active);
                btn.classList.toggle('bg-surface-container-low', !active);
                btn.classList.toggle('text-on-surface-variant', !active);
            });

            document.querySelectorAll('.public-project-card').forEach(card => {
                const cat = card.getAttribute('data-project-category');
                card.style.display = (category === 'all' || cat === category) ? '' : 'none';
            });
        };
    </script>
</section>
