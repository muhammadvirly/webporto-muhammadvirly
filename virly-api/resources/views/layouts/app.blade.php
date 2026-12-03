<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Muhammad Virly | 3D Generalist & Animator Portfolio')</title>

    <!-- ═══ CSS Modular (Tanpa Vite) ═══ -->
    <!-- 1. Variabel tema global & scrollbar -->
    <link rel="stylesheet" href="{{ asset('css/variables.css') }}">
    <!-- 2. Navbar & Footer -->
    <link rel="stylesheet" href="{{ asset('css/partials.css') }}">

    <!-- 3. CSS per-section (di-push dari masing-masing Blade) -->
    @stack('styles')

    <!-- ═══ Tailwind CSS CDN ═══ -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Mapping CSS Variables ke Tailwind Config -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        primary: 'var(--bg-primary)',
                        secondary: 'var(--bg-secondary)',
                        tertiary: 'var(--bg-tertiary)',
                        borderline: 'var(--border-color)',
                        accent: {
                            DEFAULT: 'var(--accent-primary)',
                            hover: 'var(--accent-hover)',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">
</head>

<body class="bg-primary text-[#E2E8F0] font-sans antialiased">

    {{-- Navbar --}}
    @include('partials.navbar')

    {{-- Konten Utama --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('partials.footer')

    {{-- Modal Profil Artist (jika di-push dari view) --}}
    @stack('modals')

    {{-- Script Khusus Tiap Section --}}
    @stack('scripts')

    {{-- Script Interaksi Profil Navbar --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const trigger = document.getElementById('navbar-profile-trigger');
            const modal = document.getElementById('artist-profile-modal');
            const closeBtn = document.getElementById('close-artist-profile');

            const openProfile = (e) => {
                const url = trigger?.dataset.profileUrl;
                if (url && !modal) {
                    window.location.href = url;
                    return;
                }
                if (modal) {
                    e.preventDefault();
                    modal.classList.remove('hidden');
                    document.body.classList.add('overflow-hidden');
                }
            };

            const closeProfile = () => {
                if (!modal) return;
                modal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            };

            trigger?.addEventListener('click', openProfile);
            closeBtn?.addEventListener('click', closeProfile);

            modal?.addEventListener('click', (e) => {
                if (e.target === modal) closeProfile();
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') closeProfile();
            });
        });
    </script>
</body>

</html>