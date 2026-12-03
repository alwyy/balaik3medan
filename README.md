# Website Resmi Balai Keselamatan dan Kesehatan Kerja (K3) Medan

**Unit Pelaksana Teknis (UPT) Pusat — Direktorat Jenderal Pembinaan Pengawasan Ketenagakerjaan dan K3, Kementerian Ketenagakerjaan Republik Indonesia.**

---

## 1. Arsitektur & Struktur Proyek (Laravel 12)

Aplikasi web dibangun menggunakan **PHP 8.2+ / Laravel 12** dengan penyimpanan data JSON CMS-ready pada `data/` serta seluruh aset statis publik terpusat dalam **satu direktori** (`public/assets/`).

```text
balaik3medan/
├── app/
│   ├── Http/
│   │   ├── Controllers/             # Controller halaman publik (Home, Galeri, CapaianKinerja, Jenis, Layanan, dll.)
│   │   └── Middleware/
│   │       └── SecurityHeaders.php  # HTTP security headers (X-Frame-Options, CSP, nosniff, Referrer-Policy)
│   └── Models/
│       ├── CapaianKinerjaModel.php  # Pengelolaan laporan kinerja bulanan/tahunan & resolusi logo mitra
│       ├── InstagramModel.php       # Integrasi Instagram Graph API, cache lokal & fallback JSON
│       └── JenisLayananModel.php    # Katalog dinamis jenis layanan, kategori & pencarian
├── bootstrap/app.php                # Konfigurasi aplikasi, routing, dan middleware global
├── config/
│   └── instagram.php                # Konfigurasi Instagram Graph API (env-backed)
├── data/
│   ├── activities.json              # Data lokal 12 dokumentasi kegiatan Instagram
│   ├── capaian_kinerja.json         # Data KPI, sasaran strategis, webinar & mitra perusahaan
│   └── jenis_layanan.json           # Data kategori dan daftar jenis layanan K3
├── database/
│   └── schema_activities.sql        # Skema SQL opsional jika migrasi ke MySQL
├── public/
│   ├── .htaccess                    # Front controller & proteksi dotfile Apache
│   ├── assets/                      # SATU-SATUNYA folder aset gambar (logo, galeri, activities/)
│   ├── index.php                    # Entry point Laravel (dengan normalisasi subfolder XAMPP)
│   ├── script.js                    # Interaksi frontend (Lenis, GSAP, Motion, Leaflet, Carousel)
│   └── style.css                    # Stylesheet utama
├── resources/views/
│   ├── errors/404.blade.php
│   ├── layouts/app.blade.php        # Layout global, navbar, dan footer
│   └── public/                      # Template Blade seluruh halaman publik
├── routes/web.php                   # Rute publik & allowlist redirect legacy *.php
├── scripts/
│   ├── refresh_instagram.php        # CLI synchronizer Instagram (bootstrap Laravel)
│   └── update_activities.py         # Helper sinkronisasi aset activities ke public/assets/activities/
└── tests/
    └── Feature/WebsiteSecurityAndRoutesTest.php
```

---

## 2. Rute Halaman Publik

| Rute | Controller | Keterangan |
| :--- | :--- | :--- |
| `/` | `HomeController@index` | Beranda, hero slider, aktivitas Instagram, profil, visi-misi, peta wilayah kerja 9 provinsi |
| `/tugas-fungsi` | `TugasFungsiController@index` | Tugas pokok & fungsi operasional (Permenaker No. 1/2022) |
| `/struktur` | `StrukturController@index` | Bagan struktur organisasi & rekapitulasi pegawai |
| `/maklumat` | `MaklumatController@index` | Maklumat pelayanan & verifikasi TTE |
| `/standar` | `StandarController@index` | Ringkasan pasal Permenaker No. 1 Tahun 2022 |
| `/jadwal` | `JadwalController@index` | Jam & jadwal pelayanan publik |
| `/jenis` & `/layanan` | `JenisController@index` / `LayananController@index` | Katalog layanan dinamis, filter kategori, pencarian, & template permohonan WhatsApp |
| `/galeri` | `GaleriController@index` | Galeri kegiatan terintegrasi Instagram `@balaik3medan` |
| `/capaian-kinerja` & `/capaian` | `CapaianKinerjaController@index` | Dashboard KPI, target vs realisasi, grafik Chart.js & daftar mitra |

Rute legacy `/{page}.php` dilayani melalui **allowlist eksplisit** di `routes/web.php` (`/index.php` dan `/home.php` menuju `/`, serta rute valid lainnya; rute `.php` tak dikenal mengembalikan `404`).

---

## 3. Modul Data CMS (`data/*.json`)

