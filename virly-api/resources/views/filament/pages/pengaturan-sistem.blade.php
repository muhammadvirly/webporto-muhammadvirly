@php
    $sys = $system ?? \App\Models\SiteSetting::current()->toSystemArray();
    $currentAdminEmail = $adminEmail ?? (auth()->user()?->email ?? (string) env('ADMIN_EMAIL', 'muhammadvirly350@gmail.com'));
    $sessionsList = $activeSessions ?? [[
        'id'          => 'current',
        'is_current'  => true,
        'ip_address'  => request()->ip() ?: '127.0.0.1',
        'user_agent'  => 'Browser Aktif',
        'last_active' => 'Online Sekarang',
    ]];
    $storageInfo = $storageStats ?? [
        'total_upload_label' => '0 B',
        'disk_total_label'   => 'Server Disk',
        'disk_free_label'    => 'Tersedia',
        'disk_used_pct'      => 0,
        'assets_label'       => '0 B',
        'slides_label'       => '0 B',
        'other_label'        => '0 B',
        'assets_pct'         => 0,
        'slides_pct'         => 0,
        'other_pct'          => 0,
    ];
    $summaryInfo = $contentSummary ?? [
        'slides_active'      => 0,
        'assets_active'      => 0,
        'projects_published' => 0,
        'inquiries_total'    => 0,
    ];
@endphp

