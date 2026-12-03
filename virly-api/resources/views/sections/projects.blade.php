@php
    $publishedProjects = ($projects ?? collect())->values();
    $projectCategories = \App\Models\Project::CATEGORIES;
@endphp

<section class="max-w-7xl mx-auto px-6 lg:px-12 py-20 w-full" id="proyek" style="scroll-margin-top: 5rem;">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
        <div>
            <span class="font-label-sm text-label-sm text-primary uppercase tracking-widest font-bold">KARYA &amp; EKSPLORASI LAINNYA</span>
            <h2 class="font-headline-lg text-headline-lg text-on-surface mt-2">Project Experience &amp; Portofolio Teknis</h2>
        </div>
        <p class="font-body-md text-body-md text-on-surface-variant max-w-xl">
            Beberapa proyek multidisiplin yang pernah dikerjakan selama kuliah, produksi kreatif studio, dan pengembangan aplikasi interaktif.
        </p>
    </div>

    <!-- Filter Kategori Multidisiplin -->
    <div class="flex flex-wrap items-center gap-2 mb-10" id="public-project-filters">
        <button
            type="button"
            onclick="filterPublicProjects('all')"
            data-filter="all"
            class="public-project-filter-btn px-4 py-2 rounded-full bg-primary text-on-primary font-label-sm text-label-sm font-bold shadow-sm transition-colors cursor-pointer"
        >
            Semua ({{ $publishedProjects->count() }})
        </button>
        @foreach ($projectCategories as $cat)
            <button
                type="button"
                onclick="filterPublicProjects('{{ $cat }}')"
                data-filter="{{ $cat }}"
                class="public-project-filter-btn px-4 py-2 rounded-full bg-surface-container-low text-on-surface-variant hover:bg-surface-container hover:text-on-surface font-label-sm text-label-sm font-semibold transition-colors cursor-pointer"
            >
                {{ $cat }} ({{ $publishedProjects->where('category', $cat)->count() }})
            </button>
        @endforeach
    </div>

    <div id="public-projects-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($publishedProjects as $project)
        <article
            data-project-category="{{ $project->category }}"
            class="public-project-card bg-surface-container-lowest rounded-xl p-6 shadow-sm hover:shadow-md transition-all border {{ $project->is_featured ? 'border-primary ring-2 ring-primary/20' : 'border-outline-variant/60' }} flex flex-col justify-between gap-4"
        >
            <div class="flex flex-col gap-3">
                <div class="flex items-center justify-between gap-2">
                    <span class="font-label-sm text-label-sm text-primary uppercase font-bold tracking-wider">{{ $project->category }}</span>
                    @if ($project->is_featured)
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-primary-fixed text-primary font-label-sm text-[11px] font-bold">
                        <span class="material-symbols-outlined text-[13px]" style="font-variation-settings: 'FILL' 1;">star</span>
                        <span>Proyek Unggulan</span>
                    </span>
                    @endif
                </div>

                @if ($project->thumbnail_url)
                <div class="aspect-video w-full rounded-lg overflow-hidden bg-surface-container">
                    <img src="{{ $project->thumbnail_url }}" alt="{{ $project->title }}" class="w-full h-full object-cover">
                </div>
                @endif

                <div class="flex flex-col gap-1">
                    <h3 class="font-headline-sm text-headline-sm text-on-surface">{{ $project->title }}</h3>
                    <span class="font-mono text-[12px] text-on-surface-variant font-semibold">{{ $project->role }}</span>
                </div>
                <p class="font-body-md text-body-md text-on-surface-variant">{{ $project->description }}</p>
            </div>
            @if (!empty($project->tech_stack))
            <div class="flex flex-wrap gap-2 pt-3 border-t border-outline-variant/60">
                @foreach ((array) $project->tech_stack as $tag)
                <span class="px-2.5 py-1 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-label-sm">{{ $tag }}</span>
                @endforeach
            </div>
            @endif
        </article>
        @empty
        <div class="col-span-full rounded-xl border border-dashed border-outline-variant p-8 text-center text-on-surface-variant">
            Belum ada proyek yang dipublikasikan. Silakan input proyek Anda melalui panel Admin Filament.
        </div>
        @endforelse
    </div>

    <script>
        window.filterPublicProjects = function (category) {
            const buttons = document.querySelectorAll('.public-project-filter-btn');
            buttons.forEach(btn => {
                const active = btn.getAttribute('data-filter') === category;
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
