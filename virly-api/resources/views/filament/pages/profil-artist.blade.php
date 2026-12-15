@php
    $profileData = $profile ?? \App\Models\SiteSetting::current()->toProfileArray();
    $availabilityOptions = \App\Models\SiteSetting::AVAILABILITY_OPTIONS;
    $socialShort = static function (string $url): string {
        return rtrim(preg_replace('#^https?://(www\.)?#i', '', $url), '/');
    };
@endphp

<div class="bg-surface font-body-md text-body-md text-on-surface antialiased min-h-screen overflow-x-clip">
    {{-- SIDEBAR --}}
    @include('partials.admin.sidebar')

    {{-- MAIN CONTENT AREA --}}
    <div class="pl-0 lg:pl-72 flex flex-col min-h-screen min-w-0 max-w-full">
        {{-- NAVBAR --}}
        @include('partials.admin.navbar', [
            'searchPlaceholder' => 'Cari aset, pipeline, proyek, tiket, atau pengaturan...',
            'userRole' => $profileData['profile_role'],
        ])

        <main class="w-full pt-24 px-space-lg py-space-lg bg-surface flex-1">
            <div class="flex flex-col w-full gap-space-lg">
                <!-- 1. Page Header -->
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-space-md">
                    <div class="flex flex-col">
                        <nav aria-label="Breadcrumb" class="flex items-center gap-2 mb-1.5 text-secondary">
                            <a href="{{ url('/admin') }}" class="font-label-sm text-label-sm hover:text-on-surface transition-colors">Dashboard Admin</a>
                            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                            <span class="font-label-sm text-label-sm text-primary font-bold">Profil Artist</span>
                        </nav>
                        <h1 class="font-headline-md text-headline-md text-on-surface tracking-tight">Profil Studio &amp; Identitas</h1>
                        <p class="font-body-md text-body-md text-secondary mt-0.5">
                            Kelola informasi profil publik, detail studio, dan tautan portofolio yang tampil pada halaman utama.
                        </p>
                    </div>
                    <div class="flex items-center gap-space-sm self-start md:self-auto shrink-0">
                        <a
                            class="flex items-center gap-1.5 px-space-md py-2.5 rounded-lg bg-surface-container-lowest border border-outline-variant/60 text-on-surface hover:bg-surface-container-high transition-colors font-label-lg text-label-lg shadow-sm"
                            href="{{ route('home') }}"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            <span>Lihat Portofolio Publik</span>
                            <span class="material-symbols-outlined text-[18px] text-primary">open_in_new</span>
                        </a>
                        <button
                            id="btn-open-edit-profile"
                            class="flex items-center gap-2 px-5 py-2.5 rounded-lg bg-[#ea580c] text-white font-label-lg text-label-lg shadow-sm hover:bg-primary-container transition-all active:scale-[0.98] cursor-pointer"
                            onclick="openProfileModal()"
                            type="button"
                        >
                            <span class="material-symbols-outlined text-[18px]">edit</span>
                            <span>Edit Profil</span>
                        </button>
                    </div>
                </div>

                <!-- 2. Main Profile Overview Card -->
                <div class="rounded-xl bg-surface-container-lowest border border-outline-variant/30 shadow-[0_1px_8px_rgba(0,0,0,0.04)] p-space-lg">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-md">
                        <div class="flex flex-col sm:flex-row sm:items-center gap-5">
                            <div class="w-24 h-24 rounded-full overflow-hidden border-2 border-surface-container-high shadow-sm shrink-0 bg-surface-container-low">
                                <img
                                    alt="Foto Profil {{ $profileData['profile_name'] }}"
                                    class="w-full h-full object-cover object-center"
                                    id="profile-main-avatar"
                                    src="{{ $profileData['avatar_url'] }}"
                                >
                            </div>
                            <div class="flex flex-col gap-1.5">
                                <div class="flex flex-wrap items-center gap-3">
                                    <h2 class="font-headline-sm text-headline-sm text-on-surface font-bold" id="profile-display-name">{{ $profileData['profile_name'] }}</h2>
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#dcfce7] text-[#15803d] font-label-sm text-label-sm font-semibold">
                                        <span class="w-2 h-2 rounded-full bg-[#16a34a]"></span>
                                        <span id="profile-status-badge">{{ $profileData['profile_availability'] }}</span>
                                    </span>
                                </div>
                                <p class="font-title-md text-title-md text-secondary font-medium" id="profile-display-role">{{ $profileData['profile_role'] }}</p>
                                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 mt-1 text-secondary font-body-md text-[13px]">
                                    <span class="inline-flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[16px] text-secondary">mail</span>
                                        <span id="profile-header-email">{{ $profileData['profile_email'] }}</span>
                                    </span>
                                    <span class="text-outline-variant">&bull;</span>
                                    <span class="inline-flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[16px] text-secondary">location_on</span>
                                        <span id="profile-header-location">{{ $profileData['profile_location'] }}</span>
                                    </span>
                                    <span class="text-outline-variant">&bull;</span>
                                    <span class="inline-flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[16px] text-secondary">calendar_today</span>
                                        <span id="profile-header-joined">{{ $profileData['profile_joined_period'] }}</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3. Standard 2-Column Content Grid -->
                <div class="grid grid-cols-12 gap-space-lg">
                    <!-- Left Column (2/3 width) -->
                    <div class="col-span-12 lg:col-span-8 flex flex-col gap-space-lg">
                        <!-- Card 1: Informasi Pribadi & Studio -->
                        <div class="rounded-xl bg-surface-container-lowest border border-outline-variant/30 shadow-[0_1px_8px_rgba(0,0,0,0.04)] p-space-lg flex flex-col gap-space-md">
                            <div class="flex items-center justify-between border-b border-surface-container-high pb-3">
                                <h3 class="font-title-lg text-title-lg text-on-surface font-bold">Informasi Pribadi &amp; Studio</h3>
                                <span class="font-label-sm text-label-sm text-secondary">Detail Akun</span>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-5 pt-1">
                                <div class="flex flex-col gap-1">
                                    <span class="font-label-sm text-label-sm text-secondary uppercase tracking-wider">Nama Lengkap</span>
                                    <span class="font-body-md text-body-md text-on-surface font-semibold" id="profile-detail-name">{{ $profileData['profile_name'] }}</span>
                                </div>
                                <div class="flex flex-col gap-1">
                                    <span class="font-label-sm text-label-sm text-secondary uppercase tracking-wider">Peran / Spesialisasi</span>
                                    <span class="font-body-md text-body-md text-on-surface font-semibold" id="profile-detail-role">{{ $profileData['profile_role'] }}</span>
                                </div>
                                <div class="flex flex-col gap-1">
                                    <span class="font-label-sm text-label-sm text-secondary uppercase tracking-wider">Email Studio</span>
                                    <span class="font-body-md text-body-md text-on-surface font-semibold" id="profile-detail-email">{{ $profileData['profile_email'] }}</span>
                                </div>
                                <div class="flex flex-col gap-1">
                                    <span class="font-label-sm text-label-sm text-secondary uppercase tracking-wider">Lokasi</span>
                                    <span class="font-body-md text-body-md text-on-surface font-semibold" id="profile-detail-location">{{ $profileData['profile_location'] }}</span>
                                </div>
                                <div class="flex flex-col gap-1">
                                    <span class="font-label-sm text-label-sm text-secondary uppercase tracking-wider">Status Ketersediaan</span>
                                    <span class="font-body-md text-body-md text-[#15803d] font-semibold" id="profile-detail-availability">{{ $profileData['profile_availability'] }}</span>
                                </div>
                                <div class="flex flex-col gap-1">
                                    <span class="font-label-sm text-label-sm text-secondary uppercase tracking-wider">Bergabung Sejak / Periode</span>
                                    <span class="font-body-md text-body-md text-on-surface font-semibold" id="profile-detail-joined">{{ $profileData['profile_joined_period'] }}</span>
                                </div>
                                <div class="flex flex-col gap-1 sm:col-span-2">
                                    <span class="font-label-sm text-label-sm text-secondary uppercase tracking-wider">Keahlian Utama</span>
                                    <span class="font-body-md text-body-md text-on-surface font-semibold" id="profile-detail-skills">{{ $profileData['profile_skills'] }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Card 2: Bio & Deskripsi Singkat -->
                        <div class="rounded-xl bg-surface-container-lowest border border-outline-variant/30 shadow-[0_1px_8px_rgba(0,0,0,0.04)] p-space-lg flex flex-col gap-space-md">
                            <div class="flex items-center justify-between border-b border-surface-container-high pb-3">
                                <h3 class="font-title-lg text-title-lg text-on-surface font-bold">Bio &amp; Deskripsi Singkat</h3>
                                <span class="font-label-sm text-label-sm text-secondary">Profil Publik</span>
                            </div>
                            <p class="font-body-md text-body-md text-on-surface leading-relaxed" id="profile-display-bio">{{ $profileData['profile_bio'] }}</p>
                        </div>
                    </div>

                    <!-- Right Column (1/3 width) -->
                    <div class="col-span-12 lg:col-span-4 flex flex-col gap-space-lg">
                        <div class="rounded-xl bg-surface-container-lowest border border-outline-variant/30 shadow-[0_1px_8px_rgba(0,0,0,0.04)] p-space-lg flex flex-col gap-space-md">
                            <div class="flex items-center justify-between border-b border-surface-container-high pb-3">
                                <h3 class="font-title-md text-title-md text-on-surface font-bold">Tautan &amp; Media Sosial</h3>
                                <span id="profile-social-connected-count" class="font-label-sm text-label-sm text-secondary">5 Terhubung</span>
                            </div>
                            <div class="flex flex-col gap-2.5" id="profile-social-links">
                                <a class="flex items-center justify-between p-3 rounded-lg bg-surface-container-low/70 hover:bg-surface-container-high transition-colors group" data-social-key="social_artstation" href="{{ $profileData['social_artstation'] }}" target="_blank" rel="noopener noreferrer">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-8 h-8 rounded-lg bg-[#000000] text-white flex items-center justify-center font-bold text-[13px] shrink-0">A</div>
                                        <div class="flex flex-col min-w-0">
                                            <span class="font-label-lg text-[14px] text-on-surface font-semibold truncate">ArtStation</span>
                                            <span class="social-label font-label-sm text-label-sm text-secondary truncate text-[11px]">{{ $socialShort($profileData['social_artstation']) }}</span>
                                        </div>
                                    </div>
                                    <span class="material-symbols-outlined text-[18px] text-secondary group-hover:text-primary transition-colors">north_east</span>
                                </a>
                                <a class="flex items-center justify-between p-3 rounded-lg bg-surface-container-low/70 hover:bg-surface-container-high transition-colors group" data-social-key="social_sketchfab" href="{{ $profileData['social_sketchfab'] }}" target="_blank" rel="noopener noreferrer">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-8 h-8 rounded-lg bg-[#1caad9] text-white flex items-center justify-center font-bold text-[13px] shrink-0">S</div>
                                        <div class="flex flex-col min-w-0">
                                            <span class="font-label-lg text-[14px] text-on-surface font-semibold truncate">Sketchfab 3D</span>
                                            <span class="social-label font-label-sm text-label-sm text-secondary truncate text-[11px]">{{ $socialShort($profileData['social_sketchfab']) }}</span>
                                        </div>
                                    </div>
                                    <span class="material-symbols-outlined text-[18px] text-secondary group-hover:text-primary transition-colors">north_east</span>
                                </a>
                                <a class="flex items-center justify-between p-3 rounded-lg bg-surface-container-low/70 hover:bg-surface-container-high transition-colors group" data-social-key="social_github" href="{{ $profileData['social_github'] }}" target="_blank" rel="noopener noreferrer">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-8 h-8 rounded-lg bg-[#24292e] text-white flex items-center justify-center font-bold text-[13px] shrink-0">G</div>
                                        <div class="flex flex-col min-w-0">
                                            <span class="font-label-lg text-[14px] text-on-surface font-semibold truncate">GitHub</span>
                                            <span class="social-label font-label-sm text-label-sm text-secondary truncate text-[11px]">{{ $socialShort($profileData['social_github']) }}</span>
                                        </div>
                                    </div>
                                    <span class="material-symbols-outlined text-[18px] text-secondary group-hover:text-primary transition-colors">north_east</span>
                                </a>
                                <a class="flex items-center justify-between p-3 rounded-lg bg-surface-container-low/70 hover:bg-surface-container-high transition-colors group" data-social-key="social_linkedin" href="{{ $profileData['social_linkedin'] }}" target="_blank" rel="noopener noreferrer">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-8 h-8 rounded-lg bg-[#0077b5] text-white flex items-center justify-center font-bold text-[13px] shrink-0">in</div>
                                        <div class="flex flex-col min-w-0">
                                            <span class="font-label-lg text-[14px] text-on-surface font-semibold truncate">LinkedIn</span>
                                            <span class="social-label font-label-sm text-label-sm text-secondary truncate text-[11px]">{{ $socialShort($profileData['social_linkedin']) }}</span>
                                        </div>
                                    </div>
                                    <span class="material-symbols-outlined text-[18px] text-secondary group-hover:text-primary transition-colors">north_east</span>
                                </a>
                                <a class="flex items-center justify-between p-3 rounded-lg bg-surface-container-low/70 hover:bg-surface-container-high transition-colors group" data-social-key="social_instagram" href="{{ $profileData['social_instagram'] }}" target="_blank" rel="noopener noreferrer">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-8 h-8 rounded-lg bg-gradient-to-tr from-[#f58529] via-[#dd2a7b] to-[#8134af] text-white flex items-center justify-center font-bold text-[13px] shrink-0">IG</div>
                                        <div class="flex flex-col min-w-0">
                                            <span class="font-label-lg text-[14px] text-on-surface font-semibold truncate">Instagram</span>
                                            <span class="social-label font-label-sm text-label-sm text-secondary truncate text-[11px]">{{ $socialShort($profileData['social_instagram']) }}</span>
                                        </div>
                                    </div>
                                    <span class="material-symbols-outlined text-[18px] text-secondary group-hover:text-primary transition-colors">north_east</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- POPUP MODAL EDIT PROFIL -->
    <div
        aria-labelledby="edit-profile-modal-title"
        aria-modal="true"
        class="fixed inset-0 bg-inverse-surface/50 backdrop-blur-sm z-50 hidden items-center justify-center p-4 sm:p-6 transition-all duration-200"
        id="profile-edit-modal"
        role="dialog"
    >
        <form id="profile-edit-form" onsubmit="event.preventDefault(); saveAndApplyProfile();" class="w-full max-w-4xl bg-surface-container-lowest rounded-xl shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">
            <!-- Modal Header -->
            <div class="px-space-lg py-space-md bg-surface-container-lowest flex items-start justify-between flex-shrink-0 border-b border-surface-container-high/60">
                <div class="flex items-center gap-space-md">
                    <div class="w-10 h-10 rounded-xl bg-primary-fixed flex items-center justify-center text-primary flex-shrink-0 shadow-sm">
                        <span class="material-symbols-outlined text-[24px]">badge</span>
                    </div>
                    <div>
                        <h2 class="font-title-lg text-title-lg text-on-surface font-bold leading-tight" id="edit-profile-modal-title">Edit Profil &amp; Identitas Studio</h2>
                        <p class="font-label-sm text-label-sm text-secondary mt-0.5">Perbarui informasi publik, identitas profesional, bio, dan tautan sosial media artis.</p>
                    </div>
                </div>
                <button
                    class="w-9 h-9 rounded-full bg-surface-container-low hover:bg-surface-container text-secondary hover:text-on-surface flex items-center justify-center transition-colors cursor-pointer"
                    onclick="closeProfileModal()"
                    title="Tutup"
                    type="button"
                >
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>

            <!-- Modal Body (Scrollable) -->
            <div class="overflow-y-auto px-space-lg py-space-md space-y-space-lg flex-1">
                <div id="profile-form-error" class="hidden p-3 rounded-lg bg-error-container text-on-error-container text-xs font-medium"></div>

                <!-- Bagian 1: Foto Profil Artis -->
                <div class="bg-surface-container-low p-space-md rounded-xl space-y-space-sm">
                    <div class="flex items-center justify-between gap-2 flex-wrap">
                        <span class="font-label-lg text-label-lg text-on-surface font-bold flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary text-[18px]">account_box</span>
                            Foto Profil Utama Artis
                        </span>
                        <span class="font-label-sm text-label-sm text-secondary bg-surface-container-lowest px-2 py-0.5 rounded-full">Format: JPG, PNG, WebP &bull; Maks. 5MB</span>
                    </div>
                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-space-md pt-space-xs">
                        <div class="relative group w-24 h-24 rounded-xl overflow-hidden bg-surface-container shadow-sm flex-shrink-0">
                            <img
                                alt="{{ $profileData['profile_name'] }} Portrait"
                                class="w-full h-full object-cover"
                                id="avatar-preview-img"
                                src="{{ $profileData['avatar_url'] }}"
                            >
                        </div>
                        <div class="flex flex-col gap-space-xs">
                            <div class="flex flex-wrap items-center gap-space-sm">
                                <label class="px-space-md py-2 rounded-lg bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg font-semibold flex items-center gap-1.5 cursor-pointer shadow-sm transition-colors">
                                    <span class="material-symbols-outlined text-[18px]">cloud_upload</span>
                                    <span>Unggah Foto Baru</span>
                                    <input id="modal-avatar-file" name="profile_avatar_file" accept="image/png,image/jpeg,image/webp" class="hidden" onchange="previewNewAvatar(event)" type="file">
                                </label>
                                <button
                                    class="px-space-md py-2 rounded-lg bg-error-container text-error hover:bg-error hover:text-on-error font-label-lg text-label-lg font-semibold flex items-center gap-1.5 transition-colors cursor-pointer"
                                    onclick="resetAvatar()"
                                    type="button"
                                >
                                    <span class="material-symbols-outlined text-[18px]">delete</span>
                                    <span>Hapus Foto</span>
                                </button>
                            </div>
                            <p id="avatar-file-note" class="font-label-sm text-label-sm text-secondary mt-1">Disarankan rasio 1:1 resolusi minimal 800&times;800px dengan pencahayaan studio yang tajam.</p>
                        </div>
                    </div>
                </div>

                <!-- Bagian 2: Informasi Dasar & Gelar -->
                <div class="space-y-space-md">
                    <div class="flex items-center justify-between pb-1">
                        <span class="font-label-lg text-label-lg text-on-surface font-bold flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary text-[18px]">person</span>
                            Informasi Dasar &amp; Gelar Profesional
                        </span>
                        <span class="font-label-sm text-label-sm text-secondary">Bidang bertanda (*) wajib diisi</span>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
                        <div class="space-y-1">
                            <label class="font-label-sm text-label-sm text-on-surface font-semibold flex items-center gap-1" for="modal-name-input">
                                Nama Lengkap &amp; Gelar Artistik *
                            </label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3 top-2.5 text-secondary text-[18px]">edit_note</span>
                                <input
                                    class="w-full pl-9 pr-space-md py-2 bg-surface-container-low rounded-lg font-body-md text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:bg-surface-container-lowest transition-all"
                                    id="modal-name-input"
                                    name="profile_name"
                                    required
                                    placeholder="Contoh: Muhammad Virly"
                                    type="text"
                                    value="{{ $profileData['profile_name'] }}"
                                >
                            </div>
                        </div>

                        <div class="space-y-1">
                            <label class="font-label-sm text-label-sm text-on-surface font-semibold flex items-center gap-1" for="role-input">
                                Peran / Spesialisasi Utama *
                            </label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3 top-2.5 text-secondary text-[18px]">psychology</span>
                                <input
                                    class="w-full pl-9 pr-space-md py-2 bg-surface-container-low rounded-lg font-body-md text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:bg-surface-container-lowest transition-all"
                                    id="role-input"
                                    name="profile_role"
                                    required
                                    placeholder="Contoh: 3D Artist &amp; Animator"
                                    type="text"
                                    value="{{ $profileData['profile_role'] }}"
                                >
                            </div>
                        </div>

                        <div class="space-y-1">
                            <label class="font-label-sm text-label-sm text-on-surface font-semibold flex items-center gap-1" for="modal-email-input">
                                Email Studio / Korespondensi *
                            </label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3 top-2.5 text-secondary text-[18px]">alternate_email</span>
                                <input
                                    class="w-full pl-9 pr-space-md py-2 bg-surface-container-low rounded-lg font-body-md text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:bg-surface-container-lowest transition-all"
                                    id="modal-email-input"
                                    name="profile_email"
                                    required
                                    placeholder="alamat@studio.com"
                                    type="email"
                                    value="{{ $profileData['profile_email'] }}"
                                >
                            </div>
                        </div>

                        <div class="space-y-1">
                            <label class="font-label-sm text-label-sm text-on-surface font-semibold flex items-center gap-1" for="modal-location-input">
                                Lokasi &amp; Fleksibilitas Kerja *
                            </label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3 top-2.5 text-secondary text-[18px]">location_on</span>
                                <input
                                    class="w-full pl-9 pr-space-md py-2 bg-surface-container-low rounded-lg font-body-md text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:bg-surface-container-lowest transition-all"
                                    id="modal-location-input"
                                    name="profile_location"
                                    required
                                    placeholder="Kota / Remote"
                                    type="text"
                                    value="{{ $profileData['profile_location'] }}"
                                >
                            </div>
                        </div>

                        <div class="space-y-1">
                            <label class="font-label-sm text-label-sm text-on-surface font-semibold flex items-center gap-1" for="modal-availability-select">
                                Status Ketersediaan Studio *
                            </label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3 top-2.5 text-secondary text-[18px]">event_available</span>
                                <select
                                    class="w-full pl-9 pr-space-md py-2 bg-surface-container-low rounded-lg font-body-md text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:bg-surface-container-lowest appearance-none cursor-pointer transition-all"
                                    id="modal-availability-select"
                                    name="profile_availability"
                                >
                                    @foreach ($availabilityOptions as $option)
                                        <option value="{{ $option }}" {{ $profileData['profile_availability'] === $option ? 'selected' : '' }}>{{ $option }}</option>
                                    @endforeach
                                </select>
                                <span class="material-symbols-outlined absolute right-3 top-2.5 text-secondary pointer-events-none text-[18px]">expand_more</span>
                            </div>
                        </div>

                        <div class="space-y-1">
                            <label class="font-label-sm text-label-sm text-on-surface font-semibold flex items-center gap-1" for="modal-joined-input">
                                Bergabung Sejak / Periode *
                            </label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3 top-2.5 text-secondary text-[18px]">calendar_today</span>
                                <input
                                    class="w-full pl-9 pr-space-md py-2 bg-surface-container-low rounded-lg font-body-md text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:bg-surface-container-lowest transition-all"
                                    id="modal-joined-input"
                                    name="profile_joined_period"
                                    required
                                    placeholder="Contoh: Bergabung Sejak 2023"
                                    type="text"
                                    value="{{ $profileData['profile_joined_period'] }}"
                                >
                            </div>
                        </div>

                        <div class="space-y-1 md:col-span-2">
                            <label class="font-label-sm text-label-sm text-on-surface font-semibold flex items-center gap-1" for="modal-skills-input">
                                Keahlian Utama *
                            </label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3 top-2.5 text-secondary text-[18px]">handyman</span>
                                <input
                                    class="w-full pl-9 pr-space-md py-2 bg-surface-container-low rounded-lg font-body-md text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:bg-surface-container-lowest transition-all"
                                    id="modal-skills-input"
                                    name="profile_skills"
                                    required
                                    placeholder="Software / keahlian teknis"
                                    type="text"
                                    value="{{ $profileData['profile_skills'] }}"
                                >
                            </div>
                        </div>
                    </div>

                    <!-- Preset Badges Rekomendasi Peran 3D -->
                    <div class="pt-1">
                        <span class="font-label-sm text-label-sm text-secondary block mb-1.5">Preset Rekomendasi Tag Gelar:</span>
                        <div class="flex flex-wrap gap-1.5" id="preset-role-chips">
                            @foreach (['3D Generalist', '3D Artist & Animator', 'Hard-Surface Modeler', 'Technical Rigger', 'LookDev & Lighting Artist'] as $presetRole)
                                <button
                                    class="role-preset-chip px-3 py-1 rounded-full text-label-sm transition-colors cursor-pointer {{ $profileData['profile_role'] === $presetRole ? 'bg-primary text-on-primary font-semibold shadow-sm' : 'bg-surface-container text-secondary hover:bg-surface-container-high' }}"
                                    onclick="selectRolePreset('{{ $presetRole }}', this)"
                                    type="button"
                                >
                                    {{ $presetRole }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Bagian 3: Bio & Narasi Ringkas -->
                <div class="space-y-space-xs">
                    <div class="flex items-center justify-between">
                        <label class="font-label-lg text-label-lg text-on-surface font-bold flex items-center gap-2" for="artist-bio-textarea">
                            <span class="material-symbols-outlined text-primary text-[18px]">format_quote</span>
                            Bio Singkat (Hero Section Profil)
                        </label>
                        <span class="font-label-sm text-label-sm text-secondary font-mono" id="char-counter">{{ mb_strlen($profileData['profile_bio']) }} / 500 karakter</span>
                    </div>
                    <textarea
                        class="w-full p-space-md bg-surface-container-low rounded-lg font-body-md text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:bg-surface-container-lowest leading-relaxed transition-all"
                        id="artist-bio-textarea"
                        name="profile_bio"
                        required
                        maxlength="500"
                        oninput="updateCharCount(this)"
                        rows="4"
                    >{{ $profileData['profile_bio'] }}</textarea>
                </div>

                <!-- Bagian 4: Tautan & Media Sosial -->
                <div class="space-y-space-sm pt-space-xs">
                    <div class="flex items-center justify-between pb-1">
                        <span class="font-label-lg text-label-lg text-on-surface font-bold flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary text-[18px]">link</span>
                            Tautan Eksternal &amp; Portofolio Industri
                        </span>
                        <span class="font-label-sm text-label-sm text-secondary">Tersinkronisasi ke kartu profil</span>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
                        <div class="space-y-1">
                            <label class="font-label-sm text-label-sm text-on-surface font-semibold" for="social-artstation-input">ArtStation Hub</label>
                            <input class="w-full px-space-md py-2 bg-surface-container-low rounded-lg font-mono text-[13px] text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:bg-surface-container-lowest transition-all" id="social-artstation-input" name="social_artstation" type="text" value="{{ $profileData['social_artstation'] }}">
                        </div>
                        <div class="space-y-1">
                            <label class="font-label-sm text-label-sm text-on-surface font-semibold" for="social-sketchfab-input">Sketchfab 3D Viewport</label>
                            <input class="w-full px-space-md py-2 bg-surface-container-low rounded-lg font-mono text-[13px] text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:bg-surface-container-lowest transition-all" id="social-sketchfab-input" name="social_sketchfab" type="text" value="{{ $profileData['social_sketchfab'] }}">
                        </div>
                        <div class="space-y-1">
                            <label class="font-label-sm text-label-sm text-on-surface font-semibold" for="social-github-input">GitHub Repository</label>
                            <input class="w-full px-space-md py-2 bg-surface-container-low rounded-lg font-mono text-[13px] text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:bg-surface-container-lowest transition-all" id="social-github-input" name="social_github" type="text" value="{{ $profileData['social_github'] }}">
                        </div>
                        <div class="space-y-1">
                            <label class="font-label-sm text-label-sm text-on-surface font-semibold" for="social-linkedin-input">LinkedIn Pro</label>
                            <input class="w-full px-space-md py-2 bg-surface-container-low rounded-lg font-mono text-[13px] text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:bg-surface-container-lowest transition-all" id="social-linkedin-input" name="social_linkedin" type="text" value="{{ $profileData['social_linkedin'] }}">
                        </div>
                        <div class="space-y-1 md:col-span-2">
                            <label class="font-label-sm text-label-sm text-on-surface font-semibold" for="social-instagram-input">Instagram (WIP &amp; Behind The Scene)</label>
                            <input class="w-full px-space-md py-2 bg-surface-container-low rounded-lg font-mono text-[13px] text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:bg-surface-container-lowest transition-all" id="social-instagram-input" name="social_instagram" type="text" value="{{ $profileData['social_instagram'] }}">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="p-space-md bg-surface-container-low flex flex-col sm:flex-row items-center justify-between gap-space-sm flex-shrink-0 border-t border-surface-container-high/60">
                <button
                    class="w-full sm:w-auto px-4 py-2.5 rounded-xl bg-secondary-container hover:bg-secondary-fixed text-on-secondary-fixed font-semibold text-sm flex items-center justify-center gap-2 transition-colors cursor-pointer"
                    onclick="resetEntireForm()"
                    type="button"
                >
                    <span class="material-symbols-outlined text-[18px]">restart_alt</span>
                    <span>Kembalikan Data Tersimpan</span>
                </button>

                <div class="w-full sm:w-auto flex items-center justify-end gap-space-sm">
                    <button
                        class="w-1/2 sm:w-auto px-5 py-2.5 rounded-xl bg-error-container text-error hover:bg-error hover:text-on-error font-medium text-sm transition-colors flex items-center justify-center gap-1.5 cursor-pointer"
                        onclick="closeProfileModal()"
                        type="button"
                    >
                        <span class="material-symbols-outlined text-[18px]">cancel</span>
                        <span>Batal</span>
                    </button>
                    <button
                        class="w-1/2 sm:w-auto px-6 py-2.5 rounded-xl bg-primary hover:bg-primary-container text-on-primary font-semibold text-sm shadow-md flex items-center justify-center gap-2 transition-all cursor-pointer"
                        id="save-profile-btn"
                        type="submit"
                    >
                        <span class="material-symbols-outlined text-[18px]">task_alt</span>
                        <span>Simpan &amp; Terapkan Profil</span>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- POPUP NOTIFIKASI BERHASIL SIMPAN PROFIL -->
    <div id="profile-saved-toast" class="fixed bottom-6 right-6 z-50 hidden items-center gap-3 px-4 py-3 rounded-xl bg-[#131b2e] text-white shadow-2xl border border-white/10">
        <span class="material-symbols-outlined text-emerald-400 text-[22px]">check_circle</span>
        <div class="flex flex-col">
            <span class="text-xs font-bold">Profil Studio Tersimpan</span>
            <span id="profile-saved-toast-msg" class="text-[11px] text-slate-300">Perubahan langsung disinkronkan ke database &amp; portofolio publik.</span>
        </div>
    </div>

    <script>
        (function () {
            const CSRF_TOKEN = '{{ csrf_token() }}';
            const UPDATE_URL = '{{ route("admin.profile.update") }}';
            const fallbackAvatarUrl = @json(\App\Models\SiteSetting::DEFAULT_AVATAR_URL);

            let activeProfileState = @json($profileData);
            let removeAvatarFlag = false;

            function formatSocialDisplay(urlOrHandle) {
                return String(urlOrHandle || '').replace(/^https?:\/\/(www\.)?/i, '').replace(/\/+$/, '');
            }

            function normalizeSocialHref(urlOrHandle) {
                const trimmed = String(urlOrHandle || '').trim();
                if (!trimmed) return '#';
                if (trimmed.startsWith('@')) {
                    return 'https://instagram.com/' + trimmed.slice(1);
                }
                if (/^https?:\/\//i.test(trimmed)) {
                    return trimmed;
                }
                return 'https://' + trimmed;
            }

            function syncPresetRoleHighlight(roleTitle) {
                document.querySelectorAll('.role-preset-chip').forEach(chip => {
                    const isActive = chip.textContent.trim() === String(roleTitle || '').trim();
                    chip.className = isActive
                        ? 'role-preset-chip px-3 py-1 rounded-full text-label-sm bg-primary text-on-primary font-semibold transition-colors shadow-sm cursor-pointer'
                        : 'role-preset-chip px-3 py-1 rounded-full text-label-sm bg-surface-container text-secondary hover:bg-surface-container-high transition-colors cursor-pointer';
                });
            }

            function populateProfileForm(state) {
                if (!state) return;

                removeAvatarFlag = false;
                const fileInput = document.getElementById('modal-avatar-file');
                if (fileInput) fileInput.value = '';

                const previewImg = document.getElementById('avatar-preview-img');
                if (previewImg) previewImg.src = state.avatar_url || fallbackAvatarUrl;

                const nameInput = document.getElementById('modal-name-input');
                const roleInput = document.getElementById('role-input');
                const emailInput = document.getElementById('modal-email-input');
                const locationInput = document.getElementById('modal-location-input');
                const availSelect = document.getElementById('modal-availability-select');
                const joinedInput = document.getElementById('modal-joined-input');
                const skillsInput = document.getElementById('modal-skills-input');
                const bioTextarea = document.getElementById('artist-bio-textarea');

                if (nameInput) nameInput.value = state.profile_name || '';
                if (roleInput) roleInput.value = state.profile_role || '';
                if (emailInput) emailInput.value = state.profile_email || '';
                if (locationInput) locationInput.value = state.profile_location || '';
                if (availSelect) {
                    const exists = Array.from(availSelect.options).some(o => o.value === state.profile_availability);
                    if (exists) {
                        availSelect.value = state.profile_availability;
                    }
                }
                if (joinedInput) joinedInput.value = state.profile_joined_period || '';
                if (skillsInput) skillsInput.value = state.profile_skills || '';
                if (bioTextarea) {
                    bioTextarea.value = state.profile_bio || '';
                    window.updateCharCount(bioTextarea);
                }

                syncPresetRoleHighlight(state.profile_role);

                const artstation = document.getElementById('social-artstation-input');
                const sketchfab = document.getElementById('social-sketchfab-input');
                const github = document.getElementById('social-github-input');
                const linkedin = document.getElementById('social-linkedin-input');
                const instagram = document.getElementById('social-instagram-input');

                if (artstation) artstation.value = state.social_artstation || '';
                if (sketchfab) sketchfab.value = state.social_sketchfab || '';
                if (github) github.value = state.social_github || '';
                if (linkedin) linkedin.value = state.social_linkedin || '';
                if (instagram) instagram.value = state.social_instagram || '';
            }

            function applyProfileToOverview(state) {
                const setText = (id, val) => {
                    const el = document.getElementById(id);
                    if (el && val !== undefined && val !== null) el.textContent = val;
                };

                setText('profile-display-name', state.profile_name);
                setText('profile-detail-name', state.profile_name);
                setText('profile-display-role', state.profile_role);
                setText('profile-detail-role', state.profile_role);
                setText('profile-header-email', state.profile_email);
                setText('profile-detail-email', state.profile_email);
                setText('profile-header-location', state.profile_location);
                setText('profile-detail-location', state.profile_location);
                setText('profile-header-joined', state.profile_joined_period);
                setText('profile-detail-joined', state.profile_joined_period);
                setText('profile-detail-skills', state.profile_skills);
                setText('profile-status-badge', state.profile_availability);
                setText('profile-detail-availability', state.profile_availability);
                setText('profile-display-bio', state.profile_bio);

                const mainAvatar = document.getElementById('profile-main-avatar');
                if (mainAvatar && state.avatar_url) {
                    mainAvatar.src = state.avatar_url;
                }

                let connectedCount = 0;
                ['social_artstation', 'social_sketchfab', 'social_github', 'social_linkedin', 'social_instagram'].forEach(key => {
                    const rawVal = String(state[key] || '').trim();
                    const linkEl = document.querySelector(`#profile-social-links [data-social-key="${key}"]`);
                    if (!linkEl) return;
                    if (rawVal) {
                        connectedCount++;
                        linkEl.setAttribute('href', normalizeSocialHref(rawVal));
                        const labelEl = linkEl.querySelector('.social-label');
                        if (labelEl) labelEl.textContent = formatSocialDisplay(rawVal);
                    }
                });
                const countEl = document.getElementById('profile-social-connected-count');
                if (countEl) countEl.textContent = `${connectedCount} Terhubung`;
            }

            function hideProfileError() {
                const el = document.getElementById('profile-form-error');
                if (el) el.classList.add('hidden');
            }

            function showProfileError(msg) {
                const el = document.getElementById('profile-form-error');
                if (el) {
                    el.textContent = msg;
                    el.classList.remove('hidden');
                }
            }

            function showProfileToast(msg) {
                const toast = document.getElementById('profile-saved-toast');
                const msgEl = document.getElementById('profile-saved-toast-msg');
                if (!toast) return;
                if (msgEl && msg) msgEl.textContent = msg;
                toast.classList.remove('hidden');
                toast.classList.add('flex');
                setTimeout(() => {
                    toast.classList.add('hidden');
                    toast.classList.remove('flex');
                }, 3500);
            }

            window.openProfileModal = function () {
                hideProfileError();
                populateProfileForm(activeProfileState);
                const modal = document.getElementById('profile-edit-modal');
                if (modal) {
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                    document.body.classList.add('overflow-hidden');
                }
            };

            window.closeProfileModal = function () {
                const modal = document.getElementById('profile-edit-modal');
                if (modal) {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                }
                document.documentElement.classList.remove('overflow-hidden');
                document.body.classList.remove('overflow-hidden');
            };

            window.updateCharCount = function (textarea) {
                const counter = document.getElementById('char-counter');
                if (counter && textarea) {
                    counter.textContent = `${textarea.value.length} / 500 karakter`;
                }
            };

            window.selectRolePreset = function (roleTitle) {
                const roleInput = document.getElementById('role-input');
                if (roleInput) roleInput.value = roleTitle;
                syncPresetRoleHighlight(roleTitle);
            };

            window.previewNewAvatar = function (event) {
                const file = event.target.files && event.target.files[0];
                if (!file) return;
                if (file.size > 5 * 1024 * 1024) {
                    showProfileError('Ukuran foto profil maksimal 5MB.');
                    event.target.value = '';
                    return;
                }
                removeAvatarFlag = false;
                const reader = new FileReader();
                reader.onload = function (e) {
                    const preview = document.getElementById('avatar-preview-img');
                    if (preview) preview.src = e.target.result;
                };
                reader.readAsDataURL(file);
            };

            window.resetAvatar = function () {
                removeAvatarFlag = true;
                const fileInput = document.getElementById('modal-avatar-file');
                if (fileInput) fileInput.value = '';
                const preview = document.getElementById('avatar-preview-img');
                if (preview) preview.src = fallbackAvatarUrl;
            };

            window.resetEntireForm = function () {
                hideProfileError();
                populateProfileForm(activeProfileState);
            };

            window.saveAndApplyProfile = async function () {
                hideProfileError();
                const saveBtn = document.getElementById('save-profile-btn');
                if (!saveBtn) return;

                const originalHtml = saveBtn.innerHTML;
                saveBtn.innerHTML = '<span class="material-symbols-outlined text-[18px] animate-spin">progress_activity</span><span>Menyimpan...</span>';
                saveBtn.disabled = true;

                const formData = new FormData();
                formData.append('profile_name', document.getElementById('modal-name-input')?.value.trim() || '');
                formData.append('profile_role', document.getElementById('role-input')?.value.trim() || '');
                formData.append('profile_email', document.getElementById('modal-email-input')?.value.trim() || '');
                formData.append('profile_location', document.getElementById('modal-location-input')?.value.trim() || '');
                formData.append('profile_availability', document.getElementById('modal-availability-select')?.value || '');
                formData.append('profile_joined_period', document.getElementById('modal-joined-input')?.value.trim() || '');
                formData.append('profile_skills', document.getElementById('modal-skills-input')?.value.trim() || '');
                formData.append('profile_bio', document.getElementById('artist-bio-textarea')?.value.trim() || '');
                formData.append('social_artstation', document.getElementById('social-artstation-input')?.value.trim() || '');
                formData.append('social_sketchfab', document.getElementById('social-sketchfab-input')?.value.trim() || '');
                formData.append('social_github', document.getElementById('social-github-input')?.value.trim() || '');
                formData.append('social_linkedin', document.getElementById('social-linkedin-input')?.value.trim() || '');
                formData.append('social_instagram', document.getElementById('social-instagram-input')?.value.trim() || '');
                formData.append('remove_avatar', removeAvatarFlag ? '1' : '0');

                const avatarInput = document.getElementById('modal-avatar-file');
                if (avatarInput && avatarInput.files && avatarInput.files[0]) {
                    formData.append('profile_avatar_file', avatarInput.files[0]);
                }

                try {
                    const res = await fetch(UPDATE_URL, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': CSRF_TOKEN,
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        body: formData,
                    });

                    const json = await res.json().catch(() => ({}));
                    if (!res.ok) {
                        const firstErr = json.errors ? Object.values(json.errors).flat()[0] : null;
                        showProfileError(firstErr || json.message || 'Gagal menyimpan perubahan profil.');
                        saveBtn.innerHTML = originalHtml;
                        saveBtn.disabled = false;
                        return;
                    }

                    if (json.data) {
                        activeProfileState = json.data;
                        applyProfileToOverview(activeProfileState);
                    }

                    saveBtn.innerHTML = '<span class="material-symbols-outlined text-[18px]">done</span><span>Tersimpan!</span>';
                    setTimeout(() => {
                        saveBtn.innerHTML = originalHtml;
                        saveBtn.disabled = false;
                        window.closeProfileModal();
                        showProfileToast(json.message || 'Profil studio berhasil diperbarui!');
                    }, 350);
                } catch (_) {
                    showProfileError('Terjadi kesalahan koneksi saat menyimpan profil.');
                    saveBtn.innerHTML = originalHtml;
                    saveBtn.disabled = false;
                }
            };

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    window.closeProfileModal();
                }
            });
        })();
    </script>
</div>
