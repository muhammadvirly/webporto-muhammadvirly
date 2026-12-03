@php
    $activeAssets = ($assets3d ?? collect())->values();
    $groupedAssets = $activeAssets->groupBy('category');
    $kategoriGroups = [
        [
            'id'       => 'katalog-karakter',
            'category' => 'Karakter',
            'title'    => 'Aset Karakter (Characters & Creatures)',
            'subtitle' => 'Low-Poly Stylized & Rig Ready • Topologi Quad & Facial Expressions',
            'icon'     => 'person',
            'badge'    => 'KARAKTER',
            'items'    => $groupedAssets->get('Karakter', collect()),
        ],
        [
            'id'       => 'katalog-property',
            'category' => 'Property/Prop',
            'title'    => 'Aset Properti (Property/Prop)',
            'subtitle' => 'Hard-Surface & Arsitektur • Optimal LODs & PBR Textures',
            'icon'     => 'view_in_ar',
            'badge'    => 'PROPERTY/PROP',
            'items'    => $groupedAssets->get('Property/Prop', collect()),
        ],
        [
            'id'       => 'katalog-environment',
            'category' => 'Environment',
            'title'    => 'Aset Environment (Lanskap & Diorama)',
            'subtitle' => 'Atmospheric Worldbuilding • Real-Time Optimization & Volumetric Lighting',
            'icon'     => 'landscape',
            'badge'    => 'ENVIRONMENT',
            'items'    => $groupedAssets->get('Environment', collect()),
        ],
        [
            'id'       => 'katalog-kendaraan',
            'category' => 'Kendaraan/Senjata',
            'title'    => 'Aset Kendaraan & Senjata (Kendaraan/Senjata)',
            'subtitle' => 'Hard-Surface Precision • Game-Ready Weapons, Armor & Vehicles',
            'icon'     => 'directions_car',
            'badge'    => 'KENDARAAN/SENJATA',
            'items'    => $groupedAssets->get('Kendaraan/Senjata', collect()),
        ],
    ];
@endphp

<section class="max-w-7xl mx-auto px-6 lg:px-12 py-20 w-full" id="katalog-aset" style="scroll-margin-top: 5rem;">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-12">
        <div>
            <span class="font-label-sm text-label-sm text-primary uppercase tracking-widest">02 // KATALOG ASET 3D (<span id="katalog-total-count">{{ $activeAssets->count() }}</span> ASET AKTIF)</span>
            <h2 class="font-headline-lg text-headline-lg text-on-surface mt-2">Showcase Karakter, Properti, Lingkungan &amp; Kendaraan 3D</h2>
        </div>
        <p class="font-body-md text-body-md text-on-surface-variant max-w-md">
            Setiap aset dibangun dengan topologi quad yang bersih, UV mapping efisien, rigging terstruktur, dan tekstur PBR siap produksi.
        </p>
    </div>

    <div class="flex flex-col gap-16">
        @foreach ($kategoriGroups as $group)
        <section id="{{ $group['id'] }}" data-asset-section="{{ $group['category'] }}" class="flex flex-col gap-6" style="scroll-margin-top: 5rem;">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-3 border-b border-outline-variant gap-2">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary text-[20px]">{{ $group['icon'] }}</span>
                        <h3 class="font-headline-sm text-headline-sm text-on-surface">{{ $group['title'] }}</h3>
                    </div>
                    <p class="font-label-sm text-label-sm text-on-surface-variant mt-0.5">{{ $group['subtitle'] }}</p>
                </div>
                <span data-asset-count="{{ $group['category'] }}" class="px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-label-sm self-start sm:self-auto">
                    {{ $group['items']->count() }} Aset Ditampilkan
                </span>
            </div>

            <div data-asset-list="{{ $group['category'] }}">
                @if ($group['items']->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($group['items'] as $item)
                    <article class="bg-surface-container-lowest rounded-xl p-4 shadow-sm hover:shadow-xl transition-all duration-300 group flex flex-col justify-between gap-4 border border-outline-variant/60">
                        <div class="relative aspect-video w-full rounded-lg overflow-hidden bg-inverse-surface">
                            @if ($item->display_mode === 'sketchfab' && $item->sketchfab_embed_url)
                                <iframe
                                    class="w-full h-full border-0"
                                    title="{{ $item->name }} 3D Interactive"
                                    src="{{ $item->sketchfab_embed_url }}"
                                    allow="autoplay; fullscreen; xr-spatial-tracking"
                                    allowfullscreen
                                    loading="lazy"
                                ></iframe>
                            @elseif ($item->image_url)
                                <img alt="{{ $item->name }} 3D Model" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="{{ $item->image_url }}">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-inverse-on-surface/50">
                                    <span class="material-symbols-outlined text-[42px]">view_in_ar</span>
                                </div>
                            @endif

                            <div class="absolute top-3 left-3 flex items-center gap-1.5 px-2.5 py-1 rounded bg-inverse-surface/85 text-inverse-on-surface font-label-sm text-label-sm pointer-events-none">
                                <span class="material-symbols-outlined text-[14px] text-primary">deployed_code</span>
                                <span>{{ $group['badge'] }}</span>
                            </div>
                            <div class="absolute top-3 right-3 px-2 py-0.5 rounded bg-black/65 text-white font-mono text-[10px] font-semibold uppercase pointer-events-none">
                                {{ $item->display_mode === 'sketchfab' ? 'Live 3D' : 'Image' }}
                            </div>
                        </div>

                        <div class="px-2 pb-2 flex flex-col gap-3 flex-1 justify-between">
                            <div>
                                <h4 class="font-title-lg text-title-lg text-on-surface">{{ $item->name }}</h4>
                                @if ($item->description)
                                <p class="font-body-md text-body-md text-on-surface-variant text-sm mt-1.5 line-clamp-3">{{ $item->description }}</p>
                                @endif
                            </div>
                            <button
                                class="mt-2 w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-surface-container-low text-on-surface hover:bg-primary hover:text-on-primary font-label-lg text-label-lg transition-colors cursor-pointer"
                                onclick="openShowcaseModal('{{ addslashes($item->name) }}', '{{ addslashes($item->category) }}', '{{ $item->display_mode === 'sketchfab' ? ($item->sketchfab_embed_url ?? '') : '' }}', '', '{{ $item->display_mode === 'image' ? ($item->image_url ?? '') : '' }}')"
                                type="button"
                            >
                                <span class="material-symbols-outlined text-[18px]">{{ $item->display_mode === 'sketchfab' ? '3d_rotation' : 'zoom_in' }}</span>
                                <span>{{ $item->display_mode === 'sketchfab' ? 'Inspeksi Model 3D' : 'Perbesar Gambar' }}</span>
                            </button>
                        </div>
                    </article>
                    @endforeach
                </div>
                @else
                <div class="rounded-xl border border-dashed border-outline-variant p-8 text-center text-on-surface-variant">
                    Belum ada aset di kategori {{ $group['category'] }}. Tambahkan melalui panel Admin Filament.
                </div>
                @endif
            </div>
        </section>
        @endforeach
    </div>
</section>
