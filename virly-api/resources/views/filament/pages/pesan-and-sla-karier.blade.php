@php
    $inquiriesData = $inquiries ?? [];
    $metricsData = $metrics ?? [
        'total_count'         => 0,
        'kontrak_count'       => 0,
        'karier_count'        => 0,
        'replied_count'       => 0,
        'waiting_count'       => 0,
        'near_sla_count'      => 0,
        'avg_response_hours'  => 0.0,
        'sla_compliance_rate' => 100.0,
        'sla_met_count'       => 0,
        'sla_evaluated_count' => 0,
        'sla_target_hours'    => 24,
        'sla_warning_hours'   => 6,
    ];
    $slaData = $sla ?? [
        'sla_target_hours'  => 24,
        'sla_warning_hours' => 6,
        'sla_auto_notify'   => true,
    ];
    $targetParam = $selectedInquiryParam ?? (request()->query('pesan') ?? request()->query('ticket'));
    $firstInquiry = collect($inquiriesData)->first(function ($item) use ($targetParam) {
        if ($targetParam === null || $targetParam === '') {
            return false;
        }
        $norm = ltrim(strtoupper((string) $targetParam), '#');
        $codeNorm = ltrim(strtoupper((string) ($item['ticket_code'] ?? '')), '#');
        return (string) ($item['id'] ?? '') === (string) $targetParam || $codeNorm === $norm;
    }) ?? ($inquiriesData[0] ?? null);
@endphp

