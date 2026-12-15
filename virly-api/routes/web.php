<?php

use App\Http\Controllers\Admin\OverviewController;
use App\Http\Controllers\Admin\PortfolioController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\ProjectController;
use App\Models\PipelineStep;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Halaman Utama (Beranda / Overview Showcase)
Route::get('/', [ProjectController::class, 'showcase'])->name('home');

// Endpoint JSON Realtime untuk Katalog Aset 3D & Pipeline di Halaman Publik
Route::get('/showcase/realtime-data', [ProjectController::class, 'realtimeData'])->name('showcase.realtime');

// Pengiriman Pesan Kerja Sama dari Halaman Portofolio Publik
Route::post('/inquiries', [InquiryController::class, 'storePublic'])->name('inquiries.store');

// Halaman Pipeline / Alur Kerja
Route::get('/pipeline', function () {
    return view('page', [
        'title'         => 'Pipeline 3D',
        'section'       => 'sections.pipeline',
        'pipelineSteps' => PipelineStep::active()->get(),
    ]);
})->name('pipeline');

// Halaman Tentang Saya (About)
Route::get('/about', function () {
    return view('page', [
        'title'   => 'Tentang',
        'section' => 'sections.about',
    ]);
})->name('about');

// Alias Login Laravel -> Filament Admin Login (tanpa registrasi publik)
Route::redirect('/login', '/admin/login')->name('login');

// Route Logout -> Kembali ke Halaman Home (Overview)
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('home');
})->name('logout');

// Endpoint CRUD Admin (terproteksi auth session Filament)
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    // 0. Overview Realtime Data Endpoint
    Route::get('/overview/realtime-data', [OverviewController::class, 'realtimeData'])->name('overview.realtime');

    // 1. Kelola Slideshow Video (hero_slides)
    Route::post('/hero-slides', [PortfolioController::class, 'storeSlide'])->name('slides.store');
    Route::match(['put', 'patch'], '/hero-slides/{slide}', [PortfolioController::class, 'updateSlide'])->name('slides.update');
    Route::delete('/hero-slides/{slide}', [PortfolioController::class, 'destroySlide'])->name('slides.destroy');
    Route::patch('/hero-slides/{slide}/toggle', [PortfolioController::class, 'toggleSlide'])->name('slides.toggle');
    Route::post('/hero-slides/reorder', [PortfolioController::class, 'reorderSlides'])->name('slides.reorder');

    // 2. Katalog Aset 3D (assets_3d)
    Route::post('/assets-3d', [PortfolioController::class, 'storeAsset'])->name('assets.store');
    Route::match(['put', 'patch'], '/assets-3d/{asset}', [PortfolioController::class, 'updateAsset'])->name('assets.update');
    Route::delete('/assets-3d/{asset}', [PortfolioController::class, 'destroyAsset'])->name('assets.destroy');
    Route::patch('/assets-3d/{asset}/toggle', [PortfolioController::class, 'toggleAsset'])->name('assets.toggle');

    // 3. Pipeline & SOP (pipeline_steps)
    Route::post('/pipeline-steps', [PortfolioController::class, 'storeStep'])->name('steps.store');
    Route::match(['put', 'patch'], '/pipeline-steps/{step}', [PortfolioController::class, 'updateStep'])->name('steps.update');
    Route::delete('/pipeline-steps/{step}', [PortfolioController::class, 'destroyStep'])->name('steps.destroy');
    Route::patch('/pipeline-steps/{step}/toggle', [PortfolioController::class, 'toggleStep'])->name('steps.toggle');
    Route::post('/pipeline-steps/reorder', [PortfolioController::class, 'reorderSteps'])->name('steps.reorder');

    // 4. Kelola Proyek Portofolio (projects)
    Route::post('/portfolio-projects', [PortfolioController::class, 'storeProject'])->name('projects.store');
    Route::match(['put', 'patch'], '/portfolio-projects/{project}', [PortfolioController::class, 'updateProject'])->name('projects.update');
    Route::delete('/portfolio-projects/{project}', [PortfolioController::class, 'destroyProject'])->name('projects.destroy');
    Route::patch('/portfolio-projects/{project}/toggle', [PortfolioController::class, 'toggleProject'])->name('projects.toggle');
    Route::post('/portfolio-projects/reorder', [PortfolioController::class, 'reorderProjects'])->name('projects.reorder');

    // 5. Profil Studio & Identitas (site_settings)
    Route::match(['post', 'put', 'patch'], '/profile-settings', [PortfolioController::class, 'updateProfile'])->name('profile.update');

    // 6. Pesan Masuk & SLA Karier (career_inquiries & SLA)
    Route::post('/inquiries', [InquiryController::class, 'storeAdmin'])->name('inquiries.store');
    Route::post('/inquiries/{inquiry}/reply', [InquiryController::class, 'reply'])->name('inquiries.reply');
    Route::delete('/inquiries/{inquiry}', [InquiryController::class, 'destroy'])->name('inquiries.destroy');
    Route::match(['post', 'put', 'patch'], '/sla-settings', [InquiryController::class, 'updateSla'])->name('sla.update');

    // 7. Pengaturan Sistem & Konfigurasi Portofolio (site_settings & admin account)
    Route::match(['post', 'put', 'patch'], '/system-settings', [InquiryController::class, 'updateSystem'])->name('system.update');
    Route::get('/system-settings/export-json', [InquiryController::class, 'exportSystemJson'])->name('system.export-json');
    Route::post('/system-settings/logout-other-sessions', [InquiryController::class, 'logoutOtherSessions'])->name('system.logout-others');
});
