@php
    $profileData = $profile ?? \App\Models\SiteSetting::current()->toProfileArray();
@endphp

<footer class="w-full bg-surface-container-lowest text-on-surface-variant border-t border-outline-variant/60 pb-12 font-mono text-[14px] pt-10">
    <div class="max-w-7xl mx-auto px-6 lg:px-12 flex flex-col gap-12">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-10 lg:gap-12">
            <div class="md:col-span-5 lg:col-span-5 flex flex-col gap-4">
                <div class="flex items-center gap-2.5">
                    <span class="material-symbols-outlined text-primary text-[24px]">deployed_code</span>
                    <span class="font-title-lg text-title-lg font-bold text-on-surface tracking-tight font-sans">{{ $profileData['profile_name'] }}</span>
                </div>
                <p class="font-sans text-[14px] leading-relaxed text-on-surface-variant max-w-sm">
                    {{ $profileData['profile_skills'] }}
                </p>
                <div class="flex items-center gap-2 text-[12px] font-mono font-bold tracking-wider text-[#10b981] pt-1">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#10b981] inline-block animate-pulse"></span>
                    <span>{{ strtoupper($profileData['profile_availability']) }}</span>
                </div>
            </div>

            <div class="md:col-span-3 lg:col-span-3 flex flex-col gap-3.5">
                <div class="text-[12px] font-mono font-bold tracking-widest uppercase text-primary">NAVIGASI STUDIO</div>
                <ul class="flex flex-col gap-2.5 text-[14px] font-sans">
                    <li><a class="text-on-surface-variant hover:text-primary transition-colors" href="{{ url('/#showcase') }}">Showcase Portfolio</a></li>
                    <li><a class="text-on-surface-variant hover:text-primary transition-colors" href="{{ url('/#katalog-aset') }}">Katalog Aset 3D</a></li>
                    <li><a class="text-on-surface-variant hover:text-primary transition-colors" href="{{ url('/#pipeline') }}">Workflow &amp; Pipeline</a></li>
                    <li><a class="text-on-surface-variant hover:text-primary transition-colors" href="{{ url('/#tentang') }}">Tentang &amp; Biodata</a></li>
                </ul>
            </div>

            <div class="md:col-span-4 lg:col-span-4 flex flex-col gap-4">
                <div class="text-[12px] font-mono font-bold tracking-widest uppercase text-primary">NETWORK &amp; REPOSITORI</div>
                <div class="flex flex-wrap gap-2">
                    <a class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-surface-container-lowest hover:bg-surface-container-low border border-outline-variant/60 text-on-surface hover:text-primary hover:border-primary text-[13px] font-mono shadow-sm transition-colors tracking-wide" href="{{ $profileData['social_artstation'] }}" target="_blank" rel="noopener noreferrer">
                        <span>ArtStation Portfolio</span>
                    </a>
                    <a class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-surface-container-lowest hover:bg-surface-container-low border border-outline-variant/60 text-on-surface hover:text-primary hover:border-primary text-[13px] font-mono shadow-sm transition-colors tracking-wide" href="{{ $profileData['social_sketchfab'] }}" target="_blank" rel="noopener noreferrer">
                        <span>Sketchfab 3D Models</span>
                    </a>
                    <a class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-surface-container-lowest hover:bg-surface-container-low border border-outline-variant/60 text-on-surface hover:text-primary hover:border-primary text-[13px] font-mono shadow-sm transition-colors tracking-wide" href="{{ $profileData['social_github'] }}" target="_blank" rel="noopener noreferrer">
                        <span>GitHub Tools</span>
                    </a>
                    <a class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-surface-container-lowest hover:bg-surface-container-low border border-outline-variant/60 text-on-surface hover:text-primary hover:border-primary text-[13px] font-mono shadow-sm transition-colors tracking-wide" href="{{ $profileData['social_linkedin'] }}" target="_blank" rel="noopener noreferrer">
                        <span>LinkedIn Profile</span>
                    </a>
                    <a class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-surface-container-lowest hover:bg-surface-container-low border border-outline-variant/60 text-on-surface hover:text-primary hover:border-primary text-[13px] font-mono shadow-sm transition-colors tracking-wide" href="{{ $profileData['social_instagram'] }}" target="_blank" rel="noopener noreferrer">
                        <span>Instagram</span>
                    </a>
                    <a class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-surface-container-lowest hover:bg-surface-container-low border border-outline-variant/60 text-on-surface hover:text-primary hover:border-primary text-[13px] font-mono shadow-sm transition-colors tracking-wide" href="https://youtu.be/irUoq5XVKYg?si=awNrBzgHRL1RWdKx" target="_blank" rel="noopener noreferrer">
                        <span>YouTube</span>
                    </a>
                </div>
                <div class="pt-2 text-[13px] font-mono text-on-surface-variant">
                    Inquiries: <a href="mailto:{{ $profileData['profile_email'] }}" class="text-on-surface hover:text-primary transition-colors underline decoration-slate-600">{{ $profileData['profile_email'] }}</a>
                </div>
            </div>
        </div>

        <div class="border-t border-outline-variant/60 pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-[12px] font-mono text-[#64748b]">
            <div>© 2026 {{ $profileData['profile_name'] }} Studio. All technical assets &amp; renders reserved.</div>
            <div class="tracking-wider">{{ $profileData['profile_location'] }} • Blender • Substance 3D Painter • Unreal Engine 5</div>
        </div>
    </div>
</footer>
