# Laporan Proyek Akhir — KampusLMS (Kelompok B-03)

**Mata Kuliah:** Pemrograman Web  
**Aplikasi:** KampusLMS — Learning Management System Terintegrasi  
**Tautan Produksi:** [https://kampuslms-b-kelompok-03-production-03.up.railway.app](https://kampuslms-b-kelompok-03-production-03.up.railway.app)  
**Status Sistem:** 🟢 Live & Terverifikasi (HTTPS / SSL Aktif di Railway.app)  

---

## Daftar Isi
1. [BAB 1: Pendahuluan](#bab-1-pendahuluan)
2. [BAB 2: Analisis Kebutuhan](#bab-2-analisis-kebutuhan)
3. [BAB 3: Perancangan Sistem](#bab-3-perancangan-sistem)
4. [BAB 4: Implementasi Sistem](#bab-4-implementasi-sistem)
5. [BAB 5: Pengujian Sistem](#bab-5-pengujian-sistem)
6. [BAB 6: Analisis & Penanganan Keamanan](#bab-6-analisis--penanganan-keamanan)
7. [BAB 7: Deployment & Infrastruktur Produksi](#bab-7-deployment--infrastruktur-produksi)
8. [BAB 8: Refleksi Tim & Pembelajaran](#bab-8-refleksi-tim--pembelajaran)
9. [BAB 9: Pembagian Kerja & Kontribusi Nyata](#bab-9-pembagian-kerja--kontribusi-nyata)
10. [BAB 10: Lampiran & Dokumentasi Pendukung](#bab-10-lampiran--dokumentasi-pendukung)

---

## BAB 1: Pendahuluan

### 1.1 Latar Belakang
Transformasi digital dalam institusi pendidikan tinggi menuntut kehadiran platform pembelajaran elektronik (*Learning Management System* / LMS) yang tidak hanya mampu mendistribusikan berkas perkuliahan, tetapi juga menjamin keandalan proses akademik terintegrasi: mulai dari pengelolaan hak akses berjenjang (Admin, Dosen, Mahasiswa), pendaftaran peserta mata kuliah (*enrollment*), pengumpulan tugas terikat batas waktu (*deadline enforcement*), penilaian transparan dengan umpan balik terstruktur, hingga pengiriman notifikasi terotomatisasi secara asinkron tanpa membebani kinerja antarmuka web.

Dalam implementasi praktisnya, banyak aplikasi web akademik skala perkuliahan mengalami kendala kinerja (*bottleneck*) akibat pemborosan kueri database (masalah *N+1 query*), ketiadaan sistem antrean tugas latar belakang (*queue*), kelemahan celah otorisasi (*Insecure Direct Object References* / IDOR), serta kegagalan tampilan saat data basis data dalam kondisi kosong (*empty state*). 

Proyek **KampusLMS** dikembangkan oleh Kelompok B-03 sebagai solusi aplikasi web manajemen perkuliahan yang utuh, tangguh, aman, dan berkinerja tinggi berbasis kerangka kerja modern **Laravel 12**, arsitektur basis data relasional **MySQL 8.0**, pemrosesan latar belakang berbasis **Supervisor & Database Queue**, serta antarmuka reaktif berbasis **Blade & Tailwind CSS v4**.

### 1.2 Tujuan Proyek
Tujuan utama pengembangan proyek KampusLMS adalah:
1. Membangun platform pembelajaran daring terpadu yang memenuhi seluruh 10 siklus proses akademik wajib (Autentikasi, Manajemen Pengguna, Mata Kuliah, Enrollment, Materi, Tugas, Pengumpulan Berkas, Penilaian, Rekap Nilai, dan Dashboard Analitik).
2. Menerapkan fitur diferensiasi unggulan berupa **Sistem Transkrip Nilai & Rekap Kehadiran Akademik Mahasiswa** terotomatisasi.
3. Menjamin integritas dan keamanan aplikasi melalui penerapan *Role-Based Access Control* (RBAC), mitigasi celah IDOR di setiap endpoint, pengamanan berkas pada *private storage*, serta implementasi *Security Headers*.
4. Mengoptimasi efisiensi aplikasi melalui teknik *eager loading*, pengindeksan basis data strategis, paginasi terpadu, dan *caching* statistik global dengan mekanisme *auto-invalidation*.
5. Menguji keandalan sistem secara ketat melalui 108 skenario *automated feature testing* (mencakup 22 alur kritis) dan mempublikasikannya ke lingkungan produksi menggunakan *container Docker* di Railway.app.

### 1.3 Ruang Lingkup Sistem
Ruang lingkup aplikasi mencakup tiga tingkatan hak akses pengguna:
* **Administrator:** Mengelola seluruh data pengguna (CRUD dosen/mahasiswa), membuat master mata kuliah, menugaskan dosen pengampu, serta memantau analitik global sistem.
* **Dosen:** Mengelola mata kuliah yang diampunya, mendaftarkan mahasiswa, mengunggah materi ajar (berkas privat & tautan), membuat tugas berbatas waktu dengan pengaturan izin keterlambatan, menilai berkas tugas mahasiswa, serta memantau rekapitulasi nilai kelas.
* **Mahasiswa:** Mengakses mata kuliah yang diikutinya, mengunduh materi ajar, mempratinjau dokumen di browser, mengumpulkan tugas secara aman, menerima notifikasi nilai dan tugas baru, serta melihat statistik kemajuan akademik pribadi.
* **Sistem Eksternal (REST API v1):** Menyediakan endpoint aman berbasis token untuk integrasi pertukaran data mata kuliah, pengumpulan tugas, dan nilai dengan platform pihak ketiga.

---

## BAB 2: Analisis Kebutuhan

### 2.1 Kebutuhan Fungsional (Functional Requirements)
Kebutuhan fungsional KampusLMS diuraikan dalam 10 modul wajib dan 1 modul diferensiasi:

| Kode | Modul Fungsional | Deskripsi Kebutuhan & Aturan Bisnis |
|:---:|---|---|
| **F1** | **Autentikasi & Otorisasi** | Sistem menyediakan fitur login, logout, reset kata sandi, proteksi *brute force* melalui *rate limiting*, serta pembagian hak akses mutlak untuk 3 peran (`admin`, `dosen`, `mahasiswa`). Tamu yang mengakses rute internal diarahkan kembali ke `/login`. |
| **F2** | **Manajemen Pengguna** | Admin dapat menambah, melihat, memperbarui, dan menghapus pengguna dengan penetapan peran secara eksplisit. Penghapusan diri sendiri dicegah melalui aturan bisnis controller. |
| **F3** | **Manajemen Mata Kuliah** | Admin dapat membuat mata kuliah dan menentukan dosen pengampu (`lecturer_id`). Dosen dan mahasiswa tidak memiliki hak akses mengubah master mata kuliah. |
| **F4** | **Pendaftaran (*Enrollment*)** | Dosen pengampu dan Admin dapat mendaftarkan mahasiswa ke mata kuliah. Mahasiswa hanya dapat melihat dan mengakses mata kuliah yang diikutinya. |
| **F5** | **Distribusi Materi Perkuliahan** | Dosen dapat mengunggah berkas perkuliahan (PDF, DOCX, PPTX) ke disk privat atau menyematkan tautan daring. Mahasiswa terdaftar dapat mengunduh dan mempratinjau berkas secara langsung di browser (*inline preview*). |
| **F6** | **Manajemen & Pengumpulan Tugas** | Dosen membuat tugas dengan *due date* dan flag `allow_late`. Mahasiswa mengumpulkan berkas tugas (maksimal 5 MB) ke disk privat. Jika melewati *due date* dan `allow_late = false`, pengumpulan ditolak otomatis oleh server. Pengumpulan ulang sebelum dinilai menimpa berkas lama tanpa menduplikasi data (`updateOrCreate`). |
| **F7** | **Penilaian & Umpan Balik** | Dosen pengampu memberikan skor (0 hingga `max_score`) dan umpan balik kualitatif. Dosen lain dilarang menilai tugas yang bukan miliknya. Mahasiswa hanya dapat melihat nilainya sendiri. |
| **F8** | **Rekapitulasi Nilai Akademik** | Sistem menyajikan tabel rekap nilai per mata kuliah untuk dosen pengampu (dilengkapi rata-rata kelas dan persentase pengumpulan) serta riwayat pengumpulan tugas bagi mahasiswa yang aman dari galat *Division by Zero*. |
| **F9** | **Notifikasi Asinkron** | Pengiriman notifikasi otomatis saat tugas baru dipublikasikan dan saat nilai selesai diinput. Proses dilakukan di latar belakang (*background queue*) dan ditampilkan secara langsung di navbar melalui mekanisme *polling*. |
| **F10** | **Dashboard Analitik & Caching** | Dashboard menyajikan ringkasan statistik sesuai peran pengguna. Agregasi statistik global dibungkus menggunakan *caching* dengan masa simpan 1 jam dan invalidasi otomatis saat terjadi mutasi data. |
| **FD** | **Fitur Diferensiasi: Transkrip Nilai** | Sistem menyediakan entitas transkrip (`transcripts`) dan antarmuka pencetakan/ekspor transkrip nilai akademik terintegrasi beserta status kehadiran tugas mahasiswa. |

### 2.2 Kebutuhan Non-Fungsional (Non-Functional Requirements)
1. **Keamanan (Security):** Seluruh form dilindungi token CSRF, seluruh rute internal diverifikasi otorisasi IDOR, berkas mahasiswa diisolasi di disk lokal non-publik, kata sandi dienkripsi dengan algoritma Bcrypt, dan header HTTP diperkuat dengan proteksi HSTS, no-sniff, serta anti-clickjacking.
2. **Kinerja (Performance):** Waktu respon halaman rata-rata di bawah 200 ms, eliminasi query N+1 pada seluruh relasi model, seluruh data tabel dipaginasi maksimal 10–15 data per halaman, dan kueri berat di-cache.
3. **Ketersediaan & Keandalan (Reliability):** Penerapan *empty state* pada seluruh tabel daftar saat data kosong, penanganan galat HTTP kustom (403, 404, 419, 500) yang informatif tanpa membocorkan kredensial atau stack trace, serta isolasi background job agar antrean yang gagal tidak menghentikan layanan web.
4. **Portabilitas & Skalabilitas:** Aplikasi dikemas dalam kontainer Docker terstandarisasi, database terpisah (*managed MySQL 8.0*), dan dapat dijalankan konsisten di lingkungan lokal maupun cloud Railway.

---

## BAB 3: Perancangan Sistem

### 3.1 Arsitektur Perangkat Lunak
KampusLMS dirancang dengan menerapkan pola arsitektur **Model-View-Controller (MVC)** yang diperkaya dengan **Service Layer** dan **Event-Driven Asynchronous Processing**:

```
[ Pengguna / Peramban Web ]
            │
            ▼ (HTTPS / Session / CSRF)
┌─────────────────────────────────────────────────────────────┐
│                       ROUTING & MIDDLEWARE                  │
│  - Web Middleware (Session, CSRF, EncryptCookies)           │
│  - Role Middleware (role:admin|dosen|mahasiswa)             │
│  - SecurityHeadersMiddleware (HSTS, X-Frame, No-Sniff)      │
└─────────────────────────────┬───────────────────────────────┘
                              │
                              ▼
┌─────────────────────────────────────────────────────────────┐
│                         CONTROLLER                          │
│  - Gate::authorize (Policy Evaluation / Anti-IDOR)          │
│  - Request Validation ($request->validate())                │
└──────────────┬──────────────────────────────┬───────────────┘
               │                              │
               ▼ (Data Processing)            ▼ (Event Dispatch)
┌──────────────────────────────┐ ┌────────────────────────────┐
│      SERVICES & MODELS       │ │     EVENTS & QUEUE         │
│ - DashboardCacheService      │ │ - AssignmentPublished      │
│ - Eloquent Models & Policies │ │ - GradeGiven               │
│ - Database Transactions      │ │ - SendAssignmentNotif (Job)│
└──────────────┬───────────────┘ └────────────┬───────────────┘
               │                              │
               ▼                              ▼
┌──────────────────────────────┐ ┌────────────────────────────┐
│   DATABASE (MySQL 8.0)       │ │ QUEUE WORKER (Supervisor)  │
│ - Normalized Relational Data │ │ - Asynchronous Processing  │
│ - Performance Indexes        │ │ - Database Driver          │
└──────────────────────────────┘ └────────────────────────────┘
```

### 3.2 Desain Basis Data (Entity Relationship)
Struktur basis data KampusLMS terdiri atas tabel-tabel utama yang saling berelasi dengan integritas referensial ketat:

1. **`users`:** Menyimpan akun pengguna (`id`, `name`, `email`, `password`, `role` [enum: admin, dosen, mahasiswa], `avatar`, `created_at`).
2. **`courses`:** Menyimpan master mata kuliah (`id`, `lecturer_id` [FK -> users], `code`, `name`, `description`, `credits`, `semester`, `status`, `created_at`).
3. **`course_user` (Pivot Enrollment):** Relasi many-to-many antara mahasiswa dan mata kuliah (`id`, `course_id`, `user_id`, `enrolled_at`).
4. **`materials`:** Modul perkuliahan (`id`, `course_id`, `uploaded_by`, `title`, `description`, `type` [file/link], `file_path`, `original_name`, `file_size`, `link_url`, `created_at`).
5. **`assignments`:** Tugas perkuliahan (`id`, `course_id`, `title`, `description`, `due_at`, `max_score`, `allow_late`, `status` [draft/published], `created_at`).
6. **`submissions`:** Berkas jawaban mahasiswa (`id`, `assignment_id`, `user_id`, `file_path`, `original_name`, `file_size`, `note`, `submitted_at`, `is_late`). Kunci unik komposit: `[assignment_id, user_id]` mencegah data ganda.
7. **`grades`:** Penilaian tugas (`id`, `submission_id` [unique], `graded_by`, `score`, `feedback`, `graded_at`).
8. **`notifications`:** Antrean notifikasi in-app database (`id`, `type`, `notifiable_type`, `notifiable_id`, `data`, `read_at`, `created_at`).
9. **`transcripts`:** Tabel pencatatan permintaan ekspor transkrip diferensiasi (`id`, `student_id`, `requested_by`, `status`, `generated_at`).
10. **`jobs` & `failed_jobs`:** Tabel penampung antrean asinkron Laravel Database Queue.

#### Indeks Strategis untuk Optimasi Kueri:
* `idx_submissions_assignment_user` pada `submissions (assignment_id, user_id)`: Mempercepat lookup pengumpulan tugas mahasiswa.
* `idx_notifications_notifiable_read` pada `notifications (notifiable_id, read_at)`: Mempercepat polling navbar secara signifikan.
* `idx_courses_lecturer_status` pada `courses (lecturer_id, status)`: Mengurangi cost pencarian mata kuliah aktif milik dosen.
* `idx_materials_course_created` pada `materials (course_id, created_at)`: Mempercepat sorting materi ajar.

---

## BAB 4: Implementasi Sistem

### 4.1 Spesifikasi Lingkungan Teknologi
* **Bahasa Pemrograman:** PHP 8.4.x
* **Kerangka Kerja Utama:** Laravel Framework 12.x
* **Basis Data Relasional:** MySQL 8.0 Community Server (Produksi) / SQLite Memory (Testing)
* **Frontend Engine:** Laravel Blade Templates + Tailwind CSS v4 + Axios JavaScript
* **Manajer Antrean (*Queue*):** Laravel Database Queue dikelola oleh Linux Daemon **Supervisor**
* **Containerization:** Docker (Alpine Linux / Apache 2.4 + PHP 8.4)
* **Hosting Platform:** Railway.app Cloud Infrastructure

### 4.2 Implementasi Fitur Kunci & Keputusan Arsitektur

#### 1. Keamanan Penyimpanan Berkas Privat & Anti-IDOR
Berkas materi dan pengumpulan tugas mahasiswa disimpan secara tertutup di disk lokal privat (`storage/app/submissions/` dan `storage/app/materials/`), bukan di folder publik. Pengunduhan dan pratinjau dokumen disalurkan melalui `SubmissionController@download` dan `SubmissionController@preview` yang dilindungi oleh `SubmissionPolicy@view`. Berkas hanya dapat dialirkan jika pengguna adalah dosen pengampu kelas, admin, atau mahasiswa pemilik berkas. Mahasiswa lain yang mencoba memanipulasi ID pengumpulan di URL langsung menerima respons HTTP 403.

#### 2. Mekanisme Pengumpulan Tugas Idempoten (`updateOrCreate`)
Untuk mencegah terjadinya record ganda saat mahasiswa memperbaiki berkas tugasnya sebelum dinilai, sistem menggunakan metode `updateOrCreate` berbasis komposit `['assignment_id' => ..., 'user_id' => ...]`. Berkas fisik lama yang tersimpan di harddisk dihapus terlebih dahulu secara otomatis sebelum berkas baru disimpan:
```php
if ($existing && $existing->file_path && Storage::disk('local')->exists($existing->file_path)) {
    Storage::disk('local')->delete($existing->file_path);
}
```

#### 3. Pemrosesan Notifikasi Asinkron Berbasis Antrean
Ketika dosen mempublikasikan tugas baru, sistem tidak mengirimkan notifikasi secara sekuensial pada request thread HTTP. Sebagai gantinya, event `AssignmentPublished::dispatch($assignment)` ditembakkan. Listener `SendAssignmentNotification` mengimplementasikan antarmuka `ShouldQueue` dan memproses notifikasi per kelompok (*chunking*) 100 mahasiswa di latar belakang. Waktu respon dosen saat mempublikasikan tugas tetap instan (< 50 ms) meskipun kelas memiliki ratusan peserta.

#### 4. Caching Statistik Global Dashboard dengan Auto-Invalidation
Untuk mencegah eksekusi 6 query hitung berulang (`COUNT(*)`) pada setiap refresh halaman dashboard, service `DashboardCacheService` membungkus kueri tersebut menggunakan `Cache::remember()` dengan waktu kedaluwarsa 3600 detik (1 jam). Supaya statistik tidak basi saat ada perubahan data, metode `DashboardCacheService::clearGlobalStats()` otomatis dipanggil melalui model hook atau controller saat operasi Create, Update, atau Delete pada modul terkait.

#### 5. Penyeragaman Format Waktu & Internalisasi Bahasa
Aplikasi dikonfigurasi penuh dengan zona waktu `Asia/Jakarta` (WIB) dan lokalitas bahasa Indonesia (`id`). Seluruh representasi waktu di Blade diformat seragam menggunakan pustaka Carbon: `translatedFormat('d M Y, H:i')`.

---

## BAB 5: Pengujian Sistem

### 5.1 Metodologi Pengujian
Pengujian KampusLMS dilakukan secara berlapis mencakup:
1. **Automated Feature Testing:** Pengujian unit dan fitur otomatis menggunakan PHPUnit 11/12 dengan environment SQLite in-memory untuk memverifikasi fungsionalitas, keamanan rute, dan integritas basis data secara cepat.
2. **Stress & Edge-Case Testing (*Break Testing*):** Pengujian ketahanan manual pada kondisi batas (data kosong, pembagian nol, batas waktu mepet, string panjang, viewport mobile, gangguan antrean worker).
3. **End-to-End Production Verification:** Validasi alur pengguna lengkap dari awal hingga akhir pada server produksi live Railway.app.

### 5.2 Hasil Pengujian Otomatis (108 Test Hijau)
Seluruh rangkaian pengujian otomatis berhasil dijalankan dengan hasil **100% lulus (108 tests, 454 assertions, 0 errors, 0 failures)**:

| Suite Pengujian | File Uji | Jumlah Test | Status | Cakupan Fungsionalitas |
|---|---|:---:|:---:|---|
| **Alur Kritis Inti** | `CriticalFlowsTest.php` | **22** | **PASS** | Autentikasi (3), CRUD Mata Kuliah (4), Enrollment (2), Upload Materi (2), Pengumpulan Tugas (3), Unduhan Berkas (2), Penilaian (2), Notifikasi (2), Proteksi Hapus & Status (2). |
| **Otorisasi & RBAC** | `AuthorizationTest.php` | **22** | **PASS** | Proteksi IDOR, hak akses per peran, pencegahan manipulasi peran mandiri, proteksi submission antar mahasiswa. |
| **Akses Materi & Tugas** | `MaterialAssignmentAccessTest.php` | **14** | **PASS** | Unduhan berkas materi/submission, pratinjau browser inline, isolasi tugas draf. |
| **Sistem Antrean Notifikasi** | `NotificationQueueTest.php` | **13** | **PASS** | Event dispatching, eksekusi job latar belakang, notifikasi nilai dan tugas baru, polling navbar. |
| **Paginasi & Caching** | `PaginationAndDashboardCacheTest.php` | **7** | **PASS** | Paginasi 15 item pada daftar, cache hit/miss statistik dashboard, invalidasi cache otomatis. |
| **Optimasi Performa** | `PerformanceOptimizationTest.php` | **8** | **PASS** | Pengujian bebas N+1 query, eager loading relasi, verifikasi indeks komposit. |
| **Hardening Deployment** | `DeploymentHardeningTest.php` | **7** | **PASS** | Pemeriksaan Security Headers (HSTS, X-Frame), validasi konfigurasi `.env`, proteksi sesi. |
| **Pesan & Antarmuka** | `FlashMessageTest.php` | **9** | **PASS** | Verifikasi feedback session sukses/gagal di seluruh controller. |
| **Tampilan Berkas** | `FileSizeDisplayTest.php` | **5** | **PASS** | Format ukuran berkas ramah pengguna (KB, MB). |
| **Unit Baseline** | `ExampleTest.php` | **1** | **PASS** | Verifikasi lingkungan eksekusi pengujian. |
| **TOTAL KESELURUHAN** | **10 Test Suites** | **108** | **PASS** | **Seluruh test hijau, siap untuk Continuous Integration (CI).** |

### 5.3 Hasil Pengujian Ketahanan (*Break Testing*)
Berdasarkan pengujian kondisi batas pada Minggu 15:
1. **Kondisi Basis Data Kosong (*Empty State*):** Seluruh antarmuka menampilkan pesan informatif yang ramah pengguna menggunakan `@empty` tanpa galat *Undefined Index* atau 500.
2. **Kondisi Tanpa Nilai (*Division by Zero*):** Agregasi rata-rata nilai pada `CourseController` dan `SubmissionController` dilindungi oleh pengecekan `$graded->isNotEmpty()` dan `$totalGraded > 0`, menampilkan strip (`-`) saat data belum tersedia.
3. **Kondisi Batas Waktu (*Deadline Enforcement*):** Penolakan pengumpulan saat lewat waktu dengan `allow_late = false` terbukti 100% konsisten di sisi server.
4. **Kondisi Nama Berkas/Teks Panjang:** Antarmuka tabel tetap stabil dan tidak pecah berkat utilitas `truncate` dan kontainer `overflow-x-auto`.
5. **Kondisi Antrean Worker Mati:** Pengiriman tugas dan nilai tetap berjalan mulus bagi pengguna; job tersimpan rapi di tabel `jobs` dan langsung diproses saat worker dinyalakan kembali.

---

## BAB 6: Analisis & Penanganan Keamanan

Sistem KampusLMS telah melalui audit keamanan menyeluruh untuk menangani potensi kerentanan aplikasi web (OWASP Top 10):

| Kerentanan Potensial | Titik Rawan di Aplikasi | Langkah Mitigasi Nyata yang Diimplementasikan |
|---|---|---|
| **Insecure Direct Object References (IDOR)** | Akses langsung ke berkas tugas atau nilai lewat parameter URL (`/submissions/{id}`) | Penegakan `Gate::authorize()` dan Laravel Policies (`SubmissionPolicy`, `CoursePolicy`, `GradePolicy`) pada setiap controller. |
| **Broken Access Control (Eskalasi Peran)** | Pengguna mengubah field `role` saat update profil | Controller mengabaikan input `role` dari request pengguna biasa; manipulasi peran hanya dapat dilakukan oleh Admin melalui endpoint khusus. |
| **Open Redirect** | Pengalihan URL setelah membuka notifikasi | Validasi ketat pada `NotificationController@open` menggunakan `str_starts_with($targetUrl, '/')` dan pencegahan *protocol-relative URL* (`//`). |
| **SQL Injection** | Form pencarian dan kueri dinamis | Pemanfaatan murni Eloquent ORM dan PDO Prepared Statements; tidak ada penggabungan string SQL mentah. |
| **Cross-Site Scripting (XSS)** | Tampilan feedback nilai dan catatan tugas | Seluruh output di Blade menggunakan interpolasi escape otomatis `{{ ... }}`; pembersihan input menggunakan validasi tipe data ketat. |
| **Cross-Site Request Forgery (CSRF)** | Pengiriman form mutasi data | Middleware `VerifyCsrfToken` aktif di seluruh rute `web`; setiap form Blade menyertakan `@csrf`. |
| **Information Disclosure** | Tampilan error 500 membocorkan kredensial | Pembuatan 4 halaman error kustom (`403.blade.php`, `404.blade.php`, `419.blade.php`, `500.blade.php`) dengan pesan ramah tanpa debug stack trace. |
| **Clickjacking & MIME Sniffing** | Serangan embedding iframe dan spoofing konten | Penambahan `SecurityHeadersMiddleware` global yang menyuntikkan header `X-Frame-Options: SAMEORIGIN`, `X-Content-Type-Options: nosniff`, dan `HSTS`. |

---

## BAB 7: Deployment & Infrastruktur Produksi

### 7.1 Arsitektur Lingkungan Produksi
KampusLMS dideploy secara profesional di platform **Railway.app** dengan konfigurasi arsitektur cloud terisolasi:

```
[ Klien / Peramban Web ]
            │
            ▼ (HTTPS / Port 443 - TLS Managed Railway)
┌─────────────────────────────────────────────────────────────┐
│                   RAILWAY REVERSE PROXY                     │
│  - SSL/TLS Termination                                      │
│  - Header Forwarding (X-Forwarded-Proto, X-Forwarded-For)   │
└─────────────────────────────┬───────────────────────────────┘
                              │
                              ▼ (HTTP Internal / Port 80)
┌─────────────────────────────────────────────────────────────┐
│                 DOCKER WEB CONTAINER                        │
│ ┌─────────────────────────────────────────────────────────┐ │
│ │                  SUPERVISOR (PID 1)                     │ │
│ │  ├── Apache 2.4 + PHP 8.4 (Web Server)                  │ │
│ │  └── php artisan queue:work (Background Worker Daemon)  │ │
│ └─────────────────────────────────────────────────────────┘ │
└─────────────────────────────┬───────────────────────────────┘
                              │
                              ▼ (Port 3306 - MySQL Protocol)
┌─────────────────────────────────────────────────────────────┐
│                 MANAGED DATABASE CONTAINER                  │
│  - MySQL 8.0 Engine (InnoDB)                                │
│  - Persistent Volume Storage                                │
└─────────────────────────────────────────────────────────────┘
```

### 7.2 Kendala Produksi Nyata & Solusi Penyelesaian
Selama proses deployment di Railway, tim menghadapi dan berhasil menyelesaikan 3 kendala teknis kritis:

1. **Kendala Pemrosesan Antrean di Cloud (*Dead Queue Problem*):**
   * *Masalah:* Worker antrean mati begitu sesi SSH terminal ditutup, sehingga email/notifikasi tertahan di database.
   * *Solusi:* Mengonfigurasi `supervisord.conf` di dalam `Dockerfile` untuk menjalankan Apache dan perintah `php artisan queue:work --tries=3` secara paralel di bawah kendali Supervisor sebagai proses utama kontainer (*PID 1*).
2. **Kendala Terminasi HTTPS & *Mixed Content*:**
   * *Masalah:* Karena Railway menggunakan arsitektur *reverse proxy*, request internal masuk ke Apache sebagai HTTP biasa. Akibatnya, Laravel menghasilkan URL aset dan pengalihan login dengan skema `http://` yang diblokir oleh browser (*mixed content*).
   * *Solusi:* Mengaktifkan middleware `TrustProxies` (`$proxies = '*'`) dan memanggil `URL::forceScheme('https')` saat berada di lingkungan produksi.
3. **Kendala Foreign Key Index pada MySQL 8.0 (MySQL Error 1553):**
   * *Masalah:* Eksekusi `migrate:refresh` gagal saat mencoba menghapus indeks pada foreign key tabel `course_user` dan `grades`.
   * *Solusi:* Menyusun urutan migrasi `down()` dengan melepas *foreign key constraint* terlebih dahulu sebelum menghapus indeks kompositnya.

---

## BAB 8: Refleksi Tim & Pembelajaran

### 8.1 Evaluasi Keberhasilan Proyek
Proyek KampusLMS berhasil diselesaikan sesuai target kurikulum Minggu 15 tanpa adanya fitur setengah jadi. Seluruh 10 modul wajib dan fitur diferensiasi beroperasi mulus, terhubung dalam satu cerita alur perkuliahan nyata, dan didukung oleh 108 automated feature test yang lulus 100%.

Keberhasilan terbesar tim terletak pada:
* **Kerapian Arsitektur:** Pemisahan tanggung jawab yang jelas antara Controller, Model, Service, Event, dan Policy.
* **Performa yang Terukur:** Beban query yang konstan berkat eliminasi N+1 query dan respons dashboard yang instan melalui caching.
* **Kesiapan Produksi:** Aplikasi tidak hanya berjalan di komputer lokal (localhost), melainkan stabil dan aktif digunakan di lingkungan cloud Railway ber-HTTPS.

### 8.2 Kendala Teknis Nyata & Pelajaran Berharga
1. **Bahaya Pemanggilan `env()` Langsung di Luar Direktori `config/`:**
   Pada tahap optimasi awal, tim menemukan bahwa menjalankan perintah `php artisan config:cache` menyebabkan fungsi `env()` mengembalikan nilai `null`. Kami belajar bahwa praktik terbaik Laravel adalah selalu mendaftarkan variabel lingkungan di dalam file konfigurasi `config/*.php` dan mengaksesnya melalui fungsi pembantu `config(...)`.
2. **Pentingnya *Strict Mode* & Automated Testing Sejak Awal:**
   Mengaktifkan `Model::preventLazyLoading(! app()->isProduction())` sempat memunculkan error pada beberapa halaman. Namun, hal ini menjadi penyelamat besar karena memaksa pengembang mendeteksi kebocoran kueri database sebelum aplikasi diluncurkan ke server produksi.
3. **Disiplin Kolaborasi Git:**
   Bekerja dalam tim dengan 4 pengembang menuntut komunikasi yang solid dalam pembuatan branch fitur, penyusunan pull request yang teratomik, serta sesi silang baca kode (*peer code review*) untuk memastikan setiap anggota memahami logika sistem di luar modul yang ditulisnya sendiri.

---

## BAB 9: Pembagian Kerja & Kontribusi Nyata

Pembagian peran dan beban kerja kelompok disusun secara berimbang dan dapat dibuktikan secara transparan melalui riwayat commit repositori Git (`git shortlog -sn --branches` / `git shortlog -sne --all`):

| No | Nama & NIM | Akun Git / GitHub | Jumlah Commit | Peran Utama | Rincian Tanggung Jawab & Kontribusi Nyata |
|:---:|---|---|:---:|---|---|
| 1 | **Indriani Anwar**<br>`10241036` | `Indri6` | **136** | **Backend, Security & DevOps Engineer** | • **Backend & Performa:** Implementasi paginasi terpadu di seluruh modul, eliminasi total kueri N+1 pada `AssignmentController`, `MaterialController`, dan `CourseController`, serta perancangan `DashboardCacheService` dengan auto-invalidation.<br>• **Keamanan & Middleware:** Pembuatan `SecurityHeadersMiddleware` (HSTS, No-Sniff, X-Frame), audit pemanggilan `env()`, dan penutupan celah bypass login.<br>• **Testing & Dokumentasi:** Penyusunan 22 skenario feature test di `CriticalFlowsTest`, `PerformanceOptimizationTest`, penyusunan `docs/testing.md`, `docs/performa.md`, dan perapian laporan akhir. |
| 2 | **Falih Dzakwan**<br>`10241028` | `FalihDzakwan1` | **117** | **Lead Backend Developer & Release Manager** | • **Arsitektur & API:** Desain struktur tabel migrasi, relasi model Eloquent, rute web, dan perancangan REST API v1 berserta validasi token.<br>• **Queue & Bug Fixing:** Implementasi sistem antrean event-listener notifikasi asinkron, perbaikan bug MySQL Error 1553, dan penutupan celah *Open Redirect* pada notifikasi.<br>• **Fitur & Rilis:** Pengembangan fitur *inline file preview*, manajemen merge pull request pada branch utama, dan penyusunan `docs/debugging.md` serta `docs/api.md`. |
| 3 | **Elsya Nur Aulia Handayani**<br>`10241026` | `elsyanrr` / `Elsyanrr` | **86** | **DevOps, Integrasi & Frontend Support** | • **DevOps & Container:** Penyusunan konfigurasi `Dockerfile` dan `supervisord.conf` untuk otomatisasi queue worker di Railway produksi.<br>• **Integrasi & Empty States:** Pengujian alur penuh integrasi pada server produksi (`docs/integrasi.md`), perancangan halaman *empty state* ramah pengguna pada seluruh tabel data, dan pembuatan 4 halaman error kustom (403, 404, 419, 500).<br>• **Testing & Polling:** Pengujian mock notifikasi (`Notification::fake`) dan implementasi komponen antarmuka polling navbar mahasiswa. |
| 4 | **Fatika Rizki Syahada**<br>`10241030` | `Fatika` / `Fatika Rizki Syahada` | **57** | **Frontend UI/UX & Full-Stack Feature Developer** | • **Frontend & UI/UX:** Perancangan tata letak Blade responsif dengan Tailwind CSS, penyeragaman bahasa/istilah antarmuka, format tanggal Carbon (`Asia/Jakarta`), dan audit kode bersih dengan Laravel Pint.<br>• **Fitur Akademik:** Implementasi CRUD Pengguna (`UserController`), modul Pengumpulan Tugas (`SubmissionController` dengan `updateOrCreate` & validasi deadline), fitur rekap nilai per MK, dan kartu statistik mahasiswa.<br>• **Keamanan & Performa:** Penutupan celah IDOR pengumpulan tugas, penambahan indeks komposit database, dan penyusunan `docs/keamanan.md`. |

### Sesi Silang Baca Kode (*Pairing Session*) Minggu 15:
* **Pasangan 1 — Indriani Anwar & Fatika Rizki Syahada:** Indri mempelajari dan menguasai alur pengumpulan tugas, validasi keterlambatan, dan rekapitulasi nilai (`SubmissionController` & `CourseController@show`) dari Fatika. Sebaliknya, Fatika mempelajari mekanisme caching statistik dashboard dan auto-invalidation (`DashboardCacheService`) dari Indri.
* **Pasangan 2 — Falih Dzakwan & Elsya Nur Aulia Handayani:** Elsya mempelajari alur notifikasi asinkron (Event, Queue Worker chunking, dan polling navbar) dari Falih. Sebaliknya, Falih memvalidasi konfigurasi Supervisor, penanganan *empty state*, dan pengujian integrasi produksi dari Elsya.

---

## BAB 10: Lampiran & Dokumentasi Pendukung

### 10.1 Tautan Repositori & Aplikasi Live
* **URL Aplikasi Produksi:** [https://kampuslms-b-kelompok-03-production-03.up.railway.app](https://kampuslms-b-kelompok-03-production-03.up.railway.app)
* **Kredensial Akun Demo Pengujian:**
  * **Admin:** `admin@kampuslms.test` | Kata Sandi: `password`
  * **Dosen:** `dosen@kampuslms.test` | Kata Sandi: `password`
  * **Mahasiswa:** `mahasiswa@kampuslms.test` | Kata Sandi: `password`

### 10.2 Struktur Direktori Dokumentasi Teknis (`docs/`)
Seluruh dokumentasi teknis pendukung telah difinalisasi dan dapat ditinjau pada folder `docs/`:
1. [`docs/api.md`](api.md) — Kontrak lengkap spesifikasi REST API v1 (endpoint, status code, payload JSON).
2. [`docs/keamanan.md`](keamanan.md) — Analisis titik rawan keamanan web (RBAC, IDOR, CSRF, XSS, proteksi upload).
3. [`docs/performa.md`](performa.md) — Hasil pengukuran benchmark query N+1, pengindeksan database, dan caching.
4. [`docs/deployment.md`](deployment.md) — Panduan deployment Docker, konfigurasi Supervisor, dan mitigasi Railway.
5. [`docs/debugging.md`](debugging.md) — Rekam jejak investigasi dan solusi 3 bug teknis nyata di proyek.
6. [`docs/integrasi.md`](integrasi.md) — Laporan pengujian alur penuh 8 tahapan pada server produksi live.
7. [`docs/testing.md`](testing.md) — Matriks pengujian otomatis dan panduan eksekusi test suite.
8. [`docs/jalur-frontend.md`](jalur-frontend.md) — Dokumen pendaftaran dan justifikasi pemilihan jalur Blade + Tailwind CSS.
9. [`docs/minggu-15-Indriani Anwar.md`](minggu-15-Indriani%20Anwar.md) — Catatan individu evaluasi Minggu 15 Indriani Anwar.
10. [`docs/minggu-15-Falih Dzakwan.md`](falih%20dzakwan/minggu-15-Falih%20Dzakwan.md) — Catatan individu evaluasi Minggu 15 Falih Dzakwan.
11. [`docs/minggu-15-Elsya Nur Aulia.md`](minggu-15-Elsya%20Nur%20Aulia.md) — Catatan individu evaluasi Minggu 15 Elsya Nur Aulia Handayani.
12. [`docs/minggu-15-Fatika Rizki Syahada.md`](minggu-15-Fatika%20Rizki%20Syahada.md) — Catatan individu evaluasi Minggu 15 Fatika Rizki Syahada.

### 10.3 Bukti Eksekusi Pengujian Otomatis
```text
   PASS  Tests\Unit\ExampleTest
  ✓ that true is true

   PASS  Tests\Feature\AuthorizationTest (22 tests)
   PASS  Tests\Feature\CriticalFlowsTest (22 tests)
   PASS  Tests\Feature\DeploymentHardeningTest (7 tests)
   PASS  Tests\Feature\FileSizeDisplayTest (5 tests)
   PASS  Tests\Feature\FlashMessageTest (9 tests)
   PASS  Tests\Feature\MaterialAssignmentAccessTest (14 tests)
   PASS  Tests\Feature\NotificationQueueTest (13 tests)
   PASS  Tests\Feature\PaginationAndDashboardCacheTest (7 tests)
   PASS  Tests\Feature\PerformanceOptimizationTest (8 tests)

  Tests:    108 passed (454 assertions)
  Duration: 5.48s
```
*Hasil: Seluruh 108 test berhasil lulus (hijau), membuktikan integritas arsitektur KampusLMS siap untuk tahap evaluasi akhir.*
