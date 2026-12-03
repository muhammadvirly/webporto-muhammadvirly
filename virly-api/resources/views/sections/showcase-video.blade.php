<div class="fixed inset-0 z-50 hidden items-center justify-center bg-on-surface/80 backdrop-blur-sm p-2 sm:p-4" id="showcase-modal" onclick="if(event.target === this) closeShowcaseModal()">
    <div class="bg-surface-container-lowest rounded-2xl w-[98vw] h-[94vh] max-w-[1600px] p-3 sm:p-5 shadow-2xl flex flex-col gap-3 border border-outline-variant/60">
        <div class="flex items-center justify-between gap-4 shrink-0">
            <div class="min-w-0">
                <h3 class="font-title-lg text-title-lg text-on-surface truncate" id="modal-title">3D Viewport</h3>
                <p class="font-label-sm text-label-sm text-on-surface-variant truncate" id="modal-meta">Blender 4.2 LTS</p>
            </div>
            <button aria-label="Tutup" class="w-10 h-10 rounded-xl bg-surface-container-low text-on-surface hover:bg-primary hover:text-on-primary flex items-center justify-center transition-colors cursor-pointer shrink-0" onclick="closeShowcaseModal()" type="button">
                <span class="material-symbols-outlined text-[22px]">close</span>
            </button>
        </div>
        <div class="flex-1 w-full h-full min-h-0 rounded-xl bg-inverse-surface flex flex-col items-center justify-center gap-3 text-inverse-on-surface overflow-hidden text-center" id="modal-stage">
            <span class="material-symbols-outlined text-[56px] text-primary">view_in_ar</span>
            <p class="font-title-lg text-title-lg">Interactive 3D Viewport / Showreel Stage</p>
            <p class="font-body-md text-body-md text-inverse-on-surface/75 max-w-md">
                Embed Sketchfab 3D turntable atau video showreel HD siap dimuat pada stage ini.
            </p>
        </div>
    </div>
</div>

<script>
    function openShowcaseModal(title, meta, embedUrl = '', videoUrl = '', imageUrl = '') {
        const modal = document.getElementById('showcase-modal');
        const stage = document.getElementById('modal-stage');

        document.getElementById('modal-title').textContent = title;
        document.getElementById('modal-meta').textContent = meta;

        if (videoUrl) {
            stage.innerHTML = `<video class="w-full h-full object-contain bg-black" src="${videoUrl}" controls autoplay playsinline></video>`;
        } else if (embedUrl) {
            stage.innerHTML = `<iframe class="w-full h-full border-0" src="${embedUrl}" allow="autoplay; fullscreen; xr-spatial-tracking" allowfullscreen></iframe>`;
        } else if (imageUrl) {
            stage.innerHTML = `<img class="w-full h-full object-contain bg-black" src="${imageUrl}" alt="${title}">`;
        } else {
            stage.innerHTML = `
                <div class="p-6 flex flex-col items-center justify-center gap-3">
                    <span class="material-symbols-outlined text-[56px] text-primary">view_in_ar</span>
                    <p class="font-title-lg text-title-lg">Interactive 3D Viewport / Showreel Stage</p>
                    <p class="font-body-md text-body-md text-inverse-on-surface/75 max-w-md">
                        Embed Sketchfab 3D turntable atau video showreel HD siap dimuat pada stage ini.
                    </p>
                </div>
            `;
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    }

    function closeShowcaseModal() {
        const modal = document.getElementById('showcase-modal');
        const stage = document.getElementById('modal-stage');
        stage.innerHTML = ''; // Hentikan pemutaran video/3D saat modal ditutup
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeShowcaseModal();
        }
    });
</script>
