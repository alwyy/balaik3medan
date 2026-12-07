# Panduan Integrasi Portal Layanan Eksternal

Dokumen ini menjelaskan konfigurasi gateway `GET /jenis/{slug}/ajukan` pada website resmi Balai K3 Medan (`ActionLayananController` + `config/layanan.php`).

## 1. Daftar Variabel Lingkungan (`.env`)

Seluruh konfigurasi portal eksternal wajib dikontrol melalui environment variable dan dibaca lewat helper `config('layanan.*')` (dilarang memanggil `env()` langsung di controller/view).

| Variabel | Default | Keterangan |
| :--- | :--- | :--- |
| `LAYANAN_EXTERNAL_ENABLED` | `false` | Mengaktifkan (`true`) atau menonaktifkan (`false`) redirect ke portal permohonan eksternal. Saat `false`, `/jenis/{slug}/ajukan` menampilkan halaman pengembangan + fallback email. |
| `LAYANAN_PENGUJIAN_URL` | `""` | URL lengkap HTTPS portal eksternal untuk layanan bertipe `pengujian` / `lingkungan-hidup` / `pengujian-air`. |
| `LAYANAN_PELATIHAN_URL` | `""` | URL lengkap HTTPS portal eksternal untuk layanan `pelatihan-sosialisasi` dan `konsultasi`. |
| `LAYANAN_KESEHATAN_URL` | `""` | URL lengkap HTTPS portal eksternal untuk layanan `kesehatan-kerja`. |
| `LAYANAN_ALLOWED_HOSTS` | `""` | Daftar host eksternal yang diizinkan, dipisah koma tanpa skema (contoh: `layanan.balaik3medan.kemnaker.go.id,siapkerja.kemnaker.go.id`). |
| `LAYANAN_FALLBACK_EMAIL` | `tu.balaik3medan@kemnaker.go.id` | Alamat email resmi fallback saat portal eksternal belum aktif. |

## 2. Pengamanan Gateway & CSP

1. **Validasi URL & Anti Open-Redirect**:
   - Ketika `LAYANAN_EXTERNAL_ENABLED=true` dan URL target terisi, `ActionLayananController::ajukan()` wajib memeriksa:
     - Skema URL adalah `https`.
     - Host URL target (`parse_url(..., PHP_URL_HOST)`) tercantum persis (case-insensitive) pada `config('layanan.external.allowed_hosts')`.
   - Jika validasi gagal, sistem mengembalikan HTTP **403 Forbidden** dan tidak pernah melakukan redirect.
2. **Parameter Whitelist**:
   - Redirect `302` hanya mengirimkan tiga parameter whitelist:
     - `layanan` (slug layanan yang sudah terverifikasi ada di `data/jenis_layanan.json`)
     - `kategori` (kategori layanan)
     - `sumber=balaik3medan`
   - Seluruh query string bebas dari pengguna diabaikan untuk mencegah parameter tampering.
3. **Content-Security-Policy (`form-action`)**:
   - Middleware `App\Http\Middleware\SecurityHeaders` hanya menambahkan origin `https://<host>` dari `LAYANAN_ALLOWED_HOSTS` ke direktif CSP `form-action` apabila `LAYANAN_EXTERNAL_ENABLED=true`. Saat nonaktif, `form-action` tetap `'self'`.
4. **Status Tampilan UI**:
   - Saat `false` atau URL kosong: badge kuning **`Segera hadir`** ditampilkan dan tombol mengarah ke halaman fallback email.
   - Saat aktif: badge hijau **`Aktif Online`** dan tombol hijau mengarahkan ke `/jenis/{slug}/ajukan` -> redirect `302`.
5. **Pencatatan Klik (Analytics/Logging)**:
   - Pencatatan klik eksternal **tidak diaktifkan** secara default. Minta konfirmasi pemilik sistem sebelum menambahkan pencatatan/audit log agar tidak menyimpan metadata yang tidak diinginkan.

## 3. Cara Menambah Target Portal Baru

1. Tambahkan entri baru pada kunci `external.targets` di `config/layanan.php`, misalnya `'kalibrasi' => ['url' => env('LAYANAN_KALIBRASI_URL', ''), 'label' => 'Ajukan Kalibrasi']`.
2. Daftarkan variabel environment baru pada `.env` dan `.env.example`.
3. Pastikan host URL target ditambahkan ke `LAYANAN_ALLOWED_HOSTS`.
4. Set `action.target_key` pada item terkait di `storage/app/data/jenis_layanan.json` (dan template `data/jenis_layanan.json`) ke key baru tersebut.

## 4. Checklist Go-Live

- [ ] Isi `LAYANAN_PENGUJIAN_URL`, `LAYANAN_PELATIHAN_URL`, `LAYANAN_KESEHATAN_URL` dengan URL HTTPS valid.
- [ ] Isi `LAYANAN_ALLOWED_HOSTS` hanya dengan hostname resmi portal target.
- [ ] Set `LAYANAN_EXTERNAL_ENABLED=true`.
- [ ] Jalankan `php artisan config:clear` dan `php artisan config:cache` di server produksi.
- [ ] Uji `GET /jenis/kebisingan/ajukan` mengembalikan status `302` dengan query `layanan=kebisingan&kategori=pengujian-fisika&sumber=balaik3medan`.
- [ ] Uji manipulasi host di luar allowlist mengembalikan `403`.
- [ ] Pastikan `APP_DEBUG=false` dan jalankan `php artisan test`.
