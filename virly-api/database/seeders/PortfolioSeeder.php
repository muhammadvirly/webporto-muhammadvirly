<?php

namespace Database\Seeders;

use App\Models\CareerInquiry;
use App\Models\PipelineStep;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        $steps = [
            [
                'step_number'  => '01',
                'title'        => 'Modeling & Sculpting',
                'description'  => 'Pembuatan aset 3D (Karakter & Properti) dengan pendekatan high-poly sculpting dan precision hard-surface modeling.',
                'tools'        => ['Blender', 'ZBrush'],
                'tags'         => ['Sculpting', 'Hard Surface'],
                'icon'         => 'draw',
                'accent_color' => 'orange',
                'is_active'    => true,
                'sort_order'   => 1,
            ],
            [
                'step_number'  => '02',
                'title'        => 'Topologi & Retopologi',
                'description'  => 'Optimasi alur polygon (quad-based topology) dari mesh high-poly ke low-poly untuk deformasi animasi yang bersih.',
                'tools'        => ['Blender'],
                'tags'         => ['Quad Mesh', 'Edge Flow'],
                'icon'         => 'grid_4x4',
                'accent_color' => 'slate',
                'is_active'    => true,
                'sort_order'   => 2,
            ],
            [
                'step_number'  => '03',
                'title'        => 'UV Mapping & Texturing',
                'description'  => 'Penggelaran UV map bebas distorsi serta penyusunan PBR texturing (Base Color, Roughness, Normal Map) realistis.',
                'tools'        => ['Substance 3D Painter', 'Blender'],
                'tags'         => ['PBR Texturing', 'UV Unwrap'],
                'icon'         => 'deployed_code',
                'accent_color' => 'blue',
                'is_active'    => true,
                'sort_order'   => 3,
            ],
            [
                'step_number'  => '04',
                'title'        => 'Rigging & Weighting',
                'description'  => 'Penataan struktur tulang (armature), kontrol IK/FK switcher, serta penyesuaian weight painting presisi.',
                'tools'        => ['Blender'],
                'tags'         => ['Rigging', 'IK/FK Control'],
                'icon'         => 'accessibility_new',
                'accent_color' => 'terracotta',
                'is_active'    => true,
                'sort_order'   => 4,
            ],
            [
                'step_number'  => '05',
                'title'        => 'Gerakan & Animasi',
                'description'  => 'Penerapan prinsip animasi, keyframing gerakan karakter, ekspresi wajah, dan pergerakan kamera dinamis.',
                'tools'        => ['Blender'],
                'tags'         => ['Animating', 'Keyframing'],
                'icon'         => 'directions_run',
                'accent_color' => 'amber',
                'is_active'    => true,
                'sort_order'   => 5,
            ],
            [
                'step_number'  => '06',
                'title'        => 'Lighting & Rendering',
                'description'  => 'Pencahayaan sinematik (Three-point lighting, HDRI sky), atmosfer volumetric, dan render Cycles / Eevee.',
                'tools'        => ['Blender', 'Unreal Engine 5'],
                'tags'         => ['Lighting', 'Render'],
                'icon'         => 'wb_sunny',
                'accent_color' => 'rose',
                'is_active'    => true,
                'sort_order'   => 6,
            ],
            [
                'step_number'  => '07',
                'title'        => 'Compositing & Video Editing',
                'description'  => 'Penggabungan render passes (AO, Mist, Shadow), color grading sinematik, dan penyuntingan adegan runtut.',
                'tools'        => ['DaVinci Resolve', 'Blender'],
                'tags'         => ['Compositing', 'Color Grade'],
                'icon'         => 'layers',
                'accent_color' => 'blue',
                'is_active'    => true,
                'sort_order'   => 7,
            ],
            [
                'step_number'  => '08',
                'title'        => 'Sound Design & Export',
                'description'  => 'Penyelarasan efek suara Foley, musik latar, sinkronisasi voiceover, dan ekspor video resolusi tinggi 4K.',
                'tools'        => ['DaVinci Resolve'],
                'tags'         => ['Audio Mix', '4K Export'],
                'icon'         => 'graphic_eq',
                'accent_color' => 'dark',
                'is_active'    => true,
                'sort_order'   => 8,
            ],
        ];

        foreach ($steps as $step) {
            PipelineStep::firstOrCreate(
                ['step_number' => $step['step_number']],
                $step
            );
        }

        if (CareerInquiry::count() === 0) {
            $now = now();
            CareerInquiry::create([
                'ticket_code'     => '#INQ-001',
                'sender_name'     => 'Arsya Pratama',
                'sender_email'    => 'arsya@luminavisual.id',
                'sender_role'     => 'Studio Director',
                'organization'    => 'Lumina Visual Labs',
                'category'        => 'Kontrak',
                'engagement_type' => 'Kontrak 6 Bulan',
                'subject'         => 'Tawaran Lead 3D Artist — Unreal Engine 5',
                'message'         => 'Halo Virly, kami sedang mencari Lead 3D Artist untuk proyek visualisasi lingkungan real-time di Unreal Engine 5 selama 6 bulan. Apakah tersedia untuk diskusi jadwal minggu ini?',
                'status'          => 'pending',
                'sla_due_at'      => $now->copy()->addHours(20)->addMinutes(45),
                'source'          => 'seed',
                'created_at'      => $now->copy()->subHours(3),
                'updated_at'      => $now->copy()->subHours(3),
            ]);

            CareerInquiry::create([
                'ticket_code'     => '#INQ-002',
                'sender_name'     => 'Clarissa Dewi',
                'sender_email'    => 'clarissa@nusantaragames.id',
                'sender_role'     => 'Talent Acquisition',
                'organization'    => 'PT Digital Nusantara Games',
                'category'        => 'Karier',
                'engagement_type' => 'Full-Time',
                'subject'         => 'Senior 3D Character Artist (Full-Time)',
                'message'         => 'Kami tertarik dengan portofolio karakter stylized dan retopology Anda. Kami ingin mengundang Anda untuk sesi wawancara teknis posisi Senior 3D Character Artist.',
                'status'          => 'pending',
                'sla_due_at'      => $now->copy()->addHours(5)->addMinutes(20),
                'source'          => 'seed',
                'created_at'      => $now->copy()->subHours(18),
                'updated_at'      => $now->copy()->subHours(18),
            ]);

            CareerInquiry::create([
                'ticket_code'     => '#INQ-003',
                'sender_name'     => 'Budi Santoso',
                'sender_email'    => 'budi@archvizbandung.com',
                'sender_role'     => 'Project Manager',
                'organization'    => 'ArchViz Bandung',
                'category'        => 'Kontrak',
                'engagement_type' => 'Freelance',
                'subject'         => 'Visualisasi Kawasan Medis Real-Time',
                'message'         => 'Terima kasih atas penawaran dan detail pipeline Blender Cycles yang sudah dikirimkan. Kami siap lanjut ke tahap kickoff.',
                'status'          => 'replied',
                'reply_message'   => 'Terima kasih Pak Budi, jadwal kickoff dan daftar aset awal sudah saya siapkan.',
                'replied_at'      => $now->copy()->subHours(20),
                'sla_due_at'      => $now->copy()->subHours(1),
                'response_hours'  => 3.4,
                'is_sla_met'      => true,
                'source'          => 'seed',
                'created_at'      => $now->copy()->subHours(24),
                'updated_at'      => $now->copy()->subHours(20),
            ]);
        }
    }
}
