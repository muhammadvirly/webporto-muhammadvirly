<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $table = 'site_settings';

    public const DEFAULT_AVATAR_URL = 'https://lh3.googleusercontent.com/aida-public/AB6AXuCh11UyWqiGSBltsG2BmW_R1LUQdevCTiWiC00oubA1kaTUN3gkuJLtbxefKevwfpcGUdM4WKidhMZxh7iewzLU4ruE4K8WM3WVjNEbNAFsXFQQYw4pG8zg4J7CBJp9eb5h652OZCyGNIPXaQ9Jb252Bbcfrfu9rK5uZ-tIa-nENaE08jpbcoNbN5avF0jYODaJEnrcF7oy9BwEvLhEqSnfaosPeorsj_BHLRKfMzo';

    public const AVAILABILITY_OPTIONS = [
        'Tersedia untuk Proyek & Kerja Sama',
        'Kapasitas Terbatas',
        'Sedang Mengerjakan Proyek Aktif',
    ];

    protected $fillable = [
        'profile_avatar_path',
        'profile_name',
        'profile_role',
        'profile_availability',
        'profile_email',
        'profile_location',
        'profile_joined_period',
        'profile_skills',
        'profile_bio',
        'social_artstation',
        'social_sketchfab',
        'social_github',
        'social_linkedin',
        'social_instagram',
        'sla_target_hours',
        'sla_warning_hours',
        'sla_auto_notify',
        'whatsapp_number',
        'ga_measurement_id',
        'open_for_opportunities',
        'show_contact_form',
        'portfolio_theme',
        'hero_background',
        'showcase_video_file',
        'showcase_video_url',
        'showcase_title',
        'showcase_description',
    ];

    protected $casts = [
        'sla_target_hours'       => 'integer',
        'sla_warning_hours'      => 'integer',
        'sla_auto_notify'        => 'boolean',
        'open_for_opportunities' => 'boolean',
        'show_contact_form'      => 'boolean',
    ];

    public static function defaults(): array
    {
        return [
            'profile_avatar_path'   => null,
            'profile_name'          => 'Muhammad Virly',
            'profile_role'          => '3D Artist & Animator',
            'profile_availability'  => 'Tersedia untuk Proyek & Kerja Sama',
            'profile_email'         => (string) env('ADMIN_EMAIL', 'muhammadvirly350@gmail.com'),
            'profile_location'      => 'Padang / Remote',
            'profile_joined_period' => 'Bergabung Sejak 2023',
            'profile_skills'        => '3D Modeling, Rigging, Lighting & Rendering',
            'profile_bio'           => 'Halo, aku Muhammad Virly. Spesialis alur kerja produksi animasi 3D end-to-end, berfokus pada Character & Asset Modeling, Environment Design, UV Unwrapping, Rigging & Animation, hingga tahap Lighting & Final Rendering.',
            'social_artstation'     => 'https://www.artstation.com/muhammadvirly',
            'social_sketchfab'      => 'https://sketchfab.com/Lyric_3d',
            'social_github'         => 'https://github.com/muhammadvirly',
            'social_linkedin'       => 'https://www.linkedin.com/in/muhammadvirly',
            'social_instagram'      => 'https://instagram.com/lyric_3d',
            'sla_target_hours'      => 24,
            'sla_warning_hours'     => 6,
            'sla_auto_notify'       => true,
            'whatsapp_number'       => '6282286524212',
            'ga_measurement_id'     => 'G-VIRLY3D2025',
            'open_for_opportunities'=> true,
            'show_contact_form'     => true,
            'portfolio_theme'       => 'light',
        ];
    }

    public function toSlaArray(): array
    {
        return [
            'sla_target_hours'  => max(1, (int) ($this->sla_target_hours ?? 24)),
            'sla_warning_hours' => max(1, (int) ($this->sla_warning_hours ?? 6)),
            'sla_auto_notify'   => $this->sla_auto_notify ?? true,
        ];
    }

    public function toSystemArray(): array
    {
        $defaults = self::defaults();

        return [
            'sla_target_hours'       => max(1, (int) ($this->sla_target_hours ?? $defaults['sla_target_hours'])),
            'sla_warning_hours'      => max(1, (int) ($this->sla_warning_hours ?? $defaults['sla_warning_hours'])),
            'sla_auto_notify'        => $this->sla_auto_notify ?? $defaults['sla_auto_notify'],
            'whatsapp_number'        => $this->filledOrDefault($this->whatsapp_number, $defaults['whatsapp_number']),
            'ga_measurement_id'      => $this->filledOrDefault($this->ga_measurement_id, $defaults['ga_measurement_id']),
            'open_for_opportunities' => $this->open_for_opportunities ?? $defaults['open_for_opportunities'],
            'show_contact_form'      => $this->show_contact_form ?? $defaults['show_contact_form'],
            'portfolio_theme'        => in_array($this->portfolio_theme, ['light', 'dark'], true) ? $this->portfolio_theme : 'light',
        ];
    }

    public static function current(): self
    {
        $record = self::first();
        if ($record) {
            return $record;
        }

        return new self(self::defaults());
    }

    public function getAvatarUrlAttribute(): string
    {
        if ($this->profile_avatar_path) {
            return asset('storage/' . $this->profile_avatar_path);
        }

        return self::DEFAULT_AVATAR_URL;
    }

    public function toProfileArray(): array
    {
        $defaults = self::defaults();

        return [
            'profile_avatar_path'   => $this->profile_avatar_path,
            'avatar_url'            => $this->avatar_url,
            'profile_name'          => $this->filledOrDefault($this->profile_name, $defaults['profile_name']),
            'profile_role'          => $this->filledOrDefault($this->profile_role, $defaults['profile_role']),
            'profile_availability'  => $this->filledOrDefault($this->profile_availability, $defaults['profile_availability']),
            'profile_email'         => $this->filledOrDefault($this->profile_email, $defaults['profile_email']),
            'profile_location'      => $this->filledOrDefault($this->profile_location, $defaults['profile_location']),
            'profile_joined_period' => $this->filledOrDefault($this->profile_joined_period, $defaults['profile_joined_period']),
            'profile_skills'        => $this->filledOrDefault($this->profile_skills, $defaults['profile_skills']),
            'profile_bio'           => $this->filledOrDefault($this->profile_bio, $defaults['profile_bio']),
            'social_artstation'     => $this->filledOrDefault($this->social_artstation, $defaults['social_artstation']),
            'social_sketchfab'      => $this->filledOrDefault($this->social_sketchfab, $defaults['social_sketchfab']),
            'social_github'         => $this->filledOrDefault($this->social_github, $defaults['social_github']),
            'social_linkedin'       => $this->filledOrDefault($this->social_linkedin, $defaults['social_linkedin']),
            'social_instagram'      => $this->filledOrDefault($this->social_instagram, $defaults['social_instagram']),
        ];
    }

    private function filledOrDefault(?string $value, string $fallback): string
    {
        $trimmed = trim((string) $value);

        return $trimmed !== '' ? $trimmed : $fallback;
    }

    // Otomatis mengubah link YouTube biasa menjadi link Embed
    public function getYoutubeEmbedUrlAttribute(): ?string
    {
        if (!$this->showcase_video_url) {
            return null;
        }

        if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $this->showcase_video_url, $matches)) {
            return "https://www.youtube.com/embed/{$matches[1]}";
        }

        return $this->showcase_video_url;
    }
}
