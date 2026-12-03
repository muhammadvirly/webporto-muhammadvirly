@php
    $syncState = $realtimePayload ?? \App\Http\Controllers\ProjectController::buildRealtimePayload(
        $assets3d ?? null,
        $pipelineSteps ?? null
    );
@endphp

<script>
    (function () {
        if (window.__virlyRealtimeSyncBound) return;
        window.__virlyRealtimeSyncBound = true;

        const ENDPOINT = '{{ route("showcase.realtime") }}';
        const POLL_INTERVAL_MS = 5000;
        const ASSET_CATEGORIES = [
            { key: 'Karakter', badge: 'KARAKTER' },
            { key: 'Property/Prop', badge: 'PROPERTY/PROP' },
            { key: 'Environment', badge: 'ENVIRONMENT' },
            { key: 'Kendaraan/Senjata', badge: 'KENDARAAN/SENJATA' }
        ];
        const ACCENT_CLASSES = {
            orange:     { badge: 'text-primary', iconBox: 'bg-primary-fixed text-primary', border: 'border-primary/25' },
            blue:       { badge: 'text-tertiary', iconBox: 'bg-tertiary-fixed text-tertiary', border: 'border-tertiary/25' },
            terracotta: { badge: 'text-[#0d9488]', iconBox: 'bg-teal-100 text-[#0d9488]', border: 'border-teal-500/25' },
            slate:      { badge: 'text-secondary', iconBox: 'bg-secondary-fixed text-secondary', border: 'border-secondary/25' },
            rose:       { badge: 'text-error', iconBox: 'bg-error-container text-error', border: 'border-error/25' },
            amber:      { badge: 'text-amber-700', iconBox: 'bg-amber-100 text-amber-700', border: 'border-amber-500/25' },
            dark:       { badge: 'text-on-surface', iconBox: 'bg-surface-container-high text-on-surface', border: 'border-outline-variant' }
        };

        let lastAssetsHash = @json($syncState['assets_hash']);
        let lastPipelineHash = @json($syncState['pipeline_hash']);
        let isFetching = false;

        function escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function escapeJs(str) {
            return String(str ?? '')
                .replace(/\\/g, '\\\\')
                .replace(/'/g, "\\'")
                .replace(/\n/g, ' ')
                .replace(/\r/g, '');
        }

        function renderAssetsSection(assets, assetsCount) {
            const heroCountEl = document.getElementById('hero-stat-assets-count');
            if (heroCountEl) heroCountEl.textContent = String(assetsCount);

            const totalHeaderEl = document.getElementById('katalog-total-count');
            if (totalHeaderEl) totalHeaderEl.textContent = String(assetsCount);

            ASSET_CATEGORIES.forEach(({ key, badge }) => {
                const items = (assets || []).filter(item => item.category === key);
                const countBadge = document.querySelector(`[data-asset-count="${key}"]`);
                if (countBadge) {
                    countBadge.textContent = `${items.length} Aset Ditampilkan`;
                }

                const listContainer = document.querySelector(`[data-asset-list="${key}"]`);
                if (!listContainer) return;

                if (items.length === 0) {
                    listContainer.innerHTML = `
                        <div class="rounded-xl border border-dashed border-outline-variant p-8 text-center text-on-surface-variant">
                            Belum ada aset di kategori ${escapeHtml(key)}. Tambahkan melalui panel Admin Filament.
                        </div>
                    `;
                    return;
                }

                const cardsHtml = items.map(item => {
                    const isSketchfab = item.display_mode === 'sketchfab' && item.sketchfab_embed_url;
                    const mediaHtml = isSketchfab
                        ? `<iframe class="w-full h-full border-0" title="${escapeHtml(item.name)} 3D Interactive" src="${escapeHtml(item.sketchfab_embed_url)}" allow="autoplay; fullscreen; xr-spatial-tracking" allowfullscreen loading="lazy"></iframe>`
                        : (item.image_url
                            ? `<img alt="${escapeHtml(item.name)} 3D Model" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="${escapeHtml(item.image_url)}">`
                            : `<div class="w-full h-full flex items-center justify-center text-inverse-on-surface/50"><span class="material-symbols-outlined text-[42px]">view_in_ar</span></div>`);

                    const descHtml = item.description
                        ? `<p class="font-body-md text-body-md text-on-surface-variant text-sm mt-1.5 line-clamp-3">${escapeHtml(item.description)}</p>`
                        : '';

                    const embedArg = isSketchfab ? escapeJs(item.sketchfab_embed_url) : '';
                    const imageArg = (!isSketchfab && item.image_url) ? escapeJs(item.image_url) : '';

                    return `
                        <article class="bg-surface-container-lowest rounded-xl p-4 shadow-sm hover:shadow-xl transition-all duration-300 group flex flex-col justify-between gap-4 border border-outline-variant/60">
                            <div class="relative aspect-video w-full rounded-lg overflow-hidden bg-inverse-surface">
                                ${mediaHtml}
                                <div class="absolute top-3 left-3 flex items-center gap-1.5 px-2.5 py-1 rounded bg-inverse-surface/85 text-inverse-on-surface font-label-sm text-label-sm pointer-events-none">
                                    <span class="material-symbols-outlined text-[14px] text-primary">deployed_code</span>
                                    <span>${badge}</span>
                                </div>
                                <div class="absolute top-3 right-3 px-2 py-0.5 rounded bg-black/65 text-white font-mono text-[10px] font-semibold uppercase pointer-events-none">
                                    ${item.display_mode === 'sketchfab' ? 'Live 3D' : 'Image'}
                                </div>
                            </div>
                            <div class="px-2 pb-2 flex flex-col gap-3 flex-1 justify-between">
                                <div>
                                    <h4 class="font-title-lg text-title-lg text-on-surface">${escapeHtml(item.name)}</h4>
                                    ${descHtml}
                                </div>
                                <button
                                    class="mt-2 w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-surface-container-low text-on-surface hover:bg-primary hover:text-on-primary font-label-lg text-label-lg transition-colors cursor-pointer"
                                    onclick="openShowcaseModal('${escapeJs(item.name)}', '${escapeJs(item.category)}', '${embedArg}', '', '${imageArg}')"
                                    type="button"
                                >
                                    <span class="material-symbols-outlined text-[18px]">${isSketchfab ? '3d_rotation' : 'zoom_in'}</span>
                                    <span>${isSketchfab ? 'Inspeksi Model 3D' : 'Perbesar Gambar'}</span>
                                </button>
                            </div>
                        </article>
                    `;
                }).join('');

                listContainer.innerHTML = `<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">${cardsHtml}</div>`;
            });
        }

        function renderPipelineSection(steps, pipelineCount) {
            const paddedCount = String(pipelineCount).padStart(2, '0');
            const heroCountEl = document.getElementById('hero-stat-pipeline-count');
            if (heroCountEl) heroCountEl.textContent = paddedCount;

            const sectionCountEl = document.getElementById('pipeline-total-count');
            if (sectionCountEl) sectionCountEl.textContent = paddedCount;

            const container = document.getElementById('pipeline-steps-container');
            if (!container) return;

            if (!steps || steps.length === 0) {
                container.innerHTML = `
                    <div class="rounded-xl border border-dashed border-outline-variant p-8 text-center text-on-surface-variant bg-surface-container-lowest">
                        Belum ada tahapan pipeline aktif. Tambahkan atau aktifkan melalui panel Admin Filament.
                    </div>
                `;
                return;
            }

            const cardsHtml = steps.map(step => {
                const theme = ACCENT_CLASSES[step.accent_color] || ACCENT_CLASSES.orange;
                const toolsHtml = (step.tools || []).length > 0
                    ? `<div class="flex flex-wrap gap-1.5">${step.tools.map(t => `<span class="px-2 py-0.5 rounded bg-surface-container-low text-on-surface-variant font-label-sm text-[11px] font-medium">${escapeHtml(t)}</span>`).join('')}</div>`
                    : '';
                const tagsHtml = (step.tags || []).length > 0
                    ? `<div class="flex flex-wrap gap-1.5">${step.tags.map(t => `<span class="font-mono text-label-sm ${theme.badge} font-bold text-[12px]">• ${escapeHtml(t)}</span>`).join('')}</div>`
                    : '';

                return `
                    <div class="bg-surface-container-lowest rounded-xl p-6 shadow-sm hover:shadow-md transition-shadow border ${theme.border} flex flex-col justify-between gap-4">
                        <div class="flex flex-col gap-3">
                            <div class="flex items-center justify-between">
                                <span class="font-mono font-bold text-label-sm ${theme.badge} uppercase tracking-wider">Langkah ${escapeHtml(step.step_number)}</span>
                                <span class="w-9 h-9 rounded-lg ${theme.iconBox} flex items-center justify-center">
                                    <span class="material-symbols-outlined text-[20px]">${escapeHtml(step.icon)}</span>
                                </span>
                            </div>
                            <h3 class="font-title-lg text-title-lg text-on-surface">${escapeHtml(step.title)}</h3>
                            <p class="font-body-md text-body-md text-on-surface-variant">${escapeHtml(step.description)}</p>
                        </div>
                        <div class="pt-3 border-t border-outline-variant/60 flex flex-col gap-2">
                            ${toolsHtml}
                            ${tagsHtml}
                        </div>
                    </div>
                `;
            }).join('');

            container.innerHTML = `<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">${cardsHtml}</div>`;
        }

        async function syncShowcaseData() {
            if (isFetching) return;
            isFetching = true;

            try {
                const res = await fetch(ENDPOINT, {
                    method: 'GET',
                    cache: 'no-store',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                if (!res.ok) return;

                const data = await res.json();
                if (data.assets_hash && data.assets_hash !== lastAssetsHash) {
                    lastAssetsHash = data.assets_hash;
                    renderAssetsSection(data.assets || [], data.assets_count ?? 0);
                }
                if (data.pipeline_hash && data.pipeline_hash !== lastPipelineHash) {
                    lastPipelineHash = data.pipeline_hash;
                    renderPipelineSection(data.pipeline || [], data.pipeline_count ?? 0);
                }
            } catch (_) {
                // Abaikan error jaringan sementara; coba lagi di interval berikutnya
            } finally {
                isFetching = false;
            }
        }

        window.syncShowcaseRealtimeData = syncShowcaseData;

        setInterval(function () {
            if (document.visibilityState === 'visible') {
                syncShowcaseData();
            }
        }, POLL_INTERVAL_MS);

        document.addEventListener('visibilitychange', function () {
            if (document.visibilityState === 'visible') {
                syncShowcaseData();
            }
        });

        window.addEventListener('focus', function () {
            syncShowcaseData();
        });
    })();
</script>
