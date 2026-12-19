# Portofolio Muhammad Virly — 3D Generalist & Animator

Aplikasi web portofolio 3D dan sistem manajemen konten (CMS) fullstack berbasis **Laravel 13**, **Filament 5**, **Tailwind CSS**, dan **MySQL**.

- **Repositori GitHub:** https://github.com/muhammadvirly/webporto-muhammadvirly
- **Preview Frontend Statis (Netlify):** https://muhammad-virly-portfolio.netlify.app

---

## Struktur Direktori Utama

```text
Portofolio-MuhammadVirly/
├── .gitignore
└── virly-api/                  # Aplikasi utama Laravel + Filament
    ├── app/
    │   ├── Filament/Pages/     # Halaman panel admin (/admin/*)
    │   ├── Http/Controllers/   # Controller publik, admin CRUD, & SLA/Inquiries
    │   └── Models/             # HeroSlide, Asset3d, PipelineStep, Project, CareerInquiry, SiteSetting, User
    ├── database/
    │   ├── migrations/         # Skema tabel portofolio, SLA pesan, & pengaturan sistem
    │   └── seeders/            # AdminUserSeeder, PortfolioSeeder, DemoInquirySeeder (lokal/testing)
    ├── docker/                 # Konfigurasi Apache/PHP & entrypoint startup container
    ├── public/                 # Entrypoint publik, aset CSS modular, & symlink storage
    ├── resources/views/        # View Blade portofolio publik & halaman admin Filament
    ├── routes/web.php          # Rute publik, auth admin, & endpoint CRUD/realtime
    ├── tests/Feature/          # Pengujian otomatis PHPUnit
    ├── Dockerfile              # Image PHP 8.3 + Apache + Node 20 untuk hosting container
    └── Procfile                # Konfigurasi start command PaaS
```

---

## Fitur Utama

### Portofolio Publik (`/`)
- **Hero & Showreel Video:** Slideshow video otomatis (`autoplay`, `muted`, `playsinline`) yang lanjut otomatis antar-slide serta modal layar penuh custom.
- **Katalog Aset 3D:** Pengelompokan per kategori (`Karakter`, `Property/Prop`, `Environment`, `Kendaraan/Senjata`) dengan dukungan gambar maupun embed interaktif **Sketchfab** (`display_mode`).
- **Project Experience & Portofolio Teknis:** Kartu proyek multidisiplin dengan filter kategori dinamis, badge proyek unggulan, modal detail, serta tautan Demo/Repo bila tersedia.
- **Sinkronisasi Realtime:** Endpoint `GET /showcase/realtime-data` memperbarui katalog aset dan tahapan pipeline di halaman publik secara berkala.
- **Formulir Kerja Sama:** Pengunjung dapat mengirim pesan langsung ke antrean SLA admin (`POST /inquiries`) atau melalui tautan WhatsApp Direct.
- **Responsif Mobile:** Navbar dengan drawer navigasi mobile yang menjaga posisi scroll tetap rapi.

### Panel Admin Studio (`/admin`)
- **Overview (`/admin`):** Ringkasan statistik seluruh modul dari database, log aktivitas studio, pembaruan realtime (`GET /admin/overview/realtime-data`), serta notifikasi kontak masuk dengan deep-link ke halaman Pesan (`?pesan={id}`).
- **Kelola Slideshow/Video:** Unggah, edit, hapus, aktif/nonaktif, dan urutkan slide video hero.
- **Katalog Aset 3D:** Kelola model 3D dengan mode gambar atau Sketchfab UID/URL.
- **Pipeline & SOP:** Atur tahapan produksi, tools, tag teknis, ikon, dan warna aksen.
- **Pengalaman Proyek:** Kelola proyek publik, draf, proyek unggulan, dan tech stack.
- **Pesan & SLA Karier:** Pantau kepatuhan SLA respons, filter kategori/status, simpan draf balasan, kirim balasan, dan atur target SLA.
- **Profil Studio & Pengaturan Sistem:** Kelola profil artist, foto avatar, Google Analytics ID, tema portofolio (`light`/`dark`), ekspor backup JSON, serta ubah email/kata sandi admin.

---

## Instalasi & Menjalankan Secara Lokal

### Prasyarat
- PHP `>= 8.3`
- Composer `>= 2`
- Node.js `>= 20` & NPM
- MySQL / MariaDB

### Langkah Setup
1. Masuk ke direktori aplikasi Laravel:
   ```bash
   cd virly-api
   ```
2. Pasang dependensi PHP dan frontend, lalu build asset:
   ```bash
   composer install
   npm install
   npm run build
   ```
3. Salin file environment dan generate application key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Sesuaikan konfigurasi database (`DB_*`) dan kredensial admin (`ADMIN_EMAIL`, `ADMIN_PASSWORD`) di file `.env`.
5. Jalankan migrasi, seeder awal, symlink storage, dan publikasi asset Filament:
   ```bash
   php artisan migrate
   php artisan db:seed
   php artisan storage:link
   php artisan filament:assets
   ```
6. Jalankan server pengembangan lokal:
   ```bash
   php artisan serve
   ```
   - Halaman Publik: `http://127.0.0.1:8000`
   - Login Admin: `http://127.0.0.1:8000/admin/login`

---

## Pengujian

Jalankan seluruh suite pengujian dari dalam folder `virly-api/`:

```bash
php artisan test
```

---

## Deployment

### Fullstack (Laravel + Filament `/admin` + MySQL)
Gunakan platform hosting yang mendukung **PHP 8.3 / Docker + MySQL** (seperti Railway, Render, Fly.io, atau VPS):
- Atur **Root Directory** ke `virly-api`.
- Container akan dibangun menggunakan `virly-api/Dockerfile` dan menjalankan `virly-api/docker/start.sh` (`storage:link`, `filament:assets`, `migrate --force`, `AdminUserSeeder`, `optimize`).
- Pastikan seluruh variabel environment produksi (`APP_ENV=production`, `APP_KEY`, `APP_URL`, `DB_*`, `ADMIN_EMAIL`, `ADMIN_PASSWORD`) sudah terisi di dashboard hosting.

### Frontend Statis (Netlify)
Netlify hanya melayani konten statis dan tidak mendukung runtime PHP atau MySQL. Untuk pembaruan tampilan publik statis di Netlify, gunakan ekspor statis dan deploy ke site `muhammad-virly-portfolio`.