1. **Capaian Kinerja (`data/capaian_kinerja.json` & `CapaianKinerjaModel`)**
   - Mendukung laporan bulanan (`laporan_bulanan`) dan tahunan (`laporan_tahunan`).
   - Resolusi logo mitra (`CapaianKinerjaModel::resolveLogoUrl`) memvalidasi URL kustom (`http://`, `https://`, atau path relatif `assets/...`) serta memvalidasi format domain sebelum memakai fallback eksternal.
2. **Jenis Layanan (`data/jenis_layanan.json` & `JenisLayananModel`)**
   - Mendukung penambahan kategori dan layanan melalui `pushService()` dan `deleteService()`.
3. **Galeri & Aktivitas Instagram (`data/activities.json` & `InstagramModel`)**
   - Menggunakan cache lokal (`cache_ttl = 3600` detik) dan fallback otomatis ke `data/activities.json` apabila API nonaktif atau terjadi rate-limit (`HTTP 429`).
   - Seluruh URL dan path gambar disanitasi via `InstagramModel::sanitizeUrl()` dan `InstagramModel::sanitizeImage()`.

---

## 4. Ringkasan Audit & Pengamanan Keamanan

Audit keamanan dilakukan mengacu pada metodologi **Cloudflare Security Audit Skill** (`https://github.com/cloudflare/security-audit-skill`) dan seluruh temuan telah diperbaiki:

- **Pencegahan Reflected XSS (`/jenis`, `/layanan`)**: Parameter query `kategori` divalidasi terhadap allowlist kategori di `JenisController` dan `LayananController`, dan diserialisasi dengan `@json($activeCategory)` di `resources/views/public/jenis.blade.php`.
- **Pencegahan DOM XSS (`/capaian-kinerja`)**: Penambahan helper `escapeHtml()`, `safeLogoUrl()`, `safeCssColor()`, serta penggunaan `@json(...)` dan `textContent` pada `resources/views/public/capaian-kinerja.blade.php`.
- **Pengamanan Token & Transport API (`InstagramModel` & `config/instagram.php`)**: Access token dikirim melalui header `Authorization: Bearer` (bukan query string URL), dilengkapi verifikasi TLS (`CURLOPT_SSL_VERIFYPEER`, `CURLOPT_SSL_VERIFYHOST => 2`, `CURLOPT_PROTOCOLS => CURLPROTO_HTTPS`), serta pembacaan env melalui helper `env()`.
- **Allowlist Redirect Legacy `.php` (`routes/web.php`)**: Membatasi redirect `/{page}.php` hanya ke halaman publik yang terdaftar.
- **HTTP Security Headers (`app/Http/Middleware/SecurityHeaders.php`)**: Menetapkan `X-Frame-Options: SAMEORIGIN`, `X-Content-Type-Options: nosniff`, `Referrer-Policy: strict-origin-when-cross-origin`, `Permissions-Policy`, dan `Content-Security-Policy` (`frame-ancestors 'self'; base-uri 'self'; object-src 'none'`).
- **Hardening Apache & Konfigurasi**: `.htaccess` root dan `public/.htaccess` memblokir akses langsung ke dotfiles (`.env`, `.git`) serta direktori internal (`app/`, `config/`, `data/`, `database/`, `storage/`, `vendor/`, dll.). `APP_DEBUG` disetel ke `false` pada `.env` dan `.env.example`.

---

## 5. Pengujian & Skrip CLI

### Menjalankan Test Suite Laravel
```bash
php artisan test
```
Test suite mencakup `tests/Feature/WebsiteSecurityAndRoutesTest.php` untuk memverifikasi status HTTP 200 seluruh rute publik, header keamanan, proteksi XSS, allowlist redirect `.php`, sanitasi URL/domain, dan kelengkapan seluruh aset di `public/assets/`.

### Menjalankan Skrip CLI
```bash
php scripts/refresh_instagram.php
python scripts/update_activities.py
```

---

## 6. Checklist Pra-Deploy

1. Pastikan `APP_ENV=production` dan `APP_DEBUG=false` di server produksi (`.env`).
2. Jika mengaktifkan Instagram Graph API, isi `INSTAGRAM_API_ENABLED=true`, `INSTAGRAM_ACCESS_TOKEN`, dan `INSTAGRAM_USER_ID` di `.env` (jangan pernah commit `.env`).
3. Pastikan direktori `storage/`, `bootstrap/cache/`, dan `data/` memiliki izin tulis yang sesuai untuk user web server.
4. Pastikan modul Apache `mod_rewrite` dan `AllowOverride All` aktif bila menggunakan `.htaccess`.
