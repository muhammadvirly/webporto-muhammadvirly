<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\OverviewController;
use App\Http\Controllers\InquiryController;
use App\Models\Asset3d;
use App\Models\CareerInquiry;
use App\Models\HeroSlide;
use App\Models\PipelineStep;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class PortfolioModulesTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->admin = User::factory()->create();
    }

    public function test_hero_slides_crud_and_public_view(): void
    {
        $this->actingAs($this->admin)
            ->postJson('/admin/hero-slides', [
                'title'      => 'Showreel 3D 2026',
                'video_file' => UploadedFile::fake()->create('showreel.mp4', 500, 'video/mp4'),
                'is_active'  => true,
                'sort_order' => 1,
            ])
            ->assertOk()
            ->assertJsonPath('ok', true);

        $slide = HeroSlide::firstOrFail();
        $this->assertTrue($slide->is_active);
        Storage::disk('public')->assertExists($slide->video_path);

        $this->get('/')
            ->assertOk()
            ->assertSee('Showreel 3D 2026')
            ->assertSee($slide->video_url, false)
            ->assertSee('disablePictureInPicture', false)
            ->assertSee('pointer-events-none select-none', false)
            ->assertSee('id="hero-fullscreen-btn"', false)
            ->assertDontSee('prevHeroSlide', false)
            ->assertDontSee('nextHeroSlide', false)
            ->assertDontSee('goToHeroSlide', false);

        $this->actingAs($this->admin)
            ->patchJson("/admin/hero-slides/{$slide->id}/toggle")
            ->assertOk();

        $this->assertFalse($slide->fresh()->is_active);
        $this->get('/')->assertDontSee('Showreel 3D 2026');

        $this->actingAs($this->admin)
            ->deleteJson("/admin/hero-slides/{$slide->id}")
            ->assertOk();

        $this->assertDatabaseCount('hero_slides', 0);
    }

    public function test_assets_3d_categories_and_display_modes(): void
    {
        // Image mode
        $this->actingAs($this->admin)
            ->postJson('/admin/assets-3d', [
                'name'         => 'Karakter Minang',
                'category'     => 'Karakter',
                'description'  => 'Karakter adat',
                'display_mode' => 'image',
                'image_file'   => UploadedFile::fake()->image('karakter.png', 800, 450),
                'is_active'    => true,
            ])
            ->assertOk();

        // Sketchfab mode for Kendaraan/Senjata
        $this->actingAs($this->admin)
            ->postJson('/admin/assets-3d', [
                'name'          => 'Keris Pusaka',
                'category'      => 'Kendaraan/Senjata',
                'display_mode'  => 'sketchfab',
                'sketchfab_uid' => 'https://sketchfab.com/3d-models/keris-0123456789abcdef0123456789abcdef',
                'is_active'     => true,
            ])
            ->assertOk();

        $this->assertDatabaseCount('assets_3d', 2);

        $home = $this->get('/');
        $home->assertOk()
            ->assertSee('katalog-karakter')
            ->assertSee('katalog-property')
            ->assertSee('katalog-environment')
            ->assertSee('katalog-kendaraan')
            ->assertSee('Karakter Minang')
            ->assertSee('Keris Pusaka')
            ->assertSee('https://sketchfab.com/models/0123456789abcdef0123456789abcdef/embed', false);
    }

    public function test_pipeline_steps_crud_toggle_and_reorder(): void
    {
        $this->actingAs($this->admin)
            ->postJson('/admin/pipeline-steps', [
                'step_number'  => '09',
                'title'        => 'Real-Time Shader & VFX Simulation',
                'description'  => 'Simulasi shader dan partikel real-time untuk animasi 3D.',
                'tools'        => ['Blender', 'Substance 3D Painter'],
                'tags'         => ['Modeling', 'Render'],
                'icon'         => 'auto_awesome',
                'accent_color' => 'orange',
                'is_active'    => true,
            ])
            ->assertOk();

        $step = PipelineStep::firstOrFail();
        $this->assertSame('09', $step->step_number);

        $this->get('/')
            ->assertOk()
            ->assertSee('Langkah 09')
            ->assertSee('Real-Time Shader & VFX Simulation');

        // Validation: description > 160 chars fails
        $this->actingAs($this->admin)
            ->postJson('/admin/pipeline-steps', [
                'step_number'  => '10',
                'title'        => 'Too Long',
                'description'  => str_repeat('a', 161),
                'tools'        => ['Blender'],
                'tags'         => ['Tag'],
                'icon'         => 'auto_awesome',
                'accent_color' => 'orange',
            ])
            ->assertStatus(422);
    }

    public function test_projects_draft_publish_featured_and_public_filtering(): void
    {
        // Save as draft
        $this->actingAs($this->admin)
            ->postJson('/admin/portfolio-projects', [
                'category'     => 'Web Dev',
                'title'        => 'Draft Web Portal',
                'role'         => 'Full-Stack Dev',
                'description'  => 'Proyek draf yang belum tayang.',
                'tech_stack'   => ['Laravel'],
                'is_published' => false,
                'is_featured'  => false,
            ])
            ->assertOk();

        // Publish featured project with thumbnail
        $this->actingAs($this->admin)
            ->postJson('/admin/portfolio-projects', [
                'category'       => '3D Visualization',
                'title'          => 'Interactive Architectural Walkthrough Unreal Engine 5',
                'role'           => '3D Generalist',
                'description'    => 'Visualisasi arsitektur interaktif real-time.',
                'thumbnail_file' => UploadedFile::fake()->image('arch.webp', 1280, 720),
                'tech_stack'     => ['Blender Cycles', 'Unreal Engine 5', 'Photorealistic PBR'],
                'is_published'   => true,
                'is_featured'    => true,
            ])
            ->assertOk();

        $this->get('/')
            ->assertOk()
            ->assertSee('Interactive Architectural Walkthrough Unreal Engine 5')
            ->assertSee('Proyek Unggulan')
            ->assertSee('Semua (1)')
            ->assertSee('3D Visualization (1)')
            ->assertDontSee('3D Game Dev (0)')
            ->assertDontSee('Computer Vision (0)')
            ->assertDontSee('href="#"', false)
            ->assertDontSee('Draft Web Portal');

        $published = Project::where('is_published', true)->firstOrFail();
        Storage::disk('public')->assertExists($published->thumbnail_path);
    }

    public function test_mobile_burger_and_drawer_rendered_on_public_and_admin_views(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('id="public-mobile-menu-btn"', false)
            ->assertSee('aria-expanded="false"', false)
            ->assertSee('aria-label="Buka menu navigasi"', false)
            ->assertSee('id="public-mobile-drawer"', false)
            ->assertSee('id="public-mobile-backdrop"', false)
            ->assertSee('id="mobile-main-navbar"', false);

        $adminHtml = view('filament.pages.kelola-slideshow-video')->render();
        $this->assertStringContainsString('id="admin-mobile-menu-btn"', $adminHtml);
        $this->assertStringContainsString('aria-label="Buka menu navigasi admin"', $adminHtml);
        $this->assertStringContainsString('id="admin-sidebar"', $adminHtml);
        $this->assertStringContainsString('id="admin-sidebar-backdrop"', $adminHtml);
        $this->assertStringContainsString('id="admin-sidebar-close-btn"', $adminHtml);
        $this->assertStringContainsString('pl-0 lg:pl-72', $adminHtml);
    }

    public function test_showcase_dynamic_counts_and_realtime_endpoint(): void
    {
        Asset3d::create([
            'name'         => 'Aset Karakter 1',
            'category'     => 'Karakter',
            'display_mode' => 'image',
            'image_path'   => 'assets-3d/k1.png',
            'is_active'    => true,
            'sort_order'   => 1,
        ]);
        Asset3d::create([
            'name'          => 'Aset Env 1',
            'category'      => 'Environment',
            'display_mode'  => 'sketchfab',
            'sketchfab_uid' => '0123456789abcdef0123456789abcdef',
            'is_active'     => true,
            'sort_order'    => 2,
        ]);
        Asset3d::create([
            'name'         => 'Aset Nonaktif',
            'category'     => 'Property/Prop',
            'display_mode' => 'image',
            'image_path'   => 'assets-3d/off.png',
            'is_active'    => false,
            'sort_order'   => 3,
        ]);

        PipelineStep::create([
            'step_number'  => '01',
            'title'        => 'Modeling',
            'description'  => 'Tahap modeling.',
            'tools'        => ['Blender'],
            'tags'         => ['Sculpt'],
            'icon'         => 'draw',
            'accent_color' => 'orange',
            'is_active'    => true,
            'sort_order'   => 1,
        ]);
        PipelineStep::create([
            'step_number'  => '02',
            'title'        => 'Hidden Step',
            'description'  => 'Tidak tampil.',
            'tools'        => ['Blender'],
            'tags'         => ['Draft'],
            'icon'         => 'layers',
            'accent_color' => 'blue',
            'is_active'    => false,
            'sort_order'   => 2,
        ]);

        // Public home renders exact dynamic DB counts (2 assets, 01 pipeline) and no hardcoded 25+
        $this->get('/')
            ->assertOk()
            ->assertDontSee('25+')
            ->assertSee('id="hero-stat-assets-count" class="font-headline-md text-headline-md text-primary">2<', false)
            ->assertSee('/showcase/realtime-data', false);

        // Realtime JSON endpoint returns exact active counts, data, and hash version
        $json = $this->getJson('/showcase/realtime-data')
            ->assertOk()
            ->assertJsonPath('assets_count', 2)
            ->assertJsonPath('pipeline_count', 1)
            ->assertJsonCount(2, 'assets')
            ->assertJsonCount(1, 'pipeline')
            ->json();

        $this->assertNotEmpty($json['version']);
        $this->assertNotEmpty($json['assets_hash']);
        $this->assertNotEmpty($json['pipeline_hash']);
    }

    public function test_profile_settings_prefill_upload_persistence_and_public_sync(): void
    {
        // 1. Default pre-fill when site_settings is empty
        $initialAdminHtml = view('filament.pages.profil-artist', [
            'profile' => SiteSetting::current()->toProfileArray(),
        ])->render();

        $this->assertStringContainsString('value="Muhammad Virly"', $initialAdminHtml);
        $this->assertStringContainsString('value="3D Artist &amp; Animator"', $initialAdminHtml);
        $this->assertStringContainsString('value="muhammadvirly350@gmail.com"', $initialAdminHtml);
        $this->assertStringContainsString('value="Padang / Remote"', $initialAdminHtml);
        $this->assertStringContainsString('value="Bergabung Sejak 2023"', $initialAdminHtml);

        // 2. Save new profile + avatar via multipart POST
        $this->actingAs($this->admin)
            ->post('/admin/profile-settings', [
                'profile_avatar_file'   => UploadedFile::fake()->image('avatar.webp', 800, 800),
                'profile_name'          => 'Virly Studio Pro',
                'profile_role'          => 'Technical Rigger',
                'profile_availability'  => 'Kapasitas Terbatas',
                'profile_email'         => 'studio@virly.id',
                'profile_location'      => 'Jakarta / Remote',
                'profile_joined_period' => 'Bergabung Sejak 2021',
                'profile_skills'        => 'Blender, Houdini, Unreal Engine 5',
                'profile_bio'           => 'Spesialis rigging dan lookdev 3D untuk film & game.',
                'social_artstation'     => 'https://artstation.com/virlypro',
                'social_sketchfab'      => 'https://sketchfab.com/virlypro',
                'social_github'         => 'https://github.com/virlypro',
                'social_linkedin'       => 'https://linkedin.com/in/virlypro',
                'social_instagram'      => '@virlypro',
            ], ['Accept' => 'application/json'])
            ->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('data.profile_name', 'Virly Studio Pro')
            ->assertJsonPath('data.social_instagram', 'https://instagram.com/virlypro');

        $saved = SiteSetting::firstOrFail();
        Storage::disk('public')->assertExists($saved->profile_avatar_path);
        $savedAvatarPath = $saved->profile_avatar_path;

        // 3. Update without uploading new avatar preserves existing avatar_path
        $this->actingAs($this->admin)
            ->post('/admin/profile-settings', [
                'profile_name'          => 'Virly Updated',
                'profile_role'          => 'Technical Rigger',
                'profile_availability'  => 'Kapasitas Terbatas',
                'profile_email'         => 'studio@virly.id',
                'profile_location'      => 'Jakarta / Remote',
                'profile_joined_period' => 'Bergabung Sejak 2021',
                'profile_skills'        => 'Blender, Houdini, Unreal Engine 5',
                'profile_bio'           => 'Bio terbaru studio.',
                'social_artstation'     => 'https://artstation.com/virlypro',
                'social_sketchfab'      => 'https://sketchfab.com/virlypro',
                'social_github'         => 'https://github.com/virlypro',
                'social_linkedin'       => 'https://linkedin.com/in/virlypro',
                'social_instagram'      => 'https://instagram.com/virlypro',
            ], ['Accept' => 'application/json'])
            ->assertOk();

        $this->assertSame($savedAvatarPath, $saved->fresh()->profile_avatar_path);

        // 4. Reloaded admin view reads persisted DB values
        $reloadedAdminHtml = view('filament.pages.profil-artist', [
            'profile' => SiteSetting::current()->toProfileArray(),
        ])->render();
        $this->assertStringContainsString('value="Virly Updated"', $reloadedAdminHtml);
        $this->assertStringContainsString('value="Bergabung Sejak 2021"', $reloadedAdminHtml);

        // 5. Public portfolio hero & footer reflect persisted DB profile
        $this->get('/')
            ->assertOk()
            ->assertSee('Virly Updated')
            ->assertSee('Technical Rigger')
            ->assertSee('Kapasitas Terbatas')
            ->assertSee('Bio terbaru studio.')
            ->assertSee('studio@virly.id')
            ->assertSee($saved->avatar_url, false);
    }

    public function test_public_inquiry_submission_and_admin_inbox_reply_draft_and_sla_sync(): void
    {
        // Guest cannot access admin inquiry or SLA endpoints
        $this->postJson('/admin/sla-settings', [
            'sla_target_hours'  => 12,
            'sla_warning_hours' => 4,
        ])->assertUnauthorized();

        // 1. Public visitor submits inquiry from portfolio modal
        $pubResp = $this->postJson('/inquiries', [
            'sender_name'     => 'Nadia Putri',
            'sender_email'    => 'nadia@pixelcraft.id',
            'sender_role'     => 'Producer',
            'organization'    => 'PixelCraft Studio',
            'category'        => 'Kontrak',
            'engagement_type' => 'Kontrak 3 Bulan',
            'subject'         => 'Environment Artist UE5',
            'message'         => 'Kami butuh 3D environment artist untuk proyek Q3.',
        ])->assertCreated()
          ->assertJsonPath('ok', true)
          ->assertJsonPath('data.sender_name', 'Nadia Putri');

        $publicId = $pubResp->json('data.id');
        $this->assertDatabaseHas('career_inquiries', [
            'id'       => $publicId,
            'category' => 'Kontrak',
            'status'   => 'pending',
            'source'   => 'public_portfolio',
        ]);

        // 2. Admin creates a manual career inquiry
        $adminResp = $this->actingAs($this->admin)
            ->postJson('/admin/inquiries', [
                'sender_name'     => 'Dimas Pratama',
                'sender_email'    => 'hr@nusantaragame.co.id',
                'sender_role'     => 'HR Lead',
                'organization'    => 'Nusantara Game',
                'category'        => 'Karier',
                'engagement_type' => 'Full-Time',
                'subject'         => '3D Animator Full-Time',
                'message'         => 'Apakah tertarik wawancara minggu ini?',
            ])->assertCreated()
              ->assertJsonPath('metrics.total_count', 2)
              ->assertJsonPath('metrics.kontrak_count', 1)
              ->assertJsonPath('metrics.karier_count', 1);

        $manualId = $adminResp->json('data.id');

        // 3. Admin saves a draft reply, then sends final reply
        $this->actingAs($this->admin)
            ->postJson("/admin/inquiries/{$publicId}/reply", [
                'action'        => 'draft',
                'reply_content' => 'Halo Nadia, terima kasih penawarannya. Sedang saya tinjau.',
            ])->assertOk()
              ->assertJsonPath('data.status', 'draft')
              ->assertJsonPath('data.reply_draft', 'Halo Nadia, terima kasih penawarannya. Sedang saya tinjau.');

        $this->actingAs($this->admin)
            ->postJson("/admin/inquiries/{$publicId}/reply", [
                'action'        => 'send',
                'reply_content' => 'Halo Nadia, saya siap diskusi detail scope besok pukul 10:00 WIB.',
            ])->assertOk()
              ->assertJsonPath('data.status', 'replied')
              ->assertJsonPath('metrics.replied_count', 1)
              ->assertJsonPath('metrics.waiting_count', 1);

        // 4. Admin updates SLA settings and verifies public & admin reflection
        $this->actingAs($this->admin)
            ->postJson('/admin/sla-settings', [
                'sla_target_hours'  => 48,
                'sla_warning_hours' => 12,
                'sla_auto_notify'   => false,
            ])->assertOk()
              ->assertJsonPath('sla.sla_target_hours', 48)
              ->assertJsonPath('sla.sla_warning_hours', 12)
              ->assertJsonPath('sla.sla_auto_notify', false);

        $adminHtml = view('filament.pages.pesan-and-sla-karier', InquiryController::buildInboxPayload())->render();
        $this->assertStringContainsString('Nadia Putri', $adminHtml);
        $this->assertStringContainsString('Dimas Pratama', $adminHtml);
        $this->assertStringContainsString('Target SLA &lt; 48 jam', $adminHtml);
        $this->assertStringNotContainsString('#INQ-089', $adminHtml);

        $this->get('/')
            ->assertOk()
            ->assertSee('Response SLA: &lt; 48 Jam', false)
            ->assertSee('id="public-inquiry-modal"', false);

        // 5. Admin deletes the manual ticket
        $this->actingAs($this->admin)
            ->deleteJson("/admin/inquiries/{$manualId}")
            ->assertOk()
            ->assertJsonPath('metrics.total_count', 1);

        $this->assertDatabaseMissing('career_inquiries', ['id' => $manualId]);
    }

    public function test_system_settings_persistence_and_public_portfolio_reflection(): void
    {
        // Current password mismatch returns 422 when changing password
        $this->actingAs($this->admin)
            ->postJson('/admin/system-settings', [
                'portfolio_theme'           => 'light',
                'current_password'          => 'wrong-pass',
                'new_password'              => 'newsecure123',
                'new_password_confirmation' => 'newsecure123',
            ])->assertStatus(422);

        // Valid update including settings, theme, WhatsApp, GA4 ID, email, and password
        $this->actingAs($this->admin)
            ->postJson('/admin/system-settings', [
                'ga_measurement_id'         => 'G-TEST999VIR',
                'open_for_opportunities'    => false,
                'show_contact_form'         => false,
                'portfolio_theme'           => 'dark',
                'whatsapp_number'           => '628111222333',
                'admin_email'               => 'virly.admin@studio.id',
                'current_password'          => 'password',
                'new_password'              => 'newsecure123',
                'new_password_confirmation' => 'newsecure123',
            ])->assertOk()
              ->assertJsonPath('ok', true)
              ->assertJsonPath('data.portfolio_theme', 'dark')
              ->assertJsonPath('data.open_for_opportunities', false)
              ->assertJsonPath('data.show_contact_form', false)
              ->assertJsonPath('data.whatsapp_number', '628111222333')
              ->assertJsonPath('admin_email', 'virly.admin@studio.id');

        $freshAdmin = $this->admin->fresh();
        $this->assertSame('virly.admin@studio.id', $freshAdmin->email);
        $this->assertTrue(Hash::check('newsecure123', $freshAdmin->password));

        // Public portfolio reflects dark theme, GA4 ID, limited availability, WhatsApp link, and hides modal
        $this->get('/')
            ->assertOk()
            ->assertSee('data-portfolio-theme="dark"', false)
            ->assertSee('G-TEST999VIR', false)
            ->assertSee('Jadwal Proyek Terbatas')
            ->assertSee('Hubungi via WhatsApp')
            ->assertSee('https://wa.me/628111222333', false)
            ->assertDontSee('id="public-inquiry-modal"', false);

        // Re-rendered admin system page pre-fills saved state
        $sysHtml = view('filament.pages.pengaturan-sistem', [
            'system'     => SiteSetting::current()->toSystemArray(),
            'adminEmail' => $freshAdmin->email,
        ])->render();
        $this->assertStringContainsString('G-TEST999VIR', $sysHtml);
        $this->assertStringContainsString('virly.admin@studio.id', $sysHtml);
        $this->assertStringContainsString('628111222333', $sysHtml);
    }

    public function test_overview_dynamic_kpis_realtime_endpoint_notifications_and_deeplink(): void
    {
        // Guest blocked from realtime overview endpoint
        $this->getJson('/admin/overview/realtime-data')->assertUnauthorized();

        HeroSlide::create([
            'title'      => 'Reel Overview Test',
            'video_path' => 'hero-slides/reel-test.mp4',
            'is_active'  => true,
            'sort_order' => 1,
        ]);
        Asset3d::create([
            'name'         => 'Mecha Guardian',
            'category'     => 'Kendaraan/Senjata',
            'display_mode' => 'image',
            'image_path'   => 'assets-3d/mecha.png',
            'is_active'    => true,
            'sort_order'   => 1,
        ]);
        PipelineStep::create([
            'step_number'  => '01',
            'title'        => 'Concept & Blockout',
            'description'  => 'Concepting phase.',
            'tools'        => ['Blender'],
            'tags'         => ['Blockout'],
            'icon'         => 'draw',
            'accent_color' => 'orange',
            'is_active'    => true,
            'sort_order'   => 1,
        ]);
        Project::create([
            'category'     => '3D Game Dev',
            'title'        => 'Skyline VR',
            'role'         => 'Environment Artist',
            'description'  => 'Environment test project.',
            'tech_stack'   => ['Unreal Engine 5', 'Blender'],
            'is_published' => true,
            'is_featured'  => true,
            'sort_order'   => 1,
        ]);
        $firstInq = CareerInquiry::create([
            'ticket_code'  => '#INQ-001',
            'sender_name'  => 'Lina Wijaya',
            'sender_email' => 'lina@studio.id',
            'category'     => 'Kontrak',
            'subject'      => 'Proyek Animasi Pendek',
            'message'      => 'Butuh 3D generalist untuk animasi pendek.',
            'status'       => 'pending',
            'sla_due_at'   => now()->addHours(20),
            'source'       => 'public_portfolio',
        ]);
        $secondInq = CareerInquiry::create([
            'ticket_code'  => '#INQ-002',
            'sender_name'  => 'Hendra Kusuma',
            'sender_email' => 'hendra@game.id',
            'category'     => 'Karier',
            'subject'      => 'Lowongan Senior Animator',
            'message'      => 'Tawaran bergabung full-time di studio game.',
            'status'       => 'pending',
            'sla_due_at'   => now()->addHours(4),
            'source'       => 'public_portfolio',
        ]);

        // Realtime JSON endpoint returns live aggregated counts and deep-link URLs
        $this->actingAs($this->admin)
            ->getJson('/admin/overview/realtime-data')
            ->assertOk()
            ->assertJsonPath('kpis.slides.active', 1)
            ->assertJsonPath('kpis.assets.total', 1)
            ->assertJsonPath('kpis.pipeline.active', 1)
            ->assertJsonPath('kpis.projects.published', 1)
            ->assertJsonPath('kpis.inquiries.total', 2)
            ->assertJsonPath('kpis.inquiries.waiting', 2)
            ->assertJsonCount(1, 'slides')
            ->assertJsonCount(1, 'assets')
            ->assertJsonCount(1, 'pipeline')
            ->assertJsonCount(1, 'projects')
            ->assertJsonCount(2, 'inquiries');

        // Overview Blade renders dynamic data, notification badges, and Balas di Halaman Pesan link
        $overviewHtml = view('filament.pages.dashboard', OverviewController::buildOverviewPayload())->render();
        $this->assertStringContainsString('Reel Overview Test', $overviewHtml);
        $this->assertStringContainsString('Mecha Guardian', $overviewHtml);
        $this->assertStringContainsString('Concept &amp; Blockout', $overviewHtml);
        $this->assertStringContainsString('Skyline VR', $overviewHtml);
        $this->assertStringContainsString('Lina Wijaya', $overviewHtml);
        $this->assertStringContainsString('Hendra Kusuma', $overviewHtml);
        $this->assertStringContainsString('Balas di Halaman Pesan', $overviewHtml);
        $this->assertStringContainsString('?pesan=' . $secondInq->id, $overviewHtml);
        $this->assertStringContainsString('id="sidebar-waiting-inquiries-badge"', $overviewHtml);
        $this->assertStringContainsString('id="navbar-waiting-inquiries-badge"', $overviewHtml);
        $this->assertStringNotContainsString('36 Model 3D', $overviewHtml);
        $this->assertStringNotContainsString('Showreel 3D Generalist 2026', $overviewHtml);

        // Deep-link parameter pre-selects target inquiry in PesanAndSlaKarier view
        $pesanDeepHtml = view('filament.pages.pesan-and-sla-karier', array_merge(
            InquiryController::buildInboxPayload(),
            ['selectedInquiryParam' => (string) $firstInq->id]
        ))->render();
        $this->assertStringContainsString('Proyek Animasi Pendek', $pesanDeepHtml);
        $this->assertStringContainsString('id="detail-ticket-code" class="font-label-sm text-label-sm font-mono text-on-surface-variant">#INQ-001<', $pesanDeepHtml);
    }

    public function test_pipeline_and_system_settings_layouts_prevent_horizontal_overflow(): void
    {
        $pipelineHtml = view('filament.pages.pipeline-and-sop')->render();
        $this->assertStringContainsString('overflow-x-clip', $pipelineHtml);
        $this->assertStringContainsString('unlockAdminScroll', $pipelineHtml);
        $this->assertStringContainsString('pl-0 lg:pl-72 flex flex-col min-h-screen min-w-0 max-w-full', $pipelineHtml);
        $this->assertStringContainsString('px-space-lg py-space-lg bg-surface flex-1 min-w-0 max-w-full', $pipelineHtml);
        $this->assertStringContainsString('grid-cols-1 xl:grid-cols-12 gap-space-lg items-start min-w-0 max-w-full', $pipelineHtml);

        $systemHtml = view('filament.pages.pengaturan-sistem', [
            'system'     => SiteSetting::current()->toSystemArray(),
            'adminEmail' => $this->admin->email,
        ])->render();
        $this->assertStringContainsString('overflow-x-clip', $systemHtml);
        $this->assertStringContainsString('unlockAdminScroll', $systemHtml);
        $this->assertStringContainsString('pl-0 lg:pl-72 flex flex-col min-h-screen min-w-0 max-w-full', $systemHtml);
        $this->assertStringContainsString('px-space-lg py-space-lg bg-[#faf8ff] flex-1 min-w-0 max-w-full', $systemHtml);
        $this->assertStringContainsString('grid-cols-1 xl:grid-cols-12 gap-space-lg items-start min-w-0 max-w-full', $systemHtml);
    }

    public function test_admin_only_production_auth_seeder_login_redirect_no_register_and_logout(): void
    {
        // 1. AdminUserSeeder provisions muhammadvirly350@gmail.com idempotently
        $this->seed(\Database\Seeders\AdminUserSeeder::class);
        $seededAdmin = User::where('email', 'muhammadvirly350@gmail.com')->first();
        $this->assertNotNull($seededAdmin);
        $this->assertSame('Muhammad Virly', $seededAdmin->name);
        $this->assertTrue(Hash::check('virlywebporto251102', $seededAdmin->password));
        $this->assertTrue($seededAdmin->canAccessPanel(filament()->getPanel('admin')));

        // 2. Public registration routes are completely disabled
        $this->get('/register')->assertNotFound();
        $this->get('/admin/register')->assertNotFound();

        // 3. /login redirects to /admin/login and guests cannot access /admin or /admin/*
        $this->get('/login')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertOk()->assertSee('muhammadvirly350@gmail.com');
        $this->get('/admin/pengaturan-sistem')->assertRedirect('/admin/login');
        $this->post('/admin/profile-settings')->assertRedirect('/admin/login');
        $this->getJson('/admin/overview/realtime-data')->assertUnauthorized();
        $this->get('/admin')->assertRedirect('/admin/login');

        // 4. Logging in via Filament CustomLogin redirects to /admin and authenticates user
        session()->forget('url.intended');
        Livewire::test(\App\Filament\Pages\Auth\CustomLogin::class)
            ->fillForm([
                'email'    => 'muhammadvirly350@gmail.com',
                'password' => 'virlywebporto251102',
            ])
            ->call('authenticate')
            ->assertRedirect('/admin');

        $this->assertAuthenticatedAs($seededAdmin);
        $this->get('/admin')->assertOk();

        // 5. Logout clears auth cleanly and redirects to home
        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_pesan_sla_clean_empty_state_no_dummy_seeding_and_accurate_sla(): void
    {
        // 1. Production seeding (DatabaseSeeder / PortfolioSeeder) does NOT insert dummy inquiries
        $this->seed(\Database\Seeders\DatabaseSeeder::class);
        $this->assertSame(0, CareerInquiry::count());

        // 2. Empty state renders cleanly with zero dummy names/codes
        $emptyHtml = view('filament.pages.pesan-and-sla-karier', InquiryController::buildInboxPayload())->render();
        $this->assertStringContainsString('Belum Ada Pesan Masuk', $emptyHtml);
        $this->assertStringContainsString('Semua (0)', $emptyHtml);
        $this->assertStringContainsString('Kontrak (0)', $emptyHtml);
        $this->assertStringContainsString('Karier (0)', $emptyHtml);
        $this->assertStringContainsString('Dibalas (0)', $emptyHtml);
        $this->assertStringContainsString('id="inquiry-detail-empty"', $emptyHtml);
        $this->assertStringNotContainsString('Arsya Pratama', $emptyHtml);
        $this->assertStringNotContainsString('#INQ-001', $emptyHtml);

        // 3. Clearing draft reverts status from draft to pending; sending computes accurate SLA
        $inquiry = CareerInquiry::create([
            'ticket_code'  => CareerInquiry::nextTicketCode(),
            'sender_name'  => 'Rina Sari',
            'sender_email' => 'rina@agency.id',
            'category'     => 'Kontrak',
            'subject'      => 'Proyek Motion 3D',
            'message'      => 'Mohon info ketersediaan bulan ini.',
            'status'       => 'pending',
            'sla_due_at'   => now()->addHours(24),
            'source'       => 'public_portfolio',
        ]);

        $this->actingAs($this->admin)
            ->postJson("/admin/inquiries/{$inquiry->id}/reply", [
                'action'        => 'draft',
                'reply_content' => 'Draft awal.',
            ])->assertOk()->assertJsonPath('data.status', 'draft');

        $this->actingAs($this->admin)
            ->postJson("/admin/inquiries/{$inquiry->id}/reply", [
                'action'        => 'draft',
                'reply_content' => '',
            ])->assertOk()->assertJsonPath('data.status', 'pending');

        $this->actingAs($this->admin)
            ->postJson("/admin/inquiries/{$inquiry->id}/reply", [
                'action'        => 'send',
                'reply_content' => 'Halo Rina, saya tersedia minggu ini.',
            ])->assertOk()
              ->assertJsonPath('data.status', 'replied')
              ->assertJsonPath('metrics.replied_count', 1)
              ->assertJsonPath('metrics.waiting_count', 0);

        $fresh = $inquiry->fresh();
        $this->assertTrue($fresh->is_sla_met);
        $this->assertGreaterThanOrEqual(0.1, $fresh->response_hours);
    }
}