<div class="bg-[#faf8ff] font-body text-on-surface antialiased min-h-screen overflow-x-clip">
    {{-- Toast Notification --}}
    <div id="system-toast" class="hidden fixed bottom-6 right-6 z-50 px-4 py-3 rounded-xl shadow-lg text-sm font-semibold flex items-center gap-2 transition-all"></div>
    {{-- SIDEBAR --}}
    @include('partials.admin.sidebar')

    {{-- MAIN CONTENT AREA --}}
    <div class="pl-0 lg:pl-72 flex flex-col min-h-screen min-w-0 max-w-full">
        {{-- NAVBAR --}}
        @include('partials.admin.navbar', [
            'searchPlaceholder' => 'Cari pengaturan, tautan portofolio, atau kontak...',
        ])

        <main class="w-full pt-24 px-space-lg py-space-lg bg-[#faf8ff] flex-1 min-w-0 max-w-full">
            <div class="flex flex-col w-full gap-space-lg min-w-0 max-w-full">
                <!-- Header Halaman -->
                <section class="flex flex-col gap-2">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div class="flex flex-col gap-1 min-w-0">
                            <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-slate-500 text-[12px] font-medium">
                                <a href="{{ url('/admin') }}" class="hover:text-slate-800 transition-colors">Dashboard Admin</a>
                                <span class="material-symbols-outlined text-[13px]">chevron_right</span>
                                <span class="text-[#ea580c] font-semibold">Pengaturan Sistem</span>
                            </nav>
                            <h1 class="text-[26px] text-slate-900 font-extrabold tracking-tight mt-1">
                                Pengaturan Sistem &amp; Portofolio
                            </h1>
                            <p class="text-[13px] text-slate-500 max-w-3xl">
                                Atur tautan media sosial dan portofolio 3D, status ketersediaan karier atau proyek, serta keamanan akun admin.
                            </p>
                        </div>
                        <div class="flex items-center gap-3 shrink-0">
                            <a
                                class="px-4 py-2 rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition-all text-[13px] font-semibold shadow-sm flex items-center gap-1.5"
                                href="{{ route('home') }}"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                <span class="material-symbols-outlined text-[16px]">open_in_new</span>
                                <span>Lihat Portofolio</span>
                            </a>
                        </div>
                    </div>
                </section>

                <!-- Grid 2 Kolom -->
                <div class="grid grid-cols-1 xl:grid-cols-12 gap-space-lg items-start min-w-0 max-w-full">
                    <!-- Kolom Kiri (col-span-7): Akun & Keamanan, Web Analytics, Backup Data -->
                    <div class="xl:col-span-7 flex flex-col gap-space-lg min-w-0 max-w-full">
                        <!-- Card: Akun & Keamanan -->
                        <div class="rounded-2xl bg-white p-space-lg shadow-sm border border-slate-100 flex flex-col gap-5 min-w-0 max-w-full">
                            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-[#dbeafe] flex items-center justify-center text-[#2563eb]">
                                        <span class="material-symbols-outlined text-[18px]">lock</span>
                                    </div>
                                    <div>
                                        <h2 class="text-[15px] text-slate-900 font-bold leading-tight">Akun &amp; Keamanan</h2>
                                        <p class="text-[11.5px] text-slate-400 mt-0.5">Kelola kredensial login panel admin dan sesi aktif</p>
                                    </div>
                                </div>
                                <span class="px-2.5 py-0.5 rounded-md bg-[#edf4ff] text-[#2563eb] text-[10px] font-bold uppercase tracking-wider flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[13px]">verified_user</span>
                                    Kredensial Aktif
                                </span>
                            </div>

                            <div class="flex flex-col gap-5">
                                <div class="p-3.5 rounded-xl bg-[#f8f9fe] border border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-[12px] min-w-0">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-8 h-8 rounded-lg bg-blue-100 text-[#2563eb] flex items-center justify-center shrink-0">
                                            <span class="material-symbols-outlined text-[18px]">mail</span>
                                        </div>
                                        <div class="flex flex-col min-w-0">
                                            <span class="text-slate-400 text-[11px] font-medium leading-none">Email Administrator</span>
                                            <div class="flex items-center flex-wrap gap-2 mt-1 min-w-0">
                                                <strong id="display-admin-email" class="text-slate-800 font-bold text-[13px] truncate max-w-full">{{ $currentAdminEmail }}</strong>
                                                <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-600 border border-emerald-200/60 text-[10px] font-bold flex items-center gap-1">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                    Terverifikasi
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <button id="btn-toggle-email-edit" class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-[11.5px] font-semibold transition-all shadow-sm flex items-center gap-1 shrink-0 self-start sm:self-auto cursor-pointer" type="button">
                                        <span class="material-symbols-outlined text-[14px]">edit</span>
                                        <span>Ubah Email</span>
                                    </button>
                                </div>

                                <div id="admin-email-edit-row" class="hidden p-3.5 rounded-xl bg-[#f8f9fe] border border-blue-200/70 flex flex-col gap-1.5">
                                    <label for="input-admin-email" class="text-[11.5px] text-slate-700 font-semibold">Email Administrator Baru</label>
                                    <input id="input-admin-email" type="email" value="{{ $currentAdminEmail }}" placeholder="muhammadvirly350@gmail.com" class="w-full px-3 py-2 rounded-xl bg-white text-slate-800 placeholder:text-slate-400 text-[12.5px] focus:outline-none focus:ring-1 focus:ring-blue-400 border border-slate-200 transition-all">
                                </div>

                                <div class="flex flex-col gap-3">
                                    <div class="flex items-center justify-between">
                                        <span class="text-[12px] text-slate-700 font-bold flex items-center gap-1.5">
                                            <span class="material-symbols-outlined text-[16px] text-slate-400">key</span>
                                            <span>Ubah Kata Sandi</span>
                                        </span>
                                        <span class="text-[11px] text-slate-400">Minimal 8 karakter kombinasi</span>
                                    </div>
                                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 min-w-0">
                                        <div class="flex flex-col gap-1 min-w-0">
                                            <label for="input-current-password" class="text-[11.5px] text-slate-600 font-medium">Kata Sandi Saat Ini</label>
                                            <input id="input-current-password" class="w-full px-3 py-2 rounded-xl bg-[#f2f3ff] text-slate-800 placeholder:text-slate-400 text-[12.5px] focus:outline-none focus:ring-1 focus:ring-blue-400 border border-transparent transition-all" placeholder="Kata sandi lama (opsional)" type="password">
                                        </div>
                                        <div class="flex flex-col gap-1 min-w-0">
                                            <label for="input-new-password" class="text-[11.5px] text-slate-600 font-medium">Kata Sandi Baru</label>
                                            <input id="input-new-password" class="w-full px-3 py-2 rounded-xl bg-[#f2f3ff] text-slate-800 placeholder:text-slate-400 text-[12.5px] focus:outline-none focus:ring-1 focus:ring-blue-400 border border-transparent transition-all" placeholder="Kata sandi baru" type="password">
                                        </div>
                                        <div class="flex flex-col gap-1 min-w-0">
                                            <label for="input-new-password-confirmation" class="text-[11.5px] text-slate-600 font-medium">Konfirmasi Sandi Baru</label>
                                            <input id="input-new-password-confirmation" class="w-full px-3 py-2 rounded-xl bg-[#f2f3ff] text-slate-800 placeholder:text-slate-400 text-[12.5px] focus:outline-none focus:ring-1 focus:ring-blue-400 border border-transparent transition-all" placeholder="Ulangi sandi baru" type="password">
                                        </div>
                                    </div>
                                </div>

                                <div class="flex flex-col gap-3 pt-3 border-t border-slate-100">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <div class="flex items-center gap-1.5">
                                            <span class="material-symbols-outlined text-[16px] text-slate-400">devices</span>
                                            <span class="text-[12px] text-slate-700 font-bold">Sesi Login Aktif</span>
                                        </div>
                                        <button id="btn-logout-other-sessions" class="px-2.5 py-1 rounded-lg border border-red-200/80 bg-red-50 text-red-600 hover:bg-red-100 transition-colors text-[11px] font-semibold flex items-center gap-1 shadow-sm cursor-pointer" type="button">
                                            <span class="material-symbols-outlined text-[13px]">power_settings_new</span>
                                            <span>Log Out Perangkat Lain</span>
                                        </button>
                                    </div>
                                    <div id="active-sessions-list" class="flex flex-col gap-2 min-w-0">
                                        @foreach ($sessionsList as $sess)
                                            <div class="p-3 rounded-xl bg-[#f8f9fe] border border-slate-100 flex flex-wrap items-center justify-between gap-2 text-[12px] min-w-0">
                                                <div class="flex items-center gap-3 min-w-0">
                                                    <div class="w-7 h-7 rounded-lg bg-white border border-slate-200/70 flex items-center justify-center text-slate-600 shadow-sm shrink-0">
                                                        <span class="material-symbols-outlined text-[16px]">{{ !empty($sess['is_current']) ? 'laptop_mac' : 'devices' }}</span>
                                                    </div>
                                                    <div class="flex flex-col min-w-0">
                                                        <div class="flex items-center flex-wrap gap-2">
                                                            <span class="font-bold text-slate-800 text-[12.5px] truncate">{{ $sess['user_agent'] }}</span>
                                                            @if (!empty($sess['is_current']))
                                                                <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-600 border border-emerald-200/60 text-[10px] font-bold flex items-center gap-1">
                                                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                                    Sesi Saat Ini
                                                                </span>
                                                            @endif
                                                        </div>
                                                        <span class="text-[11px] text-slate-400 truncate">IP {{ $sess['ip_address'] }} &bull; {{ $sess['last_active'] }}</span>
                                                    </div>
                                                </div>
                                                <span class="text-[11px] font-semibold {{ !empty($sess['is_current']) ? 'text-emerald-600' : 'text-slate-500' }} shrink-0">{{ $sess['last_active'] }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Card: Integrasi & Web Analytics -->
                        <div class="rounded-2xl bg-white p-space-lg shadow-sm border border-slate-100 flex flex-col gap-5 min-w-0 max-w-full">
                            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-orange-100 text-primary flex items-center justify-center">
                                        <span class="material-symbols-outlined text-[19px]">analytics</span>
                                    </div>
                                    <div>
                                        <h2 class="text-[15px] text-slate-900 font-bold leading-tight">Integrasi &amp; Web Analytics</h2>
                                        <p class="text-[11.5px] text-slate-400 mt-0.5">Pantau lalu lintas dan jumlah pengunjung website portofolio secara real-time</p>
                                    </div>
                                </div>
                                <span class="px-2.5 py-0.5 rounded-full bg-[#edf4ff] text-[#2563eb] text-[10px] font-bold uppercase tracking-wider flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#2563eb]"></span>
                                    Terhubung / Aktif
                                </span>
                            </div>

                            <div class="flex flex-col gap-3">
                                <div class="flex flex-col gap-1.5">
                                    <div class="flex items-center justify-between">
                                        <label class="text-[12px] text-slate-700 font-semibold flex items-center gap-1.5">
                                            <span class="material-symbols-outlined text-[15px] text-slate-400">tag</span>
                                            <span>Google Analytics Measurement ID</span>
                                        </label>
                                        <span class="text-[11px] font-medium text-slate-400">GA4 Property</span>
                                    </div>
                                    <div class="relative">
                                        <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">code</span>
                                        <input id="input-ga-id" class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-[#f2f3ff] text-slate-800 placeholder:text-slate-400 text-[13px] font-medium focus:outline-none focus:ring-1 focus:ring-orange-400 border border-transparent transition-all" placeholder="G-XXXXXXXXXX" type="text" value="{{ $sys['ga_measurement_id'] ?? '' }}">
                                    </div>
                                    <p class="text-[11.5px] text-slate-400 leading-relaxed mt-0.5">Masukkan ID pengukuran Google Analytics 4 (GA4) untuk melacak kunjungan, interaksi 3D viewer, dan konversi formulir kontak secara akurat.</p>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                                    <div class="p-3 rounded-xl bg-[#f8f9fe] border border-slate-100 flex flex-col gap-1 min-w-0">
                                        <span class="text-[11px] text-slate-400 font-medium">Katalog Tayang Aktif</span>
                                        <span class="text-[15px] text-slate-900 font-extrabold tracking-tight">{{ $summaryInfo['slides_active'] }} Video &bull; {{ $summaryInfo['assets_active'] }} Aset 3D</span>
                                    </div>
                                    <div class="p-3 rounded-xl bg-[#f8f9fe] border border-slate-100 flex flex-col gap-1 min-w-0">
                                        <span class="text-[11px] text-slate-400 font-medium">Proyek &amp; Tiket Masuk</span>
                                        <span class="text-[15px] text-[#ea580c] font-extrabold tracking-tight">{{ $summaryInfo['projects_published'] }} Proyek &bull; {{ $summaryInfo['inquiries_total'] }} Pesan</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Card: Ekspor & Pencadangan Data -->
                        <div class="rounded-2xl bg-white p-space-lg shadow-sm border border-slate-100 flex flex-col gap-5 min-w-0 max-w-full">
                            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-orange-100 text-primary flex items-center justify-center">
                                        <span class="material-symbols-outlined text-[19px]">archive</span>
                                    </div>
                                    <div>
                                        <h2 class="text-[15px] text-slate-900 font-bold leading-tight">Ekspor &amp; Pencadangan Data (Backup Studio)</h2>
                                        <p class="text-[11.5px] text-slate-400 mt-0.5">Unduh arsip lengkap portofolio 3D, konfigurasi sistem, dan kontak</p>
                                    </div>
                                </div>
                                <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-600 border border-emerald-200/60 text-[10px] font-bold uppercase tracking-wider flex items-center gap-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Tersedia
                                </span>
                            </div>

                            <div class="flex flex-col gap-4">
                                <p class="text-[12px] text-slate-600 leading-relaxed">Unduh cadangan konfigurasi sistem, katalog aset 3D, riwayat pesan masuk, tahapan pipeline, dan profil studio dalam format JSON terstruktur.</p>
                                <div class="p-4 rounded-xl bg-[#f8f9fe] border border-slate-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                    <div class="flex items-start gap-3 min-w-0">
                                        <div class="w-9 h-9 rounded-lg bg-[#dbeafe] text-[#2563eb] flex items-center justify-center shrink-0">
                                            <span class="material-symbols-outlined text-[19px]">data_object</span>
                                        </div>
                                        <div class="flex flex-col min-w-0">
                                            <span class="font-bold text-slate-800 text-[13px]">Ekspor Data Lengkap Studio (.JSON)</span>
                                            <span class="text-[11.5px] text-slate-500">Mencakup {{ $summaryInfo['slides_active'] }} video, {{ $summaryInfo['assets_active'] }} aset 3D, {{ $summaryInfo['projects_published'] }} proyek, &amp; {{ $summaryInfo['inquiries_total'] }} tiket pesan.</span>
                                        </div>
                                    </div>
                                    <a href="{{ route('admin.system.export-json') }}" class="px-4 py-2 rounded-lg bg-[#ea580c] hover:bg-[#d94e07] text-white text-[12px] font-semibold transition-all shadow-sm inline-flex items-center justify-center gap-1.5 shrink-0">
                                        <span class="material-symbols-outlined text-[16px]">download</span>
                                        <span>Unduh Backup JSON</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Kolom Kanan (col-span-5): Tampilan & Tema Portofolio + Kapasitas Penyimpanan -->
                    <div class="xl:col-span-5 flex flex-col gap-space-lg min-w-0 max-w-full">
                        <!-- Card: Tampilan & Tema Portofolio -->
                        <div class="rounded-2xl bg-white p-space-lg shadow-sm border border-slate-100 flex flex-col gap-5 min-w-0 max-w-full">
                            <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
                                <div class="w-9 h-9 rounded-xl bg-[#dbeafe] flex items-center justify-center text-[#2563eb]">
                                    <span class="material-symbols-outlined text-[18px]">tune</span>
                                </div>
                                <div>
                                    <h2 class="text-[15px] text-slate-900 font-bold leading-tight">Tampilan &amp; Tema Portofolio</h2>
                                    <p class="text-[11.5px] text-slate-400 mt-0.5">Kontrol identitas brand, tema pengunjung, dan status visibilitas</p>
                                </div>
                            </div>

                            <div class="flex flex-col gap-4">
                                <div class="flex flex-col gap-2.5 p-3.5 rounded-xl bg-[#f8f9fe] border border-slate-100">
                                    <div class="flex items-center justify-between">
                                        <span class="text-[12px] text-slate-700 font-bold flex items-center gap-1.5">
                                            <span class="material-symbols-outlined text-[16px] text-[#ea580c]">badge</span>
                                            <span>Favicon &amp; Identitas Brand</span>
                                        </span>
                                        <span class="text-[11px] text-slate-400">Browser &amp; Header</span>
                                    </div>
                                    <div class="flex items-center justify-between gap-3 pt-1">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-xl bg-orange-100 border border-orange-200/60 flex items-center justify-center text-[#ea580c] shadow-sm shrink-0">
                                                <span class="material-symbols-outlined text-[22px]">deployed_code</span>
                                            </div>
                                            <div class="flex flex-col">
                                                <span class="text-[12.5px] font-bold text-slate-800 leading-tight">Virly 3D Studio Icon</span>
                                                <span class="text-[11px] text-slate-400 mt-0.5">favicon.ico (64x64px &bull; PNG/ICO)</span>
                                            </div>
                                        </div>
                                        <button class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-[11.5px] font-semibold transition-all shadow-sm flex items-center gap-1 shrink-0 cursor-pointer" type="button">
                                            <span class="material-symbols-outlined text-[14px]">upload_file</span>
                                            <span>Ganti Favicon</span>
                                        </button>
                                    </div>
                                </div>

                                <div class="flex flex-col gap-2.5">
                                    <label for="toggle-open-opportunities" class="flex items-center justify-between p-3.5 rounded-xl bg-[#f8f9fe] border border-slate-100 hover:bg-[#f2f3ff] transition-colors cursor-pointer select-none">
                                        <div class="flex flex-col pr-3">
                                            <span class="text-[13px] text-slate-800 font-semibold">Terbuka untuk Proyek &amp; Karier</span>
                                            <span class="text-[11.5px] text-slate-400">Tampilkan status ketersediaan pada halaman utama</span>
                                        </div>
                                        <input id="toggle-open-opportunities" name="open_for_opportunities" type="checkbox" value="1" @checked(!empty($sys['open_for_opportunities'])) class="sr-only peer">
                                        <span class="w-5 h-5 rounded-lg border border-slate-300 bg-white text-transparent peer-checked:border-[#ea580c] peer-checked:bg-[#ea580c] peer-checked:text-white flex items-center justify-center shrink-0 transition-all shadow-sm">
                                            <span class="material-symbols-outlined text-[14px] font-bold">check</span>
                                        </span>
                                    </label>

                                    <label for="toggle-show-contact-form" class="flex items-center justify-between p-3.5 rounded-xl bg-[#f8f9fe] border border-slate-100 hover:bg-[#f2f3ff] transition-colors cursor-pointer select-none">
                                        <div class="flex flex-col pr-3">
                                            <span class="text-[13px] text-slate-800 font-semibold">Tampilkan Formulir Kontak</span>
                                            <span class="text-[11.5px] text-slate-400">Izinkan pengunjung mengirim pesan langsung ke admin</span>
                                        </div>
                                        <input id="toggle-show-contact-form" name="show_contact_form" type="checkbox" value="1" @checked(!empty($sys['show_contact_form'])) class="sr-only peer">
                                        <span class="w-5 h-5 rounded-lg border border-slate-300 bg-white text-transparent peer-checked:border-[#ea580c] peer-checked:bg-[#ea580c] peer-checked:text-white flex items-center justify-center shrink-0 transition-all shadow-sm">
                                            <span class="material-symbols-outlined text-[14px] font-bold">check</span>
                                        </span>
                                    </label>

                                    <div class="p-3.5 rounded-xl bg-[#f8f9fe] border border-slate-100 flex flex-col gap-1.5">
                                        <label for="input-whatsapp-number" class="text-[12px] text-slate-700 font-semibold">Nomor WhatsApp Kerja Sama</label>
                                        <input id="input-whatsapp-number" type="text" value="{{ $sys['whatsapp_number'] ?? '6282286524212' }}" placeholder="6282286524212" class="w-full px-3 py-2 rounded-lg bg-white text-slate-800 placeholder:text-slate-400 text-[12.5px] border border-slate-200 focus:outline-none focus:ring-1 focus:ring-orange-400">
                                    </div>
                                </div>

                                <div class="flex flex-col gap-3 pt-1.5 border-t border-slate-100">
                                    <div class="flex items-center justify-between">
                                        <label class="text-[12px] text-slate-700 font-semibold flex items-center gap-1.5">
                                            <span class="material-symbols-outlined text-[16px] text-slate-400">palette</span>
                                            <span>Tema Tampilan Portofolio</span>
                                        </label>
                                        <span class="text-[11px] text-slate-400 font-medium">Default Pengunjung</span>
                                    </div>
                                    <p class="text-[11.5px] text-slate-400 -mt-1">Pilih tema default yang ditampilkan kepada pengunjung web portofolio</p>

                                    <div class="grid grid-cols-2 p-1 bg-[#f2f3ff] rounded-xl border border-slate-100 gap-1">
                                        <button id="btn-theme-light" type="button" onclick="selectTheme('light')" class="flex items-center justify-center gap-2 py-2 px-3 rounded-lg bg-white text-slate-900 shadow-sm border border-slate-200/80 text-[12px] font-bold transition-all cursor-pointer">
                                            <span class="material-symbols-outlined text-[17px] text-amber-500">light_mode</span>
                                            <span>Mode Terang</span>
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#ea580c]" id="light-dot"></span>
                                        </button>
                                        <button id="btn-theme-dark" type="button" onclick="selectTheme('dark')" class="flex items-center justify-center gap-2 py-2 px-3 rounded-lg text-[12px] font-semibold text-slate-500 hover:text-slate-800 transition-colors cursor-pointer">
                                            <span class="material-symbols-outlined text-[17px] text-slate-400">dark_mode</span>
                                            <span>Mode Gelap</span>
                                        </button>
                                    </div>

                                    <div class="flex flex-col gap-2 mt-1">
                                        <div class="flex items-center justify-between">
                                            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Pratinjau Mini Tampilan Tema</span>
                                            <span class="text-[11px] text-[#ea580c] font-semibold" id="theme-status-text">Mode Terang Aktif</span>
                                        </div>
                                        <div class="grid grid-cols-2 gap-3">
                                            <div id="preview-card-light" onclick="selectTheme('light')" class="group cursor-pointer rounded-xl border-2 border-[#ea580c] bg-[#f8fafc] p-2.5 flex flex-col gap-2 transition-all shadow-sm ring-2 ring-orange-500/10">
                                                <div class="w-full h-24 rounded-lg bg-[#f1f5f9] border border-slate-200/70 p-2 flex flex-col gap-1.5 relative overflow-hidden select-none">
                                                    <div class="flex items-center justify-between pb-1 border-b border-slate-200/80">
                                                        <div class="flex items-center gap-1">
                                                            <div class="w-2 h-2 rounded-full bg-[#ea580c]"></div>
                                                            <div class="w-8 h-1.5 rounded bg-slate-700"></div>
                                                        </div>
                                                        <div class="flex gap-1">
                                                            <div class="w-4 h-1.5 rounded bg-slate-300"></div>
                                                            <div class="w-4 h-1.5 rounded bg-slate-300"></div>
                                                            <div class="w-5 h-2 rounded-full bg-[#ea580c]/20"></div>
                                                        </div>
                                                    </div>
                                                    <div class="flex items-center gap-1.5">
                                                        <div class="flex-1 flex flex-col gap-1">
                                                            <div class="w-14 h-2 rounded bg-slate-800 font-bold"></div>
                                                            <div class="w-10 h-1.5 rounded bg-slate-400"></div>
                                                        </div>
                                                        <div class="w-6 h-6 rounded-md bg-white border border-slate-200 flex items-center justify-center text-[#ea580c]">
                                                            <span class="material-symbols-outlined text-[12px]">deployed_code</span>
                                                        </div>
                                                    </div>
                                                    <div class="grid grid-cols-2 gap-1 mt-auto">
                                                        <div class="h-5 rounded bg-white border border-slate-200/80 p-0.5 flex items-center gap-1">
                                                            <div class="w-3.5 h-3.5 rounded bg-orange-100 flex items-center justify-center">
                                                                <div class="w-1.5 h-1.5 rounded-full bg-[#ea580c]"></div>
                                                            </div>
                                                            <div class="w-5 h-1 rounded bg-slate-400"></div>
                                                        </div>
                                                        <div class="h-5 rounded bg-white border border-slate-200/80 p-0.5 flex items-center gap-1">
                                                            <div class="w-3.5 h-3.5 rounded bg-blue-100 flex items-center justify-center">
                                                                <div class="w-1.5 h-1.5 rounded-full bg-[#2563eb]"></div>
                                                            </div>
                                                            <div class="w-5 h-1 rounded bg-slate-400"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="flex items-center justify-between pt-1 gap-2">
                                                    <div class="flex flex-col min-w-0">
                                                        <span class="text-[11.5px] font-bold text-slate-800 leading-snug truncate">Mode Terang</span>
                                                        <span class="text-[10px] text-slate-400 leading-none mt-0.5">Clean Studio</span>
                                                    </div>
                                                    <div id="radio-light" class="w-4 h-4 rounded-full border border-[#ea580c] bg-[#ea580c] flex items-center justify-center shrink-0">
                                                        <span class="material-symbols-outlined text-white text-[11px] font-bold">check</span>
                                                    </div>
                                                </div>
                                            </div>

                                            <div id="preview-card-dark" onclick="selectTheme('dark')" class="group cursor-pointer rounded-xl border-2 border-slate-800 bg-[#0f131c] p-2.5 flex flex-col gap-2 transition-all hover:border-slate-700">
                                                <div class="w-full h-24 rounded-lg bg-[#0a0e16] border border-slate-800 p-2 flex flex-col gap-1.5 relative overflow-hidden select-none">
                                                    <div class="flex items-center justify-between pb-1 border-b border-slate-800">
                                                        <div class="flex items-center gap-1">
                                                            <div class="w-2 h-2 rounded-full bg-slate-600"></div>
                                                            <div class="w-8 h-1.5 rounded bg-slate-400"></div>
                                                        </div>
                                                        <div class="flex gap-1">
                                                            <div class="w-4 h-1.5 rounded bg-slate-700"></div>
                                                            <div class="w-4 h-1.5 rounded bg-slate-700"></div>
                                                            <div class="w-5 h-2 rounded-full bg-slate-800"></div>
                                                        </div>
                                                    </div>
                                                    <div class="flex items-center gap-1.5">
                                                        <div class="flex-1 flex flex-col gap-1">
                                                            <div class="w-14 h-2 rounded bg-slate-200"></div>
                                                            <div class="w-10 h-1.5 rounded bg-slate-500"></div>
                                                        </div>
                                                        <div class="w-6 h-6 rounded-md bg-[#181c24] border border-slate-700 flex items-center justify-center text-slate-400">
                                                            <span class="material-symbols-outlined text-[12px]">view_in_ar</span>
                                                        </div>
                                                    </div>
                                                    <div class="grid grid-cols-2 gap-1 mt-auto">
                                                        <div class="h-5 rounded bg-[#181c24] border border-slate-800 p-0.5 flex items-center gap-1">
                                                            <div class="w-3.5 h-3.5 rounded bg-slate-800 flex items-center justify-center">
                                                                <div class="w-1.5 h-1.5 rounded-full bg-slate-500"></div>
                                                            </div>
                                                            <div class="w-5 h-1 rounded bg-slate-400"></div>
                                                        </div>
                                                        <div class="h-5 rounded bg-[#181c24] border border-slate-800 p-0.5 flex items-center gap-1">
                                                            <div class="w-3.5 h-3.5 rounded bg-slate-800 flex items-center justify-center">
                                                                <div class="w-1.5 h-1.5 rounded-full bg-slate-500"></div>
                                                            </div>
                                                            <div class="w-5 h-1 rounded bg-slate-400"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="flex items-center justify-between pt-1 gap-2">
                                                    <div class="flex flex-col min-w-0">
                                                        <span class="text-[11.5px] font-bold text-slate-400 leading-snug truncate">Mode Gelap</span>
                                                        <span class="text-[10px] text-slate-500 leading-none mt-0.5">Obsidian 3D</span>
                                                    </div>
                                                    <div id="radio-dark" class="w-4 h-4 rounded-full border border-slate-700 flex items-center justify-center shrink-0">
                                                        <span class="w-2 h-2 rounded-full bg-transparent"></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Card: Kapasitas Penyimpanan Server & Disk -->
                        <div class="rounded-2xl bg-white p-space-lg shadow-sm border border-slate-100 flex flex-col gap-5 min-w-0 max-w-full">
                            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-orange-100 text-primary flex items-center justify-center">
                                        <span class="material-symbols-outlined text-[19px]">hard_drive</span>
                                    </div>
                                    <div>
                                        <h2 class="text-[15px] text-slate-900 font-bold leading-tight">Kapasitas Penyimpanan Server &amp; Disk</h2>
                                        <p class="text-[11.5px] text-slate-400 mt-0.5">Monitoring pemakaian media &amp; aset 3D render</p>
                                    </div>
                                </div>
                                <span class="px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-600 border border-emerald-200/60 text-[10px] font-bold uppercase tracking-wider flex items-center gap-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Disk {{ $storageInfo['disk_used_pct'] }}%
                                </span>
                            </div>

                            <div class="flex flex-col gap-4">
                                <div class="flex flex-col gap-2">
                                    <div class="flex items-center justify-between text-[12px] gap-2">
                                        <span class="font-bold text-slate-800">{{ $storageInfo['total_upload_label'] }} <span class="text-slate-400 font-normal">Media Upload &bull; Free {{ $storageInfo['disk_free_label'] }}</span></span>
                                        <span class="text-[12px] font-bold text-[#ea580c] shrink-0">{{ $storageInfo['disk_used_pct'] }}%</span>
                                    </div>
                                    <div class="w-full h-2 rounded-full bg-[#f2f3ff] overflow-hidden flex">
                                        <div class="bg-[#ea580c] h-full rounded-l-full" style="width: {{ $storageInfo['assets_pct'] }}%"></div>
                                        <div class="bg-[#2563eb] h-full" style="width: {{ $storageInfo['slides_pct'] }}%"></div>
                                        <div class="bg-amber-500 h-full rounded-r-full" style="width: {{ $storageInfo['other_pct'] }}%"></div>
                                    </div>
                                </div>
                                <div class="flex flex-col gap-2 pt-1">
                                    <div class="flex items-center justify-between p-2.5 rounded-xl bg-[#f8f9fe] border border-slate-100 text-[12px]">
                                        <div class="flex items-center gap-2">
                                            <span class="w-2.5 h-2.5 rounded-full bg-[#ea580c] shrink-0"></span>
                                            <span class="text-slate-700 font-medium">Gambar Aset 3D (storage/assets-3d)</span>
                                        </div>
                                        <span class="font-bold text-slate-800">{{ $storageInfo['assets_label'] }}</span>
                                    </div>
                                    <div class="flex items-center justify-between p-2.5 rounded-xl bg-[#f8f9fe] border border-slate-100 text-[12px]">
                                        <div class="flex items-center gap-2">
                                            <span class="w-2.5 h-2.5 rounded-full bg-[#2563eb] shrink-0"></span>
                                            <span class="text-slate-700 font-medium">Video Showcase (storage/hero-slides)</span>
                                        </div>
                                        <span class="font-bold text-slate-800">{{ $storageInfo['slides_label'] }}</span>
                                    </div>
                                    <div class="flex items-center justify-between p-2.5 rounded-xl bg-[#f8f9fe] border border-slate-100 text-[12px]">
                                        <div class="flex items-center gap-2">
                                            <span class="w-2.5 h-2.5 rounded-full bg-amber-500 shrink-0"></span>
                                            <span class="text-slate-700 font-medium">Thumbnail Proyek &amp; Avatar Profil</span>
                                        </div>
                                        <span class="font-bold text-slate-800">{{ $storageInfo['other_label'] }}</span>
                                    </div>
                                </div>
                                <div class="p-3 rounded-xl bg-[#edf4ff] border border-blue-100 flex items-center justify-between text-[11.5px]">
                                    <div class="flex items-center gap-2 text-slate-700 font-medium">
                                        <span class="material-symbols-outlined text-[#2563eb] text-[16px]">folder</span>
                                        <span>Total Kapasitas Disk: {{ $storageInfo['disk_total_label'] }}</span>
                                    </div>
                                    <span class="text-[11px] font-bold text-emerald-600 flex items-center gap-1">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Aktif
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Aksi -->
                <div class="pt-4 border-t border-slate-200/80 flex flex-wrap items-center justify-end gap-3 min-w-0 max-w-full">
                    <div class="flex items-center gap-2 text-[12px] text-slate-400 font-medium mr-auto hidden sm:flex">
                        <span class="material-symbols-outlined text-[16px]">info</span>
                        <span>Perubahan akan langsung diperbarui pada web portofolio publik.</span>
                    </div>
                    <button id="btn-reset-system" class="px-5 py-2.5 rounded-xl border border-red-200/80 bg-red-50 text-red-600 hover:bg-red-100 hover:text-red-700 hover:border-red-300 transition-colors text-[13px] font-semibold flex items-center gap-2 shadow-sm cursor-pointer" type="button">
                        <span class="material-symbols-outlined text-[18px]">close</span>
                        <span>Batal</span>
                    </button>
                    <button id="btn-save-system" class="px-6 py-2.5 rounded-xl bg-[#ea580c] hover:bg-[#d94e07] text-white text-[13px] font-semibold shadow-sm shadow-orange-500/20 transition-all flex items-center gap-2 cursor-pointer" type="button">
                        <span class="material-symbols-outlined text-[18px]">save</span>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </div>
        </main>
    </div>

    <script>
        let initialSystemState = @json(array_merge($sys, ['admin_email' => $currentAdminEmail]));
        let selectedPortfolioTheme = initialSystemState.portfolio_theme === 'dark' ? 'dark' : 'light';

        function selectTheme(mode) {
            selectedPortfolioTheme = mode === 'dark' ? 'dark' : 'light';
            var lightBtn = document.getElementById('btn-theme-light');
            var darkBtn = document.getElementById('btn-theme-dark');
            var lightCard = document.getElementById('preview-card-light');
            var darkCard = document.getElementById('preview-card-dark');
            var radioLight = document.getElementById('radio-light');
            var radioDark = document.getElementById('radio-dark');
            var statusText = document.getElementById('theme-status-text');

            if (!lightBtn || !darkBtn || !lightCard || !darkCard || !radioLight || !radioDark) return;

            if (selectedPortfolioTheme === 'light') {
                lightBtn.className = 'flex items-center justify-center gap-2 py-2 px-3 rounded-lg bg-white text-slate-900 shadow-sm border border-slate-200/80 text-[12px] font-bold transition-all cursor-pointer';
                lightBtn.innerHTML = '<span class="material-symbols-outlined text-[17px] text-amber-500">light_mode</span><span>Mode Terang</span><span class="w-1.5 h-1.5 rounded-full bg-[#ea580c]"></span>';
                darkBtn.className = 'flex items-center justify-center gap-2 py-2 px-3 rounded-lg text-[12px] font-semibold text-slate-500 hover:text-slate-800 transition-colors cursor-pointer';
                darkBtn.innerHTML = '<span class="material-symbols-outlined text-[17px] text-[#2563eb]">dark_mode</span><span>Mode Gelap</span>';
                lightCard.className = 'group cursor-pointer rounded-xl border-2 border-[#ea580c] bg-[#f8fafc] p-2.5 flex flex-col gap-2 transition-all shadow-sm ring-2 ring-orange-500/10';
                darkCard.className = 'group cursor-pointer rounded-xl border-2 border-slate-800 bg-[#0f131c] p-2.5 flex flex-col gap-2 transition-all hover:border-slate-700';
                radioLight.className = 'w-4 h-4 rounded-full border border-[#ea580c] bg-[#ea580c] flex items-center justify-center shrink-0';
                radioLight.innerHTML = '<span class="material-symbols-outlined text-white text-[11px] font-bold">check</span>';
                radioDark.className = 'w-4 h-4 rounded-full border border-slate-600 flex items-center justify-center shrink-0';
                radioDark.innerHTML = '<span class="w-2 h-2 rounded-full bg-transparent"></span>';
                if (statusText) statusText.textContent = 'Mode Terang Aktif';
            } else {
                darkBtn.className = 'flex items-center justify-center gap-2 py-2 px-3 rounded-lg bg-white text-slate-900 shadow-sm border border-slate-200/80 text-[12px] font-bold transition-all cursor-pointer';
                darkBtn.innerHTML = '<span class="material-symbols-outlined text-[17px] text-[#2563eb]">dark_mode</span><span>Mode Gelap</span><span class="w-1.5 h-1.5 rounded-full bg-[#ea580c]"></span>';
                lightBtn.className = 'flex items-center justify-center gap-2 py-2 px-3 rounded-lg text-[12px] font-semibold text-slate-500 hover:text-slate-800 transition-colors cursor-pointer';
                lightBtn.innerHTML = '<span class="material-symbols-outlined text-[17px] text-amber-500">light_mode</span><span>Mode Terang</span>';
                darkCard.className = 'group cursor-pointer rounded-xl border-2 border-[#ea580c] bg-[#0f131c] p-2.5 flex flex-col gap-2 transition-all shadow-sm ring-2 ring-orange-500/10';
                lightCard.className = 'group cursor-pointer rounded-xl border-2 border-slate-200/90 bg-[#f8fafc] p-2.5 flex flex-col gap-2 transition-all hover:border-slate-300 hover:shadow-sm';
                radioDark.className = 'w-4 h-4 rounded-full border border-[#ea580c] bg-[#ea580c] flex items-center justify-center shrink-0';
                radioDark.innerHTML = '<span class="material-symbols-outlined text-white text-[11px] font-bold">check</span>';
                radioLight.className = 'w-4 h-4 rounded-full border border-slate-300 flex items-center justify-center shrink-0';
                radioLight.innerHTML = '<span class="w-2 h-2 rounded-full bg-transparent"></span>';
                if (statusText) statusText.textContent = 'Mode Gelap Aktif';
            }
        }

        (function () {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || @json(csrf_token());
            const toast = document.getElementById('system-toast');

            function showSystemToast(msg, isError = false) {
                if (!toast) return;
                toast.textContent = msg;
                toast.className = 'fixed bottom-6 right-6 z-50 px-4 py-3 rounded-xl shadow-lg text-sm font-semibold flex items-center gap-2 transition-all ' +
                    (isError ? 'bg-red-600 text-white' : 'bg-[#10b981] text-white');
                clearTimeout(window.__sysToastTimer);
                window.__sysToastTimer = setTimeout(() => toast.classList.add('hidden'), 3200);
            }

            document.getElementById('btn-toggle-email-edit')?.addEventListener('click', () => {
                document.getElementById('admin-email-edit-row')?.classList.toggle('hidden');
            });

            document.getElementById('btn-logout-other-sessions')?.addEventListener('click', async () => {
                try {
                    const res = await fetch(`{{ route('admin.system.logout-others') }}`, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                    });
                    const json = await res.json().catch(() => ({}));
                    if (!res.ok) throw new Error(json.message || 'Gagal membersihkan sesi lain.');
                    showSystemToast(json.message || 'Sesi perangkat lain dibersihkan.');
                } catch (err) {
                    showSystemToast(err.message, true);
                }
            });

            function resetFormValues() {
                document.getElementById('input-ga-id').value = initialSystemState.ga_measurement_id || '';
                document.getElementById('toggle-open-opportunities').checked = Boolean(initialSystemState.open_for_opportunities);
                document.getElementById('toggle-show-contact-form').checked = Boolean(initialSystemState.show_contact_form);
                document.getElementById('input-whatsapp-number').value = initialSystemState.whatsapp_number || '';
                document.getElementById('input-admin-email').value = initialSystemState.admin_email || '';
                document.getElementById('input-current-password').value = '';
                document.getElementById('input-new-password').value = '';
                document.getElementById('input-new-password-confirmation').value = '';
                selectTheme(initialSystemState.portfolio_theme || 'light');
            }

            document.getElementById('btn-reset-system')?.addEventListener('click', () => {
                resetFormValues();
                showSystemToast('Perubahan dibatalkan dan dikembalikan ke nilai tersimpan.');
            });

            document.getElementById('btn-save-system')?.addEventListener('click', async () => {
                const payload = {
                    ga_measurement_id: document.getElementById('input-ga-id')?.value || '',
                    open_for_opportunities: Boolean(document.getElementById('toggle-open-opportunities')?.checked),
                    show_contact_form: Boolean(document.getElementById('toggle-show-contact-form')?.checked),
                    portfolio_theme: selectedPortfolioTheme,
                    whatsapp_number: document.getElementById('input-whatsapp-number')?.value || '',
                    admin_email: document.getElementById('input-admin-email')?.value || '',
                    current_password: document.getElementById('input-current-password')?.value || null,
                    new_password: document.getElementById('input-new-password')?.value || null,
                    new_password_confirmation: document.getElementById('input-new-password-confirmation')?.value || null,
                };

                try {
                    const res = await fetch(`{{ route('admin.system.update') }}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify(payload),
                    });
                    const json = await res.json().catch(() => ({}));
                    if (!res.ok) {
                        const firstErr = json.errors ? Object.values(json.errors).flat()[0] : null;
                        throw new Error(firstErr || json.message || 'Gagal menyimpan pengaturan.');
                    }

                    if (json.data) {
                        initialSystemState = {
                            ...json.data,
                            admin_email: json.admin_email || initialSystemState.admin_email,
                        };
                    }
                    if (json.admin_email) {
                        const emailEl = document.getElementById('display-admin-email');
                        if (emailEl) emailEl.textContent = json.admin_email;
                    }
                    document.getElementById('admin-email-edit-row')?.classList.add('hidden');
                    document.getElementById('input-current-password').value = '';
                    document.getElementById('input-new-password').value = '';
                    document.getElementById('input-new-password-confirmation').value = '';
                    showSystemToast(json.message || 'Pengaturan sistem berhasil disimpan.');
                } catch (err) {
                    showSystemToast(err.message, true);
                }
            });

            selectTheme(selectedPortfolioTheme);
        })();
    </script>
</div>