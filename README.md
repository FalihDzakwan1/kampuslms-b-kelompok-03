# KampusLMS — Kelompok 03

**KampusLMS (Learning Management System)** adalah aplikasi web manajemen pembelajaran akademik berbasis Laravel 12 yang menangani pengelolaan pengguna, mata kuliah, distribusi materi, pengumpulan dan penilaian tugas, notifikasi asinkron, serta REST API untuk integrasi eksternal.

* **Tautan aplikasi live:** [https://kampuslms-b-kelompok-03-production-03.up.railway.app](https://kampuslms-b-kelompok-03-production-03.up.railway.app)
* **Status:** 🟢 Live & Terverifikasi (HTTPS / SSL aktif di Railway.app)

---

## Anggota

Tabel berikut mencerminkan pembagian peran dan kontribusi nyata berdasarkan rekam jejak repositori (`git shortlog -sn --branches` / `git shortlog -sne --all`):

| No | Nama & NIM | Akun Git / GitHub | Jumlah Commit | Peran Utama | Rincian Tanggung Jawab & Kontribusi Nyata |
|:--:|---|---|:---:|---|---|
| 1 | **Indriani Anwar**<br>`10241036` | `Indri6` | 136 | **Backend, Security & DevOps Engineer** | • **Backend & Performa:** Paginasi seluruh daftar, eliminasi *N+1 query* (eager loading pada `AssignmentController`, `MaterialController`, `CourseController`), serta caching statistik dashboard (`DashboardCacheService`) dengan auto-invalidation.<br>• **Keamanan:** Implementasi `SecurityHeadersMiddleware` (HSTS, X-Frame-Options, nosniff), sanitasi pemanggilan `env()` di luar config, dan peer review keamanan.<br>• **Testing & Docs:** Penyusunan `CriticalFlowsTest` (22 test alur kritis), `PerformanceOptimizationTest`, `docs/testing.md`, `docs/performa.md`, dan `docs/laporan-proyek.md`. |
| 2 | **Falih Dzakwan**<br>`10241028` | `FalihDzakwan1` | 117 | **Lead Backend Developer & Release Manager** | • **Arsitektur Backend:** Desain model, migrasi, routing web & REST API v1, serta otorisasi `Gate::authorize` dan Policies.<br>• **Queue & Keamanan:** Sistem antrean notifikasi asinkron (`Event`, `Listener ShouldQueue`, `Notification`), perbaikan celah *Open Redirect* (`NotificationController@open`), perbaikan bug MySQL Error 1553, dan validasi skor maksimal di `Api/GradeController`.<br>• **Fitur & Rilis:** Fitur pratinjau berkas langsung di browser, manajemen PR/merge branch `main`, dan `docs/debugging.md`. |
| 3 | **Elsya Nur Aulia Handayani**<br>`10241026` | `elsyanrr` / `Elsyanrr` | 86 | **DevOps, Integrasi & Frontend Support** | • **DevOps & Worker:** Konfigurasi `Dockerfile` dan `supervisord.conf` untuk menjalankan queue worker otomatis di produksi serta penanganan `failed_jobs`.<br>• **Integrasi & UI:** Uji alur penuh di server produksi (`docs/integrasi.md`), implementasi *empty state* di seluruh halaman daftar, pembuatan halaman error kustom (`403`, `404`, `419`, `500`), dan komponen polling notifikasi navbar.<br>• **Testing:** Pengujian `Notification::fake` dan `Model::preventLazyLoading` di lingkungan non-produksi. |
| 4 | **Fatika Rizki Syahada**<br>`10241030` | `Fatika` / `Fatika Rizki Syahada` | 57 | **Frontend UI/UX & Full-Stack Feature Developer** | • **Frontend Blade & UI/UX:** Perancangan tampilan antarmuka Blade & CSS/Tailwind, desain halaman dashboard, penyeragaman bahasa/istilah serta format tanggal (`Asia/Jakarta`, `id`), dan perapian kode dengan Laravel Pint.<br>• **Fitur Akademik & Backend:** Implementasi awal CRUD Pengguna (`UserController` dengan *explicit role handling*), modul Courses & Dashboard, alur pengumpulan tugas (`SubmissionController` dengan `updateOrCreate` & validasi deadline), fitur rekap nilai per MK (dosen & mahasiswa), serta kartu statistik riwayat nilai mahasiswa.<br>• **Keamanan & Performa:** Penutupan celah IDOR tingkat daftar & eskalasi privilege, penyaringan submission pada `CourseController@show` (cegah *information disclosure*), pencarian & paginasi peserta (*enrollments*), eliminasi N+1 di controller, chunking listener notifikasi, serta migration indeks performa (`submissions`, `notifications`, `courses`, `materials`).<br>• **Testing & Docs:** Penyesuaian skrip uji otorisasi produksi (`scripts/test-authz.sh`), pembaruan `docs/keamanan.md` & `docs/deployment.md`, serta laporan peer review. |

> **Catatan `git shortlog`:** Angka di atas tercatat dari `git shortlog -sn --branches` (`main`/`Indri`) sebelum commit pembaruan README ini: `elsyanrr` (64) + `Elsyanrr` (22) = `86`; `Fatika` (55) + `Fatika Rizki Syahada` (2) = `57`; `Indri6` memiliki `136` commit pada branch (pada `git shortlog -sn --all` lokal tercatat `138` karena turut menghitung 2 entri `refs/stash` GitHub Desktop).

---

## Fitur

### Wajib
* **F1 — Autentikasi & Role:** Login, logout, lupa/reset kata sandi, *rate limiting* percobaan login, serta pembatasan akses 3 peran (`admin`, `dosen`, `mahasiswa`) via middleware dan Policy.
* **F2 — Manajemen Pengguna:** Admin dapat melakukan CRUD pengguna serta menetapkan peran.
* **F3 — Mata Kuliah:** Admin dapat melakukan CRUD mata kuliah dan menugaskan dosen pengampu (`lecturer_id`).
* **F4 — Enrollment:** Admin dan dosen pengampu dapat mendaftarkan/mengeluarkan mahasiswa; mahasiswa hanya melihat mata kuliah yang diikutinya.
* **F5 — Materi:** Dosen mengunggah materi (berkas PDF/PPTX/DOCX di disk privat atau tautan eksternal); mahasiswa dapat mengunduh dan mempratinjau materi.
* **F6 — Tugas:** Dosen membuat tugas dengan batas waktu (*deadline*) dan opsi `allow_late`; mahasiswa mengumpulkan berkas dengan status otomatis (`belum` / `terkumpul` / `terlambat`).
* **F7 — Penilaian:** Dosen pengampu memberikan nilai dan umpan balik pada pengumpulan; mahasiswa hanya melihat nilainya sendiri.
* **F8 — Rekap Nilai:** Halaman rekap nilai per mata kuliah (tampilan dosen) dan riwayat nilai per mahasiswa.
* **F9 — Notifikasi:** Notifikasi in-app saat tugas baru dipublikasikan dan saat nilai keluar, diproses secara asinkron melalui *database queue* dan polling di navbar.
* **F10 — Dashboard:** Ringkasan akademik sesuai peran masing-masing pengguna dengan dukungan caching statistik global.

### Diferensiasi: Ekspor Transkrip Nilai per Mahasiswa (PDF) beserta Rekap Kehadiran Tugas
* Fitur diferensiasi nomor **13** yang dipilih kelompok adalah **Ekspor transkrip nilai per mahasiswa (PDF) beserta rekap kehadiran tugas**, dengan skema tabel tambahan `transcripts` (`database/migrations/2026_09_16_012720_create_transcripts_table.php`) dan model `App\Models\Transcript` (`student()`, `requester()`, status `pending`/`processing`/`completed`/`failed`) di luar skema inti Bagian 4.
* Fitur pendukung diferensiasi lainnya yang juga telah tersedia di aplikasi meliputi rekap nilai per mata kuliah beserta persentase/rata-rata, riwayat pengumpulan & statistik nilai mahasiswa, serta pratinjau dokumen PDF langsung di peramban (*inline preview*).

---

## Teknologi

Laravel 12 (`^12.0`), PHP (`^8.2`), MySQL 8.0 (produksi) / SQLite in-memory (test), **Blade** (Blade Template + Tailwind CSS v4 + JavaScript/Axios — lihat [`docs/jalur-frontend.md`](docs/jalur-frontend.md)), **queue database** (`QUEUE_CONNECTION=database` dengan Supervisor di produksi), PHPUnit (`^11.5`), dan Laravel Pint (`^1.13`).

---

## Instalasi lokal

1. **Clone repositori dan masuk ke direktori proyek:**
   ```bash
   git clone <url-repositori>
   cd kampuslms-b-kelompok-03
   ```
2. **Install dependensi PHP dan Node.js:**
   ```bash
   composer install
   npm install && npm run build
   ```
3. **Konfigurasi file `.env`:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan koneksi MySQL serta pastikan konfigurasi berikut pada `.env`:
   ```env
   APP_TIMEZONE=Asia/Jakarta
   APP_LOCALE=id
   QUEUE_CONNECTION=database
   ```
4. **Jalankan migrasi dan seeder:**
   ```bash
   php artisan migrate:fresh --seed
   ```
5. **Jalankan server lokal dan queue worker:**
   ```bash
   composer run dev
   ```
   Atau jalankan di dua terminal terpisah: `php artisan serve` dan `php artisan queue:work --tries=3`.

---

## Akun demo

Seluruh akun demo di bawah ini dibuat oleh seeder dengan kata sandi **`password`**:

| Peran | Email | Kata Sandi |
|---|---|---|
| Admin | `admin@kampuslms.test` | `password` |
| Dosen | `dosen@kampuslms.test` | `password` |
| Mahasiswa | `mahasiswa@kampuslms.test` | `password` |

Seeder data lengkap (1 admin, 3 dosen, 30 mahasiswa, 5 mata kuliah, materi, tugas, submission, dan nilai):
```bash
php artisan migrate:fresh --seed
```

Seeder khusus 3 akun demo (idempoten, aman dijalankan berulang):
```bash
php artisan db:seed --class=DemoAccountSeeder --force
```

---

## Menjalankan test

Pengujian otomatis menggunakan SQLite in-memory (diatur di `phpunit.xml`), sehingga tidak menyentuh database lokal:

```bash
php artisan test
```

Pemeriksaan gaya kode dengan Laravel Pint:
```bash
./vendor/bin/pint --test
```

Skrip pengujian otorisasi & REST API (saat server berjalan):
```bash
chmod +x scripts/test-authz.sh scripts/test-api.sh
./scripts/test-authz.sh
./scripts/test-api.sh
```

---

## Deployment

Aplikasi dideploy di **Railway.app** menggunakan container Docker (**Apache + PHP 8.4**), database **MySQL 8.0**, proteksi HTTPS penuh, serta **Supervisor** untuk menjalankan `php artisan queue:work` di latar belakang.

* **URL Produksi:** [https://kampuslms-b-kelompok-03-production-03.up.railway.app](https://kampuslms-b-kelompok-03-production-03.up.railway.app)
* **Panduan & Analisis Kendala:** [`docs/deployment.md`](docs/deployment.md)

---

## Struktur dokumentasi

- [`docs/laporan-proyek.md`](docs/laporan-proyek.md) — Laporan Proyek Akhir (10 Bab Lengkap & Refleksi)
- [`docs/api.md`](docs/api.md) — kontrak API
- [`docs/keamanan.md`](docs/keamanan.md) — titik rawan dan penanganannya
- [`docs/performa.md`](docs/performa.md) — pengukuran sebelum/sesudah
- [`docs/deployment.md`](docs/deployment.md) — langkah dan kendala
- [`docs/debugging.md`](docs/debugging.md) — bug yang ditemui
- [`docs/integrasi.md`](docs/integrasi.md) — hasil uji alur penuh
- [`docs/testing.md`](docs/testing.md) — daftar test alur kritis dan cakupan pengujian
- [`docs/jalur-frontend.md`](docs/jalur-frontend.md) — dokumen pendaftaran jalur frontend Blade
