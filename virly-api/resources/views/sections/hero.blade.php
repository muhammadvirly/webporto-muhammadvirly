@php
    $profileData = $profile ?? \App\Models\SiteSetting::current()->toProfileArray();
    $activeHeroSlides = ($heroSlides ?? collect())->values();
    $slidesPayload = $activeHeroSlides->map(fn ($s) => [
        'id'        => $s->id,
        'title'     => $s->title,
        'video_url' => $s->video_url,
    ])->values();
@endphp

<section class="max-w-7xl mx-auto px-6 lg:px-12 pt-10 w-full pb-12" id="showcase" style="scroll-margin-top: 5rem;">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
        <div class="lg:col-span-6 flex flex-col gap-6">
            <div class="flex items-center gap-4 mb-2">
                <div class="relative">
                    <img id="public-hero-avatar"
                         alt="{{ $profileData['profile_name'] }} - {{ $profileData['profile_role'] }}"
                         class="w-20 h-20 sm:w-24 sm:h-24 rounded-full object-cover border-2 border-primary shadow-md hover:scale-105 transition-transform"
                         src="{{ $profileData['avatar_url'] }}">
                    <span class="absolute bottom-1 right-1 w-3.5 h-3.5 bg-[#10b981] border-2 border-surface-container-lowest rounded-full" title="{{ $profileData['profile_availability'] }}"></span>
                </div>
                <div>
                    <div class="flex flex-col -mt-1">
                        <span id="public-hero-role" class="text-primary font-mono text-[12px] font-bold tracking-widest uppercase mb-1">{{ $profileData['profile_role'] }}</span>
                        <h1 id="public-hero-name" class="font-headline-md text-[24px] sm:text-headline-md font-bold text-on-surface tracking-tight leading-tight">{{ $profileData['profile_name'] }}</h1>
                        <span class="inline-flex items-center gap-1.5 mt-1 text-[11px] font-semibold text-[#15803d]">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#16a34a]"></span>
                            <span id="public-hero-availability">{{ $profileData['profile_availability'] }}</span>
                        </span>
                    </div>
                </div>
            </div>

            <p id="public-hero-bio" class="font-body-lg text-body-lg text-on-surface-variant">
                {{ $profileData['profile_bio'] }}
            </p>

            <div class="flex flex-wrap items-center gap-4 pt-2">
                <button class="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-primary text-on-primary hover:bg-primary-container hover:text-on-primary-container font-label-lg text-label-lg shadow-md hover:shadow-lg transition-all cursor-pointer"
                        onclick="openCurrentHeroModal()" type="button">
                    <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">play_circle</span>
                    <span>Tonton Showcase Video</span>
                </button>
                <a class="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-surface-container-lowest text-on-surface hover:bg-surface-container-low font-label-lg text-label-lg shadow-sm hover:shadow-md transition-all"
                   href="#katalog-aset">
                    <span class="material-symbols-outlined text-[20px]">view_in_ar</span>
                    <span>Katalog Aset 3D</span>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-4">
                <div class="bg-surface-container-lowest rounded-xl p-5 shadow-sm hover:shadow-md transition-shadow">
                    <div id="hero-stat-assets-count" class="font-headline-md text-headline-md text-primary">{{ ($assets3d ?? collect())->count() }}</div>
                    <div class="font-label-sm text-label-sm text-on-surface-variant mt-1">Produksi Aset 3D</div>
                </div>
                <div class="bg-surface-container-lowest rounded-xl p-5 shadow-sm hover:shadow-md transition-shadow">
                    <div id="hero-stat-pipeline-count" class="font-headline-md text-headline-md text-primary">{{ str_pad((string) ($pipelineSteps ?? collect())->count(), 2, '0', STR_PAD_LEFT) }}</div>
                    <div class="font-label-sm text-label-sm text-on-surface-variant mt-1">Tahap Pipeline</div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-6">
            <div class="bg-surface-container-lowest rounded-xl p-3 shadow-xl">
                @if ($activeHeroSlides->count() > 0)
                    <div class="relative aspect-video w-full rounded-lg overflow-hidden bg-black select-none" id="hero-slideshow-container" oncontextmenu="return false;">
                        <video
                            id="hero-slide-player"
                            class="w-full h-full object-cover pointer-events-none select-none"
                            src="{{ $activeHeroSlides->first()->video_url }}"
                            autoplay
                            muted
                            playsinline
                            disablePictureInPicture
                            controlsList="nodownload nofullscreen noremoteplayback"
                        ></video>

                        <div class="absolute inset-x-0 top-0 p-3 bg-gradient-to-b from-black/70 via-black/25 to-transparent flex items-center justify-between gap-2 pointer-events-none">
                            <span id="hero-slide-title" class="px-2.5 py-1 rounded-md bg-black/60 backdrop-blur-sm text-white font-label-sm text-label-sm font-semibold truncate">
                                {{ $activeHeroSlides->first()->title }}
                            </span>
                            <span id="hero-slide-counter" class="px-2.5 py-1 rounded-md bg-primary text-on-primary font-mono text-[11px] font-bold shrink-0">
                                1 / {{ $activeHeroSlides->count() }}
                            </span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-2 pt-2.5 px-1">
                        <div class="flex items-center gap-1.5 flex-wrap pointer-events-none select-none" id="hero-slide-dots" aria-hidden="true">
                            @if ($activeHeroSlides->count() > 1)
                                @foreach ($activeHeroSlides as $idx => $slide)
                                    <span
                                        class="hero-slide-dot h-2 rounded-full transition-all {{ $idx === 0 ? 'w-6 bg-primary' : 'w-2 bg-outline-variant' }}"
                                    ></span>
                                @endforeach
                            @endif
                        </div>
                        <button
                            type="button"
                            id="hero-fullscreen-btn"
                            onclick="openCurrentHeroModal()"
                            class="ml-auto text-xs font-semibold text-primary hover:underline inline-flex items-center gap-1 cursor-pointer"
                        >
                            <span class="material-symbols-outlined text-[15px]">fullscreen</span>
                            <span>Layar Penuh</span>
                        </button>
                    </div>
                @else
                    <div class="relative aspect-video w-full rounded-lg overflow-hidden bg-inverse-surface group">
                        <img alt="3D Render Viewport Muhammad Virly"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                             src="https://lh3.googleusercontent.com/aida-public/AB6AXuA34rb5e-osiY9YAHEt_6CXvHTc39qMnhPzdErn6ofoDDvSo9BiBm5Wo0BkBc1JMTppie-CGGc7slxUppB0B-pXqdSp4kHH-TT9yjMmH3TqN3MODSgHOR-oVvKj1iMCH293Pls_yl9n_13vqa8NrmdM9JyFlprDwere1rkn8c83irr-OrwpM4-jZ1XEdgIv7-L1OMrUhHphfWoe1iJAolFZh9QHyDr-fC8XJtkUCYE">
                        <div class="absolute inset-0 bg-gradient-to-t from-inverse-surface/90 via-transparent to-inverse-surface/30"></div>
                        <div class="absolute bottom-3 left-3 right-3 flex items-center justify-between gap-4">
                            <div class="min-w-0">
                                <p class="font-label-sm text-label-sm text-inverse-on-surface/80 truncate">Showreel Showcase</p>
                            </div>
                            <button aria-label="Putar Showcase"
                                    class="w-11 h-11 rounded-full bg-primary text-on-primary hover:bg-primary-container flex items-center justify-center shadow-lg transition-transform hover:scale-105 shrink-0 cursor-pointer"
                                    onclick="openShowcaseModal('3D Character &amp; Environment Lookdev', 'Blender 4.2 LTS // Cycles 256 Samples')" type="button">
                                <span class="material-symbols-outlined text-[22px]" style="font-variation-settings: 'FILL' 1;">play_arrow</span>
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        (function () {
            const heroSlides = @json($slidesPayload);
            let currentSlideIdx = 0;
            let isSwitchingSlide = false;
            const container = document.getElementById('hero-slideshow-container');
            const player = document.getElementById('hero-slide-player');
            const titleEl = document.getElementById('hero-slide-title');
            const counterEl = document.getElementById('hero-slide-counter');
            const dots = document.querySelectorAll('#hero-slide-dots .hero-slide-dot');

            function advanceSlide(idx) {
                if (!heroSlides.length || !player) return;
                isSwitchingSlide = true;
                currentSlideIdx = (idx + heroSlides.length) % heroSlides.length;
                const slide = heroSlides[currentSlideIdx];

                player.src = slide.video_url;
                player.load();
                player.muted = true;
                player.play().catch(() => {});

                if (titleEl) titleEl.textContent = slide.title;
                if (counterEl) counterEl.textContent = `${currentSlideIdx + 1} / ${heroSlides.length}`;
                dots.forEach((dot, i) => {
                    dot.classList.toggle('w-6', i === currentSlideIdx);
                    dot.classList.toggle('bg-primary', i === currentSlideIdx);
                    dot.classList.toggle('w-2', i !== currentSlideIdx);
                    dot.classList.toggle('bg-outline-variant', i !== currentSlideIdx);
                });

                setTimeout(() => {
                    isSwitchingSlide = false;
                }, 100);
            }

            if (container) {
                container.addEventListener('contextmenu', function (e) {
                    e.preventDefault();
                });
            }

            if (player) {
                player.addEventListener('contextmenu', function (e) {
                    e.preventDefault();
                });

                // Pastikan video tidak dapat di-pause manual
                player.addEventListener('pause', function () {
                    if (isSwitchingSlide || player.ended) return;
                    player.play().catch(() => {});
                });

                // Auto-next ke slide berikutnya saat video selesai
                player.addEventListener('ended', function () {
                    advanceSlide(currentSlideIdx + 1);
                });

                document.addEventListener('visibilitychange', function () {
                    if (document.visibilityState === 'visible' && player.paused) {
                        player.play().catch(() => {});
                    }
                });
            }

            window.openCurrentHeroModal = function () {
                if (heroSlides.length > 0) {
                    const s = heroSlides[currentSlideIdx];
                    openShowcaseModal(s.title, `Slide ${currentSlideIdx + 1} dari ${heroSlides.length}`, '', s.video_url);
                } else {
                    openShowcaseModal('Showreel Animasi 3D 2026', 'Cycles & Eevee // 1920x1080 60fps');
                }
            };
        })();
    </script>
</section>
