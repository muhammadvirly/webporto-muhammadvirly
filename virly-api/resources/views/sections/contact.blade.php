@php
    $sys = $systemSettings ?? \App\Models\SiteSetting::current()->toSystemArray();
    $slaTargetHours = (int) ($sys['sla_target_hours'] ?? 24);
    $openForOpportunities = (bool) ($sys['open_for_opportunities'] ?? true);
    $showContactForm = (bool) ($sys['show_contact_form'] ?? true);
    $waNumber = preg_replace('/[^0-9]/', '', (string) ($sys['whatsapp_number'] ?? '6282286524212')) ?: '6282286524212';
    $waLink = 'https://wa.me/' . $waNumber . '?text=' . rawurlencode('Halo Muhammad Virly, saya tertarik untuk berdiskusi mengenai kerja sama / proyek 3D.');
@endphp

<section class="max-w-7xl mx-auto px-6 lg:px-12 py-16 w-full" id="contact" style="scroll-margin-top: 5rem;">
    <div class="bg-inverse-surface text-inverse-on-surface rounded-2xl p-8 lg:p-12 border border-outline-variant/60 shadow-xl relative overflow-hidden flex flex-col lg:flex-row lg:items-center justify-between gap-10">
        <div class="flex flex-col max-w-3xl">
            <div class="inline-flex items-center gap-2 mb-3">
                <span class="w-2.5 h-2.5 rounded-full {{ $openForOpportunities ? 'bg-[#10b981] animate-pulse' : 'bg-amber-400' }} inline-block"></span>
                <span class="font-label-sm text-label-sm uppercase tracking-widest text-primary-fixed-dim font-bold">
                    {{ $openForOpportunities ? 'INQUIRY & COLLABORATION' : 'LIMITED AVAILABILITY' }}
                </span>
            </div>
            <h2 class="font-headline-lg text-headline-lg text-inverse-on-surface tracking-tight mb-4">
                {{ $openForOpportunities ? 'Terbuka untuk Peluang Karier' : 'Jadwal Proyek Terbatas' }}
            </h2>
            <p class="font-body-md text-body-md text-inverse-on-surface/80 leading-relaxed mb-8 max-w-2xl">
                @if ($openForOpportunities)
                    Saya selalu terbuka untuk diskusi mengenai peluang kerja penuh waktu, kontrak studio, proyek animasi 3D, maupun pengembangan aset 3D game &amp; visualisasi. Mari terhubung melalui tautan di bawah ini!
                @else
                    Saat ini saya sedang berfokus pada proyek aktif dengan kapasitas terbatas, namun tetap terbuka untuk diskusi peluang kontrak atau kolaborasi mendatang.
                @endif
            </p>
        </div>
        <div class="flex flex-col items-start lg:items-end shrink-0">
            @if ($showContactForm)
                <button
                    id="btn-open-public-inquiry"
                    type="button"
                    class="inline-flex items-center justify-center gap-2.5 px-8 py-4 rounded-xl bg-primary-container hover:bg-primary text-on-primary font-title-md text-title-md shadow-lg shadow-primary/20 hover:scale-105 transition-all cursor-pointer whitespace-nowrap"
                >
                    <span class="material-symbols-outlined text-[20px]">chat</span>
                    <span>Kirim Pesan Kerja Sama</span>
                </button>
                <div class="font-mono text-label-sm text-inverse-on-surface/75 mt-3 tracking-wide flex items-center gap-2 flex-wrap">
                    <span>Formulir Langsung &bull;</span>
                    <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="underline hover:text-white transition-colors">WhatsApp Direct</a>
                    <span>&bull; Response SLA: &lt; {{ $slaTargetHours }} Jam</span>
                </div>
            @else
                <a
                    href="{{ $waLink }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center justify-center gap-2.5 px-8 py-4 rounded-xl bg-primary-container hover:bg-primary text-on-primary font-title-md text-title-md shadow-lg shadow-primary/20 hover:scale-105 transition-all cursor-pointer whitespace-nowrap"
                >
                    <span class="material-symbols-outlined text-[20px]">chat</span>
                    <span>Hubungi via WhatsApp</span>
                </a>
                <div class="font-mono text-label-sm text-inverse-on-surface/75 mt-3 tracking-wide">
                    WhatsApp Direct &bull; Response SLA: &lt; {{ $slaTargetHours }} Jam
                </div>
            @endif
        </div>
    </div>

    @if ($showContactForm)
        {{-- Modal Kirim Pesan Kerja Sama --}}
        <div id="public-inquiry-modal" class="hidden fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-surface-container-lowest text-on-surface rounded-2xl w-full max-w-lg p-6 shadow-2xl border border-outline-variant/40 space-y-5 max-h-[90vh] overflow-y-auto">
                <div class="flex items-start justify-between gap-3 border-b border-surface-container-high pb-3">
                    <div>
                        <h3 class="font-title-md text-title-md font-bold text-on-surface">Kirim Pesan Kerja Sama</h3>
                        <p class="font-label-sm text-label-sm text-on-surface-variant mt-0.5">
                            Pesan Anda tersimpan langsung ke antrean SLA (target respons &lt; {{ $slaTargetHours }} jam).
                        </p>
                    </div>
                    <button id="btn-close-public-inquiry" type="button" class="p-1.5 rounded-lg text-on-surface-variant hover:bg-surface-container-high cursor-pointer">
                        <span class="material-symbols-outlined text-[20px]">close</span>
                    </button>
                </div>

                <div id="public-inquiry-feedback" class="hidden p-3.5 rounded-xl text-sm font-medium"></div>

                <form id="public-inquiry-form" class="space-y-3.5">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="pub-sender-name" class="block font-label-sm text-label-sm font-semibold text-on-surface mb-1">Nama Anda *</label>
                            <input id="pub-sender-name" name="sender_name" type="text" required placeholder="Nama lengkap" class="w-full bg-surface-container-low rounded-lg px-3 py-2 text-sm text-on-surface border border-outline-variant/40 focus:outline-none focus:ring-2 focus:ring-primary/25">
                        </div>
                        <div>
                            <label for="pub-sender-email" class="block font-label-sm text-label-sm font-semibold text-on-surface mb-1">Email *</label>
                            <input id="pub-sender-email" name="sender_email" type="email" required placeholder="email@studio.com" class="w-full bg-surface-container-low rounded-lg px-3 py-2 text-sm text-on-surface border border-outline-variant/40 focus:outline-none focus:ring-2 focus:ring-primary/25">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="pub-sender-role" class="block font-label-sm text-label-sm font-semibold text-on-surface mb-1">Peran / Jabatan</label>
                            <input id="pub-sender-role" name="sender_role" type="text" placeholder="Producer / HR / Client" class="w-full bg-surface-container-low rounded-lg px-3 py-2 text-sm text-on-surface border border-outline-variant/40 focus:outline-none focus:ring-2 focus:ring-primary/25">
                        </div>
                        <div>
                            <label for="pub-organization" class="block font-label-sm text-label-sm font-semibold text-on-surface mb-1">Studio / Perusahaan</label>
                            <input id="pub-organization" name="organization" type="text" placeholder="Nama studio atau instansi" class="w-full bg-surface-container-low rounded-lg px-3 py-2 text-sm text-on-surface border border-outline-variant/40 focus:outline-none focus:ring-2 focus:ring-primary/25">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="pub-category" class="block font-label-sm text-label-sm font-semibold text-on-surface mb-1">Kategori *</label>
                            <select id="pub-category" name="category" required class="w-full bg-surface-container-low rounded-lg px-3 py-2 text-sm text-on-surface border border-outline-variant/40 focus:outline-none focus:ring-2 focus:ring-primary/25">
                                <option value="Kontrak">Kontrak Proyek / Studio</option>
                                <option value="Karier">Peluang Karier / Full-Time</option>
                            </select>
                        </div>
                        <div>
                            <label for="pub-engagement" class="block font-label-sm text-label-sm font-semibold text-on-surface mb-1">Bentuk Kerja Sama</label>
                            <input id="pub-engagement" name="engagement_type" type="text" placeholder="Freelance / Kontrak / Full-Time" class="w-full bg-surface-container-low rounded-lg px-3 py-2 text-sm text-on-surface border border-outline-variant/40 focus:outline-none focus:ring-2 focus:ring-primary/25">
                        </div>
                    </div>

                    <div>
                        <label for="pub-subject" class="block font-label-sm text-label-sm font-semibold text-on-surface mb-1">Subjek *</label>
                        <input id="pub-subject" name="subject" type="text" required placeholder="Contoh: Kolaborasi Pembuatan Aset 3D" class="w-full bg-surface-container-low rounded-lg px-3 py-2 text-sm text-on-surface border border-outline-variant/40 focus:outline-none focus:ring-2 focus:ring-primary/25">
                    </div>

                    <div>
                        <label for="pub-message" class="block font-label-sm text-label-sm font-semibold text-on-surface mb-1">Detail Pesan *</label>
                        <textarea id="pub-message" name="message" rows="4" required placeholder="Jelaskan lingkup proyek, lini masa, atau detail tawaran..." class="w-full bg-surface-container-low rounded-lg px-3 py-2 text-sm text-on-surface border border-outline-variant/40 focus:outline-none focus:ring-2 focus:ring-primary/25 resize-none"></textarea>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-2 border-t border-surface-container-high">
                        <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-xs font-semibold text-primary hover:underline">
                            <span class="material-symbols-outlined text-[16px]">chat</span>
                            <span>Atau chat langsung via WhatsApp</span>
                        </a>
                        <div class="flex items-center justify-end gap-2">
                            <button type="button" id="btn-cancel-public-inquiry" class="px-4 py-2 rounded-lg bg-surface-container-low text-on-surface font-label-sm text-label-sm font-semibold hover:bg-surface-container-high cursor-pointer">Batal</button>
                            <button type="submit" id="btn-submit-public-inquiry" class="inline-flex items-center gap-1.5 px-5 py-2 rounded-lg bg-primary text-on-primary font-label-sm text-label-sm font-semibold hover:bg-primary-container shadow-sm cursor-pointer">
                                <span class="material-symbols-outlined text-[16px]">send</span>
                                <span>Kirim Pesan</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <script>
            (function () {
                const modal = document.getElementById('public-inquiry-modal');
                const openBtn = document.getElementById('btn-open-public-inquiry');
                const closeBtn = document.getElementById('btn-close-public-inquiry');
                const cancelBtn = document.getElementById('btn-cancel-public-inquiry');
                const form = document.getElementById('public-inquiry-form');
                const feedback = document.getElementById('public-inquiry-feedback');
                const submitBtn = document.getElementById('btn-submit-public-inquiry');

                function toggleModal(show) {
                    if (!modal) return;
                    modal.classList.toggle('hidden', !show);
                }

                openBtn?.addEventListener('click', () => {
                    if (feedback) feedback.classList.add('hidden');
                    toggleModal(true);
                });
                closeBtn?.addEventListener('click', () => toggleModal(false));
                cancelBtn?.addEventListener('click', () => toggleModal(false));
                modal?.addEventListener('click', (e) => {
                    if (e.target === modal) toggleModal(false);
                });

                form?.addEventListener('submit', async (e) => {
                    e.preventDefault();
                    if (!submitBtn) return;
                    submitBtn.disabled = true;

                    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ||
                        form.querySelector('input[name="_token"]')?.value || '';
                    const payload = Object.fromEntries(new FormData(form).entries());

                    try {
                        const res = await fetch(`{{ route('inquiries.store') }}`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrf,
                            },
                            body: JSON.stringify(payload),
                        });
                        const json = await res.json().catch(() => ({}));
                        if (!res.ok) {
                            const firstErr = json.errors ? Object.values(json.errors).flat()[0] : null;
                            throw new Error(firstErr || json.message || 'Gagal mengirim pesan.');
                        }

                        if (feedback) {
                            const code = json.data?.ticket_code ? ` (${json.data.ticket_code})` : '';
                            feedback.textContent = (json.message || 'Pesan kerja sama berhasil dikirim.') + code;
                            feedback.className = 'p-3.5 rounded-xl text-sm font-medium bg-emerald-50 text-emerald-700 border border-emerald-200';
                        }
                        form.reset();
                    } catch (err) {
                        if (feedback) {
                            feedback.textContent = err.message;
                            feedback.className = 'p-3.5 rounded-xl text-sm font-medium bg-red-50 text-red-700 border border-red-200';
                        }
                    } finally {
                        submitBtn.disabled = false;
                    }
                });
            })();
        </script>
    @endif
</section>
