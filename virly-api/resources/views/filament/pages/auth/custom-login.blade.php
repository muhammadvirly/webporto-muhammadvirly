<div class="bg-[#FAF8FF] font-body-md text-[#131B2E] min-h-screen flex flex-col justify-between selection:bg-orange-100 selection:text-orange-900 antialiased overflow-x-hidden">
    @assets
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
        <style>
            html, body { margin: 0; padding: 0; overscroll-behavior: none; }
            ::-webkit-scrollbar { display: none; }
        </style>
        <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
        <script>
            tailwind.config = {
                darkMode: "class",
                theme: {
                    extend: {
                        colors: {
                            "on-background": "#131b2e",
                            "on-error-container": "#93000a",
                            "on-secondary-fixed": "#0d1c2e",
                            "primary-fixed": "#ffdbce",
                            "on-primary-fixed-variant": "#7f2b00",
                            "secondary": "#515f74",
                            "on-secondary-container": "#57657a",
                            "on-tertiary": "#ffffff",
                            "outline-variant": "#e2bfb2",
                            "secondary-fixed": "#d5e3fc",
                            "on-secondary": "#ffffff",
                            "on-error": "#ffffff",
                            "outline": "#8e7166",
                            "on-surface-variant": "#5a4138",
                            "tertiary": "#005da8",
                            "primary-container": "#cc4900",
                            "tertiary-fixed-dim": "#a4c9ff",
                            "tertiary-container": "#0076d2",
                            "tertiary-fixed": "#d4e3ff",
                            "surface-container-low": "#f2f3ff",
                            "error-container": "#ffdad6",
                            "surface-variant": "#dae2fd",
                            "inverse-surface": "#283044",
                            "surface-tint": "#a73a00",
                            "on-secondary-fixed-variant": "#3a485b",
                            "surface-container-lowest": "#ffffff",
                            "secondary-container": "#d5e3fc",
                            "surface-dim": "#d2d9f4",
                            "error": "#ba1a1a",
                            "background": "#faf8ff",
                            "surface-container": "#eaedff",
                            "on-primary-fixed": "#370e00",
                            "surface-container-high": "#e2e7ff",
                            "on-surface": "#131b2e",
                            "primary-fixed-dim": "#ffb599",
                            "on-primary-container": "#fffbff",
                            "primary": "#ea580c",
                            "inverse-primary": "#ffb599",
                            "secondary-fixed-dim": "#b9c7df",
                            "on-tertiary-fixed-variant": "#004883",
                            "surface-bright": "#faf8ff",
                            "surface-container-highest": "#dae2fd",
                            "on-tertiary-container": "#fdfcff",
                            "on-primary": "#ffffff",
                            "surface": "#faf8ff",
                            "on-tertiary-fixed": "#001c39",
                            "inverse-on-surface": "#eef0ff"
                        },
                        borderRadius: {
                            "DEFAULT": "0.25rem",
                            "lg": "0.5rem",
                            "xl": "0.75rem",
                            "2xl": "1rem",
                            "full": "9999px"
                        },
                        spacing: {
                            "space-xs": "0.25rem",
                            "space-sm": "0.5rem",
                            "space-md": "1rem",
                            "space-xl": "2.5rem",
                            "gutter": "1.5rem",
                            "margin": "1.5rem",
                            "space-lg": "1.5rem"
                        },
                        fontFamily: {
                            "sans": ["Plus Jakarta Sans", "sans-serif"],
                            "body-lg": ["Plus Jakarta Sans"],
                            "label-lg": ["Plus Jakarta Sans"],
                            "label-sm": ["Plus Jakarta Sans"],
                            "body-md": ["Plus Jakarta Sans"],
                            "headline-sm": ["Plus Jakarta Sans"],
                            "title-md": ["Plus Jakarta Sans"],
                            "display-lg-mobile": ["Plus Jakarta Sans"],
                            "headline-lg-mobile": ["Plus Jakarta Sans"],
                            "headline-md": ["Plus Jakarta Sans"],
                            "headline-lg": ["Plus Jakarta Sans"],
                            "title-lg": ["Plus Jakarta Sans"],
                            "display-lg": ["Plus Jakarta Sans"]
                        }
                    }
                }
            }
        </script>
    @endassets

    <main class="w-full max-w-md mx-auto my-auto py-6 px-4">
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xl shadow-slate-200/50 p-6 sm:p-8">
            <div class="mb-6">
                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#131B2E] tracking-tight">Selamat Datang Kembali</h1>
                <p class="text-sm text-slate-500 mt-1.5 leading-relaxed">Masukkan kredensial akun studio Anda untuk mengelola portofolio &amp; pipeline aset 3D.</p>
            </div>

            <div class="grid grid-cols-2 gap-2.5 mb-5">
                <button class="flex items-center justify-center gap-2 py-2.5 px-3 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-semibold text-slate-700 transition shadow-sm hover:shadow cursor-pointer" onclick="showNotification('Google Workspace SSO', 'Single sign-on belum dikonfigurasi. Gunakan email studio Anda.')" type="button">
                    <svg class="w-4 h-4" viewBox="0 0 24 24">
                        <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"></path>
                        <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"></path>
                        <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z" fill="#FBBC05"></path>
                        <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z" fill="#EA4335"></path>
                    </svg>
                    <span>Google Workspace</span>
                </button>
                <button class="flex items-center justify-center gap-2 py-2.5 px-3 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-semibold text-slate-700 transition shadow-sm hover:shadow cursor-pointer" onclick="showNotification('GitHub Developer Access', 'OAuth GitHub belum aktif. Gunakan kredensial admin terdaftar.')" type="button">
                    <svg class="w-4 h-4 fill-[#181717]" viewBox="0 0 24 24">
                        <path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0024 12c0-6.63-5.37-12-12-12z"></path>
                    </svg>
                    <span>GitHub Dev</span>
                </button>
            </div>

            <div class="relative flex items-center justify-center my-5">
                <div class="border-t border-slate-200 w-full"></div>
                <span class="bg-white px-3 text-[11px] uppercase tracking-wider text-slate-400 font-semibold absolute">atau masuk dengan akun</span>
            </div>

            <form class="flex flex-col gap-4" id="adminLoginForm" wire:submit="authenticate">
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-semibold text-slate-700" for="studioId">Email Admin Studio</label>
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined absolute left-3.5 text-slate-400 text-[18px] pointer-events-none">alternate_email</span>
                        <input class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-white border border-slate-200 text-sm text-[#131B2E] placeholder:text-slate-400 focus:outline-none focus:border-orange-500 focus:ring-4 focus:ring-orange-500/15 shadow-sm transition-all"
                               id="studioId" wire:model="data.email" placeholder="muhammadvirly350@gmail.com" required type="email" autofocus/>
                    </div>
                    @error('data.email')
                        <span class="text-xs font-medium text-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-semibold text-slate-700" for="password">Kata Sandi Studio</label>
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined absolute left-3.5 text-slate-400 text-[18px] pointer-events-none">lock</span>
                        <input class="w-full pl-10 pr-11 py-2.5 rounded-xl bg-white border border-slate-200 text-sm text-[#131B2E] placeholder:text-slate-400 focus:outline-none focus:border-orange-500 focus:ring-4 focus:ring-orange-500/15 shadow-sm transition-all"
                               id="password" wire:model="data.password" placeholder="••••••••••••••••" required type="password"/>
                        <button class="absolute right-2.5 p-1 rounded-md text-slate-400 hover:text-slate-700 transition-colors cursor-pointer" id="togglePasswordBtn" onclick="togglePasswordVisibility()" title="Perlihatkan / Sembunyikan sandi" type="button">
                            <span class="material-symbols-outlined text-[19px] block" id="eyeIcon">visibility</span>
                        </button>
                    </div>
                    @error('data.password')
                        <span class="text-xs font-medium text-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex items-center justify-between text-xs pt-0.5">
                    <label class="flex items-center gap-2 cursor-pointer select-none text-slate-600 hover:text-slate-800">
                        <input class="w-4 h-4 rounded text-orange-600 border-slate-300 focus:ring-orange-500 cursor-pointer" id="rememberMe" wire:model="data.remember" type="checkbox"/>
                        <span>Ingat saya di perangkat ini</span>
                    </label>
                    <button class="font-semibold text-orange-600 hover:text-orange-700 transition-colors cursor-pointer" onclick="showNotification('Reset Sandi', 'Hubungi administrator database atau jalankan php artisan make:filament-user.')" type="button">
                        Lupa kata sandi?
                    </button>
                </div>

                <div class="flex flex-col gap-2.5 mt-2">
                    <button class="w-full py-3 px-5 rounded-xl bg-orange-600 hover:bg-orange-700 active:bg-orange-800 text-white font-semibold text-sm flex items-center justify-center gap-2 shadow-lg shadow-orange-600/25 hover:shadow-orange-600/35 transition-all duration-150 active:scale-[0.99] group cursor-pointer" id="submitButton" type="submit" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="authenticate">Masuk ke Dashboard Admin</span>
                        <span wire:loading wire:target="authenticate" class="inline-flex items-center gap-2">
                            <span class="material-symbols-outlined animate-spin text-[18px]">sync</span>
                            <span>Mengautentikasi Kredensial...</span>
                        </span>
                        <span class="material-symbols-outlined text-[18px] transition-transform duration-150 group-hover:translate-x-1" wire:loading.remove wire:target="authenticate">arrow_forward</span>
                    </button>

                    <a href="{{ route('home') }}" class="w-full py-2.5 px-5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 active:bg-slate-100 text-slate-700 font-semibold text-sm flex items-center justify-center gap-2 transition-all duration-150">
                        <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                        <span>Batal &amp; Kembali ke Showcase</span>
                    </a>
                </div>
            </form>

            <div class="mt-6 pt-5 border-t border-slate-200/80 flex items-center justify-center gap-2 text-xs text-slate-500 text-center">
                <span>Sesi dilindungi enkripsi otorisasi studio</span>
            </div>
        </div>
    </main>

    <footer class="w-full flex items-center justify-center text-[11px] text-slate-400 pb-4 text-center">
        <span>Virly 3D Studio Architecture • Authorized Operator Login</span>
    </footer>

    <!-- Notification Toast -->
    <div class="fixed bottom-6 right-6 transform transition-all duration-300 pointer-events-none z-50 flex items-center gap-3 bg-[#0B0F19] text-white px-4 py-3 rounded-xl border border-slate-700 shadow-2xl translate-y-24 opacity-0" id="authToast">
        <span class="material-symbols-outlined text-orange-400 text-[20px]" id="toastIcon">check_circle</span>
        <div class="flex flex-col">
            <span class="text-xs font-bold text-white" id="toastTitle">Informasi Studio</span>
            <span class="text-[11px] text-slate-300" id="toastMsg">Pesan notifikasi sistem.</span>
        </div>
    </div>

    @script
    <script>
        window.togglePasswordVisibility = function () {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.textContent = 'visibility_off';
            } else {
                passwordInput.type = 'password';
                eyeIcon.textContent = 'visibility';
            }
        }

        window.showNotification = function (title, msg) {
            const toast = document.getElementById('authToast');
            const toastTitle = document.getElementById('toastTitle');
            const toastMsg = document.getElementById('toastMsg');

            toastTitle.textContent = title;
            toastMsg.textContent = msg;

            toast.classList.remove('translate-y-24', 'opacity-0');
            toast.classList.add('translate-y-0', 'opacity-100');

            setTimeout(() => {
                toast.classList.remove('translate-y-0', 'opacity-100');
                toast.classList.add('translate-y-24', 'opacity-0');
            }, 3500);
        }
    </script>
    @endscript
</div>