<div class="bg-surface font-body-md text-body-md text-on-surface antialiased min-h-screen overflow-x-clip">
    {{-- SIDEBAR --}}
    @include('partials.admin.sidebar')

    {{-- MAIN CONTENT AREA --}}
    <div class="pl-0 lg:pl-72 flex flex-col min-h-screen min-w-0 max-w-full">
        {{-- NAVBAR --}}
        @include('partials.admin.navbar', [
            'searchPlaceholder' => 'Cari tiket SLA, pesan rekruter, atau nama aset...',
        ])

        <main class="w-full pt-24 px-space-lg py-space-lg bg-surface flex-1">
            <div class="flex flex-col w-full gap-space-lg">
                {{-- Toast Feedback --}}
                <div id="inquiry-toast" class="hidden fixed bottom-6 right-6 z-50 px-4 py-3 rounded-xl shadow-lg text-sm font-semibold flex items-center gap-2 transition-all"></div>

                {{-- Breadcrumb & Header --}}
                <div class="flex flex-col gap-3">
                    <nav class="flex items-center gap-2 text-on-surface-variant font-label-sm text-label-sm">
                        <a href="{{ url('/admin') }}" class="hover:text-on-surface cursor-pointer transition-colors">Dashboard Admin</a>
                        <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                        <span class="text-primary font-semibold">Pesan &amp; SLA Karier</span>
                    </nav>

                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                        <div>
                            <h1 class="font-headline-md text-headline-md text-on-surface font-bold tracking-tight">
                                Pesan Masuk &amp; SLA Karier
                            </h1>
                            <p class="font-body-md text-body-md text-on-surface-variant mt-1 max-w-3xl">
                                Kelola pesan masuk, tawaran kerja sama, dan pemantauan SLA respons secara ringkas.
                            </p>
                        </div>

                        <div class="flex items-center gap-3 shrink-0">
                            <button id="btn-open-sla-modal" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-surface-container-lowest text-on-surface font-label-lg text-label-lg shadow-sm border border-surface-container-high/60 hover:bg-surface-container-high transition-all cursor-pointer" type="button">
                                <span class="material-symbols-outlined text-[18px]">tune</span>
                                <span>Pengaturan SLA</span>
                            </button>
                            <button id="btn-open-new-inquiry-modal" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-primary text-on-primary font-label-lg text-label-lg shadow-sm hover:bg-primary-container transition-all cursor-pointer" type="button">
                                <span class="material-symbols-outlined text-[18px]">add</span>
                                <span>Pesan Baru</span>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- 3 KPI Metric Cards --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-space-md">
                    <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col justify-between">
                        <div class="flex items-start justify-between">
                            <div>
                                <span class="font-label-sm text-label-sm uppercase tracking-wider font-semibold text-on-surface-variant">Rata-Rata Respons</span>
                                <div class="flex items-baseline gap-1.5 mt-1.5">
                                    <span id="kpi-avg-response" class="font-headline-sm text-headline-sm font-bold text-on-surface">{{ number_format((float) ($metricsData['avg_response_hours'] ?? 0), 1) }}</span>
                                    <span class="font-body-md text-body-md text-on-surface-variant">Jam</span>
                                </div>
                            </div>
                            <div class="w-10 h-10 rounded-lg bg-primary/10 text-primary flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[22px]">schedule</span>
                            </div>
                        </div>
                        <div id="kpi-sla-target-label" class="mt-3 pt-2 border-t border-surface-container-high/50 font-label-sm text-label-sm text-on-surface-variant">
                            Target SLA &lt; {{ $slaData['sla_target_hours'] ?? 24 }} jam
                        </div>
                    </div>

                    <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col justify-between">
                        <div class="flex items-start justify-between">
                            <div>
                                <span class="font-label-sm text-label-sm uppercase tracking-wider font-semibold text-on-surface-variant">Kepatuhan SLA</span>
                                <div class="flex items-baseline gap-1.5 mt-1.5">
                                    <span id="kpi-compliance-rate" class="font-headline-sm text-headline-sm font-bold text-on-surface">{{ number_format((float) ($metricsData['sla_compliance_rate'] ?? 100), 1) }}%</span>
                                </div>
                            </div>
                            <div class="w-10 h-10 rounded-lg bg-tertiary-fixed text-tertiary flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[22px]">verified</span>
                            </div>
                        </div>
                        <div id="kpi-compliance-sub" class="mt-3 pt-2 border-t border-surface-container-high/50 font-label-sm text-label-sm text-on-surface-variant">
                            {{ $metricsData['sla_met_count'] ?? 0 }} dari {{ $metricsData['sla_evaluated_count'] ?? 0 }} pesan tepat waktu
                        </div>
                    </div>

                    <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col justify-between">
                        <div class="flex items-start justify-between">
                            <div>
                                <span class="font-label-sm text-label-sm uppercase tracking-wider font-semibold text-on-surface-variant">Menunggu Balasan</span>
                                <div class="flex items-baseline gap-1.5 mt-1.5">
                                    <span id="kpi-waiting-count" class="font-headline-sm text-headline-sm font-bold text-on-surface">{{ $metricsData['waiting_count'] ?? 0 }}</span>
                                    <span class="font-body-md text-body-md text-on-surface-variant">Pesan</span>
                                </div>
                            </div>
                            <div class="w-10 h-10 rounded-lg bg-secondary-fixed text-secondary flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[22px]">mark_email_unread</span>
                            </div>
                        </div>
                        <div id="kpi-near-sla-sub" class="mt-3 pt-2 border-t border-surface-container-high/50 font-label-sm text-label-sm text-on-surface-variant">
                            {{ $metricsData['near_sla_count'] ?? 0 }} mendekati batas waktu SLA
                        </div>
                    </div>
                </div>

                {{-- 2-Column Workspace: Daftar Penampung Pesan & Panel Detail/Balasan --}}
                <div class="grid grid-cols-1 xl:grid-cols-12 gap-space-lg items-start">
                    {{-- Kolom Kiri: Filter & Stack Penampung Pesan --}}
                    <div class="xl:col-span-7 flex flex-col gap-4">
                        <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col gap-3">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div class="relative flex-1">
                                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px]">search</span>
                                    <input id="inquiry-search-input" class="w-full bg-surface-container-low rounded-lg pl-9 pr-3 py-2 font-body-md text-body-md text-on-surface placeholder:text-on-surface-variant/70 border border-outline-variant/40 focus:outline-none focus:ring-2 focus:ring-primary/20 transition-all" placeholder="Cari pengirim atau subjek pesan..." type="text">
                                </div>
                                <button id="inquiry-sort-btn" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg bg-surface-container-low text-on-surface-variant hover:text-on-surface font-label-sm text-label-sm font-semibold transition-colors cursor-pointer shrink-0" type="button">
                                    <span class="material-symbols-outlined text-[16px]">swap_vert</span>
                                    <span id="inquiry-sort-label">SLA Terdekat</span>
                                </button>
                            </div>

                            <div class="flex items-center gap-1 overflow-x-auto pb-0.5" id="inquiry-filter-tabs">
                                <button data-filter="all" class="inquiry-tab-btn px-3 py-1.5 rounded-lg bg-primary text-on-primary font-label-sm text-label-sm font-semibold shrink-0 cursor-pointer" type="button">Semua ({{ $metricsData['total_count'] ?? 0 }})</button>
                                <button data-filter="Kontrak" class="inquiry-tab-btn px-3 py-1.5 rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface font-label-sm text-label-sm font-semibold shrink-0 transition-colors cursor-pointer" type="button">Kontrak ({{ $metricsData['kontrak_count'] ?? 0 }})</button>
                                <button data-filter="Karier" class="inquiry-tab-btn px-3 py-1.5 rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface font-label-sm text-label-sm font-semibold shrink-0 transition-colors cursor-pointer" type="button">Karier ({{ $metricsData['karier_count'] ?? 0 }})</button>
                                <button data-filter="replied" class="inquiry-tab-btn px-3 py-1.5 rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface font-label-sm text-label-sm font-semibold shrink-0 transition-colors cursor-pointer" type="button">Dibalas ({{ $metricsData['replied_count'] ?? 0 }})</button>
                            </div>
                        </div>

                        {{-- Penampung Kartu Pesan --}}
                        <div id="inquiry-list-container" class="flex flex-col gap-3">
                            @forelse ($inquiriesData as $idx => $item)
                                @php
                                    $isFirst = $idx === 0;
                                    $isReplied = ($item['status'] ?? '') === 'replied';
                                    $badgeClass = $isReplied
                                        ? 'bg-tertiary-fixed text-tertiary'
                                        : (($item['is_near_sla'] ?? false) ? 'bg-secondary-container text-on-secondary-container' : 'bg-primary-fixed text-primary');
                                    $categoryLabel = $isReplied ? 'Telah Dibalas' : (($item['category'] ?? 'Kontrak') === 'Karier' ? 'Peluang Karier' : 'Kontrak Studio');
                                    $categoryTextClass = $isReplied ? 'text-tertiary' : (($item['category'] ?? 'Kontrak') === 'Karier' ? 'text-secondary' : 'text-primary');
                                @endphp
                                <div data-inquiry-id="{{ $item['id'] }}" class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm {{ $isFirst ? 'ring-2 ring-primary' : 'hover:shadow-md' }} relative cursor-pointer transition-all">
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <div class="w-10 h-10 rounded-full {{ $isReplied ? 'bg-surface-container text-on-surface-variant' : 'bg-primary-fixed text-primary' }} font-bold flex items-center justify-center font-title-md text-title-md shrink-0">
                                                {{ $item['initials'] }}
                                            </div>
                                            <div class="min-w-0">
                                                <div class="flex items-center gap-2 flex-wrap">
                                                    <span class="font-title-md text-title-md font-bold text-on-surface truncate">{{ $item['sender_name'] }}</span>
                                                    @if (!empty($item['organization']))
                                                        <span class="font-label-sm text-label-sm text-on-surface-variant truncate">&bull; {{ $item['organization'] }}</span>
                                                    @endif
                                                </div>
                                                <div class="font-label-sm text-label-sm {{ $categoryTextClass }} font-semibold mt-0.5">{{ $categoryLabel }}</div>
                                            </div>
                                        </div>
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full {{ $badgeClass }} font-label-sm text-label-sm font-semibold shrink-0">
                                            {{ $item['sla_remaining_label'] }}
                                        </span>
                                    </div>
                                    <h2 class="font-title-md text-title-md font-bold text-on-surface mt-3 truncate">
                                        {{ $item['subject'] }}
                                    </h2>
                                    <p class="font-body-md text-body-md text-on-surface-variant line-clamp-1 mt-1">
                                        {{ $item['message'] }}
                                    </p>
                                    <div class="flex items-center justify-between gap-2 mt-3 pt-3 border-t border-surface-container-high/50 font-label-sm text-label-sm text-on-surface-variant">
                                        <span>{{ $item['ticket_code'] }} &bull; {{ $item['engagement_type'] ?: $item['category'] }}</span>
                                        <span>{{ $item['created_human'] }}</span>
                                    </div>
                                </div>
                            @empty
                                <div class="bg-surface-container-lowest rounded-xl p-10 text-center shadow-sm border border-dashed border-outline-variant/50 flex flex-col items-center gap-3">
                                    <div class="w-12 h-12 rounded-2xl bg-primary-fixed text-primary flex items-center justify-center">
                                        <span class="material-symbols-outlined text-[26px]">mark_email_read</span>
                                    </div>
                                    <div class="space-y-1 max-w-sm">
                                        <h3 class="font-title-md text-title-md font-bold text-on-surface">Belum Ada Pesan Masuk</h3>
                                        <p class="font-body-md text-body-md text-on-surface-variant">
                                            Kotak masuk masih kosong. Pesan kerja sama dari portofolio publik maupun tiket manual akan tampil di sini.
                                        </p>
                                    </div>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    {{-- Kolom Kanan: Penampung Isi Pesan & Form Balasan Singkat --}}
                    <div class="xl:col-span-5 flex flex-col gap-4 sticky top-24">
                        <div id="inquiry-detail-panel" class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col gap-4">
                            <div id="inquiry-detail-empty" class="{{ $firstInquiry ? 'hidden' : '' }} py-10 px-4 text-center flex flex-col items-center gap-2.5">
                                <div class="w-11 h-11 rounded-xl bg-surface-container text-on-surface-variant flex items-center justify-center">
                                    <span class="material-symbols-outlined text-[24px]">inbox</span>
                                </div>
                                <div class="font-title-md text-title-md font-bold text-on-surface">Tidak Ada Tiket Dipilih</div>
                                <p class="font-label-sm text-label-sm text-on-surface-variant max-w-xs">
                                    Saat ada pesan masuk dari pengunjung atau tiket baru dibuat, detail pengirim dan kolom balasan akan muncul di sini.
                                </p>
                            </div>

                            <div id="inquiry-detail-content" class="{{ $firstInquiry ? '' : 'hidden' }} flex flex-col gap-4">
                            <div class="flex items-start justify-between gap-3 pb-3 border-b border-surface-container-high/60">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div id="detail-initials" class="w-11 h-11 rounded-xl bg-primary-fixed text-primary font-bold flex items-center justify-center font-title-md text-title-md shrink-0">
                                        {{ $firstInquiry['initials'] ?? 'IN' }}
                                    </div>
                                    <div class="min-w-0">
                                        <div id="detail-sender-name" class="font-title-md text-title-md font-bold text-on-surface truncate">
                                            {{ $firstInquiry['sender_name'] ?? 'Pilih Pesan' }}
                                        </div>
                                        <div id="detail-sender-meta" class="font-label-sm text-label-sm text-on-surface-variant truncate">
                                            @if ($firstInquiry)
                                                {{ trim(($firstInquiry['sender_role'] ?? '') . (!empty($firstInquiry['organization']) ? ' • ' . $firstInquiry['organization'] : '')) ?: $firstInquiry['sender_email'] }}
                                            @else
                                                Tidak ada tiket dipilih
                                            @endif
                                        </div>
                                        <div id="detail-sender-email" class="font-label-sm text-label-sm text-primary truncate mt-0.5">
                                            {{ $firstInquiry['sender_email'] ?? '' }}
                                        </div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <span id="detail-ticket-code" class="font-label-sm text-label-sm font-mono text-on-surface-variant">{{ $firstInquiry['ticket_code'] ?? '-' }}</span>
                                    <button id="btn-delete-inquiry" type="button" title="Hapus Tiket" class="p-1.5 rounded-lg text-on-surface-variant hover:text-error hover:bg-error/10 transition-colors cursor-pointer {{ $firstInquiry ? '' : 'hidden' }}">
                                        <span class="material-symbols-outlined text-[18px]">delete</span>
                                    </button>
                                </div>
                            </div>

                            <div class="p-3 rounded-lg bg-primary-fixed/40 flex items-center justify-between gap-2">
                                <span id="detail-sla-status" class="font-label-sm text-label-sm font-semibold text-on-surface">
                                    Batas SLA: {{ $firstInquiry['sla_remaining_label'] ?? 'Aktif' }}
                                </span>
                                <span id="detail-sla-target" class="font-label-sm text-label-sm font-bold text-primary">
                                    &lt; {{ $slaData['sla_target_hours'] ?? 24 }} Jam
                                </span>
                            </div>

                            <div class="p-3.5 rounded-xl bg-surface-container-low text-on-surface font-body-md text-body-md space-y-2">
                                <div id="detail-subject" class="font-title-md text-title-md font-bold text-on-surface">
                                    {{ $firstInquiry['subject'] ?? 'Belum ada pesan dipilih' }}
                                </div>
                                <p id="detail-message" class="text-on-surface-variant whitespace-pre-line">
                                    {{ $firstInquiry['message'] ?? 'Pilih salah satu pesan di sebelah kiri untuk membaca isi lengkap dan membalas.' }}
                                </p>
                            </div>

                            <div id="detail-sent-reply-box" class="{{ !empty($firstInquiry['reply_message']) ? '' : 'hidden' }} p-3.5 rounded-xl bg-tertiary-fixed/40 border border-tertiary/20 text-on-surface font-body-md text-body-md space-y-1">
                                <div class="font-label-sm text-label-sm font-bold text-tertiary flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-[16px]">check_circle</span>
                                    <span>Balasan Terkirim</span>
                                </div>
                                <p id="detail-sent-reply-text" class="text-on-surface-variant whitespace-pre-line">{{ $firstInquiry['reply_message'] ?? '' }}</p>
                            </div>

                            <div class="flex flex-col gap-2">
                                <label class="font-label-sm text-label-sm font-semibold text-on-surface" for="pesan-balasan">
                                    Balasan Singkat
                                </label>
                                <textarea
                                    id="pesan-balasan"
                                    rows="4"
                                    class="w-full bg-surface-container-low rounded-lg p-3 font-body-md text-body-md text-on-surface placeholder:text-on-surface-variant/70 border border-outline-variant/40 focus:outline-none focus:ring-2 focus:ring-primary/20 resize-none"
                                    placeholder="Tulis balasan singkat di sini..."
                                >{{ $firstInquiry['reply_draft'] ?? $firstInquiry['reply_message'] ?? '' }}</textarea>
                            </div>

                            <div class="flex items-center justify-end gap-2 pt-1">
                                <button id="btn-save-draft" class="px-4 py-2 rounded-lg bg-surface-container-low text-on-surface hover:bg-surface-container-high font-label-sm text-label-sm font-semibold transition-colors cursor-pointer" type="button">
                                    Simpan Draft
                                </button>
                                <button id="btn-send-reply" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-primary text-on-primary hover:bg-primary-container font-label-sm text-label-sm font-semibold shadow-sm transition-all cursor-pointer" type="button">
                                    <span class="material-symbols-outlined text-[16px]">send</span>
                                    <span>Kirim Balasan</span>
                                </button>
                            </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    {{-- Modal Pengaturan SLA --}}
    <div id="sla-settings-modal" class="hidden fixed inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-surface-container-lowest rounded-2xl w-full max-w-md p-6 shadow-xl border border-outline-variant/30 space-y-5">
            <div class="flex items-center justify-between border-b border-surface-container-high/60 pb-3">
                <div>
                    <h3 class="font-title-md text-title-md font-bold text-on-surface">Pengaturan SLA Respons</h3>
                    <p class="font-label-sm text-label-sm text-on-surface-variant">Atur target batas waktu balasan untuk setiap pesan baru.</p>
                </div>
                <button type="button" data-close-modal="sla-settings-modal" class="p-1.5 rounded-lg text-on-surface-variant hover:bg-surface-container-high cursor-pointer">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>

            <form id="sla-settings-form" class="space-y-4">
                <div>
                    <label for="input-sla-target" class="block font-label-sm text-label-sm font-semibold text-on-surface mb-1.5">Target SLA Maksimal (Jam)</label>
                    <input id="input-sla-target" name="sla_target_hours" type="number" min="1" max="168" value="{{ $slaData['sla_target_hours'] ?? 24 }}" required class="w-full bg-surface-container-low rounded-lg px-3.5 py-2.5 text-sm text-on-surface border border-outline-variant/40 focus:outline-none focus:ring-2 focus:ring-primary/20">
                </div>
                <div>
                    <label for="input-sla-warning" class="block font-label-sm text-label-sm font-semibold text-on-surface mb-1.5">Batas Peringatan Mendekati SLA (Jam)</label>
                    <input id="input-sla-warning" name="sla_warning_hours" type="number" min="1" max="72" value="{{ $slaData['sla_warning_hours'] ?? 6 }}" required class="w-full bg-surface-container-low rounded-lg px-3.5 py-2.5 text-sm text-on-surface border border-outline-variant/40 focus:outline-none focus:ring-2 focus:ring-primary/20">
                </div>
                <label class="flex items-center gap-2.5 cursor-pointer select-none">
                    <input id="input-sla-notify" name="sla_auto_notify" type="checkbox" {{ !empty($slaData['sla_auto_notify']) ? 'checked' : '' }} class="w-4 h-4 rounded border-outline-variant text-primary focus:ring-primary">
                    <span class="text-sm text-on-surface">Tandai prioritas otomatis saat mendekati batas SLA</span>
                </label>

                <div class="flex items-center justify-end gap-2 pt-2 border-t border-surface-container-high/60">
                    <button type="button" data-close-modal="sla-settings-modal" class="px-4 py-2 rounded-lg bg-surface-container-low text-on-surface font-label-sm text-label-sm font-semibold hover:bg-surface-container-high cursor-pointer">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-primary text-on-primary font-label-sm text-label-sm font-semibold hover:bg-primary-container shadow-sm cursor-pointer">Simpan Pengaturan SLA</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal + Pesan Baru --}}
    <div id="new-inquiry-modal" class="hidden fixed inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-surface-container-lowest rounded-2xl w-full max-w-lg p-6 shadow-xl border border-outline-variant/30 space-y-5 max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between border-b border-surface-container-high/60 pb-3">
                <div>
                    <h3 class="font-title-md text-title-md font-bold text-on-surface">Tambah Tiket Pesan Baru</h3>
                    <p class="font-label-sm text-label-sm text-on-surface-variant">Catat peluang proyek atau tawaran karier baru ke dalam daftar SLA.</p>
                </div>
                <button type="button" data-close-modal="new-inquiry-modal" class="p-1.5 rounded-lg text-on-surface-variant hover:bg-surface-container-high cursor-pointer">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>

            <form id="new-inquiry-form" class="space-y-3.5">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-label-sm text-label-sm font-semibold text-on-surface mb-1">Nama Pengirim *</label>
                        <input name="sender_name" type="text" required placeholder="Contoh: Raka Mahendra" class="w-full bg-surface-container-low rounded-lg px-3 py-2 text-sm text-on-surface border border-outline-variant/40">
                    </div>
                    <div>
                        <label class="block font-label-sm text-label-sm font-semibold text-on-surface mb-1">Email Pengirim *</label>
                        <input name="sender_email" type="email" required placeholder="raka@studio.id" class="w-full bg-surface-container-low rounded-lg px-3 py-2 text-sm text-on-surface border border-outline-variant/40">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-label-sm text-label-sm font-semibold text-on-surface mb-1">Peran / Jabatan</label>
                        <input name="sender_role" type="text" placeholder="Art Director" class="w-full bg-surface-container-low rounded-lg px-3 py-2 text-sm text-on-surface border border-outline-variant/40">
                    </div>
                    <div>
                        <label class="block font-label-sm text-label-sm font-semibold text-on-surface mb-1">Perusahaan / Studio</label>
                        <input name="organization" type="text" placeholder="Nusantara Animation" class="w-full bg-surface-container-low rounded-lg px-3 py-2 text-sm text-on-surface border border-outline-variant/40">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-label-sm text-label-sm font-semibold text-on-surface mb-1">Kategori *</label>
                        <select name="category" required class="w-full bg-surface-container-low rounded-lg px-3 py-2 text-sm text-on-surface border border-outline-variant/40">
                            <option value="Kontrak">Kontrak Studio</option>
                            <option value="Karier">Peluang Karier</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-label-sm text-label-sm font-semibold text-on-surface mb-1">Tipe Kerja Sama</label>
                        <input name="engagement_type" type="text" placeholder="Kontrak 3 Bulan / Full-Time" class="w-full bg-surface-container-low rounded-lg px-3 py-2 text-sm text-on-surface border border-outline-variant/40">
                    </div>
                </div>
                <div>
                    <label class="block font-label-sm text-label-sm font-semibold text-on-surface mb-1">Subjek Pesan *</label>
                    <input name="subject" type="text" required placeholder="Tawaran Pembuatan Aset 3D" class="w-full bg-surface-container-low rounded-lg px-3 py-2 text-sm text-on-surface border border-outline-variant/40">
                </div>
                <div>
                    <label class="block font-label-sm text-label-sm font-semibold text-on-surface mb-1">Isi Pesan *</label>
                    <textarea name="message" rows="3" required placeholder="Detail kebutuhan proyek atau tawaran..." class="w-full bg-surface-container-low rounded-lg px-3 py-2 text-sm text-on-surface border border-outline-variant/40 resize-none"></textarea>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2 border-t border-surface-container-high/60">
                    <button type="button" data-close-modal="new-inquiry-modal" class="px-4 py-2 rounded-lg bg-surface-container-low text-on-surface font-label-sm text-label-sm font-semibold hover:bg-surface-container-high cursor-pointer">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-primary text-on-primary font-label-sm text-label-sm font-semibold hover:bg-primary-container shadow-sm cursor-pointer">Simpan Tiket</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function () {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || @json(csrf_token());

            const state = {
                inquiries: @json($inquiriesData),
                metrics: @json($metricsData),
                sla: @json($slaData),
                selectedId: @json($firstInquiry['id'] ?? null),
                deepLinkParam: @json($targetParam ?? null),
                filter: 'all',
                search: '',
                sortBy: 'sla', // 'sla' | 'newest'
            };

            const elList = document.getElementById('inquiry-list-container');
            const elSearch = document.getElementById('inquiry-search-input');
            const elSortBtn = document.getElementById('inquiry-sort-btn');
            const elSortLabel = document.getElementById('inquiry-sort-label');
            const elTabs = document.querySelectorAll('.inquiry-tab-btn');
            const elToast = document.getElementById('inquiry-toast');
            const elTextarea = document.getElementById('pesan-balasan');

            function escapeHtml(str) {
                return String(str ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;');
            }

            function showToast(message, isError = false) {
                if (!elToast) return;
                elToast.textContent = message;
                elToast.className = 'fixed bottom-6 right-6 z-50 px-4 py-3 rounded-xl shadow-lg text-sm font-semibold flex items-center gap-2 transition-all ' +
                    (isError ? 'bg-red-600 text-white' : 'bg-[#10b981] text-white');
                clearTimeout(window.__inquiryToastTimer);
                window.__inquiryToastTimer = setTimeout(() => {
                    elToast.classList.add('hidden');
                }, 3200);
            }

            function updateKpisAndTabs() {
                const m = state.metrics || {};
                const s = state.sla || {};

                const avgEl = document.getElementById('kpi-avg-response');
                const targetEl = document.getElementById('kpi-sla-target-label');
                const compEl = document.getElementById('kpi-compliance-rate');
                const compSubEl = document.getElementById('kpi-compliance-sub');
                const waitEl = document.getElementById('kpi-waiting-count');
                const nearEl = document.getElementById('kpi-near-sla-sub');

                if (avgEl) avgEl.textContent = Number(m.avg_response_hours ?? 0).toFixed(1);
                if (targetEl) targetEl.innerHTML = 'Target SLA &lt; ' + Number(s.sla_target_hours ?? 24) + ' jam';
                if (compEl) compEl.textContent = Number(m.sla_compliance_rate ?? 100).toFixed(1) + '%';
                if (compSubEl) compSubEl.textContent = `${m.sla_met_count ?? 0} dari ${m.sla_evaluated_count ?? 0} pesan tepat waktu`;
                if (waitEl) waitEl.textContent = m.waiting_count ?? 0;
                if (nearEl) nearEl.textContent = `${m.near_sla_count ?? 0} mendekati batas waktu SLA`;

                const labels = {
                    all: `Semua (${m.total_count ?? 0})`,
                    Kontrak: `Kontrak (${m.kontrak_count ?? 0})`,
                    Karier: `Karier (${m.karier_count ?? 0})`,
                    replied: `Dibalas (${m.replied_count ?? 0})`,
                };

                elTabs.forEach((btn) => {
                    const key = btn.getAttribute('data-filter');
                    if (labels[key]) btn.textContent = labels[key];
                    const active = state.filter === key;
                    btn.className = active
                        ? 'inquiry-tab-btn px-3 py-1.5 rounded-lg bg-primary text-on-primary font-label-sm text-label-sm font-semibold shrink-0 cursor-pointer'
                        : 'inquiry-tab-btn px-3 py-1.5 rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface font-label-sm text-label-sm font-semibold shrink-0 transition-colors cursor-pointer';
                });

                syncGlobalInquiryBadges();
            }

            function syncGlobalInquiryBadges() {
                const waitingCount = Number(state.metrics?.waiting_count ?? 0);
                ['sidebar-waiting-inquiries-badge', 'navbar-waiting-inquiries-badge'].forEach((id) => {
                    const badge = document.getElementById(id);
                    if (!badge) return;
                    badge.textContent = waitingCount;
                    badge.classList.toggle('hidden', waitingCount <= 0);
                    badge.classList.toggle('inline-flex', waitingCount > 0);
                });

                const navSub = document.getElementById('navbar-notif-subtitle');
                if (navSub) navSub.textContent = `${waitingCount} pesan menunggu balasan`;

                const navList = document.getElementById('navbar-notif-list');
                if (navList) {
                    const waitingItems = (state.inquiries || []).filter((i) => i.status !== 'replied').slice(0, 5);
                    navList.innerHTML = waitingItems.length ? waitingItems.map((i) => `
                        <div class="p-3 hover:bg-surface-container-low/70 transition-colors flex flex-col gap-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-bold text-on-surface truncate">${escapeHtml(i.sender_name)}</span>
                                <span class="px-1.5 py-0.5 rounded bg-primary-fixed text-primary text-[10px] font-bold shrink-0">${escapeHtml(i.category)}</span>
                            </div>
                            <p class="text-xs text-on-surface-variant line-clamp-1">${escapeHtml(i.subject)}</p>
                            <div class="flex items-center justify-between pt-1">
                                <span class="text-[11px] text-secondary">${escapeHtml(i.ticket_code)} &bull; ${escapeHtml(i.created_human)}</span>
                                <a href="{{ url('/admin/pesan-and-sla-karier') }}?pesan=${i.id}" class="text-[11px] font-bold text-primary hover:underline flex items-center gap-0.5">
                                    <span>Balas di Halaman Pesan</span>
                                    <span class="material-symbols-outlined text-[13px]">arrow_forward</span>
                                </a>
                            </div>
                        </div>`).join('') : '<div class="p-4 text-center text-xs text-on-surface-variant">Semua pesan masuk sudah dibalas.</div>';
                }
            }

            window.resetInquiryFilters = function () {
                state.filter = 'all';
                state.search = '';
                if (elSearch) elSearch.value = '';
                const navSearch = document.getElementById('admin-navbar-search');
                if (navSearch) navSearch.value = '';
                updateKpisAndTabs();
                renderList();
                renderDetail();
            };

            function getFilteredInquiries() {
                let items = [...state.inquiries];

                if (state.filter === 'Kontrak') {
                    items = items.filter((i) => i.category === 'Kontrak');
                } else if (state.filter === 'Karier') {
                    items = items.filter((i) => i.category === 'Karier');
                } else if (state.filter === 'replied') {
                    items = items.filter((i) => i.status === 'replied');
                }

                const q = state.search.trim().toLowerCase();
                if (q) {
                    items = items.filter((i) =>
                        (i.sender_name || '').toLowerCase().includes(q) ||
                        (i.subject || '').toLowerCase().includes(q) ||
                        (i.organization || '').toLowerCase().includes(q) ||
                        (i.ticket_code || '').toLowerCase().includes(q)
                    );
                }

                if (state.sortBy === 'sla') {
                    items.sort((a, b) => {
                        const aRep = a.status === 'replied' ? 1 : 0;
                        const bRep = b.status === 'replied' ? 1 : 0;
                        if (aRep !== bRep) return aRep - bRep;
                        return (a.sla_remaining_seconds ?? 0) - (b.sla_remaining_seconds ?? 0);
                    });
                } else {
                    items.sort((a, b) => (b.created_at_ts ?? 0) - (a.created_at_ts ?? 0));
                }

                return items;
            }

            function renderList() {
                if (!elList) return;
                const items = getFilteredInquiries();

                if (!items.length) {
                    state.selectedId = null;
                    if (!state.inquiries.length) {
                        elList.innerHTML = `
                            <div class="bg-surface-container-lowest rounded-xl p-10 text-center shadow-sm border border-dashed border-outline-variant/50 flex flex-col items-center gap-3">
                                <div class="w-12 h-12 rounded-2xl bg-primary-fixed text-primary flex items-center justify-center">
                                    <span class="material-symbols-outlined text-[26px]">mark_email_read</span>
                                </div>
                                <div class="space-y-1 max-w-sm">
                                    <h3 class="font-title-md text-title-md font-bold text-on-surface">Belum Ada Pesan Masuk</h3>
                                    <p class="font-body-md text-body-md text-on-surface-variant">Kotak masuk masih kosong. Pesan kerja sama dari portofolio publik maupun tiket manual akan tampil di sini.</p>
                                </div>
                                <button type="button" onclick="document.getElementById('btn-open-new-inquiry-modal')?.click()" class="mt-1 inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-primary text-on-primary font-label-sm text-label-sm font-semibold hover:bg-primary-container transition-colors cursor-pointer">
                                    <span class="material-symbols-outlined text-[16px]">add</span>
                                    <span>Tambah Pesan Baru</span>
                                </button>
                            </div>`;
                    } else {
                        elList.innerHTML = `
                            <div class="bg-surface-container-lowest rounded-xl p-10 text-center shadow-sm border border-dashed border-outline-variant/50 flex flex-col items-center gap-3">
                                <div class="w-11 h-11 rounded-xl bg-surface-container text-on-surface-variant flex items-center justify-center">
                                    <span class="material-symbols-outlined text-[24px]">search_off</span>
                                </div>
                                <div class="space-y-1 max-w-sm">
                                    <h3 class="font-title-md text-title-md font-bold text-on-surface">Tidak Ada Pesan yang Cocok</h3>
                                    <p class="font-body-md text-body-md text-on-surface-variant">Tidak ada tiket pada filter atau kata kunci pencarian saat ini.</p>
                                </div>
                                <button type="button" onclick="resetInquiryFilters()" class="mt-1 px-4 py-2 rounded-lg bg-surface-container-low text-on-surface hover:bg-surface-container-high font-label-sm text-label-sm font-semibold transition-colors cursor-pointer">
                                    Reset Filter
                                </button>
                            </div>`;
                    }
                    return;
                }

                if (!items.some((i) => i.id === state.selectedId)) {
                    state.selectedId = items[0].id;
                }

                elList.innerHTML = items.map((item) => {
                    const isSelected = item.id === state.selectedId;
                    const isReplied = item.status === 'replied';
                    const isNear = Boolean(item.is_near_sla);
                    const badgeClass = isReplied
                        ? 'bg-tertiary-fixed text-tertiary'
                        : (isNear ? 'bg-secondary-container text-on-secondary-container' : 'bg-primary-fixed text-primary');
                    const catLabel = isReplied ? 'Telah Dibalas' : (item.category === 'Karier' ? 'Peluang Karier' : 'Kontrak Studio');
                    const catColor = isReplied ? 'text-tertiary' : (item.category === 'Karier' ? 'text-secondary' : 'text-primary');
                    const avatarClass = isReplied ? 'bg-surface-container text-on-surface-variant' : 'bg-primary-fixed text-primary';

                    return `
                        <div data-inquiry-id="${item.id}" class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm ${isSelected ? 'ring-2 ring-primary' : 'hover:shadow-md'} relative cursor-pointer transition-all">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-10 h-10 rounded-full ${avatarClass} font-bold flex items-center justify-center font-title-md text-title-md shrink-0">
                                        ${escapeHtml(item.initials)}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span class="font-title-md text-title-md font-bold text-on-surface truncate">${escapeHtml(item.sender_name)}</span>
                                            ${item.organization ? `<span class="font-label-sm text-label-sm text-on-surface-variant truncate">&bull; ${escapeHtml(item.organization)}</span>` : ''}
                                        </div>
                                        <div class="font-label-sm text-label-sm ${catColor} font-semibold mt-0.5">${escapeHtml(catLabel)}</div>
                                    </div>
                                </div>
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full ${badgeClass} font-label-sm text-label-sm font-semibold shrink-0">
                                    ${escapeHtml(item.sla_remaining_label)}
                                </span>
                            </div>
                            <h2 class="font-title-md text-title-md font-bold text-on-surface mt-3 truncate">${escapeHtml(item.subject)}</h2>
                            <p class="font-body-md text-body-md text-on-surface-variant line-clamp-1 mt-1">${escapeHtml(item.message)}</p>
                            <div class="flex items-center justify-between gap-2 mt-3 pt-3 border-t border-surface-container-high/50 font-label-sm text-label-sm text-on-surface-variant">
                                <span>${escapeHtml(item.ticket_code)} &bull; ${escapeHtml(item.engagement_type || item.category)}</span>
                                <span>${escapeHtml(item.created_human)}</span>
                            </div>
                        </div>
                    `;
                }).join('');

                elList.querySelectorAll('[data-inquiry-id]').forEach((card) => {
                    card.addEventListener('click', () => {
                        state.selectedId = Number(card.getAttribute('data-inquiry-id'));
                        renderList();
                        renderDetail();
                    });
                });
            }

            function renderDetail() {
                const item = state.inquiries.find((i) => i.id === state.selectedId) || null;
                const deleteBtn = document.getElementById('btn-delete-inquiry');
                const sentBox = document.getElementById('detail-sent-reply-box');
                const sentText = document.getElementById('detail-sent-reply-text');
                const emptyBox = document.getElementById('inquiry-detail-empty');
                const contentBox = document.getElementById('inquiry-detail-content');

                if (!item) {
                    if (emptyBox) emptyBox.classList.remove('hidden');
                    if (contentBox) contentBox.classList.add('hidden');
                    if (elTextarea) elTextarea.value = '';
                    if (deleteBtn) deleteBtn.classList.add('hidden');
                    if (sentBox) sentBox.classList.add('hidden');
                    return;
                }

                if (emptyBox) emptyBox.classList.add('hidden');
                if (contentBox) contentBox.classList.remove('hidden');

                document.getElementById('detail-initials').textContent = item.initials || 'IN';
                document.getElementById('detail-sender-name').textContent = item.sender_name || '';
                const meta = [item.sender_role, item.organization].filter(Boolean).join(' • ');
                document.getElementById('detail-sender-meta').textContent = meta || item.sender_email || '';
                document.getElementById('detail-sender-email').textContent = item.sender_email || '';
                document.getElementById('detail-ticket-code').textContent = item.ticket_code || '';
                document.getElementById('detail-sla-status').textContent = 'Batas SLA: ' + (item.sla_remaining_label || 'Aktif');
                document.getElementById('detail-sla-target').innerHTML = '&lt; ' + Number(state.sla?.sla_target_hours ?? 24) + ' Jam';
                document.getElementById('detail-subject').textContent = item.subject || '';
                document.getElementById('detail-message').textContent = item.message || '';

                if (deleteBtn) deleteBtn.classList.remove('hidden');

                if (item.reply_message) {
                    sentBox.classList.remove('hidden');
                    sentText.textContent = item.reply_message;
                } else {
                    sentBox.classList.add('hidden');
                    sentText.textContent = '';
                }

                if (elTextarea) {
                    elTextarea.value = item.reply_draft || item.reply_message || '';
                }
            }

            async function sendJson(url, method, body) {
                const res = await fetch(url, {
                    method,
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: body ? JSON.stringify(body) : undefined,
                });
                const json = await res.json().catch(() => ({}));
                if (!res.ok) {
                    const firstErr = json.errors ? Object.values(json.errors).flat()[0] : null;
                    throw new Error(firstErr || json.message || 'Terjadi kesalahan pada server.');
                }
                return json;
            }

            async function handleReply(action) {
                if (!state.selectedId) {
                    showToast('Pilih tiket pesan terlebih dahulu.', true);
                    return;
                }
                const content = elTextarea ? elTextarea.value.trim() : '';
                if (action === 'send' && !content) {
                    showToast('Isi balasan wajib ditulis sebelum mengirim.', true);
                    return;
                }
                try {
                    const json = await sendJson(`{{ url('/admin/inquiries') }}/${state.selectedId}/reply`, 'POST', {
                        action,
                        reply_content: content,
                    });
                    state.inquiries = json.inquiries || state.inquiries;
                    state.metrics = json.metrics || state.metrics;
                    state.sla = json.sla || state.sla;
                    updateKpisAndTabs();
                    renderList();
                    renderDetail();
                    showToast(json.message || 'Berhasil disimpan.');
                } catch (err) {
                    showToast(err.message, true);
                }
            }

            document.getElementById('btn-save-draft')?.addEventListener('click', () => handleReply('draft'));
            document.getElementById('btn-send-reply')?.addEventListener('click', () => handleReply('send'));

            document.getElementById('btn-delete-inquiry')?.addEventListener('click', async () => {
                if (!state.selectedId) return;
                if (!confirm('Hapus tiket pesan ini dari daftar?')) return;
                try {
                    const json = await sendJson(`{{ url('/admin/inquiries') }}/${state.selectedId}`, 'DELETE');
                    state.inquiries = json.inquiries || [];
                    state.metrics = json.metrics || state.metrics;
                    state.selectedId = state.inquiries[0]?.id ?? null;
                    updateKpisAndTabs();
                    renderList();
                    renderDetail();
                    showToast(json.message || 'Tiket dihapus.');
                } catch (err) {
                    showToast(err.message, true);
                }
            });

            elTabs.forEach((btn) => {
                btn.addEventListener('click', () => {
                    state.filter = btn.getAttribute('data-filter') || 'all';
                    updateKpisAndTabs();
                    renderList();
                    renderDetail();
                });
            });

            elSearch?.addEventListener('input', (e) => {
                state.search = e.target.value || '';
                renderList();
                renderDetail();
            });

            elSortBtn?.addEventListener('click', () => {
                state.sortBy = state.sortBy === 'sla' ? 'newest' : 'sla';
                if (elSortLabel) {
                    elSortLabel.textContent = state.sortBy === 'sla' ? 'SLA Terdekat' : 'Terbaru';
                }
                renderList();
            });

            // Modal helpers
            function openModal(id) {
                document.getElementById(id)?.classList.remove('hidden');
            }
            function closeModal(id) {
                document.getElementById(id)?.classList.add('hidden');
            }

            document.getElementById('btn-open-sla-modal')?.addEventListener('click', () => openModal('sla-settings-modal'));
            document.getElementById('btn-open-new-inquiry-modal')?.addEventListener('click', () => openModal('new-inquiry-modal'));
            document.querySelectorAll('[data-close-modal]').forEach((btn) => {
                btn.addEventListener('click', () => closeModal(btn.getAttribute('data-close-modal')));
            });

            document.getElementById('sla-settings-form')?.addEventListener('submit', async (e) => {
                e.preventDefault();
                const targetHours = Number(document.getElementById('input-sla-target').value);
                const warningHours = Number(document.getElementById('input-sla-warning').value);
                const autoNotify = Boolean(document.getElementById('input-sla-notify').checked);
                try {
                    const json = await sendJson(`{{ route('admin.sla.update') }}`, 'POST', {
                        sla_target_hours: targetHours,
                        sla_warning_hours: warningHours,
                        sla_auto_notify: autoNotify,
                    });
                    state.inquiries = json.inquiries || state.inquiries;
                    state.metrics = json.metrics || state.metrics;
                    state.sla = json.sla || state.sla;
                    updateKpisAndTabs();
                    renderList();
                    renderDetail();
                    closeModal('sla-settings-modal');
                    showToast(json.message || 'Pengaturan SLA disimpan.');
                } catch (err) {
                    showToast(err.message, true);
                }
            });

            document.getElementById('new-inquiry-form')?.addEventListener('submit', async (e) => {
                e.preventDefault();
                const form = e.target;
                const fd = new FormData(form);
                const payload = Object.fromEntries(fd.entries());
                try {
                    const json = await sendJson(`{{ route('admin.inquiries.store') }}`, 'POST', payload);
                    state.inquiries = json.inquiries || state.inquiries;
                    state.metrics = json.metrics || state.metrics;
                    state.selectedId = json.data?.id ?? state.inquiries[0]?.id ?? null;
                    updateKpisAndTabs();
                    renderList();
                    renderDetail();
                    form.reset();
                    closeModal('new-inquiry-modal');
                    showToast(json.message || 'Tiket pesan baru ditambahkan.');
                } catch (err) {
                    showToast(err.message, true);
                }
            });

            // Deep-link selector (?pesan={id} / ?ticket={id})
            function applyDeepLinkFocus() {
                const qs = new URLSearchParams(window.location.search);
                const param = qs.get('pesan') || qs.get('ticket') || state.deepLinkParam;
                if (!param) return false;
                const norm = String(param).replace(/^#/, '').toUpperCase();
                const match = state.inquiries.find((i) =>
                    String(i.id) === String(param) ||
                    String(i.ticket_code || '').replace(/^#/, '').toUpperCase() === norm
                );
                if (!match) return false;
                state.filter = 'all';
                state.selectedId = match.id;
                return true;
            }

            const hasDeepLink = applyDeepLinkFocus();

            const navbarSearch = document.getElementById('admin-navbar-search');
            navbarSearch?.addEventListener('input', (e) => {
                state.search = e.target.value || '';
                if (elSearch) elSearch.value = state.search;
                renderList();
                renderDetail();
            });

            updateKpisAndTabs();
            renderList();
            renderDetail();

            if (hasDeepLink) {
                setTimeout(() => {
                    const card = elList?.querySelector(`[data-inquiry-id="${state.selectedId}"]`);
                    card?.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                    if (elTextarea) {
                        elTextarea.focus({ preventScroll: true });
                    }
                }, 80);
            }
        })();
    </script>
</div>
