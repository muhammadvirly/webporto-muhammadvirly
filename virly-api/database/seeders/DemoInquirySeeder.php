<?php

namespace Database\Seeders;

use App\Models\CareerInquiry;
use Illuminate\Database\Seeder;

class DemoInquirySeeder extends Seeder
{
    /**
     * Seeder data contoh untuk pengujian UI lokal/testing saja.
     * Tidak pernah dijalankan di lingkungan produksi.
     */
    public function run(): void
    {
        if (!app()->environment(['local', 'testing'])) {
            $this->command?->warn('DemoInquirySeeder dilewati di lingkungan non-lokal.');
            return;
        }

        if (CareerInquiry::count() > 0) {
            return;
        }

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
            'message'         => 'Halo Virly, kami sedang mencari Lead 3D Artist untuk proyek visualisasi lingkungan real-time di Unreal Engine 5 selama 6 bulan.',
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
            'message'         => 'Kami tertarik dengan portofolio karakter stylized dan retopology Anda untuk posisi Senior 3D Character Artist.',
            'status'          => 'pending',
            'sla_due_at'      => $now->copy()->addHours(5)->addMinutes(20),
            'source'          => 'seed',
            'created_at'      => $now->copy()->subHours(18),
            'updated_at'      => $now->copy()->subHours(18),
        ]);
    }
}
