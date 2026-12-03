<section class="w-full bg-surface-container-low py-20 border-t border-outline-variant/60" id="pipeline" style="scroll-margin-top: 5rem;">
    <div class="max-w-7xl mx-auto px-6 lg:px-12">
        @php
            $accentClasses = [
                'orange'     => ['badge' => 'text-primary', 'iconBox' => 'bg-primary-fixed text-primary', 'border' => 'border-primary/25'],
                'blue'       => ['badge' => 'text-tertiary', 'iconBox' => 'bg-tertiary-fixed text-tertiary', 'border' => 'border-tertiary/25'],
                'terracotta' => ['badge' => 'text-[#0d9488]', 'iconBox' => 'bg-teal-100 text-[#0d9488]', 'border' => 'border-teal-500/25'],
                'slate'      => ['badge' => 'text-secondary', 'iconBox' => 'bg-secondary-fixed text-secondary', 'border' => 'border-secondary/25'],
                'rose'       => ['badge' => 'text-error', 'iconBox' => 'bg-error-container text-error', 'border' => 'border-error/25'],
                'amber'      => ['badge' => 'text-amber-700', 'iconBox' => 'bg-amber-100 text-amber-700', 'border' => 'border-amber-500/25'],
                'dark'       => ['badge' => 'text-on-surface', 'iconBox' => 'bg-surface-container-high text-on-surface', 'border' => 'border-outline-variant'],
            ];
            $steps = ($pipelineSteps ?? collect())->values();
        @endphp

        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-12">
            <div>
                <span class="font-label-sm text-label-sm text-primary uppercase tracking-widest font-bold">STANDARD OPERATING PROCEDURE (<span id="pipeline-total-count">{{ str_pad((string) $steps->count(), 2, '0', STR_PAD_LEFT) }}</span> TAHAP)</span>
                <h2 class="font-headline-lg text-headline-lg text-on-surface mt-2">Pipeline Produksi Animasi 3D</h2>
            </div>
            <p class="font-body-md text-body-md text-on-surface-variant max-w-xl">
                Alur kerja terstruktur dan terstandarisasi yang diterapkan dalam setiap produksi animasi 3D mulai dari konseptual hingga rendering pasca-produksi.
            </p>
        </div>

        <div id="pipeline-steps-container">
            @if ($steps->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($steps as $step)
                @php
                    $theme = $accentClasses[$step->accent_color] ?? $accentClasses['orange'];
                @endphp
                <div class="bg-surface-container-lowest rounded-xl p-6 shadow-sm hover:shadow-md transition-shadow border {{ $theme['border'] }} flex flex-col justify-between gap-4">
                    <div class="flex flex-col gap-3">
                        <div class="flex items-center justify-between">
                            <span class="font-mono font-bold text-label-sm {{ $theme['badge'] }} uppercase tracking-wider">Langkah {{ $step->step_number }}</span>
                            <span class="w-9 h-9 rounded-lg {{ $theme['iconBox'] }} flex items-center justify-center">
                                <span class="material-symbols-outlined text-[20px]">{{ $step->icon }}</span>
                            </span>
                        </div>
                        <h3 class="font-title-lg text-title-lg text-on-surface">{{ $step->title }}</h3>
                        <p class="font-body-md text-body-md text-on-surface-variant">{{ $step->description }}</p>
                    </div>
                    <div class="pt-3 border-t border-outline-variant/60 flex flex-col gap-2">
                        @if (!empty($step->tools))
                        <div class="flex flex-wrap gap-1.5">
                            @foreach ((array) $step->tools as $tool)
                            <span class="px-2 py-0.5 rounded bg-surface-container-low text-on-surface-variant font-label-sm text-[11px] font-medium">{{ $tool }}</span>
                            @endforeach
                        </div>
                        @endif
                        @if (!empty($step->tags))
                        <div class="flex flex-wrap gap-1.5">
                            @foreach ((array) $step->tags as $tag)
                            <span class="font-mono text-label-sm {{ $theme['badge'] }} font-bold text-[12px]">• {{ $tag }}</span>
                            @endforeach
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="rounded-xl border border-dashed border-outline-variant p-8 text-center text-on-surface-variant bg-surface-container-lowest">
                Belum ada tahapan pipeline aktif. Tambahkan atau aktifkan melalui panel Admin Filament.
            </div>
            @endif
        </div>
    </div>
</section>
