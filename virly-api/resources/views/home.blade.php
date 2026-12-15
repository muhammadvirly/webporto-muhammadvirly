@php
    $sys = $systemSettings ?? \App\Models\SiteSetting::current()->toSystemArray();
    $isDarkTheme = ($sys['portfolio_theme'] ?? 'light') === 'dark';
    $gaId = $sys['ga_measurement_id'] ?? null;
@endphp
<!DOCTYPE html>
<html lang="id" class="scroll-smooth {{ $isDarkTheme ? 'dark' : '' }}" data-portfolio-theme="{{ $isDarkTheme ? 'dark' : 'light' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Muhammad Virly — 3D Generalist &amp; Animator</title>
    @if (!empty($gaId))
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ urlencode($gaId) }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', @json($gaId));
        </script>
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet">

    <style>
        @layer base {
            html, body { margin: 0; padding: 0; }
            body { overscroll-behavior: none; }
            main > :first-child { margin-top: 0 !important; }
            main > :last-child { margin-bottom: 0 !important; }
        }
        ::-webkit-scrollbar { display: none; }
        html.dark body { background-color: #0A0A0C !important; color: #F1F5F9 !important; }
        html.dark .bg-surface,
        html.dark .bg-surface-bright { background-color: #0A0A0C !important; }
        html.dark .bg-surface-container-lowest,
        html.dark .bg-white { background-color: #121218 !important; border-color: #27273A !important; }
        html.dark .bg-surface-container-low,
        html.dark .bg-surface-container { background-color: #161622 !important; }
        html.dark .text-on-surface { color: #F1F5F9 !important; }
        html.dark .text-on-surface-variant { color: #94A3B8 !important; }
        html.dark .border-outline-variant\/40,
        html.dark .border-outline-variant\/60 { border-color: #27273A !important; }
    </style>

    <script src="https://cdn.tailwindcss.com"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary-container": "#cc4900",
                        "secondary-fixed": "#d5e3fc",
                        "error-container": "#ffdad6",
                        "on-surface": "#131b2e",
                        "on-tertiary": "#ffffff",
                        "tertiary": "#005da8",
                        "background": "#faf8ff",
                        "on-error": "#ffffff",
                        "surface-container-lowest": "#ffffff",
                        "on-error-container": "#93000a",
                        "primary-fixed-dim": "#ffb599",
                        "error": "#ba1a1a",
                        "surface-container": "#eaedff",
                        "tertiary-fixed": "#d4e3ff",
                        "inverse-surface": "#283044",
                        "on-tertiary-container": "#fdfcff",
                        "surface-container-highest": "#dae2fd",
                        "on-secondary-fixed": "#0d1c2e",
                        "secondary-fixed-dim": "#b9c7df",
                        "surface-container-high": "#e2e7ff",
                        "outline-variant": "#e2bfb2",
                        "primary-fixed": "#ffdbce",
                        "on-primary-fixed-variant": "#7f2b00",
                        "outline": "#8e7166",
                        "on-secondary": "#ffffff",
                        "on-background": "#131b2e",
                        "on-surface-variant": "#5a4138",
                        "tertiary-fixed-dim": "#a4c9ff",
                        "surface-container-low": "#f2f3ff",
                        "on-primary-fixed": "#370e00",
                        "surface-variant": "#dae2fd",
                        "on-tertiary-fixed-variant": "#004883",
                        "surface-bright": "#faf8ff",
                        "on-primary-container": "#fffbff",
                        "secondary": "#515f74",
                        "surface-dim": "#d2d9f4",
                        "inverse-on-surface": "#eef0ff",
                        "on-secondary-container": "#57657a",
                        "surface-tint": "#a73a00",
                        "primary": "#a33900",
                        "on-primary": "#ffffff",
                        "on-tertiary-fixed": "#001c39",
                        "tertiary-container": "#0076d2",
                        "surface": "#faf8ff",
                        "inverse-primary": "#ffb599",
                        "secondary-container": "#d5e3fc",
                        "on-secondary-fixed-variant": "#3a485b"
                    },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    spacing: {
                        "space-xl": "2.5rem",
                        "margin": "1.5rem",
                        "space-xs": "0.25rem",
                        "space-md": "1rem",
                        "space-sm": "0.5rem",
                        "space-lg": "1.5rem",
                        "gutter": "1.5rem"
                    },
                    fontFamily: {
                        "sans": ["Plus Jakarta Sans", "sans-serif"],
                        "display-lg": ["Plus Jakarta Sans", "sans-serif"],
                        "headline-lg": ["Plus Jakarta Sans", "sans-serif"],
                        "headline-md": ["Plus Jakarta Sans", "sans-serif"],
                        "headline-sm": ["Plus Jakarta Sans", "sans-serif"],
                        "title-lg": ["Plus Jakarta Sans", "sans-serif"],
                        "title-md": ["Plus Jakarta Sans", "sans-serif"],
                        "body-lg": ["Plus Jakarta Sans", "sans-serif"],
                        "body-md": ["Plus Jakarta Sans", "sans-serif"],
                        "label-lg": ["Plus Jakarta Sans", "sans-serif"],
                        "label-sm": ["Plus Jakarta Sans", "sans-serif"]
                    },
                    fontSize: {
                        "display-lg": ["56px", { lineHeight: "64px", letterSpacing: "-0.03em", fontWeight: "800" }],
                        "headline-lg": ["40px", { lineHeight: "48px", letterSpacing: "-0.02em", fontWeight: "700" }],
                        "headline-md": ["28px", { lineHeight: "36px", letterSpacing: "-0.015em", fontWeight: "700" }],
                        "headline-sm": ["22px", { lineHeight: "30px", letterSpacing: "-0.01em", fontWeight: "600" }],
                        "title-lg": ["18px", { lineHeight: "26px", fontWeight: "600" }],
                        "title-md": ["16px", { lineHeight: "24px", fontWeight: "600" }],
                        "body-lg": ["18px", { lineHeight: "28px", fontWeight: "400" }],
                        "body-md": ["15px", { lineHeight: "24px", fontWeight: "400" }],
                        "label-lg": ["14px", { lineHeight: "20px", letterSpacing: "0.01em", fontWeight: "600" }],
                        "label-sm": ["12px", { lineHeight: "16px", letterSpacing: "0.04em", fontWeight: "600" }]
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-surface font-body-md text-body-md text-on-surface">

    @include('partials.navbar')

    <main class="w-full bg-surface pt-20">
        <div class="flex flex-col w-full">
            @include('sections.hero')
            @include('sections.about')
            @include('sections.galeri-aset')
            <!-- @include('sections.pipeline') -->
            @include('sections.projects')
            @include('sections.showcase-video')
        </div>
    </main>

    @include('sections.contact')
    @include('partials.footer')
    @include('partials.realtime-sync')

</body>
</html>